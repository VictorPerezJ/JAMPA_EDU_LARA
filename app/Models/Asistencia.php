<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias';
    protected $primaryKey = 'id_asistencia';
    public $timestamps = false;

    protected $fillable = [
        'id_sesion',
        'id_alumno',
        'presente',
        'created_at',
    ];

    public function sesion()
    {
        return $this->belongsTo(SesionAsistencia::class, 'id_sesion');
    }

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'id_alumno');
    }
}