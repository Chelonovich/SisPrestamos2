<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Muestra una lista de todos los equipos.
     */
    public function index()
    {
        $equipos = Equipo::all();
        return view('admin.equipos.index', compact('equipos'));
    }

    /**
     * Muestra el formulario para crear un nuevo equipo.
     */
    public function create()
    {
        return view('admin.equipos.create');
    }

    /**
     * Almacena un equipo recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo_inventario' => 'required|string|unique:equipos,codigo_inventario|max:255',
        ]);

        Equipo::create([
            'nombre' => $request->nombre,
            'codigo_inventario' => $request->codigo_inventario,
            'estado' => 'disponible', // Estado inicial por defecto
        ]);

        return redirect()->route('equipos.index')->with('success', 'Equipo registrado exitosamente.');
        
    }

    /**
     * Muestra los detalles de un equipo específico.
     */
    public function show(Equipo $equipo)
    {
        return view('admin.equipos.show', compact('equipo'));
    }

    /**
     * Muestra el formulario para editar un equipo.
     */
    public function edit(Equipo $equipo)
    {
        return view('admin.equipos.edit', compact('equipo'));
    }

    /**
     * Actualiza un equipo en la base de datos.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo_inventario' => 'required|string|unique:equipos,codigo_inventario,' . $equipo->id . '|max:255',
            'estado' => 'required|in:disponible,prestado,mantenimiento', // Asegúrate de que el estado sea válido
        ]);

        $equipo->update([
            'nombre' => $request->nombre,
            'codigo_inventario' => $request->codigo_inventario,
            'estado' => $request->estado,
        ]);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado exitosamente.');
    }

    /**
     * Elimina un equipo de la base de datos.
     */
    public function destroy(Equipo $equipo)
    {
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado exitosamente.');
    }
}