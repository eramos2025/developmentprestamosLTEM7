<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Inversionista;
use App\Models\Prestamo;
use App\Models\TipoPrestamo;
use App\Models\Catalogo;
use App\Models\Pago;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $prestamos = Prestamo::all();
        
        return view("admin.prestamos.index", compact('prestamos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // Limpiar archivos temporales de intentos anteriores
        session()->forget('temp_files');

        // Cargar catalogos frecuencias
        $frecuencias = Catalogo::where('atributo', 'frecuencia')
            ->where('flag_activo', 1)
            ->get();

        // Cargar catalogos metodo_calculo
        $metodo_calculo = Catalogo::where('atributo', 'metodo_calculo')
            ->where('flag_activo', 1)
            ->get();

        // Cargar clientes
        $clientes = Cliente::all();

        // Cargar inversionistas
        $inversionistas = Inversionista::all();

        // Cargar tipos prestamo
        $tiposPrestamo = TipoPrestamo::all();

        // 
        //return view("admin.prestamos.create",compact('clientes','inversionistas'));
        return view("admin.prestamos.create",compact('clientes','inversionistas','tiposPrestamo','frecuencias','metodo_calculo'));

    }


    public function createCalculadora()
    {
        // Limpiar archivos temporales de intentos anteriores
        session()->forget('temp_files');

        // Cargar catalogos frecuencias
        $frecuencias = Catalogo::where('atributo', 'frecuencia')
            ->where('flag_activo', 1)
            ->get();

        // Cargar catalogos metodo_calculo
        $metodo_calculo = Catalogo::where('atributo', 'metodo_calculo')
            ->where('flag_activo', 1)
            ->get();

        // Cargar clientes
        $clientes = Cliente::all();

        // Cargar inversionistas
        $inversionistas = Inversionista::all();

        // Cargar tipos prestamo
        $tiposPrestamo = TipoPrestamo::all();

        // 
        //return view("admin.prestamos.create",compact('clientes','inversionistas'));
        return view("admin.prestamos.create_prestamo",compact('clientes','inversionistas','tiposPrestamo','frecuencias','metodo_calculo'));

    }


    public function obtenerClienete($id){

         // Cargar cliente con sus archivos relacionados
        $cliente = Cliente::with('archivos', 'referencias')->find($id);
        //
        if(!$cliente){
            return response()->json(['error'=>'Cliente no encontrado']);
        }

        return response()->json($cliente);

        //$cliente = Cliente::find($id);
        //return view('admin.clientes.edit', compact('cliente'));

    }

    public function obtenerInversionista($id){

         // Cargar inversionista con sus archivos relacionados
        $inversionista = Inversionista::with(['cuentas', 'archivos', 'colaterales'])->findOrFail($id);
        //
        if(!$inversionista){
            return response()->json(['error'=>'Inversionista no encontrado']);
        }

        return response()->json($inversionista);

        // Cargar inversionista con sus cuentas / archivos relacionados
        //$inversionista = Inversionista::with(['cuentas', 'archivos', 'colaterales'])->findOrFail($id);
        //return view('admin.inversionistas.edit', compact('inversionista'));


    }

    /**
     * Store a newly created resource in storage.
     */

    public function storeXXXXXXXX(Request $request)
    {

            // $datos = $request->all();
            // return response()->json($datos);

       
        try {
            Log::info('Datos recibidos:', $request->all());
            
            // Intenta solo crear el préstamo SIN pagos
            $prestamo = Prestamo::create([
                'cliente_id' => $request->cliente_id,
                'inversionista_id' => $request->inversionista_id,
                'tipo_prestamo_id' => $request->tipo_prestamo_id,
                'monto_prestamo' => $request->monto_prestamo,
                'tasa_anual' => 36.00,
                'tasa_mensual' => 3.00,
                'tasa_interes' => $request->tasa_interes,
                'frecuencia_pago' => $request->frecuencia_pago,
                'pagos_por_anio' => 12,
                'nro_total_cuotas' => $request->nro_total_cuotas,
                'fecha_desembolso' => $request->fecha_desembolso,
                'fecha_vencimiento' => now()->addYear(),
                'monto_prestamo_total' => $request->monto_prestamo * 1.2,
                'suma_cuotas' => $request->monto_prestamo * 1.2,
                'suma_interes' => $request->monto_prestamo * 0.2,
                'estado' => 'pendiente',
            ]);

            Log::info('Préstamo creado:', ['id' => $prestamo->id]);

            return redirect()
                ->route('admin.prestamos.index')
                ->with('success', 'Préstamo creado con ID: ' . $prestamo->id);

        } catch (\Exception $e) {
            Log::error('Error:', [
                'mensaje' => $e->getMessage(),
                'linea' => $e->getLine(),
            ]);
            
            return redirect()->back()
                ->with('error', 'ERROR: ' . $e->getMessage())
                ->withInput();
        }
        
    }


    public function store(Request $request)
    {

    // ⭐ LOG: Inicio del proceso
    Log::info('=== INICIO REGISTRO DE PRÉSTAMO ===');
    Log::info('Datos recibidos:', $request->all());

        // Validación
        $validator = Validator::make($request->all(), [
            'cliente_id' => 'required|exists:clientes,id',
            'inversionista_id' => 'required|exists:inversionistas,id',
            'tipo_prestamo_id' => 'required|exists:tipo_prestamos,id',
            'monto_prestamo' => 'required|numeric|min:1',
            'tasa_interes' => 'required|numeric|min:0',
            'frecuencia_pago' => 'required|string|in:diario,semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'nro_total_cuotas' => 'required|integer|min:1',
            'fecha_desembolso' => 'required|date',
        ], [
            'cliente_id.required' => 'Debe seleccionar un cliente',
            'inversionista_id.required' => 'Debe seleccionar un inversionista',
            'tipo_prestamo_id.required' => 'Debe seleccionar un tipo de préstamo',
            'monto_prestamo.required' => 'El monto del préstamo es obligatorio',
            'monto_prestamo.min' => 'El monto del préstamo debe ser mayor a 0',
            'tasa_interes.required' => 'La tasa de interés es obligatoria',
            'frecuencia_pago.required' => 'La frecuencia de pago es obligatoria',
            'nro_total_cuotas.required' => 'El número de cuotas es obligatorio',
            'fecha_desembolso.required' => 'La fecha de desembolso es obligatoria',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {

            // Obtener el tipo de préstamo para cálculos
            Log::info('Buscando tipo de préstamo ID: ' . $request->tipo_prestamo_id);

            // Obtener el tipo de préstamo para cálculos
            $tipoPrestamo = TipoPrestamo::findOrFail($request->tipo_prestamo_id);
            
            Log::info('✓ Tipo de préstamo encontrado:', [
                'id' => $tipoPrestamo->id,
                'nombre' => $tipoPrestamo->nombre ?? 'N/A',
                'metodo_calculo' => $tipoPrestamo->metodo_calculo,
                'tasa_anual' => $tipoPrestamo->tasa_anual,
                'tasa_mensual' => $tipoPrestamo->tasa_mensual,
            ]);

            // Datos del préstamo
            $montoPrestamo = (float) $request->monto_prestamo;
            $nroCuotas = (int) $request->nro_total_cuotas;
            $frecuenciaPago = $request->frecuencia_pago;
            $tasaInteres = (float) $request->tasa_interes;
            $fechaDesembolso = Carbon::parse($request->fecha_desembolso);
            $metodoCalculo = $tipoPrestamo->metodo_calculo;

            Log::info('Datos del préstamo preparados:', [
                'monto_prestamo' => $montoPrestamo,
                'nro_cuotas' => $nroCuotas,
                'frecuencia_pago' => $frecuenciaPago,
                'tasa_interes' => $tasaInteres,
                'fecha_desembolso' => $fechaDesembolso->format('Y-m-d'),
                'metodo_calculo' => $metodoCalculo,
                'tipos_datos' => [
                    'monto' => gettype($montoPrestamo),
                    'cuotas' => gettype($nroCuotas),
                    'tasa' => gettype($tasaInteres),
                ]
            ]);

            // Calcular totales
            $totalInteres = $tipoPrestamo->calcularTotalInteres($montoPrestamo, $nroCuotas, $metodoCalculo, $frecuenciaPago, $tasaInteres);
            $montoTotal = $tipoPrestamo->calcularMontoTotal($montoPrestamo, $nroCuotas, $metodoCalculo, $frecuenciaPago, $tasaInteres);
            $cuotaFija = $tipoPrestamo->calcularCuotaFija($montoPrestamo, $nroCuotas, $metodoCalculo, $frecuenciaPago, $tasaInteres);

            // Calcular fecha de vencimiento (última cuota)
            $fechaVencimiento = $this->calcularFechaVencimiento($fechaDesembolso, $nroCuotas, $frecuenciaPago);

            // Calcular pagos por año según frecuencia
            $pagosPorAnio = $this->calcularPagosPorAnio($frecuenciaPago);

            // Crear el préstamo
            Log::info('Creando registro de préstamo en BD...');

            // Crear el préstamo
            $prestamo = Prestamo::create([
                'cliente_id' => $request->cliente_id,
                'inversionista_id' => $request->inversionista_id,
                'tipo_prestamo_id' => $request->tipo_prestamo_id,
                'monto_prestamo' => $montoPrestamo,
                'tasa_anual' => $tipoPrestamo->tasa_anual,
                'tasa_mensual' => $tipoPrestamo->tasa_mensual,
                'tasa_interes' => $tasaInteres,
                'frecuencia_pago' => $frecuenciaPago,
                'pagos_por_anio' => $pagosPorAnio,
                'nro_total_cuotas' => $nroCuotas,
                'fecha_desembolso' => $fechaDesembolso,
                'fecha_vencimiento' => $fechaVencimiento,
                'monto_prestamo_total' => $montoTotal,
                'suma_cuotas' => $cuotaFija * $nroCuotas,
                'suma_interes' => $totalInteres,
                'estado' => 'pendiente', // Inicia como pendiente hasta aprobación
            ]);

            Log::info('✓ Préstamo creado exitosamente:', [
                'prestamo_id' => $prestamo->id,
                'monto_prestamo' => $prestamo->monto_prestamo,
                'estado' => $prestamo->estado,
            ]);

            Log::info('Generando tabla de amortización...');
            // Generar tabla de amortización y crear los pagos programados
            $tablaAmortizacion = $tipoPrestamo->generarTablaAmortizacion(
                $fechaDesembolso,
                $montoPrestamo,
                $nroCuotas,
                $metodoCalculo,
                $frecuenciaPago,
                $tasaInteres
            );


            Log::info('✓ Tabla de amortización generada:', [
                'total_filas' => count($tablaAmortizacion),
                'primera_cuota' => $tablaAmortizacion[0] ?? 'vacío',
                'ultima_cuota' => end($tablaAmortizacion) ?: 'vacío',
            ]);

            // Crear los registros de pagos programados
            Log::info('Creando registros de pagos programados...');
            $pagosCreados = 0;
            
            foreach ($tablaAmortizacion as $index => $fila) {
                try {
                    Log::info("Creando pago #{$index}", [
                        'nro_cuota' => $fila['nro_cuota'],
                        'fecha_pago' => $fila['fecha_pago'],
                        'cuota' => $fila['cuota'],
                        'interes' => $fila['interes'],
                        'amortizacion' => $fila['amortizacion'],
                    ]);

                    Pago::create([
                        'prestamo_id' => $prestamo->id,
                        'nro_cuota' => $fila['nro_cuota'],
                        'monto_programado' => $fila['cuota'],
                        'monto_pendiente' => $fila['cuota'],
                        'fecha_programada' => Carbon::createFromFormat('d/m/Y', $fila['fecha_pago']),
                        'interes' => $fila['interes'],
                        'amortizacion' => $fila['amortizacion'],
                        'saldo_capital_pendiente' => $fila['saldo_final'],
                        'estado' => 'pendiente',
                        'tipo_pago' => 'completo',
                        'usuario_registro_id' => auth()->id(),
                    ]);

                    $pagosCreados++;
                } catch (\Exception $e) {
                    Log::error("Error al crear pago #{$index}:", [
                        'error' => $e->getMessage(),
                        'fila' => $fila,
                    ]);
                    throw $e; // Re-lanzar para rollback
                }
            }

            Log::info("✓ Pagos programados creados: {$pagosCreados}/{$nroCuotas}");

            DB::commit();

            Log::info('✓ Transacción confirmada (COMMIT)');
            Log::info('=== FIN REGISTRO EXITOSO DE PRÉSTAMO (ID: ' . $prestamo->id . ') ===');

            return redirect()
                ->route('admin.prestamos.index', $prestamo->id)
                ->with('success', 'Préstamo creado exitosamente');

        } catch (\Exception $e) {

            Log::error('=== ERROR AL REGISTRAR PRÉSTAMO ===');
            Log::error('Mensaje: ' . $e->getMessage());
            Log::error('Archivo: ' . $e->getFile());
            Log::error('Línea: ' . $e->getLine());
            Log::error('Código: ' . $e->getCode());
            Log::error('Trace:', [
                'trace' => $e->getTraceAsString()
            ]);
            Log::error('Request data:', $request->all());
            Log::error('=== FIN ERROR ===');

            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al crear el préstamo: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $prestamo = Prestamo::with([
            'cliente',
            'inversionista',
            'tipoPrestamo',
            'pagos' => function($query) {
                $query->orderBy('nro_cuota', 'asc');
            }
        ])->findOrFail($id);

        return view('admin.prestamos.show', compact('prestamo'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        try {
            Log::info('Cargando formulario de edición para préstamo ID: ' . $id);
            
            // Buscar préstamo
            $prestamo = Prestamo::with(['cliente', 'inversionista', 'tipoPrestamo'])
                                ->findOrFail($id);
            
            Log::info('Préstamo encontrado:', [
                'id' => $prestamo->id,
                'estado' => $prestamo->estado,
                'monto' => $prestamo->monto_prestamo,
            ]);
            
            // Verificar que esté en estado editable
            if (!in_array($prestamo->estado, ['pendiente', 'activo'])) {
                Log::warning('Intento de editar préstamo en estado no editable: ' . $prestamo->estado);
                
                return redirect()
                    ->route('admin.prestamos.show', $prestamo->id)
                    ->with('error', 'No se puede editar un préstamo en estado: ' . $prestamo->estado);
            }
            
            // Cargar datos para los selects
            $clientes = Cliente::orderBy('apellido')->get();
            $inversionistas = Inversionista::orderBy('apellido')->get();
            $tiposPrestamo = TipoPrestamo::all();
            
            Log::info('Datos cargados:', [
                'clientes' => $clientes->count(),
                'inversionistas' => $inversionistas->count(),
                'tiposPrestamo' => $tiposPrestamo->count(),
            ]);
            
            return view('admin.prestamos.edit', compact(
                'prestamo',
                'clientes',
                'inversionistas',
                'tiposPrestamo'
            ));
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Préstamo no encontrado: ' . $id);
            
            return redirect()
                ->route('admin.prestamos.index')
                ->with('error', 'Préstamo no encontrado.');
        } catch (\Exception $e) {
            Log::error('Error al cargar formulario de edición:', [
                'error' => $e->getMessage(),
                'prestamo_id' => $id,
            ]);
            
            return redirect()
                ->route('admin.prestamos.index')
                ->with('error', 'Error al cargar el formulario de edición.');
        }
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Actualizar préstamo existente
     */
    public function update(Request $request, $id)
    {
        // ⭐ LOG: Inicio del proceso
        Log::info('=== INICIO ACTUALIZACIÓN DE PRÉSTAMO ===');
        Log::info('Préstamo ID: ' . $id);
        Log::info('Datos recibidos:', $request->all());

        // Validación
        $validator = Validator::make($request->all(), [
            'cliente_id' => 'required|exists:clientes,id',
            'inversionista_id' => 'required|exists:inversionistas,id',
            'tipo_prestamo_id' => 'required|exists:tipo_prestamos,id',
            'monto_prestamo' => 'required|numeric|min:1',
            'tasa_interes' => 'required|numeric|min:0',
            'frecuencia_pago' => 'required|string|in:diario,semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'nro_total_cuotas' => 'required|integer|min:1',
            'fecha_desembolso' => 'required|date',
        ], [
            'cliente_id.required' => 'Debe seleccionar un cliente',
            'inversionista_id.required' => 'Debe seleccionar un inversionista',
            'tipo_prestamo_id.required' => 'Debe seleccionar un tipo de préstamo',
            'monto_prestamo.required' => 'El monto del préstamo es obligatorio',
            'monto_prestamo.min' => 'El monto del préstamo debe ser mayor a 0',
            'tasa_interes.required' => 'La tasa de interés es obligatoria',
            'frecuencia_pago.required' => 'La frecuencia de pago es obligatoria',
            'nro_total_cuotas.required' => 'El número de cuotas es obligatorio',
            'fecha_desembolso.required' => 'La fecha de desembolso es obligatoria',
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
            // Buscar el préstamo
            Log::info('Buscando préstamo ID: ' . $id);
            $prestamo = Prestamo::findOrFail($id);
            
            Log::info('✓ Préstamo encontrado:', [
                'id' => $prestamo->id,
                'estado_actual' => $prestamo->estado,
                'monto_actual' => $prestamo->monto_prestamo,
            ]);

            // ⭐ Verificar que el préstamo esté en estado editable
            if (!in_array($prestamo->estado, ['pendiente', 'activo'])) {
                Log::warning('Intento de editar préstamo en estado no editable: ' . $prestamo->estado);
                
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'No se puede editar un préstamo en estado: ' . $prestamo->estado)
                    ->withInput();
            }

            // ⭐⭐⭐ DETECTAR SI SE MODIFICARON CAMPOS CRÍTICOS ⭐⭐⭐
            $camposCriticosCambiaron = false;
            $camposCambiados = [];
            
            // Verificar cada campo crítico
            if ($prestamo->tipo_prestamo_id != $request->tipo_prestamo_id) {
                $camposCriticosCambiaron = true;
                $camposCambiados[] = 'tipo_prestamo_id (de ' . $prestamo->tipo_prestamo_id . ' a ' . $request->tipo_prestamo_id . ')';
            }
            
            if ($prestamo->monto_prestamo != $request->monto_prestamo) {
                $camposCriticosCambiaron = true;
                $camposCambiados[] = 'monto_prestamo (de ' . $prestamo->monto_prestamo . ' a ' . $request->monto_prestamo . ')';
            }
            
            if ($prestamo->tasa_interes != $request->tasa_interes) {
                $camposCriticosCambiaron = true;
                $camposCambiados[] = 'tasa_interes (de ' . $prestamo->tasa_interes . ' a ' . $request->tasa_interes . ')';
            }
            
            if ($prestamo->frecuencia_pago != $request->frecuencia_pago) {
                $camposCriticosCambiaron = true;
                $camposCambiados[] = 'frecuencia_pago (de ' . $prestamo->frecuencia_pago . ' a ' . $request->frecuencia_pago . ')';
            }
            
            if ($prestamo->nro_total_cuotas != $request->nro_total_cuotas) {
                $camposCriticosCambiaron = true;
                $camposCambiados[] = 'nro_total_cuotas (de ' . $prestamo->nro_total_cuotas . ' a ' . $request->nro_total_cuotas . ')';
            }
            
            if ($prestamo->fecha_desembolso->format('Y-m-d') != $request->fecha_desembolso) {
                $camposCriticosCambiaron = true;
                $camposCambiados[] = 'fecha_desembolso (de ' . $prestamo->fecha_desembolso->format('Y-m-d') . ' a ' . $request->fecha_desembolso . ')';
            }

            // Log de cambios detectados
            if ($camposCriticosCambiaron) {
                Log::info('✓ Campos críticos modificados:', $camposCambiados);
                Log::info('⚠️ Se regenerará la tabla de amortización y los pagos');
            } else {
                Log::info('✓ No se modificaron campos críticos');
                Log::info('⚠️ Solo se actualizarán datos básicos (sin regenerar pagos)');
            }

            // Obtener el tipo de préstamo para cálculos
            Log::info('Buscando tipo de préstamo ID: ' . $request->tipo_prestamo_id);
            $tipoPrestamo = TipoPrestamo::findOrFail($request->tipo_prestamo_id);
            
            Log::info('✓ Tipo de préstamo encontrado:', [
                'id' => $tipoPrestamo->id,
                'nombre' => $tipoPrestamo->nombre ?? 'N/A',
                'metodo_calculo' => $tipoPrestamo->metodo_calculo,
            ]);
            
            // Datos del préstamo
            $montoPrestamo = (float) $request->monto_prestamo;
            $nroCuotas = (int) $request->nro_total_cuotas;
            $frecuenciaPago = $request->frecuencia_pago;
            $tasaInteres = (float) $request->tasa_interes;
            $fechaDesembolso = Carbon::parse($request->fecha_desembolso);
            $metodoCalculo = $tipoPrestamo->metodo_calculo;

            Log::info('Datos del préstamo preparados:', [
                'monto_prestamo' => $montoPrestamo,
                'nro_cuotas' => $nroCuotas,
                'frecuencia_pago' => $frecuenciaPago,
                'tasa_interes' => $tasaInteres,
                'fecha_desembolso' => $fechaDesembolso->format('Y-m-d'),
                'metodo_calculo' => $metodoCalculo,
            ]);

            // ⭐⭐⭐ CALCULAR TOTALES SOLO SI HAY CAMBIOS CRÍTICOS ⭐⭐⭐
            if ($camposCriticosCambiaron) {
                Log::info('Iniciando cálculos financieros...');
                
                $totalInteres = $tipoPrestamo->calcularTotalInteres($montoPrestamo, $nroCuotas, $metodoCalculo, $frecuenciaPago, $tasaInteres);
                Log::info('✓ Total interés calculado: ' . $totalInteres);
                
                $montoTotal = $tipoPrestamo->calcularMontoTotal($montoPrestamo, $nroCuotas, $metodoCalculo, $frecuenciaPago, $tasaInteres);
                Log::info('✓ Monto total calculado: ' . $montoTotal);
                
                $cuotaFija = $tipoPrestamo->calcularCuotaFija($montoPrestamo, $nroCuotas, $metodoCalculo, $frecuenciaPago, $tasaInteres);
                Log::info('✓ Cuota fija calculada: ' . $cuotaFija);

                // Calcular fecha de vencimiento (última cuota)
                $fechaVencimiento = $this->calcularFechaVencimiento($fechaDesembolso, $nroCuotas, $frecuenciaPago);
                Log::info('✓ Fecha vencimiento calculada: ' . $fechaVencimiento->format('Y-m-d'));

                // Calcular pagos por año según frecuencia
                $pagosPorAnio = $this->calcularPagosPorAnio($frecuenciaPago);
                Log::info('✓ Pagos por año: ' . $pagosPorAnio);
            } else {
                // Mantener los valores actuales si no hubo cambios críticos
                Log::info('Manteniendo cálculos existentes (no hay cambios críticos)');
                $totalInteres = $prestamo->suma_interes;
                $montoTotal = $prestamo->monto_prestamo_total;
                $cuotaFija = $prestamo->suma_cuotas / $prestamo->nro_total_cuotas;
                $fechaVencimiento = $prestamo->fecha_vencimiento;
                $pagosPorAnio = $prestamo->pagos_por_anio;
            }

            // ⭐⭐⭐ ELIMINAR Y REGENERAR PAGOS SOLO SI HAY CAMBIOS CRÍTICOS ⭐⭐⭐
            if ($camposCriticosCambiaron) {
                // ELIMINAR PAGOS ANTIGUOS
                Log::info('Eliminando pagos programados antiguos...');
                $pagosEliminados = Pago::where('prestamo_id', $prestamo->id)->count();
                Pago::where('prestamo_id', $prestamo->id)->delete();
                Log::info("✓ Pagos eliminados: {$pagosEliminados}");
            }

            // Actualizar el préstamo
            Log::info('Actualizando registro de préstamo en BD...');
            $prestamo->update([
                'cliente_id' => $request->cliente_id,
                'inversionista_id' => $request->inversionista_id,
                'tipo_prestamo_id' => $request->tipo_prestamo_id,
                'monto_prestamo' => $montoPrestamo,
                'tasa_anual' => $tipoPrestamo->tasa_anual,
                'tasa_mensual' => $tipoPrestamo->tasa_mensual,
                'tasa_interes' => $tasaInteres,
                'frecuencia_pago' => $frecuenciaPago,
                'pagos_por_anio' => $pagosPorAnio,
                'nro_total_cuotas' => $nroCuotas,
                'fecha_desembolso' => $fechaDesembolso,
                'fecha_vencimiento' => $fechaVencimiento,
                'monto_prestamo_total' => $montoTotal,
                'suma_cuotas' => $cuotaFija * $nroCuotas,
                'suma_interes' => $totalInteres,
                'observaciones' => $request->observaciones,
                // Mantener el estado actual (no cambiar)
            ]);

            Log::info('✓ Préstamo actualizado exitosamente:', [
                'prestamo_id' => $prestamo->id,
                'monto_prestamo' => $prestamo->monto_prestamo,
                'estado' => $prestamo->estado,
            ]);

            // ⭐⭐⭐ GENERAR NUEVA TABLA DE AMORTIZACIÓN SOLO SI HAY CAMBIOS CRÍTICOS ⭐⭐⭐
            if ($camposCriticosCambiaron) {
                // Generar nueva tabla de amortización
                Log::info('Generando nueva tabla de amortización...');
                $tablaAmortizacion = $tipoPrestamo->generarTablaAmortizacion(
                    $fechaDesembolso,
                    $montoPrestamo,
                    $nroCuotas,
                    $metodoCalculo,
                    $frecuenciaPago,
                    $tasaInteres
                );

                Log::info('✓ Tabla de amortización generada:', [
                    'total_filas' => count($tablaAmortizacion),
                ]);

                // Crear los nuevos registros de pagos programados
                Log::info('Creando nuevos registros de pagos programados...');
                $pagosCreados = 0;
                
                foreach ($tablaAmortizacion as $index => $fila) {
                    try {
                        // Calcular saldo_capital_pendiente de forma inteligente
                        $saldoCapitalPendiente = 0;
                        
                        if (isset($fila['saldo_final'])) {
                            $saldoCapitalPendiente = $fila['saldo_final'];
                        } elseif ($metodoCalculo === 'Cuota Americano') {
                            $saldoCapitalPendiente = ($fila['nro_cuota'] === $nroCuotas) ? 0 : $montoPrestamo;
                        } elseif (isset($fila['saldo_inicial'])) {
                            $saldoCapitalPendiente = $fila['saldo_inicial'];
                        }

                        Pago::create([
                            'prestamo_id' => $prestamo->id,
                            'nro_cuota' => $fila['nro_cuota'],
                            'monto_programado' => $fila['cuota'],
                            'monto_pendiente' => $fila['cuota'],
                            'fecha_programada' => Carbon::createFromFormat('d/m/Y', $fila['fecha_pago']),
                            'interes' => $fila['interes'],
                            'amortizacion' => $fila['amortizacion'],
                            'saldo_capital_pendiente' => $saldoCapitalPendiente,
                            'estado' => 'pendiente',
                            'tipo_pago' => 'completo',
                            'usuario_registro_id' => auth()->id(),
                        ]);

                        $pagosCreados++;
                    } catch (\Exception $e) {
                        Log::error("Error al crear pago #{$index}:", [
                            'error' => $e->getMessage(),
                            'fila' => $fila,
                        ]);
                        throw $e;
                    }
                }

                Log::info("✓ Nuevos pagos programados creados: {$pagosCreados}/{$nroCuotas}");
            } else {
                Log::info('✓ No se regeneraron pagos (no hubo cambios críticos)');
            }

            DB::commit();
            Log::info('✓ Transacción confirmada (COMMIT)');
            Log::info('=== FIN ACTUALIZACIÓN EXITOSA DE PRÉSTAMO (ID: ' . $prestamo->id . ') ===');

            // Mensaje de éxito personalizado
            $mensaje = 'Préstamo actualizado exitosamente';
            if ($camposCriticosCambiaron) {
                $mensaje .= '. Se regeneró la tabla de amortización.';
            }

            return redirect()
                ->route('admin.prestamos.index', $prestamo->id)
                ->with('success', $mensaje);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            
            Log::error('=== PRÉSTAMO NO ENCONTRADO ===');
            Log::error('ID buscado: ' . $id);
            
            // return redirect()
            //     ->route('admin.prestamos.index')
            //     ->with('error', 'Préstamo no encontrado.');

            return redirect()
                ->back()
                ->withInput()
                ->with('mensaje', 'Error al actualizar: ' . $e->getMessage())
                ->with('icono', 'error');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('=== ERROR AL ACTUALIZAR PRÉSTAMO ===');
            Log::error('Mensaje: ' . $e->getMessage());
            Log::error('Archivo: ' . $e->getFile());
            Log::error('Línea: ' . $e->getLine());
            Log::error('Request data:', $request->all());
            Log::error('=== FIN ERROR ===');
            
            return redirect()->back()
                ->with('error', 'Error al actualizar el préstamo: ' . $e->getMessage())
                ->withInput();
        }
    


    }

    /**
     * Remove the specified resource from storage.
     */

    
/**
 * Eliminar préstamo
 */
    public function destroy($id)
    {
        
        $user = Auth::user();
        
        Log::info('=== INICIO ELIMINACIÓN DE PRÉSTAMO ===');
        Log::info('Préstamo ID: ' . $id);
        
        if ($user) {
            Log::info('Usuario: ' . $user->name . ' (ID: ' . $user->id . ')');
        } else {
            Log::info('Usuario: Sistema');
        }

        DB::beginTransaction();
        try {
            // Buscar el préstamo
            Log::info('Buscando préstamo ID: ' . $id);
            $prestamo = Prestamo::findOrFail($id);
            
            Log::info('✓ Préstamo encontrado:', [
                'id' => $prestamo->id,
                'estado' => $prestamo->estado,
                'monto' => $prestamo->monto_prestamo,
                'cliente' => $prestamo->cliente->nombre ?? 'N/A',
                'inversionista' => $prestamo->inversionista->nombre ?? 'N/A',
            ]);

            // ⭐⭐⭐ VALIDACIONES DE SEGURIDAD ⭐⭐⭐

            // 1. Verificar que el préstamo esté en estado eliminable
            $estadosEliminables = ['pendiente', 'anulado'];
            
            if (!in_array($prestamo->estado, $estadosEliminables)) {
                Log::warning('Intento de eliminar préstamo en estado no eliminable: ' . $prestamo->estado);
                
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'No se puede eliminar un préstamo en estado: ' . $prestamo->estado . '. Solo se pueden eliminar préstamos en estado "pendiente" o "anulado".');
            }

            // 2. Verificar si hay pagos realizados (no solo programados)
            $pagosRealizados = Pago::where('prestamo_id', $prestamo->id)
                                ->whereIn('estado', ['pagado', 'pagado_parcial'])
                                ->count();
            
            if ($pagosRealizados > 0) {
                Log::warning('Intento de eliminar préstamo con pagos realizados:', [
                    'prestamo_id' => $prestamo->id,
                    'pagos_realizados' => $pagosRealizados
                ]);
                
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'No se puede eliminar este préstamo porque tiene ' . $pagosRealizados . ' pago(s) realizado(s). Considere anularlo en lugar de eliminarlo.');
            }

            // ⭐⭐⭐ PROCESO DE ELIMINACIÓN ⭐⭐⭐

            // 1. Contar y eliminar pagos programados
            Log::info('Eliminando pagos programados...');
            $pagosProgramados = Pago::where('prestamo_id', $prestamo->id)->count();
            
            if ($pagosProgramados > 0) {
                Pago::where('prestamo_id', $prestamo->id)->delete();
                Log::info("✓ Pagos programados eliminados: {$pagosProgramados}");
            } else {
                Log::info('✓ No hay pagos programados para eliminar');
            }

            // 2. Guardar datos del préstamo para el log (antes de eliminarlo)
            $datosPrestamoEliminado = [
                'id' => $prestamo->id,
                'cliente_id' => $prestamo->cliente_id,
                'cliente_nombre' => $prestamo->cliente->nombre . ' ' . $prestamo->cliente->apellido,
                'inversionista_id' => $prestamo->inversionista_id,
                'inversionista_nombre' => $prestamo->inversionista->nombre . ' ' . $prestamo->inversionista->apellido,
                'monto_prestamo' => $prestamo->monto_prestamo,
                'nro_total_cuotas' => $prestamo->nro_total_cuotas,
                'estado' => $prestamo->estado,
                'fecha_desembolso' => $prestamo->fecha_desembolso->format('Y-m-d'),
                'fecha_vencimiento' => $prestamo->fecha_vencimiento->format('Y-m-d'),
                'eliminado_por_usuario_id' => auth()->id(),
                'eliminado_por_usuario_nombre' => auth()->user()->name,
                'fecha_eliminacion' => now()->format('Y-m-d H:i:s'),
            ];

            // 3. Eliminar el préstamo
            Log::info('Eliminando préstamo...');
            $prestamo->delete();
            Log::info('✓ Préstamo eliminado exitosamente');

            // Log detallado de la eliminación
            Log::info('✓ Resumen de eliminación:', $datosPrestamoEliminado);

            DB::commit();
            Log::info('✓ Transacción confirmada (COMMIT)');
            Log::info('=== FIN ELIMINACIÓN EXITOSA DE PRÉSTAMO ===');

            return redirect()
                ->route('admin.prestamos.index')
                ->with('success', 'Préstamo #' . $id . ' eliminado exitosamente junto con ' . $pagosProgramados . ' pago(s) programado(s).');

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            
            Log::error('=== PRÉSTAMO NO ENCONTRADO ===');
            Log::error('ID buscado: ' . $id);
            
            // return redirect()
            //     ->route('admin.prestamos.index')
            //     ->with('error', 'Préstamo no encontrado.');

            return redirect()
                ->back()
                ->with('mensaje', 'Error al eliminar: ' . $e->getMessage())
                ->with('icono', 'error');
                
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('=== ERROR AL ELIMINAR PRÉSTAMO ===');
            Log::error('Mensaje: ' . $e->getMessage());
            Log::error('Archivo: ' . $e->getFile());
            Log::error('Línea: ' . $e->getLine());
            Log::error('Trace:', [
                'trace' => $e->getTraceAsString()
            ]);
            Log::error('Préstamo ID: ' . $id);
            Log::error('=== FIN ERROR ===');
            
            return redirect()
                ->route('admin.prestamos.index')
                ->with('error', 'Error al eliminar el préstamo: ' . $e->getMessage());
        }

    }

      
    /**
     * Calcular preview del préstamo
     */
    public function calcularPrestamo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'monto_prestamo' => 'required|numeric|min:1',
            'tipo_prestamo_id' => 'required|exists:tipo_prestamos,id',
            'nro_cuotas' => 'required|integer|min:1',
            'tasa_interes' => 'required|numeric|min:0.01',
            'frecuencia_pago' => 'required|string|in:diario,semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'fecha_desembolso'  => 'required|date', // ← AQUI
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        try {
            $tipoPrestamo = TipoPrestamo::findOrFail($request->tipo_prestamo_id);
            $metodoTipoPrestamo = $tipoPrestamo->metodo_calculo;
            $montoPrestamo = $request->monto_prestamo;
            $nroCuotas = $request->nro_cuotas;
            $frecuenciaPago = $request->frecuencia_pago;
            $tasaInteres = $request->tasa_interes;
            $fechaDesembolso = $request->fecha_desembolso;

            $cuotaFija = $tipoPrestamo->calcularCuotaFija($montoPrestamo, $nroCuotas, $metodoTipoPrestamo,$frecuenciaPago, $tasaInteres);
            $totalInteres = $tipoPrestamo->calcularTotalInteres($montoPrestamo, $nroCuotas, $metodoTipoPrestamo, $frecuenciaPago, $tasaInteres);
            $montoTotal = $tipoPrestamo->calcularMontoTotal($montoPrestamo, $nroCuotas, $metodoTipoPrestamo, $frecuenciaPago, $tasaInteres);
            $tablaAmortizacion = $tipoPrestamo->generarTablaAmortizacion($fechaDesembolso,$montoPrestamo, $nroCuotas,$metodoTipoPrestamo,$frecuenciaPago, $tasaInteres);

            return response()->json([
                'cuota_fija' => number_format($cuotaFija, 2),
                'total_interes' => number_format($totalInteres, 2),
                'monto_total' => number_format($montoTotal, 2),
                'frecuencia' => $metodoTipoPrestamo, //$fechaDesembolso, 
                'tabla_amortizacion' => $tablaAmortizacion,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    /**
     * Calcular fecha de vencimiento según frecuencia
     */
    private function calcularFechaVencimiento($fechaInicio, $numeroCuotas, $frecuencia)
    {
        $fecha = Carbon::parse($fechaInicio);
        // ⭐ Asegurar que sea int (por si acaso)
        $numeroCuotas = (int) $numeroCuotas;

        switch (strtolower($frecuencia)) {
            case 'diario':
                return $fecha->addDays($numeroCuotas);
            case 'semanal':
                return $fecha->addWeeks($numeroCuotas);
            case 'quincenal':
                return $fecha->addWeeks($numeroCuotas * 2);
            case 'mensual':
                return $fecha->addMonths($numeroCuotas);
            case 'bimestral':
                return $fecha->addMonths($numeroCuotas * 2);
            case 'trimestral':
                return $fecha->addMonths($numeroCuotas * 3);
            case 'semestral':
                return $fecha->addMonths($numeroCuotas * 6);
            case 'anual':
                return $fecha->addYears($numeroCuotas);
            default:
                return $fecha->addMonths($numeroCuotas);
        }
    }

    /**
     * Calcular pagos por año según frecuencia
     */
    private function calcularPagosPorAnio($frecuencia)
    {
        $pagosPorAnio = [
            'diario' => 365,
            'semanal' => 52,
            'quincenal' => 24,
            'mensual' => 12,
            'bimestral' => 6,
            'trimestral' => 4,
            'semestral' => 2,
            'anual' => 1,
        ];

        return $pagosPorAnio[strtolower($frecuencia)] ?? 12;
    }



}
