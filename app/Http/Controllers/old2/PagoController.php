<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class PagoController extends Controller
{
    /**
     * Listar todos los pagos con filtros AJAX
     */
    public function index(Request $request)
    {
        try {
            Log::info('=== LISTANDO PAGOS ===', [
                'filtros' => $request->all(),
                'es_ajax' => $request->ajax(),
            ]);

            $query = Pago::with(['prestamo.cliente', 'prestamo.inversionista', 'usuarioModifico']);

            // Filtro por préstamo
            if ($request->filled('prestamo_id')) {
                $query->where('prestamo_id', $request->prestamo_id);
                Log::info('Filtro prestamo_id: ' . $request->prestamo_id);
            }

            // Filtro por estado
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
                Log::info('Filtro estado: ' . $request->estado);
            }

            // Filtro por cliente (búsqueda por nombre)
            if ($request->filled('cliente')) {
                $query->whereHas('prestamo.cliente', function($q) use ($request) {
                    $q->where('nombre', 'LIKE', '%' . $request->cliente . '%')
                      ->orWhere('apellido', 'LIKE', '%' . $request->cliente . '%')
                      ->orWhere('nro_documento', 'LIKE', '%' . $request->cliente . '%');
                });
                Log::info('Filtro cliente: ' . $request->cliente);
            }

            // Filtro por fecha desde
            if ($request->filled('fecha_desde')) {
                $query->whereDate('fecha_programada', '>=', $request->fecha_desde);
                Log::info('Filtro fecha_desde: ' . $request->fecha_desde);
            }

            // Filtro por fecha hasta
            if ($request->filled('fecha_hasta')) {
                $query->whereDate('fecha_programada', '<=', $request->fecha_hasta);
                Log::info('Filtro fecha_hasta: ' . $request->fecha_hasta);
            }

            // Filtro por estado de vencimiento
            if ($request->filled('vencidos') && $request->vencidos === 'true') {
                $query->where('estado', 'pendiente')
                      ->where('fecha_programada', '<', now()->toDateString());
                Log::info('Filtro vencidos: true');
            }

            // Ordenar
            $sortBy = $request->get('sort_by', 'fecha_programada');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Paginar
            $perPage = $request->get('per_page', 20);
            $pagos = $query->paginate($perPage)->appends($request->query());

            Log::info('✓ Pagos obtenidos: ' . $pagos->total());

            // Si es una petición AJAX, devolver JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'data' => $pagos->items(),
                    'pagination' => [
                        'current_page' => $pagos->currentPage(),
                        'last_page' => $pagos->lastPage(),
                        'per_page' => $pagos->perPage(),
                        'total' => $pagos->total(),
                        'from' => $pagos->firstItem(),
                        'to' => $pagos->lastItem(),
                    ],
                    'links' => [
                        'first' => $pagos->url(1),
                        'last' => $pagos->url($pagos->lastPage()),
                        'prev' => $pagos->previousPageUrl(),
                        'next' => $pagos->nextPageUrl(),
                    ],
                ]);
            }

            // Vista normal
            $prestamos = Prestamo::with('cliente')->orderBy('id', 'desc')->get();

            // Estadísticas para las tarjetas
            $estadisticas = [
                'pendientes' => Pago::where('estado', 'pendiente')->count(),
                'pagados' => Pago::where('estado', 'pagado')->count(),
                'vencidos' => Pago::where('estado', 'pendiente')
                                  ->where('fecha_programada', '<', now()->toDateString())
                                  ->count(),
                'total_cobrado' => Pago::where('estado', 'pagado')->sum('monto_pagado'),
            ];

            return view('admin.pagos.index', compact('pagos', 'prestamos', 'estadisticas'));

        } catch (\Exception $e) {
            Log::error('=== ERROR AL LISTAR PAGOS ===');
            Log::error('Error: ' . $e->getMessage());
            Log::error('Línea: ' . $e->getLine());
            Log::error('Archivo: ' . $e->getFile());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Error al cargar los pagos: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error al cargar los pagos: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar formulario para registrar pago
     */
    public function create($prestamoId, $pagoId)
    {
        try {
            Log::info('Cargando formulario de registro de pago', [
                'prestamo_id' => $prestamoId,
                'pago_id' => $pagoId,
            ]);

            $prestamo = Prestamo::with(['cliente', 'inversionista'])->findOrFail($prestamoId);

            // ⭐ VALIDACIÓN: Verificar que el préstamo pueda recibir pagos
            if (!$prestamo->puedeRecibirPagos()) {
                Log::warning('Intento de registrar pago en préstamo no aprobado/activo', [
                    'prestamo_id' => $prestamo->id,
                    'estado' => $prestamo->estado,
                    'usuario_id' => Auth::id(),
                ]);

                return redirect()
                    ->route('admin.prestamos.show', $prestamo->id)
                    ->with('error', $prestamo->mensaje_bloqueo);
            }

            $pago = Pago::where('prestamo_id', $prestamoId)
                       ->where('id', $pagoId)
                       ->firstOrFail();

            // Verificar que el pago no esté ya pagado
            if ($pago->estado === 'pagado') {
                Log::warning('Intento de registrar pago ya pagado', [
                    'pago_id' => $pago->id,
                ]);

                return redirect()
                    ->route('admin.prestamos.show', $prestamo->id)
                    ->with('error', 'Esta cuota ya ha sido pagada.');
            }

            // Calcular mora si está vencida
            $pago->calcularMora();

            return view('admin.pagos.create', compact('prestamo', 'pago'));

        } catch (\Exception $e) {
            Log::error('Error al cargar formulario de pago: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error al cargar el formulario de pago.');
        }
    }

    /**
     * Registrar un pago
     */
    public function store(Request $request, $prestamoId, $pagoId)
    {
        Log::info('=== INICIO REGISTRO DE PAGO ===', [
            'prestamo_id' => $prestamoId,
            'pago_id' => $pagoId,
            'datos' => $request->all(),
        ]);

        // Validación
        $validator = Validator::make($request->all(), [
            'tipo_pago' => 'required|in:completo,parcial',
            'monto_pagado' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string|max:50',
            'fecha_pagada' => 'required|date',
            'nro_comprobante' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            Log::warning('Validación falló:', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $prestamo = Prestamo::findOrFail($prestamoId);

            // ⭐ VALIDACIÓN: Verificar que el préstamo pueda recibir pagos
            if (!$prestamo->puedeRecibirPagos()) {
                DB::rollBack();
                Log::warning('Intento de registrar pago en préstamo no aprobado/activo', [
                    'prestamo_id' => $prestamo->id,
                    'estado' => $prestamo->estado,
                    'usuario_id' => Auth::id(),
                ]);

                return redirect()
                    ->route('admin.prestamos.show', $prestamo->id)
                    ->with('error', $prestamo->mensaje_bloqueo);
            }

            $pago = Pago::where('prestamo_id', $prestamoId)
                       ->where('id', $pagoId)
                       ->lockForUpdate()
                       ->firstOrFail();

            // Verificar que no esté pagado
            if ($pago->estado === 'pagado') {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'Esta cuota ya ha sido pagada.');
            }

            // Calcular mora actualizada
            $pago->calcularMora();
            $montoTotalAPagar = $pago->monto_total_a_pagar;
            $montoPagado = (float) $request->monto_pagado;

            // Validar monto según tipo de pago
            if ($request->tipo_pago === 'completo') {
                if ($montoPagado < $montoTotalAPagar) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Monto insuficiente. Se requiere S/ ' . number_format($montoTotalAPagar, 2));
                }

                $pago->registrarPagoCompleto(
                    $request->metodo_pago,
                    $request->nro_comprobante,
                    $request->observaciones
                );

            } else {
                if ($montoPagado > $montoTotalAPagar) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'El monto excede el total a pagar.');
                }

                $pago->registrarPagoParcial(
                    $montoPagado,
                    $request->metodo_pago,
                    $request->nro_comprobante,
                    $request->observaciones
                );
            }

            $pago->fecha_pagada = Carbon::parse($request->fecha_pagada);
            $pago->save();

            Log::info('✓ Pago registrado exitosamente');

            // Verificar si el préstamo está completado
            $pagosPendientes = Pago::where('prestamo_id', $prestamo->id)
                                   ->where('estado', '!=', 'pagado')
                                   ->count();

            if ($pagosPendientes === 0) {
                $prestamo->estado = 'completado';
                $prestamo->save();
                Log::info('✓ Préstamo marcado como completado');
            }

            DB::commit();
            Log::info('=== FIN REGISTRO EXITOSO DE PAGO ===');

            return redirect()
                ->route('admin.pagos.show', $pago->id)
                ->with('success', 'Pago registrado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al registrar pago: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al registrar el pago: ' . $e->getMessage());
        }
    }

    /**
     * Ver detalle de un pago
     */
    public function show($id)
    {
        try {
            Log::info('Mostrando detalle de pago ID: ' . $id);

            $pago = Pago::with([
                'prestamo.cliente',
                'prestamo.inversionista',
                'usuarioRegistro',
                'usuarioModifico'
            ])->findOrFail($id);

            return view('admin.pagos.show', compact('pago'));

        } catch (\Exception $e) {
            Log::error('Error al mostrar pago: ' . $e->getMessage());
            
            return redirect()
                ->route('admin.pagos.index')
                ->with('error', 'Pago no encontrado.');
        }
    }

    /**
     * Ver/Imprimir comprobante
     */
    public function comprobante($id)
    {
        try {
            $pago = Pago::with([
                'prestamo.cliente',
                'prestamo.inversionista',
                'usuarioModifico'
            ])->findOrFail($id);

            if ($pago->estado !== 'pagado') {
                return redirect()->back()
                    ->with('error', 'No se puede generar comprobante para un pago no realizado.');
            }

            return view('admin.pagos.comprobante', compact('pago'));

        } catch (\Exception $e) {
            Log::error('Error al generar comprobante: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error al generar el comprobante.');
        }
    }

    /**
     * Anular un pago
     */
    public function anular(Request $request, $id)
    {
        Log::info('=== INICIO ANULACIÓN DE PAGO ===', ['pago_id' => $id]);

        DB::beginTransaction();
        try {
            $pago = Pago::findOrFail($id);

            if ($pago->estado !== 'pagado') {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'Solo se pueden anular pagos realizados.');
            }

            $pago->anularPago($request->observacion);

            Log::info('✓ Pago anulado exitosamente');

            DB::commit();

            return redirect()
                ->route('admin.prestamos.show', $pago->prestamo_id)
                ->with('success', 'Pago anulado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al anular pago: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error al anular el pago.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pago $pago)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pago $pago)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pago $pago)
    {
        //
    }
}
