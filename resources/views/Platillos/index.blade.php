@extends('Principal.sidebar')

@section('content')

<link rel="stylesheet" href="{{ asset('css/Platillos/index.css') }}">

<h2>Platillos!</h2>

<div class="Container">

    <!-- BOTÓN AGREGAR -->
    <div class="agregarPlatillo" id="btnPlatillo">
        <h3>
            <i class="fa-solid fa-plus fa-3x"></i>
        </h3>
    </div>

</div>

<!-- MODAL -->
<div class="modalPlatillo" id="modalPlatillo">

    <div class="contenidoModal">

        <span class="cerrarModal" id="cerrarModal">&times;</span>

        <h2>Nuevo Platillo</h2>

        <input type="text" placeholder="Nombre del platillo">

        <button>Guardar</button>

    </div>

</div>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const btnPlatillo = document.getElementById('btnPlatillo');
    const modalPlatillo = document.getElementById('modalPlatillo');
    const cerrarModal = document.getElementById('cerrarModal');

    // ABRIR
    btnPlatillo.addEventListener('click', () => {
        modalPlatillo.style.display = 'flex';
    });

    // CERRAR
    cerrarModal.addEventListener('click', () => {
        modalPlatillo.style.display = 'none';
    });

    // CLICK AFUERA
    window.addEventListener('click', (e) => {
        if(e.target === modalPlatillo){
            modalPlatillo.style.display = 'none';
        }
    });

});

</script>

@endpush