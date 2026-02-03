<?php

namespace App\Http\Controllers;

use App\Models\PrestamoArchivo;
use App\Models\Prestamo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PrestamoArchivoController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $prestamoId)
    {
        try {
            Log::info('=== SUBIR ARCHIVO DE PRÉSTAMO ===', [
                'prestamo_id' => $prestamoId,
                'usuario_id' => Auth::id(),
            ]);

            // Validar préstamo existe
            $prestamo = Prestamo::findOrFail($prestamoId);

            // Validación
            $request->validate([
                'archivo' => 'required|file|max:10240|mimes:jpeg,jpg,png,pdf,doc,docx,xls,xlsx',
                'alias' => 'nullable|string|max:255',
            ], [
                'archivo.required' => 'Debe seleccionar un archivo',
                'archivo.max' => 'El archivo no debe pesar más de 10MB',
                'archivo.mimes' => 'Solo se permiten archivos: jpeg, jpg, png, pdf, doc, docx, xls, xlsx',
            ]);

            $archivo = $request->file('archivo');
            
            // Determinar tipo de archivo
            $extension = strtolower($archivo->getClientOriginalExtension());
            $tipo = $this->determinarTipo($extension);

            // Generar nombre único
            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
            
            // Guardar archivo en storage/app/public/prestamos/archivos/{prestamo_id}/
            $ruta = $archivo->storeAs(
                "prestamos/archivos/{$prestamoId}",
                $nombreArchivo,
                'public'
            );

            // Crear registro en BD
            $prestamoArchivo = PrestamoArchivo::create([
                'nombre' => $archivo->getClientOriginalName(),
                'prestamo_id' => $prestamoId,
                'alias' => $request->alias ?? $archivo->getClientOriginalName(),
                'ruta' => $ruta,
                'tipo' => $tipo,
                'tamanio' => $archivo->getSize(),
            ]);

            Log::info('✓ Archivo guardado exitosamente', [
                'archivo_id' => $prestamoArchivo->id,
                'nombre' => $prestamoArchivo->nombre,
                'tamanio' => $prestamoArchivo->tamanio,
            ]);

            return redirect()
                ->route('admin.prestamos.edit', $prestamoId)
                ->with('success', 'Archivo cargado exitosamente: ' . $prestamoArchivo->nombre);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validación falló al subir archivo', [
                'errores' => $e->errors(),
            ]);
            
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();

        } catch (\Exception $e) {
            Log::error('=== ERROR AL SUBIR ARCHIVO ===');
            Log::error('Error: ' . $e->getMessage());
            Log::error('Línea: ' . $e->getLine());

            return redirect()->back()
                ->with('error', 'Error al cargar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Download the specified resource.
     */
    public function download($id)
    {
        try {
            $archivo = PrestamoArchivo::findOrFail($id);

            Log::info('=== DESCARGAR ARCHIVO ===', [
                'archivo_id' => $archivo->id,
                'nombre' => $archivo->nombre,
                'usuario_id' => Auth::id(),
            ]);

            // Verificar que el archivo existe
            if (!Storage::disk('public')->exists($archivo->ruta)) {
                Log::error('Archivo no encontrado en storage', [
                    'ruta' => $archivo->ruta,
                ]);
                
                return redirect()->back()
                    ->with('error', 'El archivo no existe en el servidor.');
            }

            // Descargar archivo
            return Storage::disk('public')->download(
                $archivo->ruta,
                $archivo->nombre
            );

        } catch (\Exception $e) {
            Log::error('=== ERROR AL DESCARGAR ARCHIVO ===');
            Log::error('Error: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Error al descargar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $archivo = PrestamoArchivo::findOrFail($id);
            $prestamoId = $archivo->prestamo_id;

            Log::info('=== ELIMINAR ARCHIVO ===', [
                'archivo_id' => $archivo->id,
                'nombre' => $archivo->nombre,
                'usuario_id' => Auth::id(),
            ]);

            // Eliminar archivo físico
            if (Storage::disk('public')->exists($archivo->ruta)) {
                Storage::disk('public')->delete($archivo->ruta);
                Log::info('✓ Archivo físico eliminado', [
                    'ruta' => $archivo->ruta,
                ]);
            }

            // Eliminar registro de BD
            $archivo->delete();

            Log::info('✓ Archivo eliminado exitosamente');

            return redirect()
                ->route('admin.prestamos.edit', $prestamoId)
                ->with('success', 'Archivo eliminado exitosamente');

        } catch (\Exception $e) {
            Log::error('=== ERROR AL ELIMINAR ARCHIVO ===');
            Log::error('Error: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Error al eliminar el archivo: ' . $e->getMessage());
        }
    }

    /**
     * Determinar el tipo de archivo según su extensión
     */
    private function determinarTipo($extension)
    {
        $tipos = [
            'jpg' => 'imagen',
            'jpeg' => 'imagen',
            'png' => 'imagen',
            'gif' => 'imagen',
            'pdf' => 'pdf',
            'doc' => 'word',
            'docx' => 'word',
            'xls' => 'excel',
            'xlsx' => 'excel',
        ];

        return $tipos[$extension] ?? 'otro';
    }
}
