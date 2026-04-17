<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jogo extends Model
{
    protected $fillable = [
        'data', 'horario', 'resultado', 'time_gols', 'time_desafiado_gols', 'grupo', 'time_desafiado_id', 'time_id', 'campo_id', 'torneio_id', 'user_id'
    ];
    
    public function time()
    {
        return $this->belongsTo('App\Time');
    }

    public function time_desafiado()
    {
        return $this->belongsTo('App\Time');
    }

    public function campo()
    {
        return $this->belongsTo('App\Campo');
    }

    public function torneio()
    {
        return $this->belongsTo('App\Torneio');
    }

    public function gol()
    {
        return $this->hasMany('App\Gol');
    }

    public function comment()
    {
        return $this->hasMany('App\Comment');
    }

    public function like()
    {
        return $this->hasMany('App\Like');
    }

    public function assitencia()
    {
        return $this->hasMany('App\Assistencia');
    }

    public function cartao()
    {
        return $this->hasMany('App\Cartao');
    }

    public function defesa()
    {
        return $this->hasMany('App\Defesa');
    }

    public function multimidia()
    {
        return $this->hasMany('App\Multimida');
    }
}
