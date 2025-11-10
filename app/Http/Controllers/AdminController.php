<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;

class AdminController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
{
    $equipos = Equipo::orderBy('nombre')->get();

    $counts = [
        'disponible' => Equipo::where('estado', 'disponible')->count(),
        'prestado' => Equipo::where('estado', 'prestado')->count(),
        'mantenimiento' => Equipo::where('estado', 'mantenimiento')->count(),
        'total' => Equipo::count(),
    ];

    return view('admin.index', compact('equipos', 'counts'));
}
}
