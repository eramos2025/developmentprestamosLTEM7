@extends('adminlte::page')

{{-- Customize layout sections --}}

@section('content_header')
<h1>Lista de Prestamos</h1>
@stop

{{-- Content body: main page content --}}
@section('content')
    <!--<p>Welcome to this beautiful admin panel.</p>-->

<div class="row">
    <div class="col-md-10">
        <div class="card card-outline card-primary">

        <div class="card-header">
            <h3 class="card-title">Prestamos registrados</h3>
            <div class="card-tools">
                <a href="{{ url('/admin/prestamos/create') }}" class="btn btn-primary"> Crear nuevo</a> 
            </div>
            <!-- /.card-tools -->
        </div>
 <!-- /.card-header -->
<div class="card-body">
    <table id="table1" class="table table-bordered table-hover table-striped table-sm">
       <thead>
        <tr class="thead-dark">
            <th>Nro</th>
            <th>Código</th>
            <th>Inversionista</th>
            <th>Empresario</th>
            <th>Tipo Préstamo</th>
            <th>Monto</th>
            <th>Cuotas</th>
            <th>Fecha Desembolso</th>
            <th>Estado</th>
            <th>Accion</th>
        </tr>
       </thead>
       @php
           $contador = 1;
       @endphp
    <tbody>
    @foreach ($prestamos as $prestamo)
        <tr>
            <td>{{ $contador++}} </td>
            <td>{{ $prestamo->codigo }} </td>
            <td>{{ $prestamo->inversionista->nombre_completo }} </td>
            <td>{{ $prestamo->cliente->nombre_completo }} </td>
            <td>
                <strong>{{ $prestamo->tipoPrestamo->metodo_calculo }}</strong>
                <br>
                <small class="text-muted">{{  $prestamo->tipoPrestamo->nombre }}</small>
            </td>
            <td class="text-right">
                <strong>S/ {{ number_format($prestamo->monto_prestamo, 2) }}</strong>
                <br>
                <small class="text-muted">Total: S/ {{ number_format($prestamo->monto_prestamo_total, 2) }}</small>
            </td>
            <td class="text-center">
                {{ $prestamo->nro_total_cuotas }}
                <br>
                <small class="text-muted">{{ $prestamo->frecuencia_nombre }}</small>
            </td>
            <td>{{ $prestamo->fecha_desembolso->format('d/m/Y') }}</td>
            <td class="text-center">{!! $prestamo->estado_badge !!}</td>
            <!-- Botones de Acciones CRUD ... -->
            <td>
                <div class="btn-group" role="group" aria-label="Basic example">
                    {{-- Ver --}}
                    <a href="{{ url('/admin/prestamos/'.$prestamo->id) }}" class="btn btn-info btn-sm">
                        <i class="fa fa-eye"></i>
                    </a>

                    {{-- Editar --}}
                    <a href="{{ url('/admin/prestamos/'.$prestamo->id . '/edit') }}" class="btn btn-success btn-sm">
                        <i class="fa fa-pencil-alt"></i>
                    </a>

                    {{-- Eliminar --}}
                    <form action="{{ url('/admin/prestamos/'.$prestamo->id) }}" method="POST" id="miFormulario{{ $prestamo->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="btn btn-sm {{ in_array($prestamo->estado, ['rechazado', 'aprobado']) ? 'btn-secondary disabled' : 'btn-danger' }}"
                                {{ in_array($prestamo->estado, ['rechazado', 'aprobado']) ? 'disabled' : '' }}
                                onclick="preguntar{{ $prestamo->id }}(event)">
                            @if( in_array($prestamo->estado, ['rechazado', 'aprobado']) ) 
                                <i class="fa fa-trash"></i> {{-- <i class="fas fa-lock"></i> --}}
                            @else
                                <i class="fa fa-trash"></i>
                            @endif
                        </button>

                    </form>

                </div>

                <script>
                    function preguntar{{ $prestamo->id }}(event) {
                        event.preventDefault();
                        Swal.fire({
                            title: '¿Desea eliminar este registro?',
                            text: '',
                            icon: 'question',
                            showDenyButton: true,
                            confirmButtonText: 'Eliminar',
                            confirmButtonColor: '#dc3545',
                            denyButtonColor: '#6c757d',
                            denyButtonText: 'Cancelar',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('miFormulario{{ $prestamo->id }}').submit();
                            }
                        });
                    }
                </script>
            </td>

        </tr>
    @endforeach
    </tbody>
    </table>
</div>

        </div>
    </div>
</div>



@stop




{{-- Push extra CSS --}}
@push('css')
<style>
/* Fondo transparente y sin borde en el contenedor de botones */
#table1_wrapper .dt-buttons {
    background-color: transparent;
    box-shadow: none;
    border: none;
    display: flex;
    justify-content: center; /* Centra los botones */
    gap: 10px;               /* Espaciado entre botones */
    margin-bottom: 15px;     /* Separa los botones de la tabla */
}

/* Estilo general de los botones */
#table1_wrapper .btn {
    color: #fff;             /* Texto blanco */
    border-radius: 4px;      /* Bordes redondeados */
    padding: 6px 14px;       /* Espaciado interno */
    font-size: 14px;         /* Tamaño de fuente */
    transition: all 0.2s ease-in-out; /* Efecto suave */
}

/* Colores personalizados por tipo de botón */
.btn-danger  { background-color: #dc3545; border: none; }
.btn-success { background-color: #28a745; border: none; }
.btn-info    { background-color: #17a2b8; border: none; }
.btn-warning { background-color: #ffc107; color: #212529; border: none; }
.btn-default { background-color: #6c757d; color: #fff; border: none; }

/* Efecto hover para todos los botones */
#table1_wrapper .btn:hover {
    opacity: 0.85;
    transform: translateY(-1px);
}
</style>
@endpush



{{-- Push extra scripts --}}
@push('js')
<script>
/*
    $(document).ready(function() {
        $('#table1').DataTable();
    });
*/

$(function () {
    $("#table1").DataTable({
        pageLength: 5,
        language: {
            emptyTable: "No hay información",
            info: "Mostrando _START_ a _END_ de _TOTAL_ prestamos",
            infoEmpty: "Mostrando 0 a 0 de 0 usuarios",
            infoFiltered: "(filtrado de _MAX_ prestamos totales)",
            lengthMenu: "Mostrar _MENU_ prestamos",
            loadingRecords: "Cargando...",
            processing: "Procesando...",
            search: "Buscador:",
            zeroRecords: "Sin resultados encontrados",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            }
        },
        responsive: true,
        lengthChange: true,
        autoWidth: false,
        buttons: [
            { text: '<i class="fa fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-default' },
            { text: '<i class="fa fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-danger' },
            { text: '<i class="fa fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-info' },
            { text: '<i class="fa fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-success' },
            { text: '<i class="fa fa-print"></i> IMPRIMIR', extend: 'print', className: 'btn btn-warning' }
        ]
    }).buttons().container().appendTo('#table1_wrapper .col-md-6:eq(0)');
});
</script>
@endpush
