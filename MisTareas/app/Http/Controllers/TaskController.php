<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; 

class TaskController extends Controller
{
    /**
     * Muestra la lista de tareas y el clima.
     */
    public function index()
    {
        
        $tasks = Task::where('user_id', Auth::id())->paginate(5);

       
        $weather = null;
        $userCity = Auth::user()->city; 

        if ($userCity) {
            $apiKey = 'd3baebd1d5bb7eb4a1671a2e1c9ec79c';
         
        $response = Http::withoutVerifying()->get("https://api.openweathermap.org/data/2.5/weather?q={$userCity}&appid={$apiKey}&units=metric&lang=es");
            
            if ($response->successful()) {
                $weather = $response->json();
            }
        }

        return view('dashboard', compact('tasks', 'weather'));
    }

    /**
     * Guardar una nueva tarea.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

       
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
       
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        $task->delete();
        return redirect()->route('dashboard')->with('success', 'Tarea eliminada');
    }
    
   
    public function updateCity(Request $request)
    {
        $user = Auth::user();
        $user->city = $request->city;
        $user->save();
        
        return redirect()->route('dashboard');
    }
}