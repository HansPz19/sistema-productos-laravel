<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      @stack('css')
    <link rel="stylesheet" href="{{ asset('css/Principal/index.css') }}">




   <!-- Iconos-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <title>Document</title>
</head>
<body>
    
    

<div class="sidebar" id="sidebar">
    <button class="toggle-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <ul class="menu">

        

       <li class="{{ request()->routeIs('productos.*') ? 'active' : '' }}">
            <a href="{{ route('productos.index') }}" class="menu-link" title="Productos">
                <i class="fa-solid fa-carrot"></i><span class="text">Productos</span>
            </a>
        </li>
        <li class="{{ request()->routeIs('inventarios.*') ? 'active' : '' }}">
            <a href="{{ route('inventarios.index') }}" class="menu-link" title="Productos">
                <i class="fa-solid fa-truck"></i><span class="text">Inventario</span>
            </a>
        </li>
         <li class="{{ request()->routeIs('categorias.*') ? 'active' : '' }}">
            <a href="{{ route('categorias.index') }}" class="menu-link" title="Categoria">
                <i class="fa-solid fa-layer-group"></i><span class="text">Categoria</span>
            </a>
        </li>
         <li class="{{ request()->routeIs('platillos.*') ? 'active' : '' }}">
            <a href="{{ route('platillos.index') }}" class="menu-link" title="Platillos">
                <i class="fas fa-hamburger"></i> <span class="text">Platillos</span>
            </a>
        </li>
        
       
    </ul>
</div>

<div class="main-content" id="main-content">
    @yield('content')   
</div>


<!--stack es para que los scrips se mande para las otras vistas-->
 @stack('scripts')
<script>
    // Esta función se ejecuta cuando haces clic en el botón del menú (☰)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar'); // Obtenemos el sidebar
        const contenido = document.getElementById('main-content'); // Obtenemos el contenido principal

        // Alternamos (agregamos o quitamos) las clases CSS que colapsan o expanden el sidebar
        sidebar.classList.toggle('collapsed');
        contenido.classList.toggle('expand');

        // Verificamos si el sidebar está colapsado actualmente
        const isCollapsed = sidebar.classList.contains('collapsed');

        // Guardamos ese estado en localStorage para que se mantenga en futuras páginas o recargas
        localStorage.setItem('sidebarCollapsed', isCollapsed ? 'true' : 'false');
    }

    // Esta parte se ejecuta automáticamente cuando se carga la página
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar'); // Referencia al sidebar
        const contenido = document.getElementById('main-content'); // Referencia al contenido

        // Obtenemos el valor guardado anteriormente en localStorage
        const collapsed = localStorage.getItem('sidebarCollapsed');

        // Si el valor es 'true', significa que el usuario colapsó el sidebar antes
        if (collapsed === 'true') {
            sidebar.classList.add('collapsed'); // Aplicamos la clase para colapsar el sidebar
            contenido.classList.add('expand');  // Ajustamos el contenido para ocupar más espacio
        }
    });
</script>

   

</body>
</html>