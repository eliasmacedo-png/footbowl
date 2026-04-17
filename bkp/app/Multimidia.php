<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Multimidia extends Model
{
    protected $fillable = [
        'nome_arquivo', 'tipo', 'jogo_id', 'post_id', 'campo_id'
    ];

    public function jogo()
    {
        return $this->belongsTo('App\Jogo');
    }

    public function post()
    {
        return $this->belongsTo('App\Post');
    }

    public function campo()
    {
        return $this->belongsTo('App\Campo');
    }
}
