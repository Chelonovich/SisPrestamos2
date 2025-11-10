<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role as SpatieRole;
use Illuminate\Support\Facades\Validator;

class UsuarioController extends Controller
{
    /**
     * Muestra una lista de usuarios ordenados del más reciente al más antiguo.
     */
    public function index()
    {
        // CAMBIO AQUÍ: Usamos orderBy('created_at', 'desc') para mostrar el último usuario registrado primero
        $usuarios = User::orderBy('created_at', 'desc')->get();
        
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = SpatieRole::all();
        return view('admin.usuarios.create', compact('roles'));
    }

    public function store(Request $request)
    {
        // REMOVER ESTA LÍNEA DESPUÉS DEL DEBUGGING:
        // dd($request->all());
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'telefono' => 'required|string|max:20',
            'rol_id' => 'required|exists:roles,name',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Por favor, revise los errores en el formulario.');
        }
        
        try {
            // Creación del usuario
            $usuario = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                'telefono' => $request->input('telefono'),
            ]);
            
            // Asigna el rol al usuario
            $usuario->assignRole($request->input('rol_id'));
            
            // Redirección con mensaje de éxito para SweetAlert2
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario creado exitosamente')
                ->with('message', 'El usuario "' . $request->input('name') . '" ha sido registrado correctamente.')
                ->with('icon', 'success');
                
        } catch (\Exception $e) {
            // Error al crear usuario
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear el usuario')
                ->with('message', 'Ocurrió un error: ' . $e->getMessage())
                ->with('icon', 'error');
        }
    }

    public function show(string $id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.usuarios.show', compact('usuario'));
    }

    public function edit(string $id)
    {
        $usuario = User::findOrFail($id);
        $roles = SpatieRole::all();
        return view('admin.usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'telefono' => 'required|string|max:20',
            'rol_id' => 'required|exists:roles,name',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Por favor, revise los errores en el formulario.');
        }

        try {
            $usuario = User::findOrFail($id);
            
            $updateData = [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'telefono' => $request->input('telefono'),
            ];
            
            // Solo actualizar contraseña si se proporciona
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->input('password'));
            }
            
            $usuario->update($updateData);
            $usuario->syncRoles($request->input('rol_id'));
            
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario actualizado exitosamente')
                ->with('message', 'Los datos del usuario "' . $request->input('name') . '" han sido actualizados.')
                ->with('icon', 'success');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar el usuario')
                ->with('message', 'Ocurrió un error: ' . $e->getMessage())
                ->with('icon', 'error');
        }
    }

    public function destroy(string $id)
    {
        try {
            $usuario = User::findOrFail($id);
            $nombreUsuario = $usuario->name;
            $usuario->delete();
            
            return redirect()->route('admin.usuarios.index')
                ->with('success', 'Usuario eliminado exitosamente')
                ->with('message', 'Se eliminó el usuario de manera correcta')
                ->with('icon', 'success');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el usuario')
                ->with('message', 'Ocurrió un error: ' . $e->getMessage())
                ->with('icon', 'error');
        }
    }
}