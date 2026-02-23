@extends('layouts.app')

@section('content')
<div class="container">

<form action="{{ url('/empleado/'.$empleado->id) }}" method="post" enctype="multipart/form-data">
@csrf
{{method_field('PATCH')}} <!-- esta sienedo uso del patch y va al UPTDATE de EmpleadoController, a esa funcion de update -->
@include('empleado.form',['modo'=>'editar']);

</form>

</div>

@endsection

