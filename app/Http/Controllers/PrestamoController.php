<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Equipo;
use App\Models\User; // Asegúrate de tener el modelo de usuario
use Illuminate\Http\Request;
use Carbon\Carbon;
use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;

class PrestamoController extends Controller
{
    public function index()
    {
        $prestamos = Prestamo::with(['equipo', 'usuario'])
        ->orderBy('fecha_prestamo', 'desc') // <-- CAMBIO REALIZADO AQUÍ
        ->get();
        return view('admin.prestamos.index', compact('prestamos'));
    }

    public function create()
    {
        $equipos = Equipo::where('estado', 'disponible')->get();
        $usuarios = User::all();
        return view('admin.prestamos.create', compact('equipos', 'usuarios'));
    }

    public function store(Request $request)
    {
        // Validación de datos
        $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'usuario_id' => 'required|exists:users,id',
            'fecha_devolucion_programada' => 'required|date|after:now',
        ]);

        $fecha_prestamo = Carbon::now();

        $prestamo = Prestamo::create([
            'equipo_id' => $request->equipo_id,
            'usuario_id' => $request->usuario_id,
            'fecha_prestamo' => $fecha_prestamo,
            'fecha_devolucion_programada' => $request->fecha_devolucion_programada,
        ]);

        $equipo = Equipo::find($request->equipo_id);
        $equipo->update(['estado' => 'prestado']);

        // Crear el evento de Google Calendar
        // Inicia el cliente de Google.
        $client = new Google_Client();
        // Carga las credenciales (ID y secreto) desde el archivo JSON.
        $client->setAuthConfig(storage_path('app/credentials.json'));
        // Establece el token de acceso desde la sesión para autenticar las solicitudes.
        $client->setAccessToken(session('google_calendar_token'));
        // Crea una instancia del servicio de Google Calendar.
        $service = new Google_Service_Calendar($client);

        // Formatear las fechas en formato ISO 8601 y agregar la zona horaria
        $startDateTime = Carbon::parse($fecha_prestamo)->toIso8601String();
        $endDateTime = Carbon::parse($request->fecha_devolucion_programada)->toIso8601String();

        // Crea un nuevo objeto de evento del calendario.
        $evento = new Google_Service_Calendar_Event([
            'summary' => 'Devolución de: ' . $equipo->nombre,
            'description' => 'Préstamo a cargo de: ' . $prestamo->usuario->name,
            'start' => [
                'dateTime' => $startDateTime,
                'timeZone' => 'America/La_Paz', // O la zona horaria que corresponda
            ],
            'end' => [
                'dateTime' => $endDateTime,
                'timeZone' => 'America/La_Paz', // O la zona horaria que corresponda
            ],
        ]);

        // Inserta el evento en el calendario principal ('primary').
        $eventoCreado = $service->events->insert('primary', $evento);
        // Almacena el ID del evento creado por Google en la base de datos.
        $prestamo->update(['google_event_id' => $eventoCreado->id]);

        return redirect()->route('prestamos.index')->with('success', 'Préstamo y evento de calendario creados.');
    }
}