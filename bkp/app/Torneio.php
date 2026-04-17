<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Torneio extends Model
{
    protected $fillable = [
        'formato', 'nome_brasao', 'valor_entrada', 'forma_pagamento', 'dados_pagamento', 'contato', 'inicio_inscricoes', 'fim_inscricoes', 'qtd_times', 'dias_jogo', 'modalidade_id', 'categoria_id', 'user_id', 'nome_foto'
    ];

    public function estado()
    {
        return $this->belongsTo('App\Estado', 'state_id');
    }

    public function cidade()
    {
        return $this->belongsTo('App\Cidade');
    }

    public function modalidade()
    {
        return $this->belongsTo('App\Modalidade');
    }

    public function categoria()
    {
        return $this->belongsTo('App\Categoria');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function jogos()
    {
        return $this->hasMany('App\Jogo');
    }

    public function times()
    {
        return $this->hasMany('App\TorneioTime');
    }

    // RELACIONAMENTOS AUXILIARES
    
    public function userFantasma()
    {
        return $this->hasOne('App\User');
    }

    public function followers()
    {
        return $this->hasManyThrough('App\Follow', 'App\User', 'torneio_id', 'seguido_id');
    }
    
    public function torneioTimes()
    {
        return $this->hasManyThrough('App\Time', 'App\TorneioTime', 'torneio_id', 'time_id');
    }

}
