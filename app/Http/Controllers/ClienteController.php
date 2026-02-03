<?php

namespace App\Http\Controllers;


use App\Models\ArchivoCliente;
use App\Models\ClienteReferente;
use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $clientes = Cliente::all();
        return view("admin.clientes.index", compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Limpiar archivos temporales de intentos anteriores
        session()->forget('temp_files');
        //
        return view("admin.clientes.create");

    }

    public function prueba()
    {
        //
        return view("admin.clientes.old.create");

    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    // Validación
    $request->validate([
        "nro_documento" => "required",
        "nombre" => "required",
        "apellido" => "required",
        "fecha_nacimiento" => "nullable|date",
        "genero" => "nullable",
        "email" => "nullable|email",
        "telefono" => "required|numeric",
        "telefono_ref" => "nullable|numeric",
        "direccion" => "required",
        "departamento" => "nullable",
        "provincia" => "nullable",
        "distrito" => "nullable",
        "nro_cuenta" => "nullable",
        "ocupacion" => "nullable",
        "ing_mensual" => "nullable|numeric",
        "comentarios" => "nullable",
        "foto" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
        
        // ✅ Validación para múltiples archivos
        "archivos" => "nullable|array|max:10",
        "archivos.*" => "file|mimes:jpg,jpeg,png,pdf|max:5120",

        // ✅ Validación para referentes (OPCIONALES)
        "ref_nombres" => "nullable|array",
        "ref_nombres.*" => "nullable|string|max:200",
        "ref_apellidos" => "nullable|array",
        "ref_apellidos.*" => "nullable|string|max:200",
        "ref_email" => "nullable|array",
        "ref_email.*" => "nullable|email|max:200",
        "ref_telefono" => "nullable|array",
        "ref_telefono.*" => "nullable|string|max:20",
        "ref_relacion" => "nullable|array",
        "ref_relacion.*" => "nullable|string|max:100",


    ], [
        'archivos.max' => 'Puedes subir máximo 10 archivos',
        'archivos.*.mimes' => 'Solo se permiten archivos JPG, PNG y PDF',
        'archivos.*.max' => 'Cada archivo no puede superar los 5MB',
        'ref_email.*.email' => 'El correo del referente debe ser válido',
    ]);

    DB::beginTransaction();
    
    try {
        // Cargamos los datos del cliente
        $cliente = new Cliente();

        $cliente->nro_documento = $request->nro_documento;
        $cliente->nombre = $request->nombre;
        $cliente->apellido = $request->apellido;
        $cliente->fecha_nacimiento = $request->fecha_nacimiento;
        $cliente->genero = $request->genero;

        $cliente->email = $request->email;
        $cliente->telefono = $request->telefono;
        $cliente->telefono_ref = $request->telefono_ref;

        $cliente->direccion = $request->direccion;

        $cliente->departamento = $request->departamento;
        $cliente->provincia = $request->provincia;
        $cliente->distrito = $request->distrito;

        $cliente->nro_cuenta = $request->nro_cuenta;
        $cliente->ocupacion = $request->ocupacion;
        $cliente->ing_mensual = $request->ing_mensual;

        $cliente->comentarios = $request->comentarios;
        
        // Procesar foto
        if ($request->hasFile('foto')) {
            // Guardar la imagen subida en storage/app/public/fotos
            $cliente->foto = $request->file('foto')->store('fotos', 'public');
        } else {
            // Usar imagen por defecto (ruta desde public/)
            $cliente->foto = 'images/default-avatar.png';
        }

        // Guardar cliente
        $cliente->save();

        // AHORA generar el código con el ID
        $anio = date('Y');
        $mes = str_pad(date('m'), 2, '0', STR_PAD_LEFT);
        
        // Formato: AAAAMMID (con padding de 3 dígitos para el ID)
        $cliente->codigo = sprintf('EMP%s%s%03d', $anio, $mes, $cliente->id);
        
        // Guardar de nuevo para actualizar el código
        $cliente->save();

        Log::info('📝 Cliente creado', [
            'cliente_id' => $cliente->id,
            'nombre' => $cliente->nombre . ' ' . $cliente->apellido,
        ]);


        //==================================================================
        // PROCESAR REFERENTES DEL CLIENTE
        $referentesGuardados = 0;
        
        if ($request->has('ref_nombres') && is_array($request->ref_nombres)) {
            $cantidadReferentes = count($request->ref_nombres);
            
            for ($i = 0; $i < $cantidadReferentes; $i++) {
                // Solo guardar si hay datos
                if (!empty($request->ref_nombres[$i])) {
                    ClienteReferente::create([
                        'cliente_id' => $cliente->id,
                        'nombres' => $request->ref_nombres[$i],
                        'apellidos' => $request->ref_apellidos[$i] ?? null,
                        'email' => $request->ref_email[$i] ?? null,
                        'telefono' => $request->ref_telefono[$i] ?? null,
                        'relacion' => $request->ref_relacion[$i] ?? null,
                    ]);
                    
                    $referentesGuardados++;
                    
                    Log::info('👥 Referente guardado', [
                        'cliente_id' => $cliente->id,
                        'referente' => $request->ref_nombres[$i] . ' ' . ($request->ref_apellidos[$i] ?? ''),
                    ]);
                }
            }
        }

        // ✅ PROCESAR ARCHIVOS MÚLTIPLES
        $archivosGuardados = 0;
        
        if ($request->hasFile('archivos')) {
            // Crear carpeta específica para este cliente
            $carpetaDestino = 'clientes/' . $cliente->id;
            
            foreach ($request->file('archivos') as $file) {
                if ($file->isValid()) {
                    // Generar nombre único
                    $nombreOriginal = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $nombreArchivo = time() . '_' . uniqid(). '_' . $nombreOriginal . '.' . $extension;
                    
                    // Guardar archivo en storage/app/public/clientes/{id}/
                    $path = $file->storeAs($carpetaDestino, $nombreArchivo, 'public');
                    
                    // Guardar registro en base de datos
                    ArchivoCliente::create([
                        'cliente_id' => $cliente->id,
                        'nombre' => $nombreOriginal,
                        'alias' => $nombreArchivo,
                        'ruta' => $path,
                    ]);
                    
                    $archivosGuardados++;
                    
                    Log::info('📎 Archivo guardado', [
                        'cliente_id' => $cliente->id,
                        'archivo' => $nombreOriginal,
                        'ruta' => $path,
                    ]);
                }
            }
        }

        DB::commit();

        // Mensaje de éxito
        $mensaje = 'Cliente guardado correctamente.';

        if ($referentesGuardados > 0) {
            $mensaje .= " Se guardaron {$referentesGuardados} referente(s).";
        }
        if ($archivosGuardados > 0) {
            $mensaje .= " Se guardaron {$archivosGuardados} archivo(s).";
        }

        // Redirige con mensaje de éxito
        return redirect()->route('admin.clientes.index')
            ->with('mensaje', $mensaje)
            ->with('icono', 'success');
            
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Error al crear cliente', [
            'mensaje' => $e->getMessage(),
            'linea' => $e->getLine(),
        ]);
        
        return redirect()->back()
            ->withInput()
            ->with('mensaje', 'Error al guardar el cliente: ' . $e->getMessage())
            ->with('icono', 'error');
    }
    
}

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Cargar cliente con sus archivos relacionados
        $cliente = Cliente::with('archivos', 'referencias')->find($id);
        //
        //$cliente = Cliente::find($id);
        return view('admin.clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Cargar cliente con sus archivos relacionados
        $cliente = Cliente::with('archivos', 'referencias')->find($id);
        //
        //$cliente = Cliente::find($id);
        return view('admin.clientes.edit', compact('cliente'));
    }


