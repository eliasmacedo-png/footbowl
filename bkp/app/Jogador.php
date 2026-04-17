<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Jogador extends Model
{
    protected $fillable = [
        'name', 'apelido', 'numero', 'posicao', 'bairro', 'nome_foto', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }
    
    public function timeJogador()
    {
        return $this->hasMany('App\TimeJogador');
    }

    public function gol()
    {
        return $this->hasMany('App\Gol');
    }

    public function assistencia()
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

    public function rank()
    {
        $jogadores = Jogador::withCount('gol')->orderBy('gol_count', 'DESC')->get();

        $position = 1;
        foreach ($jogadores as $jogador) {
            if ($jogador->id == $this->id)
                return $position;
            
            $position++;
        }
    }
}
