<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; // Necesario para la API

class TaskController extends Controller
{
    /**
     * Muestra la lista de tareas y el clima.
     */
    public function index()
    {
        // 1. Obtener tareas del usuario logueado, PAGINADAS (requisito obligatorio)
        // Usamos 'paginate(5)' para mostrar 5 por página.
        $tasks = Task::where('user_id', Auth::id())->paginate(5);

        // 2. Lógica de la API del Tiempo (OpenWeather)
        $weather = null;
        $userCity = Auth::user()->city; // Asumimos que el usuario guardó su ciudad

        if ($userCity) {
            $apiKey = 'd3baebd1d5bb7eb4a1671a2e1c9ec79c'; // <--- ¡¡¡PON TU API KEY DE OPENWEATHER AQUÍ!!!
            // Hacemos la petición a la API externa
           // Busca la línea 28 y cámbiala por esta:
        $response = Http::withoutVerifying()->get("https://api.openweathermap.org/data/2.5/weather?q={$userCity}&appid={$apiKey}&units=metric&lang=es");
            
            if ($response->successful()) {
                $weather = $response->json();
            }
        }

        // Enviamos las tareas y el clima a la vista
        return view('dashboard', compact('tasks', 'weather'));
    }

    /**
     * Guardar una nueva tarea.
     */
    public function store(Request $request)
    {
        // Validamos que envíen datos
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Creamos la tarea vinculada al usuario actual
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Tarea creada correctamente');
    }

    /**
     * Eliminar tarea.
     */
    public function destroy(Task $task)
    {
        // Seguridad: Solo el dueño puede borrarla
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        $task->delete();
        return redirect()->route('dashboard')->with('success', 'Tarea eliminada');
    }
    
    // Necesitamos un método extra para guardar la Ciudad del usuario
    public function updateCity(Request $request)
    {
        $user = Auth::user();
        $user->city = $request->city;
        $user->save();
        
        return redirect()->route('dashboard');
    }
}