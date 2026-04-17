<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TimeJogo extends Model
{
    protected $table = 'time_jogo';

    protected $fillable = [
        'time_desafiado_id', 'time_id', 'jogo_id'
    ];

    public function time()
    {
        return $this->belongsTo('App\Time');
    }

    public function time_desafiado()
    {
        return $this->belongsTo('App\Time');
    }

    public function jogo()
    {
        return $this->belongsTo('App\Jogo');
    }

    public function funcaoJogo()
    {
        return $this->hasMany('App\FuncaoJogo');
    }
}
