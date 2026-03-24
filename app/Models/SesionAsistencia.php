<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesionAsistencia extends Model
{
    protected $table = 'sesiones_asistencia';
    protected $primaryKey = 'id_sesion';
    public $timestamps = false;

    protected $fillable = [
        'id_relacion',
        'fecha',
        'created_at',
    ];

    public function relacion()
    {
        return $this->belongsTo(ColegioCurso::class, 'id_relacion');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_sesion');
    }
}