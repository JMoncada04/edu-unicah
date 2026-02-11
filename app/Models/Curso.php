<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alumno_Curso;

class Curso extends Model
{
    public function alumnos()
    {
        return $this->belongsTo(Alumno_Curso::class);
    }
}
