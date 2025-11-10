<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = SpatieRole::all();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validación manual para manejar errores con nuestro sistema de mensajes
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:roles,name',
        ], [
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.string' => 'El nombre del rol debe ser texto.',
            'name.max' => 'El nombre del rol no puede tener más de 255 caracteres.',
            'name.unique' => 'Ya existe un rol con este nombre. Por favor, elija otro nombre.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('mensaje', $validator->errors()->first())
                ->with('icono', 'error')
                ->withInput();
        }

        try {
            $role = SpatieRole::create(['name' => $request->name]);

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se registró el rol de manera correcta')
                ->with('icono', 'success');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('mensaje', 'Error al crear el rol: ' . $e->getMessage())
                ->with('icono', 'error')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $role = SpatieRole::findOrFail($id);
        return view('admin.roles.show', compact('role'));
    }
    /**
     * Show the form for assigning roles to users.
     */
    public function asignar_roles($id)
    {
        $role = SpatieRole::findOrFail($id);

        $permisos = Permission::all()->groupBy(function ($permiso) {
            if (stripos($permiso->name, 'configuracion.') !== false) {
                return 'Configuración';
            } elseif (stripos($permiso->name, 'roles.') !== false) {
                return 'Roles';
            } elseif (stripos($permiso->name, 'usuarios.') !== false) {
                return 'Usuarios';
            } elseif (stripos($permiso->name, 'prestamos.') !== false) {
                return 'Préstamos';
            } elseif (stripos($permiso->name, 'devoluciones.') !== false) {
                return 'Devoluciones';
            } elseif (stripos($permiso->name, 'equipos.') !== false) {
                return 'Equipos';
            } elseif (stripos($permiso->name, 'notificaciones.') !== false) {
                return 'Notificaciones';
            } elseif (stripos($permiso->name, 'reportes.') !== false) {
                return 'Reportes';
            } else {
                return 'Otros';
            }
        });

        return view('admin.roles.asignar', compact('role', 'permisos'));
    }

    public function update_asignar(Request $request, $id)
    {
        $role = SpatieRole::findOrFail($id);

        $role->permissions()->sync($request->input('permisos'));
        
        return redirect()->route('admin.roles.index')
            ->with('mensaje', 'Se actualizaron los permisos del rol de manera correcta')
            ->with('icono', 'success');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role = SpatieRole::findOrFail($id);
        return view('admin.roles.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validación manual para manejar errores con nuestro sistema de mensajes
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
        ], [
            'name.required' => 'El nombre del rol es obligatorio.',
            'name.string' => 'El nombre del rol debe ser texto.',
            'name.max' => 'El nombre del rol no puede tener más de 255 caracteres.',
            'name.unique' => 'Ya existe un rol con este nombre. Por favor, elija otro nombre.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->with('mensaje', $validator->errors()->first())
                ->with('icono', 'error')
                ->withInput();
        }

        try {
            $role = SpatieRole::findOrFail($id);
            $role->update(['name' => $request->name]);

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se actualizó el rol de manera correcta')
                ->with('icono', 'success');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('mensaje', 'Error al actualizar el rol: ' . $e->getMessage())
                ->with('icono', 'error')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $role = SpatieRole::findOrFail($id);
            
            // Verificar si el rol tiene usuarios asignados
            if ($role->users()->count() > 0) {
                return redirect()->route('admin.roles.index')
                    ->with('mensaje', 'No se puede eliminar el rol porque tiene usuarios asignados')
                    ->with('icono', 'warning');
            }

            $role->delete();

            return redirect()->route('admin.roles.index')
                ->with('mensaje', 'Se eliminó el rol de manera correcta')
                ->with('icono', 'success');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('mensaje', 'Error al eliminar el rol: ' . $e->getMessage())
                ->with('icono', 'error');
        }
    }
}