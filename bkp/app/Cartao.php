<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cartao extends Model
{
    protected $fillable = [
        'tempo', 'tipo', 'jogo_id', 'user_id', 'time_id'
    ];

    public function jogo()
    {
        return $this->belongsTo('App\Jogo');
    }

    public function user()
    {
        return $this->belongsTo('App\User');
    }
    
    public function time()
    {
        return $this->belongsTo('App\Time');
    }
}
