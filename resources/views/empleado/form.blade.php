
<h1>{{$modo}} empleado</h1>

@if(count($errors)>0)

   <div class="alert alert-danger" role="alert">
    <ul>

    
        @foreach($errors->all() as $error) <!-- con un for each voy recorriendo los errores, trame todo los erroes all() y me los mostras de uno en uno -->
         <li> {{$error}} </li>
        @endforeach

    </ul>
    </div>

 

@endif

    <div class="form-group">
      <label for="Nombre">Nombre</label> <br>
      <input type="text" class="form-control" name="Nombre" value="{{$empleado->Nombre ?? old('Nombre') }} "  id="Nombre"> <br>

    </div>

    <div class="form-group">

    <label for="ApellidoPaterno">Apellido Paterno</label> <br>
    <input type="text" name="ApellidoPaterno" class="form-control" value="{{ $empleado->ApellidoPaterno ?? old('ApellidoPaterno') }}" id="ApellidoPaterno"> <br>
    
    </div>


   <div class="form-group">
    <label for="ApellidoMaterno">Apellido Materno</label> <br>
    <input type="text" name="ApellidoMaterno" class="form-control" value="{{ $empleado->ApellidoMaterno ?? old('ApellidoMaterno') }}" id="ApellidoMaterno"> <br>

     </div>

    <div class="form-group">
      <label for="Correo">Correo</label> <br>
      <input type="text" name="Correo" class="form-control" value="{{$empleado->Correo ?? old('Correo') }}" id="Correo"> <br>

    </div>

    <div class="form-group">
    <label for="Foto"></label> <br>

   @if(isset($empleado->Foto))
     <img class="img-thumbnail img-fluid" src=" {{ asset('storage').'/'.$empleado->Foto }}"  width="100" alt="">
   @endif
    <input type="file" name="Foto"  class="form-control"  value="{{$empleado->Foto ?? '' }}" id="Foto"> <br>

    </div>


    
    <input class="btn btn-success" type="submit" value="{{$modo}} datos">


    <a class="btn btn-primary" href="{{ url('empleado/') }}">Regresar</a>