<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TimeJogador extends Model
{
    protected $table = 'time_jogador';

    protected $fillable = [
        'funcao', 'status', 'nome_foto', 'time_id', 'user_id', 'adicionadoem'
    ];

    public function time()
    {
        return $this->belongsTo('App\Time');
    }
    
    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function funcaoJogo()
    {
        return $this->hasMany('App\FuncaoJogo');
    }
    
}
