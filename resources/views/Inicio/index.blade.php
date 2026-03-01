@extends('Principal.sidebar')


    <link rel="stylesheet" href="{{ asset('css/Productos/indexProductos.css') }}">
 

@section('content')
    <h2>Hola!</h2>
    <h3>Bienvenido a Resturant</h3>
    <div class="btn_div">
        <a href="{{ route('productos.create') }}" style="text-decoration:none;">
            <h2>¿Que necesitar realizar?</h2>
        </a>
    </div>

   
    </div>
@endsection


@push('scripts')


<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


@endpush

