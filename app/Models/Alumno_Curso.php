<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Curso;
use App\Models\Alumno;

class Alumno_Curso extends Model
{
    public function cursos(){
        return $this->belongsToMany(Curso::class);
    }

    public function alumnos(){
        return $this->belongsToMany(Alumno::class);
    }
}
