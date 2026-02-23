<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage; /* trae como una libreria para poder eliminar cosas, que nos ayudan,  */

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $datos['empleados']= Empleado::paginate(5); /*se alamcena en la variable "empleados", almacena informacion de la base de datos, y se la paso al index, el paginate toma los primeros 5 registros */
       
        return view('empleado.index', $datos); /* le paso la varible para el qye index tenga esa informacion a mostrar */
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('empleado.create'); /* se le da al controlador la informacion de la vista */
        /* este formulario hace un envio de informacion a loi que es el STORE */
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) /* aca se va a enviar la informacion del formulario, la recibe, y prepara para que se guarde la base de datos */
    {
        //

       // $datosEmpleado = request()->all(); /* se recibe toda la informacion del formulario, se guarda en una variable */


       $campos=[

            'Nombre'=>'required|string|max:100', /* serian como patrones para validar que el usuario escriba y llene los campos correctamentes */
            'ApellidoPaterno'=>'required|string|max:100',
            'ApellidoMaterno'=>'required|string|max:100',
            'Correo'=>'required|email',
            'Foto'=>'required|max:10000|mimes:jpeg,png,jpg',


       ];

       $mensaje=[
            'required'=>'El :attribute es requerido', /* en ateribuute se reemplaza por el nombre, seria ej: el nombre es requeuirod, el correo es requeido etc */
            'Foto.required'=>'La foto es requerida'
        ];

        $this->validate($request, $campos,$mensaje); /* se unen: todo lo que se esta enviando el $request, me valide los campos $campos, y admas que meusntre los mensajes $mensaje */

       $datosEmpleado = request()->except('_token'); /* se recibe toda la informacion del formulario, se guarda en una variable, pero se excluye el token de seguridad que se genera automaticamente en los formularios de Laravel */
        
       if($request->hasFile('Foto')){ /* si el campo foto tiene una fotografia o un archivo, seria, si "el campo "Foto" tiene algo o viene con algo entonces"  */
        
       
       $datosEmpleado['Foto']=$request->file('Foto')->store('uploads','public'); /* se cambia el campo "Foto" de la variable, se utilzia el nombre del campo, y se va a insertar en public/uploads */
       /* file('Foto) es el nombre del archivo, y vamos hacer que se inserte dentro del Store('uploads', 'public') */
       
       }
       
       Empleado::insert($datosEmpleado); /*agarra el modelo de "models: Empleado" y  inserta "insert" la informacion en la base de datos, se le dice a Laravel que inserte la informacion en la tabla de empleados, y le pasamos la variable que contiene la informacion del formulario */
        
    
       // return response()->json($datosEmpleado); /*responde: se devuelve la informacion en formato JSON, para verificar que se esta recibiendo correctamente */
    
        return redirect('empleado')->with('mensaje','Empleado agregado correctamente'); /* se le aergega un mensaje, al retornar */

    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $empleado=Empleado::findOrFail($id); /* recupera la informacion del id que le mandemos, seria el registro del id */
        return view('empleado.edit', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //

         $campos=[

            'Nombre'=>'required|string|max:100', /* serian como patrones para validar que el usuario escriba y llene los campos correctamentes */
            'ApellidoPaterno'=>'required|string|max:100',
            'ApellidoMaterno'=>'required|string|max:100',
            'Correo'=>'required|email',
           


       ];

       $mensaje=[
            'required'=>'El :attribute es requerido', /* en ateribuute se reemplaza por el nombre, seria ej: el nombre es requeuirod, el correo es requeido etc */
            
        ];

        if($request->hasFile('Foto')){ /*  esto es pos si el usuario desea dejar la foto antigua y no mofidicarla, si la decide cambniar ahi si la valida*/

            $campos=[ 'Foto'=>'required|max:10000|mimes:jpeg,png,jpg'];
            $mensaje=['Foto.required'=>'La foto es requerida'];

        }

        $this->validate($request, $campos,$mensaje); 


        $datosEmpleado = request()->except(['_token', '_method']); /* el method, es el metodo PATCH */
        
        if($request->hasFile('Foto')){
             $empleado=Empleado::findOrFail($id); /* recupero la informacion del empleado por id */
            Storage::disk('public')->delete($empleado->Foto); /* borra la ruta de la foto antigua */
             $datosEmpleado['Foto']=$request->file('Foto')->store('uploads','public'); /* y aca se ingresa la ryuta de la nueva foto */
        }
        
        
        Empleado::where('id','=', $id)->update($datosEmpleado); /* vas a buscar el id, el id que te estoy pasando, y si lo encontras vas a poner lños datos del empledao actualizado */

         $empleado=Empleado::findOrFail($id);
        //return view('empleado.edit', compact('empleado')); eso se comenta, pero se puede descomentar, es solo para que me retorne de vuelta al editor

        return redirect('empleado')->with('mensaje','Empleado modificado correctamente');;


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) /* aca en los paramtros recibe el parametro que se emvia del ID a eliminar */ 
    {
        //

         $empleado=Empleado::findOrFail($id);

         

   
            if( Storage::disk('public')->delete($empleado->Foto)){
                 Empleado::destroy($id);

            }


      

       
  

       
        return redirect('empleado')->with('mensaje','Empleado borrado correctamente'); /* aca se hace la redicrreion para volver una vez borrado el registro, otra vez en la pagina que estaba, de los registros */
    }
}
