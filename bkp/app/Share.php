<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Share extends Model
{
    protected $fillable = [
        'shared_at', 'responsavel_id', 'post_id', 'old_post_id'
    ];

    public function post()
    {
        return $this->belongsTo('App\Post');
    }
}
