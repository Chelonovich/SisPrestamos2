<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Google_Client;
use Google_Service_Calendar;

class DevolucionController extends Controller
{
    public function index()
    {
        // Carga todos los préstamos que NO están en estado 'devuelto'.
        // Esto incluirá tanto los que vencen pronto (activos) como los que ya están atrasados.
        $prestamosActivos = Prestamo::where('estado', '!=', 'devuelto') 
                                    ->with(['equipo', 'usuario'])
                                    // Ordena por la fecha de devolución programada para ver los más urgentes/atrasados primero
                                    ->orderBy('fecha_devolucion_programada', 'asc') 
                                    ->get();

        return view('admin.devoluciones.index', compact('prestamosActivos'));
    }

    public function devolver(Request $request, Prestamo $prestamo)
    {
        $prestamo->update([
            'estado' => 'devuelto',
            'fecha_devolucion_real' => Carbon::now(),
        ]);

        $prestamo->equipo->update(['estado' => 'disponible']);
        
        // Eliminar el evento de Google Calendar
        if ($prestamo->google_event_id) {
            $client = new Google_Client();
            $client->setAuthConfig(storage_path('app/credentials.json'));
            $client->setAccessToken(session('google_calendar_token'));
            $service = new Google_Service_Calendar($client);

            try {
                $service->events->delete('primary', $prestamo->google_event_id);
            } catch (\Exception $e) {
                // Manejar error si el evento ya no existe
            }
        }

        return redirect()->back()->with('success', 'Equipo devuelto correctamente.');
    }
}