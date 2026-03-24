<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificado extends Model
{
    protected $table = 'certificados';
    protected $primaryKey = 'id_certificado';
    public $timestamps = false;

    protected $fillable = [
        'id_alumno',
        'id_curso',
        'uuid_validacion',
        'fecha_emision',
        'status',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'id_alumno');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso');
    }
}