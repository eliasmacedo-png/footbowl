<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Trofeu extends Model
{
    protected $fillable = [
        'name', 'ano',  'time_id'
    ];

    public function time()
    {
        return $this->belongsTo('App\Time');
    }
}
