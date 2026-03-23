<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Aportacion;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Muestra la vista de login para administradores.
     */
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login');
    }

    /**
     * Procesa el inicio de sesión de administradores.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Si se proporciona contraseña, intentamos login local
        if ($request->filled('password')) {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();
                
                if ($user->isAdmin()) {
                    $request->session()->regenerate();
                    return redirect()->route('admin.dashboard');
                }

                Auth::logout();
                return back()->with('status', 'Acceso denegado. No cuenta con privilegios de administrador.');
            }
            return back()->with('status', 'Las credenciales locales no son correctas.');
        }

        // Si no hay contraseña, redirigimos al login institucional (Office 365)
        $accessToken = config('tenan.admin_token');
        $ldapApiUrl = config('tenan.url');
        
        if (!$accessToken || !$ldapApiUrl) {
            return back()->with('status', 'Error de configuración del servicio de autenticación.');
        }

        $url = $ldapApiUrl . '?access_token=' . $accessToken . '&correo=' . urlencode($request->email);
        return redirect($url);
    }

    /**
     * Maneja el callback del servicio externo.
     */
    protected function handleExternalCallback(Request $request)
    {
        if (!$request->has('data')) {
            Log::warning('Admin Callback: No "data" parameter found.');
            return redirect()->route('admin.login')->with('status', 'Respuesta de autenticación no recibida.');
        }

        try {
            $data = base64_decode($request->data);
            $jsonData = json_decode($data, true);
            
            if (!$jsonData) {
                Log::error('Admin Callback: JSON decode failed.');
                return redirect()->route('admin.login')->with('status', 'Error decodificando la respuesta del servidor.');
            }

            if ($jsonData['error'] != 0) {
                Log::warning('Admin Callback: External error returned: ' . ($jsonData['mensaje'] ?? 'Unknown'));
                return redirect()->route('admin.login')->with('status', 'Error en autenticación externa: ' . ($jsonData['mensaje'] ?? 'Desconocido'));
            }

            $empleado = $jsonData['empleado'];
            $correo = $empleado['correo'];
            $clave = $empleado['clave'];

            if (empty($correo)) {
                Log::warning('Admin Callback: Empty email in response.');
                return redirect()->route('admin.login')->with('status', 'No se recibió el correo del usuario.');
            }

            // Verificación secundaria con el servicio institucional
            $authorizeUrl = config('tenan.authorize_url');
            $accessToken = config('tenan.admin_token');
            
            Log::info('Admin Callback: Authorizing for email: ' . $correo);

            // Se deshabilita la verificación SSL para el entorno de desarrollo
            $response = Http::withoutVerifying()->post($authorizeUrl, [
                'access_token' => $accessToken,
                'clave' => $clave
            ]);

            if (!$response->successful()) {
                Log::error('Admin Callback: Authorization request failed with status: ' . $response->status());
                return redirect()->route('admin.login')->with('status', 'Error al verificar la sesión con el servicio institucional.');
            }

            $datos = $response->json();
            if (($datos['verificado'] ?? 0) != 1 || strcmp($correo, $datos['correo']) !== 0) {
                Log::warning('Admin Callback: Verification failed for email: ' . $correo);
                return redirect()->route('admin.login')->with('status', 'Verificación de identidad fallida.');
            }

            // Buscar o crear el usuario administrador
            $user = User::where('email', $correo)->first();

            if (!$user) {
                Log::info('Admin Callback: Creating new admin user: ' . $correo);
                $user = User::create([
                    'name' => $empleado['nombre'] ?? 'Admin Externo',
                    'email' => $correo,
                    'role' => 'admin',
                    'sector' => 'Administrativo',
                    'password' => Hash::make(Str::random(24))
                ]);
            } else {
                if ($user->role !== 'admin') {
                    Log::info('Admin Callback: Updating user role to admin: ' . $correo);
                    $user->update(['role' => 'admin']);
                }
            }

            // Iniciar sesión
            Auth::login($user, true);
            
            Log::info('Admin Callback: User logged in successfully: ' . $correo);

            return redirect()->route('admin.dashboard');

        } catch (\Exception $e) {
            Log::error('Error in Admin External Callback: ' . $e->getMessage());
            return redirect()->route('admin.login')->with('status', 'Error procesando la respuesta: ' . $e->getMessage());
        }
    }

    /**
     * Muestra el dashboard administrativo con estadísticas.
     */
    public function dashboard(Request $request)
    {
        // Si viene con datos del callback externo (Office 365)
        if ($request->has('data')) {
            return $this->handleExternalCallback($request);
        }

        // Verificamos si el usuario ya está autenticado antes de pedir login
        if (!Auth::check()) {
            return redirect()->route('admin.login')->with('status', 'Debe iniciar sesión para acceder al panel.');
        }

        if (!Auth::user()->isAdmin()) {
            Auth::logout();
            return redirect()->route('admin.login')->with('status', 'No cuenta con permisos de administrador.');
        }

        // Conteos básicos
        $totalAportaciones = Aportacion::count();
        $nuevaCount = Aportacion::where('tipo_solicitud', 'nueva')->count();
        $modificacionCount = Aportacion::where('tipo_solicitud', 'modificacion')->count();
        $derogacionCount = Aportacion::where('tipo_solicitud', 'derogacion')->count();
        $totalUsers = User::where('role', 'user')->count();
        
        // Estadísticas por sector
        $bySector = [
            'Alumnado' => Aportacion::where('sector', 'Alumnado')->count(),
            'Profesorado' => Aportacion::where('sector', 'Profesorado')->count(),
            'Administrativo' => Aportacion::where('sector', 'Administrativo')->count(),
        ];

        // Estadísticas por eje temático
        $byEje = [];
        $ejeCountsRaw = Aportacion::raw(function($collection) {
            return $collection->aggregate([
                ['$match' => ['eje_tematico' => ['$ne' => null, '$ne' => '']]],
                ['$group' => [
                    '_id' => [
                        'eje' => '$eje_tematico',
                        'sector' => '$sector'
                    ],
                    'count' => ['$sum' => 1]
                ]],
                ['$sort' => ['count' => -1]]
            ]);
        });

        foreach ($ejeCountsRaw as $doc) {
            $eje = $doc->_id['eje'];
            $sector = $doc->_id['sector'] ?? 'No especificado';
            $count = $doc['count'];

            if (!isset($byEje[$eje])) {
                $byEje[$eje] = [
                    'total' => 0,
                    'top_sector' => $sector,
                    'top_count' => 0,
                    'breakdown' => []
                ];
            }
            $byEje[$eje]['total'] += $count;
            $byEje[$eje]['breakdown'][$sector] = $count;
            if ($count > $byEje[$eje]['top_count']) {
                $byEje[$eje]['top_sector'] = $sector;
                $byEje[$eje]['top_count'] = $count;
            }
        }

        // Estadísticas por artículo (Top 10)
        $byArticuloRaw = Aportacion::raw(function($collection) {
            return $collection->aggregate([
                ['$match' => ['articulo' => ['$ne' => null, '$ne' => '']]],
                ['$group' => [
                    '_id' => '$articulo',
                    'total' => ['$sum' => 1],
                    'nuevas' => ['$sum' => ['$cond' => [['$eq' => ['$tipo_solicitud', 'nueva']], 1, 0]]],
                    'modificaciones' => ['$sum' => ['$cond' => [['$eq' => ['$tipo_solicitud', 'modificacion']], 1, 0]]],
                    'derogaciones' => ['$sum' => ['$cond' => [['$eq' => ['$tipo_solicitud', 'derogacion']], 1, 0]]]
                ]],
                ['$sort' => ['total' => -1]],
                ['$limit' => 10]
            ]);
        });

        $artDescriptions = [
            '1' => 'Naturaleza jurídica de la Universidad',
            '2' => 'Objeto de la Universidad',
            '3' => 'Autonomía universitaria',
            '4' => 'Principios y valores',
            '5' => 'Gobierno universitario',
            '6' => 'Legislación universitaria',
            '7' => 'Fines y objetivos',
            '8' => 'Patrimonio universitario',
        ];

        $byArticulo = [];
        foreach ($byArticuloRaw as $doc) {
            $id = (string)$doc->_id;
            $byArticulo[$id] = [
                'label' => "Art. $id",
                'desc' => $artDescriptions[$id] ?? 'Descripción del artículo en revisión...',
                'nuevas' => $doc->nuevas,
                'modificaciones' => $doc->modificaciones,
                'derogaciones' => $doc->derogaciones,
                'total' => $doc->total
            ];
        }

        // Estadísticas por semana
        $byWeekRaw = Aportacion::raw(function($collection) {
            return $collection->aggregate([
                ['$group' => [
                    '_id' => ['$dateToString' => ['format' => '%Y-%U', 'date' => '$created_at']],
                    'count' => ['$sum' => 1]
                ]],
                ['$sort' => ['_id' => -1]],
                ['$limit' => 8]
            ]);
        });

        $byWeek = [];
        $tempWeeks = [];
        foreach ($byWeekRaw as $doc) {
            $tempWeeks[] = $doc->count;
        }
        $tempWeeks = array_reverse($tempWeeks);
        while(count($tempWeeks) < 8) array_unshift($tempWeeks, 0);
        foreach($tempWeeks as $i => $c) $byWeek["Sem ".($i+1)] = $c;

        $stats = [
            'total' => $totalAportaciones,
            'nueva' => $nuevaCount,
            'modificacion' => $modificacionCount,
            'derogacion' => $derogacionCount,
            'articulos' => $modificacionCount,
            'tematicas' => $derogacionCount,
            'users' => $totalUsers,
            'by_sector' => $bySector,
            'by_eje' => $byEje,
            'by_articulo' => $byArticulo,
            'by_week' => $byWeek
        ];

        $all_aportaciones = Aportacion::orderBy('created_at', 'desc')->simplePaginate(25, ['*'], 'ap_page');
        $all_users = User::where('role', 'user')->orderBy('created_at', 'desc')->simplePaginate(25, ['*'], 'us_page');

        return view('admin.dashboard', compact('stats', 'all_aportaciones', 'all_users'));
    }

    /**
     * Exporta las aportaciones a un archivo CSV.
     */
    public function export(Request $request)
    {
        $filters = $request->only(['genero', 'sector', 'tipo_solicitud', 'eje_tematico']);
        $query = Aportacion::query();

        if (!empty($filters['genero'])) $query->where('genero', $filters['genero']);
        if (!empty($filters['sector'])) $query->where('sector', $filters['sector']);
        if (!empty($filters['tipo_solicitud'])) $query->where('tipo_solicitud', $filters['tipo_solicitud']);
        if (!empty($filters['eje_tematico'])) $query->where('eje_tematico', $filters['eje_tematico']);

        $filename = 'reporte_aportaciones_' . date('Y-m-d_H-i') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        return new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($handle, ['ID', 'Nombre', 'Email', 'Sector', 'Género', 'Tipo Solicitud', 'Artículo', 'Eje Temático', 'Propuesta', 'Fecha']);

            foreach ($query->orderBy('created_at', 'desc')->cursor() as $ap) {
                fputcsv($handle, [
                    (string)$ap->_id,
                    $ap->user_name,
                    $ap->user_email,
                    $ap->sector,
                    $ap->genero ?? 'No especificado',
                    ucfirst($ap->tipo_solicitud),
                    $ap->articulo ?? 'N/A',
                    $ap->eje_tematico ?? 'N/A',
                    $ap->propuesta,
                    $ap->created_at ? $ap->created_at->format('d/m/Y H:i:s') : 'N/A'
                ]);
            }
            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Cierra la sesión del administrador.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => route('bienvenida')
            ]);
        }

        return redirect()->route('bienvenida');
    }
}
