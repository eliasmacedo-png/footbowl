<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{

    protected $fillable = [
        'user_id', 'sender_id'
    ];

    public function from()
    {
        return $this->belongsTo('App\User', 'sender_id', 'id');
    }

    public function to()
    {
        return $this->belongsTo('App\User', 'user_id', 'id');
    }

}
