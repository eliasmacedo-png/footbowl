<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Estado extends Model
{
    protected $fillable = [
        'name', 'abbreviation'
    ];

    public function cidades()
    {
        return $this->hasMany('App\Cidade', 'state_id');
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
