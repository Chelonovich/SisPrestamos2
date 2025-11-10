<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $configuraciones= Configuracion::all();
        return view('admin.configuraciones.index', compact('configuraciones'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.configuraciones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // $datos = request()->all();
    // return response()->json($datos);
    $request->validate([
        'nombre' => 'required',
        'descripcion' => 'required',
        'direccion' => 'required',
        'telefono' => 'required',
        'email' => 'required',
        'logo' => 'required',
    ]);

    $configuracion = new Configuracion();
    $configuracion->nombre = $request->nombre;
    $configuracion->descripcion = $request->descripcion;
    $configuracion->direccion = $request->direccion;
    $configuracion->telefono = $request->telefono;
    $configuracion->email = $request->email;
    $configuracion->web = $request->web;
    $configuracion->moneda = $request->moneda;
    $configuracion->logo = $request->file('logo')->store('logos', 'public');
    $configuracion->save();

    return redirect()->route('admin.configuracion.index')
        ->with('mensaje', 'Se registro la configuracion de la manera correcta')
        ->with('icono', 'success');
}
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $configuracion = Configuracion::find($id);
        return view('admin.configuraciones.show', compact('configuracion'));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $configuracion = Configuracion::find($id);
        return view('admin.configuraciones.edit', compact('configuracion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'descripcion' => 'required',
            'direccion' => 'required',
            'telefono' => 'required',
            'email' => 'required',
            //'logo' => 'nullable|image|max:2048', // Validar que sea una imagen y opcional
        ]);

        $configuracion = Configuracion::find($id);
        $configuracion->nombre = $request->nombre;
        $configuracion->descripcion = $request->descripcion;
        $configuracion->direccion = $request->direccion;
        $configuracion->telefono = $request->telefono;
        $configuracion->email = $request->email;
        $configuracion->web = $request->web;
        $configuracion->moneda = $request->moneda;

        if ($request->hasFile('logo')) {
            // Eliminar el logo anterior si existe
            if ($configuracion->logo) {
                \Storage::disk('public')->delete($configuracion->logo);
            }
            // Guardar el nuevo logo
            $configuracion->logo = $request->file('logo')->store('logos', 'public');
        }

        $configuracion->save();

        return redirect()->route('admin.configuracion.index')
            ->with('mensaje', 'Se modifico la configuracion de la manera correcta')
            ->with('icono', 'success');
    }
    
        //
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $configuracion = Configuracion::find($id);
        \Storage::delete('public/'.$configuracion->logo); // Eliminar el logo del almacenamiento
        // Eliminar la configuracion
        Configuracion::destroy($id);

        return redirect()->route('admin.configuracion.index')
            ->with('mensaje', 'Se elimino la configuracion de la manera correcta')
            ->with('icono', 'success');
    }
}
