<?php

namespace App\Http\Controllers;

use Google_Client;
use Google_Service_Calendar;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GoogleCalendarController extends Controller
{
    /**
     * Redirige al usuario a la página de autenticación de Google.
     *
     * Este método inicializa el cliente de Google, configura las credenciales
     * y permisos (scopes) necesarios para acceder al calendario, y luego
     * genera la URL de autenticación a la que el usuario será enviado.
     */
    public function redirectToGoogle()
    {
        // Crea una nueva instancia del cliente de Google.
        $client = new Google_Client();
        
        // Carga las credenciales (ID y secreto de cliente) desde el archivo JSON.
        $client->setAuthConfig(storage_path('app/credentials.json'));
        
        // Establece la URL de redirección a la que Google enviará al usuario
        // después de la autenticación. Esta URL debe coincidir con la configurada
        // en la Consola de Google Cloud.
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        
        // Solicita permiso para acceder al calendario del usuario.
        $client->addScope(\Google_Service_Calendar::CALENDAR);
        
        // Habilita el modo 'offline' para obtener un token de refresco.
        // Esto permite a la aplicación obtener nuevos tokens de acceso
        // incluso cuando el usuario no está en línea.
        $client->setAccessType('offline');
        
        // Fuerza a Google a solicitar al usuario que seleccione la cuenta
        // y dé su consentimiento cada vez que se ejecute la autenticación.
        // Es útil durante el desarrollo.
        $client->setPrompt('select_account consent');

        // Redirige al navegador del usuario a la URL de autenticación de Google.
        return redirect()->to($client->createAuthUrl());
    }

    /**
     * Maneja la respuesta de la autenticación de Google.
     *
     * Este método recibe el código de autorización de Google, lo usa para
     * obtener los tokens de acceso y refresco, y los almacena en la sesión
     * de la aplicación.
     */
    public function handleGoogleCallback(Request $request)
    {
        // Crea una nueva instancia del cliente de Google.
        $client = new Google_Client();
        
        // Carga las credenciales.
        $client->setAuthConfig(storage_path('app/credentials.json'));
        
        // Establece la URL de redirección, debe ser la misma que en el método `redirectToGoogle`.
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        // Usa el código de autorización recibido en la URL para obtener un token.
        // Este token incluye el token de acceso (para las solicitudes a la API)
        // y, si se solicita, el token de refresco.
        $token = $client->fetchAccessTokenWithAuthCode($request->get('code'));
        
        // Almacena el token en la sesión. Idealmente, también se debería
        // guardar el token de refresco en la base de datos para uso futuro.
        session(['google_calendar_token' => $token]);

        // Redirige al usuario a la página de inicio (dashboard) de la aplicación
        // con un mensaje de éxito.
        return redirect()->route('admin.index')->with('status', 'Conexión con Google Calendar exitosa.');
    }
}