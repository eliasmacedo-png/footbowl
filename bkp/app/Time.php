<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    protected $fillable = [
        'name', 'state_id', 'cidade_id',  'nome_brasao', 'nome_foto', 'historia', 'tatica', 'usuario_id', 'modalidade_id', 'categoria_id'
    ];

    public function estado()
    {
        return $this->belongsTo('App\Estado', 'state_id');
    }

    public function cidade()
    {
        return $this->belongsTo('App\Cidade');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function modalidade()
    {
        return $this->belongsTo('App\Modalidade');
    }

    public function categoria()
    {
        return $this->belongsTo('App\Categoria');
    }

    public function timeJogador()
    {
        return $this->hasMany('App\TimeJogador');
    }

    public function trofeu()
    {
        return $this->hasMany('App\Trofeu');
    }

    public function campo()
    {
        return $this->hasOne('App\Campo');
    }

    public function jogo()
    {
        return $this->hasMany('App\Jogo');
    }

    public function timeDesafiado()
    {
        return $this->hasMany('App\Jogo', 'time_desafiado_id');
    }

    public function gol()
    {
        return $this->hasMany('App\Gol');
    }

    // RELACIONAMENTOS AUXILIARES

    public function userFantasma()
    {
        return $this->hasOne('App\User');
    }

    // FUNCOES DO MODEL TIME

    public function rank()
    {
        $times = Time::orderBy('pontos', 'DESC')->get();

        $position = 1;
        foreach ($times as $time) {
            if ($time->id == $this->id)
                return $position;

            $position++;
        }
    }
    public function followers()
    {
        return $this->hasManyThrough('App\Follow', 'App\User', 'time_id', 'seguido_id');
    }
}
