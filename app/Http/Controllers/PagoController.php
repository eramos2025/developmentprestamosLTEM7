<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\PagoArchivo;
use Illuminate\Support\Facades\Storage;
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

            // ⭐ FILTRO PERMANENTE: Solo mostrar pagos de préstamos que pueden recibir pagos
            $query->whereHas('prestamo', function($q) {
                $q->whereIn('estado', ['aprobado', 'activo', 'moroso']);
            });
            Log::info('✓ Filtro aplicado: Solo préstamos en estado aprobado/activo/moroso');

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
            // ⭐ Solo cargar préstamos que pueden recibir pagos para el filtro
            $prestamos = Prestamo::with('cliente')
                ->whereIn('estado', ['aprobado', 'activo', 'moroso'])
                ->orderBy('id', 'desc')
                ->get();

            // Estadísticas para las tarjetas (solo de préstamos aprobados/activos)
            $estadisticas = [
                'pendientes' => Pago::whereHas('prestamo', function($q) {
                                    $q->whereIn('estado', ['aprobado', 'activo', 'moroso']);
                                })
                                ->where('estado', 'pendiente')
                                ->count(),
                'pagados' => Pago::whereHas('prestamo', function($q) {
                                $q->whereIn('estado', ['aprobado', 'activo', 'moroso']);
                            })
                            ->where('estado', 'pagado')
                            ->count(),
                'vencidos' => Pago::whereHas('prestamo', function($q) {
                                $q->whereIn('estado', ['aprobado', 'activo', 'moroso']);
                            })
                            ->where('estado', 'pendiente')
                            ->where('fecha_programada', '<', now()->toDateString())
                            ->count(),
                'total_cobrado' => Pago::whereHas('prestamo', function($q) {
                                    $q->whereIn('estado', ['aprobado', 'activo', 'moroso']);
                                })
                                ->where('estado', 'pagado')
                                ->sum('monto_pagado'),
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
     * Registrar pago de una cuota
     */
    public function store(Request $request, $prestamoId, $pagoId)
    {
        Log::info('=== INICIO REGISTRO DE PAGO ===', [
            'prestamo_id' => $prestamoId,
            'pago_id' => $pagoId,
            'datos' => $request->all(),
            'tiene_archivos' => $request->hasFile('archivos'),
        ]);

        // ⭐⭐⭐ VALIDACIÓN (incluye validación de archivos) ⭐⭐⭐
        $validator = Validator::make($request->all(), [
            'tipo_pago' => 'required|in:completo,parcial',
            'monto_pagado' => 'required|numeric|min:0',
            'metodo_pago' => 'required|string|max:50',
            'fecha_pagada' => 'required|date',
            'nro_comprobante' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string|max:500',
            // ⭐ VALIDACIÓN DE ARCHIVOS (AGREGADO)
            'archivos' => 'nullable|array|max:10',
            'archivos.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ], [
            'tipo_pago.required' => 'El tipo de pago es obligatorio',
            'monto_pagado.required' => 'El monto pagado es obligatorio',
            'metodo_pago.required' => 'El método de pago es obligatorio',
            'fecha_pagada.required' => 'La fecha de pago es obligatoria',
            // ⭐ MENSAJES DE VALIDACIÓN DE ARCHIVOS (AGREGADO)
            'archivos.max' => 'Puedes subir máximo 10 archivos.',
            'archivos.*.file' => 'Debes subir archivos válidos.',
            'archivos.*.mimes' => 'Solo se permiten archivos JPG, PNG, PDF, Word y Excel.',
            'archivos.*.max' => 'Cada archivo no puede superar los 5MB.',
        ]);

        if ($validator->fails()) {
            Log::warning('Validación falló:', $validator->errors()->toArray());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Log::info('✓ Validación exitosa');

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

            Log::info('✓ Pago registrado exitosamente', [
                'pago_id' => $pago->id,
                'monto_pagado' => $pago->monto_pagado,
                'estado' => $pago->estado,
            ]);

            // ⭐⭐⭐ PROCESAR ARCHIVOS MÚLTIPLES (NUEVO BLOQUE) ⭐⭐⭐
            $archivosGuardados = 0;
            
            if ($request->hasFile('archivos')) {
                Log::info('Procesando archivos adjuntos...', [
                    'cantidad' => count($request->file('archivos')),
                ]);
                
                // Crear carpeta específica para este pago
                $carpetaDestino = 'pagos/' . $pago->id;
                
                foreach ($request->file('archivos') as $index => $file) {
                    if ($file->isValid()) {
                        try {
                            // Generar nombre único
                            $nombreOriginal = $file->getClientOriginalName();
                            $extension = $file->getClientOriginalExtension();
                            $nombreArchivo = time() . '_' . uniqid() . '_' . $nombreOriginal;
                            
                            // Guardar archivo en storage/app/public/pagos/{id}/
                            $path = $file->storeAs($carpetaDestino, $nombreArchivo, 'public');
                            
                            // Determinar tipo de archivo
                            $tipo = $this->determinarTipoArchivo($extension);
                            
                            // Guardar registro en base de datos
                            PagoArchivo::create([
                                'pago_id' => $pago->id,
                                'nombre' => $nombreOriginal,
                                'alias' => $nombreArchivo,
                                'ruta' => $path,
                                'tipo' => $tipo,
                                'tamanio' => $file->getSize(),
                            ]);
                            
                            $archivosGuardados++;
                            
                            Log::info("✓ Archivo #{$index} guardado", [
                                'pago_id' => $pago->id,
                                'archivo' => $nombreOriginal,
                                'ruta' => $path,
                                'tipo' => $tipo,
                                'tamanio' => $file->getSize(),
                            ]);
                            
                        } catch (\Exception $e) {
                            Log::error("Error al guardar archivo #{$index}:", [
                                'archivo' => $nombreOriginal ?? 'desconocido',
                                'error' => $e->getMessage(),
                            ]);
                            // No lanzar excepción, continuar con los demás archivos
                        }
                    }
                }
                
                Log::info("✓ Total archivos guardados: {$archivosGuardados}");
            }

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
            Log::info('✓ Transacción confirmada (COMMIT)');
            Log::info('=== FIN REGISTRO EXITOSO DE PAGO (ID: ' . $pago->id . ') ===');

            // ⭐ Mensaje de éxito actualizado (incluye cantidad de archivos)
            $mensaje = 'Pago registrado exitosamente';
            if ($archivosGuardados > 0) {
                $mensaje .= ". Se guardaron {$archivosGuardados} archivo(s).";
            }

            return redirect()
                ->route('admin.pagos.show', $pago->id)
                ->with('success', $mensaje);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('=== ERROR AL REGISTRAR PAGO ===');
            Log::error('Mensaje: ' . $e->getMessage());
            Log::error('Archivo: ' . $e->getFile());
            Log::error('Línea: ' . $e->getLine());
            Log::error('Request data:', $request->all());
            Log::error('=== FIN ERROR ===');
            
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
                'usuarioModifico',
                'archivos'  // ⭐ AGREGADO
            ])->findOrFail($id);

            Log::info('✓ Pago encontrado:', [
                'pago_id' => $pago->id,
                'codigo' => $pago->codigo,
                'estado' => $pago->estado,
                'archivos_count' => $pago->archivos->count(),  // ⭐ LOG adicional
            ]);

            return view('admin.pagos.show', compact('pago'));

        } catch (\Exception $e) {    // ✅ UN SOLO catch
            Log::error('Error al mostrar pago:', [
                'error' => $e->getMessage(),
                'pago_id' => $id,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
    
            return redirect()
                ->route('admin.pagos.index')
                ->with('error', 'Error al cargar el pago: ' . $e->getMessage());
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


// ⭐⭐⭐ PASO 3: AGREGAR ESTOS 3 MÉTODOS NUEVOS ⭐⭐⭐
// Agregarlos AL FINAL de la clase PagoController, ANTES del último }

    /**
     * ⭐ NUEVO: Subir archivos a un pago
     */
    public function subirArchivos(Request $request, $pagoId)
    {
        Log::info('=== SUBIENDO ARCHIVOS A PAGO ===', [
            'pago_id' => $pagoId,
            'archivos_count' => $request->hasFile('archivos') ? count($request->file('archivos')) : 0,
        ]);

        // Validación
        $request->validate([
            'archivos' => 'required|array|max:10',
            'archivos.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
        ], [
            'archivos.required' => 'Debe seleccionar al menos un archivo',
            'archivos.max' => 'Puedes subir máximo 10 archivos',
            'archivos.*.file' => 'Debes subir archivos válidos',
            'archivos.*.mimes' => 'Solo se permiten archivos JPG, PNG, PDF, Word y Excel',
            'archivos.*.max' => 'Cada archivo no puede superar los 5MB',
        ]);

        DB::beginTransaction();
        try {
            // Buscar pago
            $pago = Pago::findOrFail($pagoId);
            Log::info('✓ Pago encontrado:', [
                'pago_id' => $pago->id,
                'codigo' => $pago->codigo,
            ]);
            
            $archivosGuardados = 0;
            
            if ($request->hasFile('archivos')) {
                // Crear carpeta específica para este pago
                $carpetaDestino = 'pagos/' . $pago->id;
                Log::info('Carpeta destino: ' . $carpetaDestino);
                
                foreach ($request->file('archivos') as $index => $file) {
                    if ($file->isValid()) {
                        try {
                            // Generar nombre único
                            $nombreOriginal = $file->getClientOriginalName();
                            $extension = $file->getClientOriginalExtension();
                            $nombreArchivo = time() . '_' . uniqid() . '_' . $nombreOriginal;
                            
                            // Guardar archivo en storage/app/public/pagos/{id}/
                            $path = $file->storeAs($carpetaDestino, $nombreArchivo, 'public');
                            
                            // Determinar tipo de archivo
                            $tipo = $this->determinarTipoArchivo($extension);
                            
                            // Guardar registro en base de datos
                            PagoArchivo::create([
                                'pago_id' => $pago->id,
                                'nombre' => $nombreOriginal,
                                'alias' => $nombreArchivo,
                                'ruta' => $path,
                                'tipo' => $tipo,
                                'tamanio' => $file->getSize(),
                            ]);
                            
                            $archivosGuardados++;
                            
                            Log::info("✓ Archivo #{$index} guardado", [
                                'pago_id' => $pago->id,
                                'archivo' => $nombreOriginal,
                                'ruta' => $path,
                                'tipo' => $tipo,
                                'tamanio' => $file->getSize(),
                            ]);
                            
                        } catch (\Exception $e) {
                            Log::error("Error al guardar archivo #{$index}:", [
                                'archivo' => $nombreOriginal ?? 'desconocido',
                                'error' => $e->getMessage(),
                            ]);
                            // No lanzar excepción, continuar con los demás
                        }
                    }
                }
                
                Log::info("✓ Total archivos guardados: {$archivosGuardados}");
            }

            DB::commit();
            Log::info('✓ Transacción confirmada (COMMIT)');
            Log::info('=== FIN SUBIDA DE ARCHIVOS ===');

            return redirect()
                ->route('admin.pagos.show', $pago->id)
                ->with('success', "Se guardaron {$archivosGuardados} archivo(s) exitosamente");

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Pago no encontrado: ' . $pagoId);
            
            return redirect()
                ->route('admin.pagos.index')
                ->with('error', 'Pago no encontrado.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('=== ERROR AL SUBIR ARCHIVOS ===');
            Log::error('Mensaje: ' . $e->getMessage());
            Log::error('Archivo: ' . $e->getFile());
            Log::error('Línea: ' . $e->getLine());
            
            return redirect()->back()
                ->with('error', 'Error al subir archivos: ' . $e->getMessage());
        }
    }

    /**
     * ⭐ NUEVO: Eliminar archivo de un pago
     */
    public function eliminarArchivo($pagoId, $archivoId)
    {
        Log::info('=== ELIMINANDO ARCHIVO DE PAGO ===', [
            'pago_id' => $pagoId,
            'archivo_id' => $archivoId,
        ]);

        DB::beginTransaction();
        try {
            // Buscar pago
            $pago = Pago::findOrFail($pagoId);
            Log::info('✓ Pago encontrado:', [
                'pago_id' => $pago->id,
                'codigo' => $pago->codigo,
            ]);
            
            // Buscar archivo que pertenezca a este pago
            $archivo = PagoArchivo::where('pago_id', $pago->id)
                ->where('id', $archivoId)
                ->firstOrFail();
            
            Log::info('✓ Archivo encontrado:', [
                'archivo_id' => $archivo->id,
                'nombre' => $archivo->nombre,
                'ruta' => $archivo->ruta,
            ]);
            
            // Eliminar archivo físico del storage
            if (Storage::disk('public')->exists($archivo->ruta)) {
                Storage::disk('public')->delete($archivo->ruta);
                Log::info('✓ Archivo físico eliminado: ' . $archivo->ruta);
            } else {
                Log::warning('⚠️ Archivo físico no existe: ' . $archivo->ruta);
            }
            
            // Eliminar registro de la base de datos
            $nombreArchivo = $archivo->nombre;
            $archivo->delete();
            Log::info('✓ Registro de archivo eliminado de BD');

            DB::commit();
            Log::info('✓ Transacción confirmada (COMMIT)');
            Log::info('=== FIN ELIMINACIÓN DE ARCHIVO ===');

            return redirect()
                ->route('admin.pagos.show', $pago->id)
                ->with('success', 'Archivo "' . $nombreArchivo . '" eliminado exitosamente');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            Log::error('Pago o archivo no encontrado:', [
                'pago_id' => $pagoId,
                'archivo_id' => $archivoId,
            ]);
            
            return redirect()
                ->route('admin.pagos.index')
                ->with('error', 'Pago o archivo no encontrado.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('=== ERROR AL ELIMINAR ARCHIVO ===');
            Log::error('Mensaje: ' . $e->getMessage());
            Log::error('Archivo: ' . $e->getFile());
            Log::error('Línea: ' . $e->getLine());
            
            return redirect()->back()
                ->with('error', 'Error al eliminar archivo: ' . $e->getMessage());
        }
    }

    /**
     * ⭐ MÉTODO AUXILIAR NUEVO
     * Determinar tipo de archivo según extensión
     */
    private function determinarTipoArchivo($extension)
    {
        $tiposArchivo = [
            'pdf' => 'pdf',
            'doc' => 'word',
            'docx' => 'word',
            'xls' => 'excel',
            'xlsx' => 'excel',
            'jpg' => 'imagen',
            'jpeg' => 'imagen',
            'png' => 'imagen',
        ];

        return $tiposArchivo[strtolower($extension)] ?? 'otro';
    }


}