/**
 * Update the specified resource in storage.
 */
public function update(Request $request, $id)
{
    // Validación
    $request->validate([
        "nro_documento" => "required",
        "nombre" => "required",
        "apellido" => "required",
        "email" => "nullable|email",
        "telefono" => "required|numeric",
        "telefono_ref" => "nullable|numeric",
        "direccion" => "required",
        "departamento" => "nullable",
        "provincia" => "nullable",
        "distrito" => "nullable",
        "ocupacion" => "nullable",
        "ing_mensual" => "nullable|numeric",
        "comentarios" => "nullable",
        "foto" => "nullable|image|mimes:jpg,jpeg,png|max:2048",
        
        // Validación para nuevos archivos
        "archivos" => "nullable|array|max:10",
        "archivos.*" => "file|mimes:jpg,jpeg,png,pdf|max:5120",

        // Validación para referencias existentes (arrays paralelos)
        "referencias_existentes_id" => "nullable|array",
        "referencias_existentes_id.*" => "exists:cliente_referentes,id",
        "referencias_existentes_nombres" => "nullable|array",
        "referencias_existentes_nombres.*" => "nullable|string|max:200",
        "referencias_existentes_apellidos" => "nullable|array",
        "referencias_existentes_apellidos.*" => "nullable|string|max:200",
        "referencias_existentes_email" => "nullable|array",
        "referencias_existentes_email.*" => "nullable|email|max:200",
        "referencias_existentes_telefono" => "nullable|array",
        "referencias_existentes_telefono.*" => "nullable|string|max:20",
        "referencias_existentes_relacion" => "nullable|array",
        "referencias_existentes_relacion.*" => "nullable|string|max:100",
        
        // Validación para nuevas referencias (arrays paralelos)
        "referencia_nombres" => "nullable|array",
        "referencia_nombres.*" => "nullable|string|max:200",
        "referencia_apellidos" => "nullable|array",
        "referencia_apellidos.*" => "nullable|string|max:200",
        "referencia_email" => "nullable|array",
        "referencia_email.*" => "nullable|email|max:200",
        "referencia_telefono" => "nullable|array",
        "referencia_telefono.*" => "nullable|string|max:20",
        "referencia_relacion" => "nullable|array",
        "referencia_relacion.*" => "nullable|string|max:100",
        
        // Referencias a eliminar
        "referencias_eliminar" => "nullable|array",
        "referencias_eliminar.*" => "exists:cliente_referentes,id",
    ]);

    DB::beginTransaction();
    
    try {
        // Buscar cliente
        $cliente = Cliente::findOrFail($id);
        
        // Actualizar datos del cliente
        $cliente->nro_documento = $request->nro_documento;
        $cliente->nombre = $request->nombre;
        $cliente->apellido = $request->apellido;
        $cliente->email = $request->email;
        $cliente->telefono = $request->telefono;
        $cliente->telefono_ref = $request->telefono_ref;
        $cliente->direccion = $request->direccion;
        $cliente->departamento = $request->departamento;
        $cliente->provincia = $request->provincia;
        $cliente->distrito = $request->distrito;
        $cliente->ocupacion = $request->ocupacion;
        $cliente->ing_mensual = $request->ing_mensual;
        $cliente->comentarios = $request->comentarios;

        // Actualizar foto si se subió una nueva
        if ($request->hasFile('foto')) {
            // Eliminar foto anterior si existe y no es la default
            if ($cliente->foto && $cliente->foto !== 'images/default-avatar.png' && Storage::disk('public')->exists($cliente->foto)) {
                Storage::disk('public')->delete($cliente->foto);
            }
            // Guardar nueva foto
            $cliente->foto = $request->file('foto')->store('fotos', 'public');
        }

        $cliente->save();

        Log::info('✏️ Cliente actualizado', [
            'cliente_id' => $cliente->id,
            'nombre' => $cliente->nombre . ' ' . $cliente->apellido,
        ]);


        // ===================================================================
        // PROCESAR REFERENCIAS - NUEVA ESTRUCTURA
        // ===================================================================
        
        $referenciasActualizadas = 0;
        $referenciasNuevas = 0;
        $referenciasEliminadas = 0;
        
        // 1️⃣ ELIMINAR REFERENCIAS MARCADAS (primero para evitar conflictos)
        if ($request->has('referencias_eliminar') && is_array($request->referencias_eliminar)) {
            foreach ($request->referencias_eliminar as $refId) {
                $referencia = ClienteReferente::where('id', $refId)
                    ->where('cliente_id', $cliente->id)
                    ->first();
                
                if ($referencia) {
                    Log::info('🗑️ Eliminando referencia', [
                        'cliente_id' => $cliente->id,
                        'referencia_id' => $referencia->id,
                        'nombre' => $referencia->nombres,
                    ]);
                    
                    $referencia->delete();
                    $referenciasEliminadas++;
                }
            }
        }
        
        // 2️⃣ ACTUALIZAR REFERENCIAS EXISTENTES (arrays paralelos)
        if ($request->has('referencias_existentes_id') && is_array($request->referencias_existentes_id)) {
            $ids = $request->referencias_existentes_id;
            $nombres = $request->referencias_existentes_nombres ?? [];
            $apellidos = $request->referencias_existentes_apellidos ?? [];
            $emails = $request->referencias_existentes_email ?? [];
            $telefonos = $request->referencias_existentes_telefono ?? [];
            $relaciones = $request->referencias_existentes_relacion ?? [];
            
            foreach ($ids as $index => $refId) {
                // Saltar si fue marcada para eliminar
                if ($request->has('referencias_eliminar') && in_array($refId, $request->referencias_eliminar)) {
                    continue;
                }
                
                $referencia = ClienteReferente::where('id', $refId)
                    ->where('cliente_id', $cliente->id)
                    ->first();
                
                if ($referencia && !empty($nombres[$index])) {
                    $referencia->update([
                        'nombres' => $nombres[$index],
                        'apellidos' => $apellidos[$index] ?? null,
                        'email' => $emails[$index] ?? null,
                        'telefono' => $telefonos[$index] ?? null,
                        'relacion' => $relaciones[$index] ?? null,
                    ]);
                    
                    $referenciasActualizadas++;
                    
                    Log::info('✏️ Referencia actualizada', [
                        'cliente_id' => $cliente->id,
                        'referencia_id' => $referencia->id,
                        'nombre' => $nombres[$index],
                    ]);
                }
            }
        }
        
        // 3️⃣ CREAR NUEVAS REFERENCIAS (arrays paralelos)
        if ($request->has('referencia_nombres') && is_array($request->referencia_nombres)) {
            $nombres = $request->referencia_nombres;
            $apellidos = $request->referencia_apellidos ?? [];
            $emails = $request->referencia_email ?? [];
            $telefonos = $request->referencia_telefono ?? [];
            $relaciones = $request->referencia_relacion ?? [];
            
            foreach ($nombres as $index => $nombre) {
                // Solo crear si hay nombre
                if (!empty($nombre)) {
                    ClienteReferente::create([
                        'cliente_id' => $cliente->id,
                        'nombres' => $nombre,
                        'apellidos' => $apellidos[$index] ?? null,
                        'email' => $emails[$index] ?? null,
                        'telefono' => $telefonos[$index] ?? null,
                        'relacion' => $relaciones[$index] ?? null,
                    ]);
                    
                    $referenciasNuevas++;
                    
                    Log::info('➕ Nueva referencia creada', [
                        'cliente_id' => $cliente->id,
                        'nombre' => $nombre,
                    ]);
                }
            }
        }

        
        // ===================================================================
        // PROCESAR NUEVOS ARCHIVOS
        // ===================================================================
        
        $archivosGuardados = 0;
        
        if ($request->hasFile('archivos')) {
            $carpetaDestino = 'clientes/' . $cliente->id;
            
            foreach ($request->file('archivos') as $file) {
                if ($file->isValid()) {
                    $nombreOriginal = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;
                    
                    $path = $file->storeAs($carpetaDestino, $nombreArchivo, 'public');
                    
                    ArchivoCliente::create([
                        'cliente_id' => $cliente->id,
                        'nombre' => $nombreOriginal,
                        'alias' => $nombreArchivo,
                        'ruta' => $path,
                    ]);
                    
                    $archivosGuardados++;
                    
                    Log::info('📎 Archivo agregado al cliente', [
                        'cliente_id' => $cliente->id,
                        'archivo' => $nombreOriginal,
                    ]);
                }
            }
        }

        DB::commit();

        $mensaje = 'Cliente modificado correctamente.';

        if ($referenciasActualizadas > 0) {
            $mensaje .= " Se actualizaron {$referenciasActualizadas} referencia(s).";
        }
        if ($referenciasNuevas > 0) {
            $mensaje .= " Se agregaron {$referenciasNuevas} referencia(s) nueva(s).";
        }
        if ($referenciasEliminadas > 0) {
            $mensaje .= " Se eliminaron {$referenciasEliminadas} referencia(s).";
        }

        if ($archivosGuardados > 0) {
            $mensaje .= " Se agregaron {$archivosGuardados} archivo(s) nuevo(s).";
        }

        return redirect()->route('admin.clientes.index')
            ->with('mensaje', $mensaje)
            ->with('icono', 'success');
            
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Error al actualizar cliente', [
            'cliente_id' => $id,
            'mensaje' => $e->getMessage(),
            'linea' => $e->getLine(),
        ]);
        
        return redirect()->back()
            ->withInput()
            ->with('mensaje', 'Error al actualizar el cliente: ' . $e->getMessage())
            ->with('icono', 'error');
    }
}

