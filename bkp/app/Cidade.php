<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cidade extends Model
{
    protected $fillable = [
        'name', 'ibge_code', 'state_id'
    ];

    public function estado()
    {
        return $this->belongsTo('App\Estado', 'state_id');
    }

    public function users()
    {
        return $this->hasMany('App\User');
    }

    public function times()
    {
        return $this->hasMany('App\Time');
    }

    public function campo()
    {
        return $this->hasMany('App\Campo');
    }

    public function torneios()
    {
        return $this->hasMany('App\Torneio');
    }
}
