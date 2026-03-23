<?php

namespace App\Http\Controllers;

use App\Models\Aportacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;

class AportacionController extends Controller
{
    /**
     * Display the main application view.
     */
    public function index(Request $request, $section = 'nueva')
    {
        Log::info('AportacionController@index called. Auth check: ' . (auth()->check() ? 'Authenticated' : 'Guest'));
        // Si viene el parámetro 'data', es un callback del login LDAP/Azure
        if ($request->has('data')) {
            Log::info('Data parameter found in request, calling azureCallback');
            return app(AuthController::class)->azureCallback($request);
        }

        $routeName = request()->route()->getName();

        // If user is authenticated
        if (auth()->check()) {
            // If accessing guest routes or root, redirect to generic dashboard
            if ($routeName === 'home' || $routeName === 'bienvenida' || $routeName === 'login.view') {
                return redirect()->route('aportacion.view', ['section' => 'nueva']);
            }
            
            return view('aportacion.dashboard', [
                'activeSection' => $section
            ]);
        }

        // For guests
        if ($routeName === 'login.view') {
            return view('auth.login');
        }

        // Si no es el callback y no está autenticado, redirigir a login
        // excepto para las rutas de landing
        if ($routeName !== 'home' && $routeName !== 'bienvenida') {
            return redirect()->route('login.view');
        }

        // Default guest screen is landing (home or bienvenida)
        return view('auth.bienvenida');
    }

    /**
     * Store a newly created contribution.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'tipo_solicitud' => 'required|string|in:nueva,modificacion,derogacion',
                'propuesta' => 'required|string|min:10|max:5000',
                'articulo' => 'nullable|required_if:tipo_solicitud,modificacion,derogacion|string',
                'eje_tematico' => 'nullable|string|required_without:articulo',
            ];

            $messages = [
                'tipo_solicitud.required' => 'El tipo de solicitud es obligatorio.',
                'tipo_solicitud.in' => 'El tipo de solicitud seleccionado no es válido.',
                'propuesta.required' => 'La propuesta o motivos es obligatoria.',
                'propuesta.min' => 'La propuesta debe tener al menos 10 caracteres.',
                'propuesta.max' => 'La propuesta no puede exceder los 5000 caracteres.',
                'articulo.required_if' => 'Debe seleccionar un artículo para esta solicitud.',
                'eje_tematico.required_without' => 'Debe seleccionar un eje temático o un artículo.',
            ];

            $validated = $request->validate($rules, $messages);

            $user = auth()->user();

            $aportacion = new Aportacion();
            $aportacion->user_id = $user->id;
            $aportacion->user_name = $user->name;
            $aportacion->user_email = $user->email;
            $aportacion->sector = $user->sector;
            $aportacion->genero = $user->genero ?? 'No especificado';
            $aportacion->tipo_solicitud = $validated['tipo_solicitud'];
            $aportacion->articulo = $validated['articulo'] ?? null;
            $aportacion->eje_tematico = $validated['eje_tematico'] ?? null;
            $aportacion->propuesta = $validated['propuesta'];
            
            $aportacion->save();

            return response()->json([
                'success' => true,
                'message' => 'Aportación guardada correctamente',
                'data' => $aportacion
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error saving aportacion: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor al guardar'
            ], 500);
        }
    }

    /**
     * Update an existing contribution.
     */
    public function update(Request $request, $id)
    {
        try {
            $aportacion = Aportacion::where('_id', $id)->where('user_id', auth()->id())->firstOrFail();

            $rules = [
                'propuesta' => 'required|string|min:10|max:5000',
            ];

            $messages = [
                'propuesta.required' => 'La propuesta es obligatoria.',
                'propuesta.min' => 'La propuesta debe tener al menos 10 caracteres.',
                'propuesta.max' => 'La propuesta no puede exceder los 5000 caracteres.',
            ];

            $validated = $request->validate($rules, $messages);

            $aportacion->propuesta = $validated['propuesta'];
            
            // También permitir actualizar tipo, articulo y eje si vienen en el request
            if ($request->has('tipo_solicitud')) $aportacion->tipo_solicitud = $request->tipo_solicitud;
            if ($request->has('articulo')) $aportacion->articulo = $request->articulo;
            if ($request->has('eje_tematico')) $aportacion->eje_tematico = $request->eje_tematico;

            $aportacion->save();

            return response()->json([
                'success' => true,
                'message' => 'Aportación actualizada correctamente',
                'data' => $aportacion
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating aportacion: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la aportación'
            ], 500);
        }
    }

    /**
     * Get contributions for the current user.
     */
    public function getUserAportaciones()
    {
        $aportaciones = Aportacion::where('user_id', auth()->id())->get();
        return response()->json($aportaciones);
    }
}
