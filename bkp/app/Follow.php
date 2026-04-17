<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    protected $fillable = [
        'seguidor_id', 'seguido_id', 'tipo'
    ];

    public function seguido()
    {
        return $this->belongsTo('App\User');
    }

    public function seguidor()
    {
        return $this->belongsTo('App\User');
    }
    
}
