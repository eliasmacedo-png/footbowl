<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Modalidade extends Model
{
    protected $fillable = [
        'descricao', 'qtd_titulares', 'qtd_reservas'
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
