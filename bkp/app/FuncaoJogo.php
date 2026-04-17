<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FuncaoJogo extends Model
{
    protected $fillable = [
        'funcao', 'time_jogo_id', 'time_jogador_id'
    ];

    public function timeJogo()
    {
        return $this->belongsTo('App\TimeJogo');
    }

    public function timeJogador()
    {
        return $this->belongsTo('App\TimeJogador');
    }
}
