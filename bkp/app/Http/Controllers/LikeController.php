<?php

namespace App\Http\Controllers;

use App\Like;
use App\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotificationController;

class LikeController extends Controller
{
    public function like(Request $request)
    {
        $json = $request->all();

        $jogo_id = $json['jogo_id'];
        $post_id = $json['post_id'];

        $like = new Like();

        $like->liked_at = date('Y-m-d H:i:s', strtotime('now'));
        $like->responsavel_id = Auth::user()->id;
        $like->post_id = $post_id;
        $like->jogo_id = $jogo_id;

        $like->save();

        $post = Post::leftJoin('users', 'users.id', 'posts.responsavel_id')->where('posts.id', $post_id)->select('users.expo_id')->first();
        $expo_id = $post->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' curtiu seu post! 🤩');


        return response()->json(['Success' => $like->id]);
    }

    public function dislike(Request $request)
    {
        $json = $request->all();

        $jogo_id = $json['jogo_id'];
        $post_id = $json['post_id'];

        Like::where([
            ['responsavel_id', Auth::user()->id],
            ['post_id', $post_id],
            ['jogo_id', $jogo_id]
        ])->delete();

        return response()->json(['Success' => $post_id]);
    }
}
