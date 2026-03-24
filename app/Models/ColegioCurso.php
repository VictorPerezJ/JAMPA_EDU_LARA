<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ColegioCurso extends Model
{
    protected $table = 'colegio_cursos';
    protected $primaryKey = 'id_relacion';
    public $timestamps = false;

    protected $fillable = [
        'id_colegio',
        'id_curso',
        'instructor',
        'periodo',
    ];

    public function colegio()
    {
        return $this->belongsTo(Colegio::class, 'id_colegio');
    }

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso');
    }
}