/**
 * Eliminar un archivo específico del cliente
 */
public function deleteArchivo($id)
{
    try {
        $archivo = ArchivoCliente::findOrFail($id);
        
        Log::info('🗑️ Eliminando archivo', [
            'archivo_id' => $archivo->id,
            'cliente_id' => $archivo->cliente_id,
            'nombre' => $archivo->nombre,
        ]);
        
        // Eliminar archivo físico
        if (Storage::disk('public')->exists($archivo->ruta)) {
            Storage::disk('public')->delete($archivo->ruta);
        }
        
        // Eliminar registro de BD
        $archivo->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Archivo eliminado correctamente'
        ]);
        
    } catch (\Exception $e) {
        Log::error('❌ Error al eliminar archivo', [
            'archivo_id' => $id,
            'mensaje' => $e->getMessage(),
        ]);
        
        return response()->json([
            'success' => false,
            'message' => 'Error al eliminar el archivo'
        ], 500);
    }
}


/**
 * Remove the specified resource from storage.
 * (Versión simplificada aprovechando CASCADE de BD)
 */
public function destroy($id)
{
    DB::beginTransaction();
    
    try {
        //$cliente = Cliente::with('archivos')->findOrFail($id);
        $cliente = Cliente::with(['archivos', 'referencias'])->findOrFail($id);
        
        Log::info('🗑️ Eliminando cliente', [
            'cliente_id' => $cliente->id,
            'nombre' => $cliente->nombre . ' ' . $cliente->apellido,
            'archivos_count' => $cliente->archivos->count(),
            'referencias_count' => $cliente->referencias->count(),
        ]);
        
        // Eliminar archivos físicos
        foreach ($cliente->archivos as $archivo) {
            if (Storage::disk('public')->exists($archivo->ruta)) {
                Storage::disk('public')->delete($archivo->ruta);
            }
        }
        
        // Eliminar carpeta completa del cliente
        $carpetaCliente = 'clientes/' . $cliente->id;
        if (Storage::disk('public')->exists($carpetaCliente)) {
            Storage::disk('public')->deleteDirectory($carpetaCliente);
        }
        
        // Eliminar foto de perfil
        if ($cliente->foto && $cliente->foto !== 'images/default-avatar.png') {
            if (Storage::disk('public')->exists($cliente->foto)) {
                Storage::disk('public')->delete($cliente->foto);
            }
        }
        
        // Guardar contadores antes de eliminar
        $totalArchivos = $cliente->archivos->count();
        $totalReferencias = $cliente->referencias->count();

        // Eliminar cliente (cascade eliminará registros de archivo_clientes)
        $cliente->delete();
        
        DB::commit();

        $mensaje = 'Cliente eliminado correctamente.';
        if ($totalReferencias > 0) {
            $mensaje .= " Se eliminaron {$totalReferencias} referencia(s).";
        }
        if ($totalArchivos > 0) {
            $mensaje .= " Se eliminaron {$totalArchivos} archivo(s).";
        }
        
        return redirect()->route('admin.clientes.index')
            ->with('mensaje', $mensaje)
            ->with('icono', 'success');
            
    } catch (\Exception $e) {
        DB::rollBack();
        
        Log::error('❌ Error al eliminar cliente', [
            'cliente_id' => $id,
            'mensaje' => $e->getMessage(),
        ]);
        
        return redirect()->back()
            ->with('mensaje', 'Error al eliminar el cliente: ' . $e->getMessage())
            ->with('icono', 'error');
    }
}    



}

