<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alumno_Curso;
use App\Models\Curso;

class Alumno extends Model
{
    public function cursos(){
        return $this->belongsTo(Alumno_Curso::class);
    }

    public function carrera(){
        return $this->belongsToMany(Carrera::class);
    }
}
