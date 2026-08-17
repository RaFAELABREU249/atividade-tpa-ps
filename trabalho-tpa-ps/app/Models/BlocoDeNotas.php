<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlocoDeNotas extends Model
{
    protected $table = 'blocos_de_notas';
    protected $fillable = ['conteudo', 'hotkey'];
}
