<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AprobacionPrestamoController extends Controller
{
    /**
     * Mostrar lista de préstamos pendientes de aprobación
     */
    public function index(Request $request)
    {
        Log::info('=== ACCEDIENDO A LISTA DE APROBACIONES ===');
        
        $query = Prestamo::with([
            'cliente',
            'inversionista',
            'tipoPrestamo',
            'usuarioRegistro',
            'usuarioAsignado',
            'usuarioAprobador'
        ]);

        // Filtros
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        } else {
            // Por defecto mostrar pendientes y en revisión
            $query->whereIn('estado', ['pendiente', 'en_revision']);
        }

        if ($request->filled('prioridad')) {
            $query->where('prioridad', $request->prioridad);
        }

        if ($request->filled('usuario_asignado')) {
            $query->where('usuario_asignado_id', $request->usuario_asignado);
        }

        // Ordenar por prioridad y fecha
        $prestamos = $query->orderByRaw("
            FIELD(prioridad, 'urgente', 'alta', 'media', 'baja')
        ")->orderBy('created_at', 'desc')->paginate(15);

        //$usuarios = User::where('flag_activo', 1)->get();
        $usuarios = User::orderBy('name', 'asc')->get();

        return view('admin.aprobaciones.index', compact('prestamos', 'usuarios'));
    }

    /**
     * Mostrar detalle de préstamo para aprobación
     */
    public function show($id)
    {
        Log::info("=== VIENDO DETALLE PARA APROBACIÓN - Préstamo ID: {$id} ===");
        
        $prestamo = Prestamo::with([
            'cliente.archivos',
            'cliente.referencias',
            'inversionista.cuentas',
            'inversionista.archivos',
            'inversionista.colaterales',
            'tipoPrestamo',
            'usuarioRegistro',
            'usuarioAsignado',
            'usuarioAprobador'
        ])->findOrFail($id);

        //$usuarios = User::where('flag_activo', 1)->get();
        $usuarios = User::orderBy('name', 'asc')->get();

        return view('admin.aprobaciones.show', compact('prestamo', 'usuarios'));
    }

    /**
     * Asignar préstamo a un usuario
     */
    public function asignar(Request $request, $id)
    {
        Log::info("=== ASIGNANDO PRÉSTAMO ID: {$id} ===");
        
        $request->validate([
            'usuario_asignado_id' => 'required|exists:users,id',
            'prioridad' => 'nullable|in:baja,media,alta,urgente'
        ]);

        DB::beginTransaction();
        try {
            $prestamo = Prestamo::findOrFail($id);

            if (!$prestamo->puedeSerAsignado()) {
                return redirect()->back()
                    ->with('error', 'Este préstamo no puede ser asignado en su estado actual: ' . $prestamo->estado);
            }

            $prestamo->update([
                'usuario_asignado_id' => $request->usuario_asignado_id,
                'fecha_asignacion' => now(),
                'estado' => 'en_revision',
                'prioridad' => $request->prioridad ?? $prestamo->prioridad
            ]);

            Log::info("✓ Préstamo asignado exitosamente", [
                'prestamo_id' => $prestamo->id,
                'usuario_asignado_id' => $request->usuario_asignado_id,
                'prioridad' => $prestamo->prioridad
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', 'Préstamo asignado exitosamente a ' . $prestamo->usuarioAsignado->name);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al asignar préstamo: {$e->getMessage()}");
            
            return redirect()->back()
                ->with('error', 'Error al asignar préstamo: ' . $e->getMessage());
        }
    }

    /**
     * Aprobar préstamo
     */
    public function aprobar(Request $request, $id)
    {
        Log::info("=== APROBANDO PRÉSTAMO ID: {$id} ===");
        
        $request->validate([
            'observaciones_aprobacion' => 'nullable|string|max:1000'
        ]);

        DB::beginTransaction();
        try {
            $prestamo = Prestamo::findOrFail($id);

            if (!$prestamo->puedeSerAprobado()) {
                return redirect()->back()
                    ->with('error', 'Este préstamo no puede ser aprobado en su estado actual: ' . $prestamo->estado);
            }

            $prestamo->update([
                'estado' => 'aprobado',
                'usuario_aprobador_id' => Auth::id(),
                'fecha_aprobacion' => now(),
                'observaciones_aprobacion' => $request->observaciones_aprobacion,
                'motivo_rechazo' => null // Limpiar cualquier rechazo previo
            ]);

            Log::info("✓ Préstamo aprobado exitosamente", [
                'prestamo_id' => $prestamo->id,
                'usuario_aprobador_id' => Auth::id(),
                'observaciones' => $request->observaciones_aprobacion
            ]);

            DB::commit();

            return redirect()->route('admin.aprobaciones.index')
                ->with('success', 'Préstamo #' . $prestamo->id . ' aprobado exitosamente');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al aprobar préstamo: {$e->getMessage()}");
            
            return redirect()->back()
                ->with('error', 'Error al aprobar préstamo: ' . $e->getMessage());
        }
    }

    /**
     * Rechazar préstamo
     */
    public function rechazar(Request $request, $id)
    {
        Log::info("=== RECHAZANDO PRÉSTAMO ID: {$id} ===");
        
        $request->validate([
            'motivo_rechazo' => 'required|string|max:1000'
        ]);

        DB::beginTransaction();
        try {
            $prestamo = Prestamo::findOrFail($id);

            if (!$prestamo->puedeSerRechazado()) {
                return redirect()->back()
                    ->with('error', 'Este préstamo no puede ser rechazado en su estado actual: ' . $prestamo->estado);
            }

            $prestamo->update([
                'estado' => 'rechazado',
                'usuario_aprobador_id' => Auth::id(),
                'fecha_aprobacion' => now(),
                'motivo_rechazo' => $request->motivo_rechazo,
                'observaciones_aprobacion' => null // Limpiar observaciones de aprobación
            ]);

            Log::info("✓ Préstamo rechazado exitosamente", [
                'prestamo_id' => $prestamo->id,
                'usuario_aprobador_id' => Auth::id(),
                'motivo_rechazo' => $request->motivo_rechazo
            ]);

            DB::commit();

            return redirect()->route('admin.aprobaciones.index')
                ->with('success', 'Préstamo #' . $prestamo->id . ' rechazado');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error al rechazar préstamo: {$e->getMessage()}");
            
            return redirect()->back()
                ->with('error', 'Error al rechazar préstamo: ' . $e->getMessage());
        }
    }

    /**
     * Cambiar prioridad de préstamo
     */
    public function cambiarPrioridad(Request $request, $id)
    {
        $request->validate([
            'prioridad' => 'required|in:baja,media,alta,urgente'
        ]);

        try {
            $prestamo = Prestamo::findOrFail($id);
            $prestamo->update(['prioridad' => $request->prioridad]);

            Log::info("✓ Prioridad cambiada", [
                'prestamo_id' => $prestamo->id,
                'nueva_prioridad' => $request->prioridad
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prioridad actualizada correctamente'
            ]);

        } catch (\Exception $e) {
            Log::error("Error al cambiar prioridad: {$e->getMessage()}");
            
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar prioridad'
            ], 500);
        }
    }

    /**
     * Ver historial de aprobaciones
     */
    public function historial()
    {
        $prestamos = Prestamo::with([
            'cliente',
            'inversionista',
            'tipoPrestamo',
            'usuarioRegistro',
            'usuarioAsignado',
            'usuarioAprobador'
        ])
        ->whereIn('estado', ['aprobado', 'rechazado'])
        ->orderBy('fecha_aprobacion', 'desc')
        ->paginate(20);

        return view('admin.aprobaciones.historial', compact('prestamos'));
    }

    /**
     * Mis préstamos asignados
     */
    public function misAsignados()
    {
        $prestamos = Prestamo::with([
            'cliente',
            'inversionista',
            'tipoPrestamo',
            'usuarioRegistro'
        ])
        ->where('usuario_asignado_id', Auth::id())
        ->whereIn('estado', ['en_revision'])
        ->orderByRaw("FIELD(prioridad, 'urgente', 'alta', 'media', 'baja')")
        ->orderBy('fecha_asignacion', 'asc')
        ->paginate(15);

        return view('admin.aprobaciones.mis-asignados', compact('prestamos'));
    }
}
