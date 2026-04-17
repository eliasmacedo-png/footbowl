<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $fillable = [
        'liked_at', 'responsavel_id', 'post_id', 'jogo_id'
    ];

    public function post()
    {
        return $this->belongsTo('App\Post');
    }

    public function responsavel()
    {
        return $this->belongsTo('App\User');
    }

    public function jogo()
    {
        return $this->belongsTo('App\Jogo');
    }
}
