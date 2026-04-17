<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class NotificationController extends Controller
{
    public function send($userId, $title, $body)
    {
        $response = Http::post('https://exp.host/--/api/v2/push/send', [
            'to' => $userId,
            'title' => $title,
            'body' => $body,
            'badge' => 1,
            'sound' => 'default'
        ]);
    }
}
