<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessaoFoco extends Model
{
    protected $table = 'sessoes_foco';
    protected $fillable = ['inicio', 'fim', 'modoAtivo', 'sitesBloqueados'];
    protected $casts = ['sitesBloqueados' => 'array'];
}
