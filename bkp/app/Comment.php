<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'descricao', 'commented_at', 'responsavel_id', 'post_id', 'jogo_id'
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
