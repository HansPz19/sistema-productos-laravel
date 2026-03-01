@extends('Principal.sidebar')
<link rel="stylesheet" href="{{ asset('css/Productos/createProductos.css') }}">

@section('content')
    <h2>CREAR PRODUCTO</h2>

    <div class="btn_div">
        <a href="{{ route('productos.index') }}" style="text-decoration:none;">
            <button class="btnIngresar">Volver a Productos</button>
        </a>
    </div>

    <div class="table-container">
        <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="formulario-producto">
            @csrf

            <div class="form-group">
                <label for="nombre">Nombre del producto:</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="categoria">Categoría:</label>
                <select name="categoria_id" id="categoria" class="form-control" required>
                <option value="">Seleccione una categoría</option>    
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}">
                        {{ $categoria->nombre }}</option>
                @endforeach
                    
                    
                    <!-- Puedes cargar dinámicamente categorías desde base de datos también -->
                </select>
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="4" required></textarea>
            </div>

                    <div class="form-group">
                <label for="imagen">Imagen del producto:</label>
                <input type="file" name="imagen" id="imagen" class="form-control-file" accept="image/*" required onchange="mostrarVistaPrevia(event)">
            </div>

            <!-- Contenedor donde se mostrará la vista previa -->
            <div class="form-group mt-3">
                <label>Vista previa:</label>
                <img id="vista-previa" src="#" alt="Vista previa de la imagen" style="max-width: 300px; display: none; border: 1px solid #ccc; padding: 5px;">
            </div>

            <div class="form-group">
                <button type="submit" class="btnIngresar">Guardar Producto</button>
            </div>
        </form>
    </div>

        <script>
        const inputImagen = document.getElementById('imagen');
        const vistaPrevia = document.getElementById('vista-previa');
        const contenedor = document.getElementById('contenedorUpload');

        function mostrarVistaPrevia(event) {
            const archivo = event.target.files[0];

            if (archivo) {
                const lector = new FileReader();
                lector.onload = function(e) {
                    vistaPrevia.src = e.target.result;
                    vistaPrevia.style.display = 'block';
                    contenedor.classList.add('con-imagen');
                }
                lector.readAsDataURL(archivo);
            }
        }
        //  clic en la imagen, abre el selector otra vez
        vistaPrevia.addEventListener('click', () => {
            inputImagen.click();
        });
        </script>

@endsection

