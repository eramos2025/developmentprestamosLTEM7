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
     * Display a listing of the resource.
     */
/**
 * Listar todos los pagos
 */
// app/Http/Controllers/PagoController.php

    public function index(Request $request)
    {
        try {
            Log::info('Listando pagos - versión simplificada');
            
            // SIN cargar relaciones de usuario
            $pagos = Pago::with(['prestamo.cliente', 'prestamo.inversionista'])
                        ->orderBy('fecha_programada', 'desc')
                        ->paginate(20);
            
            $prestamos = Prestamo::with('cliente')->get();
            
            Log::info('✓ Pagos obtenidos: ' . $pagos->count());
            
            return view('admin.pagos.index', compact('pagos', 'prestamos'));
            
        } catch (\Exception $e) {
            Log::error('Error: ' . $e->getMessage());
            dd($e->getMessage(), $e->getLine(), $e->getFile());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Pago $pago)
    {
        //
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
