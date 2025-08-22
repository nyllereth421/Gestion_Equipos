<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jugador extends Model
{
    protected $table = 'jugadores';
    protected $fillable = [
    'nombre', 
    'apellido', 
    'fechanacimiento', 
    'nacionalidad',
    'posicion',
    'numerocamiseta',
    'fechacontratacion', 
    'salario',
    'equipo_id'
    ];



    public function Equipo()
    {
        return $this->belongsTo(Equipo::class,'equipo_id');

    }


}

