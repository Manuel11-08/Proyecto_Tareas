<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TACTICAL DASHBOARD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #050505 !important; color: #e0e0e0 !important; font-family: 'Space Mono', monospace; }
        input, textarea { background-color: #000 !important; color: #00ff41 !important; border: 1px solid #333 !important; }
        input:focus { border-color: #00ff41 !important; outline: none; }
        .neon-text { color: #00ff41; text-shadow: 0 0 5px rgba(0, 255, 65, 0.5); }
        .neon-border { border: 1px solid #00ff41; box-shadow: 0 0 10px rgba(0, 255, 65, 0.2); }
    </style>
</head>
<body class="p-4 md:p-8">
    
    <div class="max-w-7xl mx-auto space-y-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-zinc-800 pb-6 gap-4">
            <div>
                <h1 class="text-4xl font-black neon-text tracking-tighter">> TACTICAL_DASHBOARD</h1>
                <p class="text-xs text-zinc-500 mt-1">SISTEMA OPERATIVO DE TAREAS v2.0 // USUARIO: {{ Auth::user()->name }}</p>
            </div>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-[10px] border border-zinc-700 px-3 py-1 hover:bg-red-900 hover:text-white transition uppercase">
                    Cerrar_Sesión
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="bg-zinc-950 p-6 rounded-lg border border-zinc-800 shadow-2xl">
                <h2 class="text-xs font-bold text-zinc-500 uppercase tracking-[0.2em] mb-6 border-l-2 border-[#00ff41] pl-3">
                    [ MONITOR_ENTORNO ]
                </h2>

                <form action="{{ route('profile.city') }}" method="POST" class="flex gap-2 mb-8">
                    @csrf
                    <input type="text" name="city" value="{{ Auth::user()->city }}" placeholder="CIUDAD..." 
                           class="w-full p-3 text-sm rounded uppercase">
                    <button type="submit" class="bg-zinc-800 p-3 hover:bg-[#00ff41] hover:text-black transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>

                @if($weather)
                    <div class="bg-black/50 p-6 rounded border border-zinc-900 flex flex-col items-center">
                        <img src="http://openweathermap.org/img/wn/{{ $weather['weather'][0]['icon'] }}@4x.png" class="w-32 h-32 -my-8 brightness-125 shadow-inner">
                        <div class="text-6xl font-black text-white my-4">{{ round($weather['main']['temp']) }}°C</div>
                        <div class="text-[#00ff41] text-xs font-bold uppercase tracking-widest">{{ $weather['name'] }} // {{ $weather['weather'][0]['description'] }}</div>
                        
                        @if($weather['weather'][0]['id'] < 700)
                            <div class="mt-6 w-full p-4 bg-red-900/20 border border-red-500 text-red-500 text-[10px] font-bold uppercase animate-pulse">
                                ⚠️ ADVERTENCIA: CONDICIONES CRÍTICAS DETECTADAS
                            </div>
                        @endif
                    </div>
                @else
                    <div class="py-12 text-center border border-dashed border-zinc-800 text-zinc-700 text-[10px]">
                        ESPERANDO DATOS DE SATÉLITE...
                    </div>
                @endif
            </div>

            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-zinc-950 p-8 rounded-lg border border-zinc-800 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-2 text-[8px] text-zinc-800 font-mono">ID_GEN: {{ rand(1000,9999) }}</div>
                    
                    <h2 class="text-xs font-bold text-zinc-500 uppercase tracking-[0.2em] mb-6 border-l-2 border-[#00ff41] pl-3">
                        [ INICIALIZAR_OBJETIVO ]
                    </h2>

                    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="text" name="title" placeholder="TÍTULO_DEL_OBJETIVO..." required
                               class="w-full p-4 font-bold text-lg uppercase tracking-tighter">
                        
                        <textarea name="description" placeholder="PARÁMETROS_DETALLADOS..." rows="3" required
                                  class="w-full p-4 text-sm"></textarea>

                        <div class="flex justify-end">
                            <button type="submit" class="neon-border bg-black text-[#00ff41] hover:bg-[#00ff41] hover:text-black font-black uppercase tracking-widest text-xs px-12 py-4 transition-all duration-300">
                                GUARDAR_OBJETIVO_SISTEMA
                            </button>
                        </div>
                    </form>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-end border-b border-zinc-800 pb-2">
                        <h3 class="text-sm font-bold text-white uppercase italic">OBJETIVOS_ACTIVOS</h3>
                        <span class="text-[10px] text-zinc-600 font-mono italic">COUNT_{{ $tasks->total() }}</span>
                    </div>

                    @forelse($tasks as $task)
                        <div class="bg-zinc-950 border border-zinc-900 p-5 rounded hover:border-[#00ff41]/50 transition group flex justify-between items-center">
                            <div class="space-y-2">
                                <div class="flex items-center gap-3">
                                    <span class="text-[#00ff41] text-xs font-bold">>></span>
                                    <h4 class="text-white font-bold text-xl uppercase tracking-tighter">{{ $task->title }}</h4>
                                </div>
                                <p class="text-zinc-500 text-sm pl-7">{{ $task->description }}</p>
                                <p class="text-[9px] text-zinc-700 font-mono pl-7 uppercase">REGISTRADO: {{ $task->created_at->format('d/m/Y - H:i') }}</p>
                            </div>
                            
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-zinc-800 hover:text-red-500 p-2 transition">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="py-20 text-center bg-zinc-950 border border-zinc-900 rounded">
                            <p class="text-zinc-700 text-xs font-mono">[ SIN_OBJETIVOS_ASIGNADOS ]</p>
                        </div>
                    @endforelse

                    <div class="pt-4">
                        {{ $tasks->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>