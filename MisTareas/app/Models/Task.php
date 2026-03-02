<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <--- AÑADE ESTA LÍNEA
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'user_id'];

    // Relación: Una tarea pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}