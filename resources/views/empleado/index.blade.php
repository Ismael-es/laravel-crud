@extends('layouts.app')

@section('content')
<div class="container">




@if(Session::has('mensaje')) <!-- si hay un mensaje -->
<div class="alert alert-success alert-dismissible" role="alert ">
{{Session::get('mensaje')}} <!-- entonmces muestra el mensaje -->
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif







<a href="{{ url('empleado/create') }}" class="btn btn-success" >Registrar nuevo empleado</a>
<br>
<br>
<table class="table table-light">
    <thead class="thead-light">
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nombre</th>
            <th>ApellidoPaterno</th>
            <th>ApellidoMaterno</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

        @foreach ( $empleados as $empleado) <!-- $empleados viene de EmpleadoController de esta variable:  $datos['empleados']= Empleado::paginate(5); -->
       
        <tr>
            <td>{{ $empleado->id }}</td>
            <td>
            <img class="img-thumbnail img-fluid" src=" {{ asset('storage').'/'.$empleado->Foto }} " width="100" alt="">    <!-- accede a storage, y te imprima la imagen que esta en la ruta donde esta Foto -->

          

            </td>
            <td>{{ $empleado->Nombre }}</td>
            <td>{{ $empleado->ApellidoPaterno }}</td>
            <td>{{ $empleado->ApellidoMaterno }}</td>
            <td>{{ $empleado->Correo}}</td>
            <td>
            <a href="{{ url('/empleado/'.$empleado->id.'/edit') }}" class="btn btn-warning"> <!-- esto es asi: vas a enviar esta informacion a "empleado", con el id, pero la instruiccion es el EDIT, se va a mostrar el formulario de edit -->
                Editar
            </a>    
             | 
                
            
                <form action="{{ url('/empleado/'.$empleado->id) }}" class="d-inline" method="post"> <!-- aca le paso el el id del empleado que quiero borrar -->
                    @csrf
                    {{method_field('DELETE')}} <!-- esto se usa siemrpe para eliminar un registro, que te acepte ese borrado que esta en el EmpleadoaController, en el metodo destroy() -->
                    <input class="btn btn-danger" type="submit" onclick="return confirm('quieres borrar?')" value="borrar">

                </form>
                
        
        
            </td>
        </tr>

        @endforeach

      
    </tbody>
</table>

{!! $empleados->links() !!}

</div>

@endsection 