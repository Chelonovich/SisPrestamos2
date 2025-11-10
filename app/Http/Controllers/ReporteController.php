<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prestamo;
use App\Models\Equipo;
use App\Models\User;
use Illuminate\Validation\Rule; // Importación necesaria para la validación condicional

class ReporteController extends Controller
{
    /**
     * Muestra la vista de inicio del módulo de reportes.
     */
    public function index()
    {
        // Se necesitan para los filtros de la sección D
        $usuarios = User::orderBy('name')->get();
        $equipos = Equipo::orderBy('nombre')->get();

        return view('admin.reportes.index', compact('usuarios', 'equipos'));
    }

    // =========================================================
    // REPORTE A: Préstamos Pendientes (Solo estado != 'devuelto')
    // =========================================================
    public function pendientes()
    {
        $prestamos = Prestamo::with('equipo', 'usuario')
            ->where('estado', '!=', 'devuelto')
            ->orderBy('fecha_devolucion_programada')
            ->get();
            
        $titulo = "Reporte de Préstamos Pendientes";
        $tipo = "pendientes";

        return view('admin.reportes.tabla', compact('prestamos', 'titulo', 'tipo'));
    }

    // =========================================================
    // REPORTE B: Histórico Completo de Préstamos (Todos los estados)
    // =========================================================
    public function historico()
    {
        $prestamos = Prestamo::with('equipo', 'usuario')
            ->orderByDesc('fecha_prestamo')
            ->get();
            
        $titulo = "Reporte Histórico Completo de Préstamos";
        $tipo = "historico";

        return view('admin.reportes.tabla', compact('prestamos', 'titulo', 'tipo'));
    }

    // =========================================================
    // REPORTE D: Préstamos por Filtro (Usuario y/o Equipo)
    // =========================================================
    public function filtrar(Request $request)
{
    // Obtener los parámetros del formulario
    $userId = $request->input('user_id');
    $equipoId = $request->input('equipo_id');
    
    // Opcional: Validar que los campos existan (aunque la validación compleja no es necesaria)
    $request->validate([
        'user_id' => 'required',
        'equipo_id' => 'required',
    ]);


    $query = Prestamo::with('equipo', 'usuario');
    
    // 2. Aplicar Filtro por Usuario
    // *** CORRECCIÓN CLAVE: Usamos 'usuario_id' que es la columna REAL de tu tabla ***
    if ($userId !== 'all') {
        $query->where('usuario_id', $userId); 
    }
    
    // 3. Aplicar Filtro por Equipo
    if ($equipoId !== 'all') {
        $query->where('equipo_id', $equipoId);
    }

    $prestamos = $query->orderByDesc('fecha_prestamo')->get();
    
    $titulo = "Reporte de Préstamos Filtrado";
    $tipo = "filtrado";

    // Retornamos a la vista de la tabla
    return view('admin.reportes.tabla', compact('prestamos', 'titulo', 'tipo'));
}
}