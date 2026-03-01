@extends('Principal.sidebar')

<link rel="stylesheet" href="{{ asset('css/Platillos/index.css') }}">


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@section('content')
<h2>Platillos!</h2>

<div class="Container">

    <!-- BOTÓN AGREGAR -->
    <div class="agregarPlatillo" id="btnPlatillo">
        <h3>
            <i class="fa-solid fa-plus fa-3x"></i>
            
        </h3>
       


        <!--Mostrar Platillos-->
    </div>
    
        <div class="listaPlatillos" id="listaPlatillos">
            
        </div>

    <!-- Panel para agregar -->
    <div class="panelPlatillo" id="panelPlatillo">
        <span class="cerrar" id="cerrarPanel">&times;</span>

        <h4>Nuevo Platillo</h4>

        <input type="text" id="nombrePlatillo" placeholder="Nombre del platillo">
        <input type="number" id="precioPlatillo" placeholder="Precio">
        <textarea id="descripcionPlatillo" placeholder="Descripción del platillo"></textarea>

        <!-- Imagen para seleccionar -->
             <div class="form-group">
                <h4>Imagen del platillo</h4>
                <div class="upload-platillo" id="contenedorUpload">
                    <input type="file" name="imagen" id="imagen" 
                        accept="image/*" required 
                        onchange="mostrarVistaPrevia(event)" 
                        style="display: none;"> <label for="imagen" class="upload-label">
                        <div class="instrucciones-upload">
                            <div class="icono">🍽️</div>
                            <p>Haz clic para subir la imagen</p>
                            <small>JPG o PNG</small>
                        </div>
                        
                        <img id="vista-previa" class="preview-platillo" style="display: none;">
                    </label>
                </div>
            </div>

         <h4>Ingredientes</h4>
         <label>Producto:</label>
        <select id="producto_id" class="form-control">
            <option value="">--Selecciona un producto--</option>
            @foreach($productos as $producto)
                <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
            @endforeach
        </select>
        <div class="form-group">
        <label>Cantidad:</label>
        <input type="number" id="cantidad" class="form-control" min="1">
    </div>

    <button type="button" onclick="agregarProducto()" class="btnIngresar">
        +
    </button>
        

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
                            <th>Accion</th>
                            
                        </tr>
                    </thead>
                    <tbody id="productos-body">
                        <!--insertando los productos -->
                    </tbody>
                </table>
            </div>

           
        </form>

        <button type="button" id="btnAgregarPlatillo" class="btnAgregarPlatillo">
            Agregar
        </button>
       


          



    </div>

</div>







@endsection


@push('scripts')


<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


@push('scripts')

<script>
$(document).ready(function() {
    $('#producto_id').select2({
        dropdownParent: $('#producto_id').parent(),
        width: '100%'
    });
});
</script>

<script>//Mostrar vista previa del producto</script>
<script>
function mostrarVistaPrevia(event) {
    const archivo = event.target.files[0];
    const contenedor = document.getElementById('contenedorUpload');
    const vistaPrevia = document.getElementById('vista-previa');

    if (archivo) {
        const lector = new FileReader();
        lector.onload = function(e) {
            vistaPrevia.src = e.target.result;
            vistaPrevia.style.display = 'block'; // Mostramos la imagen
            contenedor.classList.add('con-imagen'); // Ocultamos las letras con CSS
        }
        lector.readAsDataURL(archivo);
    } else {
        vistaPrevia.style.display = 'none';
        contenedor.classList.remove('con-imagen');
    }  
}
</script>

<script>
    const btnPlatillo = document.getElementById('btnPlatillo');
    const panelPlatillo = document.getElementById('panelPlatillo');
    const cerrarPanel = document.getElementById('cerrarPanel');

    btnPlatillo.addEventListener('click', () => {
        panelPlatillo.classList.add('activo');
    });

    cerrarPanel.addEventListener('click', () => {
        panelPlatillo.classList.remove('activo');
    });
</script>

<script>
    const guardarPlatillo = document.getElementById('btnAgregarPlatillo');
    const listaPlatillos = document.getElementById('listaPlatillos');

    guardarPlatillo.addEventListener('click', () => {
        const nombre = document.getElementById('nombrePlatillo').value;
        const precio = document.getElementById('precioPlatillo').value;
        const descripcion = document.getElementById('descripcionPlatillo').value;


        // Crear un nuevo cuadro para el platillo
        const nuevoCuadro = document.createElement('div');
        nuevoCuadro.className = 'Cuadro';
        nuevoCuadro.innerHTML = `
            <h3>${nombre}</h3>
            <p>Precio: $${precio}</p>
            <p>${descripcion}</p>
                
        `;

        // Agregar el cuadro a la lista de platillos
        listaPlatillos.appendChild(nuevoCuadro);

        // Limpiar los campos del formulario
        document.getElementById('nombrePlatillo').value = '';
        document.getElementById('precioPlatillo').value = '';
        document.getElementById('descripcionPlatillo').value = '';
            document.getElementById('producto_id').value = '';
            document.getElementById('cantidad').value = '';

        // Cerrar el panel
        panelPlatillo.classList.remove('activo');
    });

</script>

<script>
    function limitarPalabras(texto, limite) {
        const palabras = texto.trim().split(/\s+/);
        return palabras.length > limite
            ? palabras.slice(0, limite).join(' ') + '...'
            : texto;
    }

    function limitarNumeros(numero, limite) {
        return numero.toString().slice(0, limite);
    }

    function limitarOraciones(texto, limite) {
        const oraciones = texto.split(/[.!?]/).filter(o => o.trim() !== '');
        return oraciones.length > limite
            ? oraciones.slice(0, limite).join('. ') + '...'
            : texto;
    }
</script>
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
@endpush

@endpush

