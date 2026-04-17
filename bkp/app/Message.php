<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Description of Message
 *
 * @author lucas
 */
class Message extends Model
{

    protected $fillable = [
        'text', 'user_id', 'sender_id', 'sended_at', 'readed', 'message_id'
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
