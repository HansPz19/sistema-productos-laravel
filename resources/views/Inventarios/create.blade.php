@extends('Principal.sidebar')
<link rel="stylesheet" href="{{ asset('css/Inventarios/createInventarios.css') }}">

@section('content')
    <h2>CREAR INVENTARIO</h2>

    <div class="btn_div">
        <a href="{{ route('productos.create') }}"  style="text-decoration:none;">
            <button class="btnIngresar">Volver a Productos</button>
        </a>
    </div>

    <div class="table-container">

        <!-- FORMULARIO 1: CREAR PRODUCTO -->
        <form action="" method="POST" enctype="multipart/form-data" class="formulario-producto">
            @csrf
            <h3>Formulario Producto</h3>

            <div class="form-group">
                <label for="nombre">Fecha de compra:</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="imagen">Factura:</label>
                <input type="file" name="imagen" id="imagen" class="form-control-file" accept="image/*" required onchange="mostrarVistaPrevia(event)">
            </div>

            <div class="form-group mt-3">
                <label>Vista previa:</label>
                <img id="vista-previa" src="#" alt="Vista previa de la imagen" style="max-width: 300px; display: none; border: 1px solid #ccc; padding: 5px;">
            </div>

            
        </form>

        <hr style="margin: 40px 0;">

        <!-- FORMULARIO 2: Agregar productos -->
    <form action="{{ route('inventarios.store') }}" method="POST" class="formulario-inventario">
    @csrf
    <h3>Formulario Inventario</h3>

    <div class="form-group">
        <label>Producto:</label>
        <select id="producto_id" class="form-control">
            <option value="">--Selecciona un producto--</option>
            @foreach($productos as $producto)
                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Cantidad:</label>
        <input type="number" id="cantidad" class="form-control" min="1">
    </div>

    <button type="button" onclick="agregarProducto()" class="btnIngresar">
        Agregar
    </button>

    
</form>



        <!-- FORMULARIO 2.1: Mostrar Productos -->
        <form action="" method="POST" class="formulario-inventario">
            @csrf
            <h3>Productos Ingresados</h3>

            <!--  productos agregados -->
            <div id="lista-productos">
                <table class="table table-bordered" id="tablaMostrar">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody id="productos-body">
                        <!--insertando los productos -->
                    </tbody>
                </table>
            </div>

           
        </form>


    </div>


<script>
let productos = [];

function agregarProducto() {
    const select = document.getElementById('producto_id');
    const cantidad = document.getElementById('cantidad').value;

    const productoId = select.value;
    const productoNombre = select.options[select.selectedIndex].text;

    if (!productoId || cantidad <= 0) {
        alert('Selecciona un producto y una cantidad válida');
        return;
    }

    productos.push({
        id: productoId,
        nombre: productoNombre,
        cantidad: cantidad
    });

    renderizarTabla();
    limpiarCampos();
}

function renderizarTabla() {
    const tbody = document.getElementById('listaProductos');
    tbody.innerHTML = '';

    productos.forEach((p, index) => {
        tbody.innerHTML += `
            <tr>
                <td>${p.nombre}</td>
                <td>${p.cantidad}</td>
                <td>
                    <button type="button" onclick="eliminarProducto(${index})">
                        ❌
                    </button>
                </td>

                <!-- Inputs ocultos para Laravel -->
                <input type="hidden" name="productos[${index}][id]" value="${p.id}">
                <input type="hidden" name="productos[${index}][cantidad]" value="${p.cantidad}">
            </tr>
        `;
    });
}

function eliminarProducto(index) {
    productos.splice(index, 1);
    renderizarTabla();
}

function limpiarCampos() {
    document.getElementById('producto_id').value = '';
    document.getElementById('cantidad').value = '';
}



</script>

    <script>
    function mostrarVistaPrevia(event) {
        const archivo = event.target.files[0];
        const vistaPrevia = document.getElementById('vista-previa');

        if (archivo) {
            const lector = new FileReader();
            lector.onload = function(e) {
                vistaPrevia.src = e.target.result;
                vistaPrevia.style.display = 'block';
            }
            lector.readAsDataURL(archivo);
        } else {
            vistaPrevia.src = '#';
            vistaPrevia.style.display = 'none';
        }
    }

    function agregarProducto(){
        const productoSelect = document.getElementById('producto_id');
        const cantidadInput = document.getElementById('cantidad');

        //Toma el nombre del producto para mostrarlo
        const productoTexto = productoSelect.options[productoSelect.selectedIndex].text;
        const productoId = productoSelect.value;
        const cantidad = cantidadInput.value;

        if (!productoId || !cantidad || cantidad <= 0) {
        alert("Seleccione un producto y una cantidad válida.");
        return;
    }

        const tbody = document.getElementById('productos-body');
        const fila = document.createElement('tr');

  fila.innerHTML = `
        <td>
            ${productoTexto}
        </td>
        <td>
            ${cantidad}
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove()">Eliminar</button>
        </td>
    `;

    tbody.appendChild(fila);

    // Resetear campos
    productoSelect.value = "";
    cantidadInput.value = "";
}
    </script>

@endsection