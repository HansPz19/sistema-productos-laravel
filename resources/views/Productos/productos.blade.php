@extends('Principal.sidebar')


    <link rel="stylesheet" href="{{ asset('css/Productos/indexProductos.css') }}">
 

@section('content')
    <h2>PRODUCTOS</h2>
    <div class="btn_div">
        <a href="{{ route('productos.create') }}" style="text-decoration:none;">
            <button class="btnIngresar" >
                <i class="fas fa-plus"></i> <i class="fas fa-box"></i>
            </button>
        </a>
    </div>

    <div class="table-container">
        <table id="tablaUsuarios" class="display nowrap">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Descripción</th>
                    <th>Presentación</th>
                    <th>Image</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->codigo }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>
                            {{ $producto->descripcion }}
                        </td>
                        

                        <td class="tbcategoria" >{{ $producto->categoria->nombre }}</td>
                        <td>
                            @if($producto->imagen)
                        <img src="{{ asset('imagenes/' . $producto->imagen) }}" width="50" height="50" alt="Imagen del producto" onclick="mostrarModal(this)" style="cursor: pointer;">
                        @else
                        Sin Imagen
                        @endif
                        </td>
                        <td>
                            <div class="botones">
                            <a href="#" class="btnEditar" ><i class="fa-regular fa-pen-to-square"></i></a>
                            <a href="#" class="btnEliminar"><i class="fa-regular fa-trash-can"></i></a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>



    
@endsection


<!--Para la tabla- paginación-->
@push('scripts')
<!-- Librerías necesarias -->
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.68/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.68/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {

    // Inicializar Select2
    $('.id_producto').select2({
        placeholder: 'Selecciona un producto',
        allowClear: true
    });

    // Inicializar DataTable con botones
    $('#tablaUsuarios').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'copyHtml5',
                text: '<i class="fas fa-copy"></i> Copiar',
                className: 'btn btn-secondary'
            },
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success'
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-danger'
            }
        ],
        responsive: true,
        pageLength: 5,
        //Para que la tabla sea más rápida
         deferRender: true,
        processing: true,
        //
        lengthMenu: [5, 10, 25, 50, 100],
        pagingType: "full_numbers",
        language: {
            search: "",
            searchPlaceholder: "Buscar...",
            lengthMenu: "Mostrar _MENU_ registros por página",
            zeroRecords: "No se encontraron resultados",
            info: "Mostrando _START_ a _END_ de _TOTAL_ entradas",
            infoEmpty: "Mostrando 0 a 0 de 0 entradas",
            infoFiltered: "(filtrado de _MAX_ registros totales)",
            paginate: {
                first: "Primero",
                previous: "Anterior",
                next: "Siguiente",
                last: "Último"
            },
            buttons: {
                copyTitle: 'Copiado al portapapeles',
                copySuccess: {
                    _: '%d filas copiadas',
                    1: '1 fila copiada'
                },
                copy: 'Copiar',
                excel: 'Exportar a Excel',
                pdf: 'Exportar a PDF'
            }
        }
    });

});
</script>
@endpush

