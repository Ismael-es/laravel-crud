@extends('layouts.app')

@section('content')
<div class="container">

<form action="{{ url('/empleado') }}" method="post" enctype="multipart/form-data"> <!-- se le da la direccion a donde se va a enviar la informacion del formulario, en este caso al metodo STORE del controlador de empleado, se especifica el metodo POST para enviar la informacion, y se especifica el tipo de codificacion para enviar archivos -->
    @csrf <!-- esto es para proteger el formulario contra ataques de tipo CSRF, es decir, ataques que intentan enviar informacion maliciosa a traves del formulario -->
    @include('empleado.form', ['modo'=>'crear']);
   

</form>

</div>

@endsection