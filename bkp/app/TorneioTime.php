<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TorneioTime extends Model
{
    protected $fillable = [
        'status', 'torneio_id', 'time_id', 'status', 'grupo', 'pontos'
    ];

    public function torneio()
    {
        return $this->belongsTo('App\Torneio');
    }

    public function time()
    {
        return $this->belongsTo('App\Time');
    }

    public function vitorias()
    {
        $soma = Jogo::where([['torneio_id', $this->torneio_id],['time_id', $this->time_id],['resultado', 'Vitoria']])->count();
        $soma += Jogo::where([['torneio_id', $this->torneio_id],['time_desafiado_id', $this->time_id],['resultado', 'Derrota']])->count();

        return $soma;
    }

    public function derrotas()
    {
        $soma = Jogo::where([['torneio_id', $this->torneio_id],['time_id', $this->time_id],['resultado', 'Derrota']])->count();
        $soma += Jogo::where([['torneio_id', $this->torneio_id],['time_desafiado_id', $this->time_id],['resultado', 'Vitoria']])->count();

        return $soma;
    }

    public function empates()
    {
        $soma = Jogo::where([['torneio_id', $this->torneio_id],['time_id', $this->time_id],['resultado', 'Empate']])->count();
        $soma += Jogo::where([['torneio_id', $this->torneio_id],['time_desafiado_id', $this->time_id],['resultado', 'Empate']])->count();

        return $soma;
    }

    public function grupo()
    {
        $grupo = Jogo::where([['torneio_id', $this->torneio_id],['time_id', $this->time_id]])->orWhere([['torneio_id', $this->torneio_id],['time_desafiado_id', $this->time_id]])->select('grupo')->take(1)->get();
        
        return $grupo;
    }
}
