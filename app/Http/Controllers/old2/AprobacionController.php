<?php

namespace App\Http\Controllers;

use App\Models\Aprobacion;
use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AprobacionController extends Controller
{
    /**
     * Lista de aprobaciones con filtros
     */
    public function index(Request $request)
    {
        try {
            $query = Aprobacion::with([
                'prestamo.cliente',
                'usuarioAsignado',
                'usuarioAprobador'
            ]);

            // Filtros
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->filled('tipo')) {
                $query->where('tipo', $request->tipo);
            }

            if ($request->filled('prioridad')) {
                $query->where('prioridad', $request->prioridad);
            }

            if ($request->filled('usuario_asignado_id')) {
                $query->where('usuario_asignado_id', $request->usuario_asignado_id);
            }

            // Ver solo mis asignaciones
            if ($request->filled('mis_asignaciones') && $request->mis_asignaciones === 'true') {
                $query->where('usuario_asignado_id', Auth::id());
            }

            // Ordenar
            $query->orderBy('prioridad', 'desc')
                  ->orderBy('created_at', 'desc');

            $aprobaciones = $query->paginate(20);

            // Estadísticas
            $estadisticas = [
                'pendientes' => Aprobacion::pendientes()->count(),
                'en_revision' => Aprobacion::enRevision()->count(),
                'aprobados' => Aprobacion::aprobados()->count(),
                'rechazados' => Aprobacion::rechazados()->count(),
                'mis_pendientes' => Aprobacion::asignadosA(Auth::id())
                                             ->where('estado', 'pendiente')
                                             ->count(),
            ];

            // ⭐ CORRECCIÓN: Sin filtrar por estado
            $usuarios = User::orderBy('name', 'asc')->get();
            
            return view('admin.aprobaciones.index', compact('aprobaciones', 'estadisticas', 'usuarios'));

        } catch (\Exception $e) {
            Log::error('Error al listar aprobaciones: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al cargar las aprobaciones: ' . $e->getMessage());
        }
    }

    /**
     * Crear nueva aprobación para un préstamo
     */
    public function create($prestamoId)
    {
        try {
            $prestamo = Prestamo::with('cliente')->findOrFail($prestamoId);
            
            // ⭐ CORRECCIÓN: Sin filtrar por estado
            $usuarios = User::orderBy('name', 'asc')->get();
            
            return view('admin.aprobaciones.create', compact('prestamo', 'usuarios'));

        } catch (\Exception $e) {
            Log::error('Error al crear aprobación: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Préstamo no encontrado');
        }
    }

    /**
     * Guardar nueva aprobación
     */
    public function store(Request $request, $prestamoId)
    {
        $validator = Validator::make($request->all(), [
            'tipo' => 'required|in:aprobacion_inicial,verificacion_documentos,analisis_credito,aprobacion_final,desembolso',
            'usuario_asignado_id' => 'required|exists:users,id',
            'prioridad' => 'required|in:baja,media,alta,urgente',
            'observaciones' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $prestamo = Prestamo::findOrFail($prestamoId);

            // Determinar el nivel de aprobación
            $ultimoNivel = Aprobacion::where('prestamo_id', $prestamoId)->max('nivel') ?? 0;

            $aprobacion = Aprobacion::create([
                'prestamo_id' => $prestamoId,
                'tipo' => $request->tipo,
                'nivel' => $ultimoNivel + 1,
                'usuario_asignado_id' => $request->usuario_asignado_id,
                'prioridad' => $request->prioridad,
                'observaciones' => $request->observaciones,
                'estado' => 'en_revision',
                'fecha_asignacion' => now(),
                'usuario_registro_id' => Auth::id(),
            ]);

            // Actualizar estado del préstamo
            $prestamo->estado = 'en_revision';
            $prestamo->save();

            DB::commit();
            Log::info('Aprobación creada exitosamente', ['id' => $aprobacion->id]);

            return redirect()
                ->route('admin.aprobaciones.show', $aprobacion->id)
                ->with('success', 'Solicitud de aprobación creada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar aprobación: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear la solicitud de aprobación');
        }
    }

    /**
     * Ver detalle de aprobación
     */
    public function show($id)
    {
        try {
            $aprobacion = Aprobacion::with([
                'prestamo.cliente',
                'prestamo.inversionista',
                'usuarioAsignado',
                'usuarioAprobador',
                'usuarioRegistro'
            ])->findOrFail($id);

            return view('admin.aprobaciones.show', compact('aprobacion'));

        } catch (\Exception $e) {
            Log::error('Error al mostrar aprobación: ' . $e->getMessage());
            return redirect()->route('admin.aprobaciones.index')
                ->with('error', 'Aprobación no encontrada');
        }
    }

    /**
     * Aprobar solicitud
     */
    public function aprobar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'comentarios' => 'nullable|string|max:1000',
            'condiciones' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $aprobacion = Aprobacion::findOrFail($id);

            // Verificar permisos
            if ($aprobacion->usuario_asignado_id !== Auth::id()) {
                return redirect()->back()
                    ->with('error', 'No tiene permisos para aprobar esta solicitud');
            }

            if ($aprobacion->estado !== 'pendiente' && $aprobacion->estado !== 'en_revision') {
                return redirect()->back()
                    ->with('error', 'Esta solicitud ya fue procesada');
            }

            $aprobacion->aprobar(
                $request->comentarios,
                $request->condiciones
            );

            DB::commit();
            Log::info('Aprobación procesada exitosamente', ['id' => $aprobacion->id]);

            return redirect()
                ->route('admin.aprobaciones.show', $aprobacion->id)
                ->with('success', 'Solicitud aprobada exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al aprobar: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error al procesar la aprobación');
        }
    }

    /**
     * Rechazar solicitud
     */
    public function rechazar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'motivo_rechazo' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $aprobacion = Aprobacion::findOrFail($id);

            // Verificar permisos
            if ($aprobacion->usuario_asignado_id !== Auth::id()) {
                return redirect()->back()
                    ->with('error', 'No tiene permisos para rechazar esta solicitud');
            }

            $aprobacion->rechazar($request->motivo_rechazo);

            DB::commit();
            Log::info('Aprobación rechazada', ['id' => $aprobacion->id]);

            return redirect()
                ->route('admin.aprobaciones.show', $aprobacion->id)
                ->with('success', 'Solicitud rechazada');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al rechazar: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error al procesar el rechazo');
        }
    }
}