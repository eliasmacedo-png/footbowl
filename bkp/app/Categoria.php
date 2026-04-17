<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = [
        'name', 'descricao'
    ];

    public function torneio()
    {
        return $this->hasMany('App\Torneio');
    }

    public function time()
    {
        return $this->hasMany('App\Time');
    }
}
