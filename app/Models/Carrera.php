<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Alumno;

class Carrera extends Model
{
public function alumno(){
    return $this->belongsTo(Alumno::class);
}
}
