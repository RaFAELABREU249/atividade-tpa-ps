<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResumoSemanal extends Model
{
    protected $table = 'resumos_semanais';
    protected $fillable = ['dataInicio', 'dataFim', 'horasEstudadas', 'vezesDistraiu', 'progressoPet'];
}
