<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'descricao', 'published_at', 'responsavel_id', 'isShared', 'jogo_id'
    ];

    public function like()
    {
        return $this->hasMany('App\Like');
    }

    public function comment()
    {
        return $this->hasMany('App\Comment');
    }

    public function share()
    {
        return $this->hasMany('App\Share');
    }

    public function multimidia()
    {
        return $this->hasMany('App\Multimidia');
    }
    
    public function responsavel()
    {
        return $this->belongsTo('App\User');
    }

    public function jogo()
    {
        return $this->hasOne('App\Jogo');
    }

    public function marked()
    {
        return $this->hasMany('App\PostUser');
    }
}
