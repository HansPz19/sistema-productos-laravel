<h2>Nueva Categoría</h2>

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf

    <label>Nombre</label>
    <input type="text" name="nombre" required>

    <label>Descripción</label>
    <textarea name="descripcion"></textarea>

    <br><br>

    <button type="submit">Guardar</button>
</form>