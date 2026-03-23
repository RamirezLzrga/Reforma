<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        Log::info('Login attempt for email: ' . $request->email);
        $validador = Validator::make($request->all(), [
            'email' => 'required|email|ends_with:alumno.uaemex.mx,profesor.uaemex.mx,uaemex.mx',
        ], [
            'email.ends_with' => 'Debe acceder con un correo institucional válido.',
        ]);

        if ($validador->fails()) {
            Log::warning('Login validation failed: ' . $validador->errors()->first('email'));
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validador->errors()->first('email'),
                ], 422);
            }
            return redirect()->route('login.view')->with('status', $validador->errors()->first('email'));
        }

        $accessToken = config('tenan.token');
        $ldapApiUrl = config('tenan.url');

        $url = $ldapApiUrl . '?access_token=' . $accessToken . '&correo=' . urlencode($request->email);
        
        Log::info('Redirecting to LDAP service: ' . $ldapApiUrl);
        return redirect($url);
    }

    /**
     * Función que recibe la respuesta del login en la nube 
     */
    public function azureCallback(Request $request)
    {
        Log::info('Azure Callback received');
        
        if (!$request->has('data') || empty($request->data)) {
            Log::error('Azure Callback: No data parameter');
            return redirect()->route('login.view')->with('status', 'Error en la respuesta del servidor.');
        }

        try {
            $data = base64_decode($request->data);
            $jsonData = json_decode($data, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('JSON Decode Error: ' . json_last_error_msg());
            }

            $error = $jsonData['error'] ?? 1;
            $mensaje = $jsonData['mensaje'] ?? 'Error desconocido';

            if ($error != 0) {
                Log::warning('Azure Callback Error from service: ' . $mensaje);
                return redirect()->route('login.view')->with('status', 'Autenticación fallida: ' . $mensaje);
            }

            $empleado = $jsonData['empleado'] ?? null;
            if (!$empleado) {
                throw new \Exception('No employee data in response');
            }

            $correo = $empleado['correo'] ?? '';
            $clave = $empleado['clave'] ?? '';

            if (empty($correo)) {
                return redirect()->route('login.view')->with('status', 'El correo proporcionado está vacío.');
            }

            // Autorización secundaria
            $access_token = config('tenan.token');
            $response = Http::withoutVerifying()->post(config('tenan.authorize_url'), [
                'access_token' => $access_token,
                'clave' => $clave
            ]);

            if (!$response->successful()) {
                Log::error('Authorization service failed: ' . $response->status());
                return redirect()->route('login.view')->with('status', 'Error de comunicación con el servicio de autorización.');
            }

            $datos = $response->json();
            $correo_empleado = $datos['correo'] ?? '';
            $verificado = $datos['verificado'] ?? 0;

            if ($verificado != 1 || strcasecmp($correo, $correo_empleado) !== 0) {
                Log::warning("Verification failed for $correo. Verified: $verificado, Match: " . ($correo == $correo_empleado ? 'Yes' : 'No'));
                return redirect()->route('login.view')->with('status', 'Error al verificar la identidad institucional.');
            }

            // Usuario verificado, proceder con login/registro
            $user = User::where('email', $correo)->first();

            // Extraer nombre completo con fallbacks
            $nombre_base = $empleado['nombre'] ?? $datos['nombre'] ?? $empleado['givenName'] ?? '';
            $apellidos = $empleado['apellidos'] ?? $datos['apellidos'] ?? $empleado['sn'] ?? '';
            $nombre_completo = trim($nombre_base . ' ' . $apellidos);

            if (empty($nombre_completo)) {
                $nombre_completo = $empleado['nombre_completo'] ?? $datos['nombre_completo'] ?? $empleado['displayName'] ?? explode('@', $correo)[0];
            }

            // Extraer foto con fallbacks
            $foto = $empleado['foto'] ?? $datos['foto'] ?? $empleado['photo'] ?? $empleado['thumbnailPhoto'] ?? null;

            // Convertir binario a base64 si es necesario
            if ($foto && !filter_var($foto, FILTER_VALIDATE_URL) && !str_starts_with($foto, 'data:image')) {
                if (strlen($foto) > 100 && (mb_detect_encoding($foto) === false || !ctype_print($foto))) {
                    $foto = 'data:image/jpeg;base64,' . base64_encode($foto);
                }
            }

            if (!$user) {
                // Registro automático
                $sector = 'Administrativo';
                if (str_ends_with($correo, '@alumno.uaemex.mx')) $sector = 'Alumnado';
                elseif (str_ends_with($correo, '@profesor.uaemex.mx')) $sector = 'Profesorado';

                // Extraer género con fallbacks
                $genero_raw = $empleado['genero'] ?? $datos['sexo'] ?? $empleado['gender'] ?? 'No especificado';
                $genero = 'No especificado';
                if (in_array(strtolower($genero_raw), ['m', 'masculino', 'hombre', 'h'])) $genero = 'Masculino';
                elseif (in_array(strtolower($genero_raw), ['f', 'femenino', 'mujer', 'm'])) $genero = 'Femenino';

                $user = User::create([
                    'name' => $nombre_completo,
                    'email' => $correo,
                    'password' => Hash::make(Str::random(16)),
                    'sector' => $sector,
                    'photo' => $foto,
                    'genero' => $genero,
                ]);
            } else {
                // Actualizar datos existentes
                $user->name = $nombre_completo;
                if ($foto) $user->photo = $foto;
                
                // Si el usuario no tiene género, intentar extraerlo
                if (!$user->genero) {
                    $genero_raw = $empleado['genero'] ?? $datos['sexo'] ?? $empleado['gender'] ?? null;
                    if ($genero_raw) {
                        if (in_array(strtolower($genero_raw), ['m', 'masculino', 'hombre', 'h'])) $user->genero = 'Masculino';
                        elseif (in_array(strtolower($genero_raw), ['f', 'femenino', 'mujer', 'm'])) $user->genero = 'Femenino';
                    }
                }
                
                $user->save();
            }

            Auth::guard('web')->login($user);
            $request->session()->regenerate();
            
            Session::put('empleado', [
                'id' => (string)$user->id,
                'nombre' => $user->name,
                'email' => $user->email,
                'sector' => $user->sector,
                'photo' => $user->photo
            ]);

            return redirect()->route('aportacion.view', ['section' => 'nueva']);

        } catch (\Exception $e) {
            Log::error('Auth Exception: ' . $e->getMessage());
            return redirect()->route('login.view')->with('status', 'Ocurrió un error inesperado durante la autenticación.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('bienvenida')
            ]);
        }

        return redirect()->route('bienvenida');
    }
}
