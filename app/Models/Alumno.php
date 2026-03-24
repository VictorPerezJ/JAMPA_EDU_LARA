<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $table = 'alumnos';
    protected $primaryKey = 'id_alumno';
    public $timestamps = false;

    protected $fillable = [
        'id_colegio',
        'nombre_completo',
        'grado_grupo',
        'fecha_inscripcion',
    ];

    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'id_colegio');
    }
}