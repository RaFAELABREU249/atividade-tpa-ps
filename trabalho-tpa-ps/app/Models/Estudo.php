<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estudo extends Model
{
    protected $table = 'estudos';
    protected $fillable = ['inicio', 'fim', 'duracaoMinutos', 'concluido'];
}
