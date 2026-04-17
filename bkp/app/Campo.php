<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Campo extends Model
{
    protected $fillable = [
        'name', 'state_id', 'cidade_id', 'bairro', 'rua_numero', 'time_id',
    ];

    public function time()
    {
        return $this->belongsTo('App\Time');
    }

    public function jogo()
    {
        return $this->hasMany('App\Jogo');
    }

    public function estado()
    {
        return $this->belongsTo('App\Estado', 'state_id');
    }

    public function cidade()
    {
	return $this->belongsTo('App\Cidade');
    }

    public function fotos()
    {
        return $this->hasMany('App\Multimidia');
    }
}
