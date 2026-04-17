<?php

namespace App\Http\Controllers;

use App\Post;
use App\Share;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShareController extends Controller
{
    public function store(Request $request)
    {

        $post = new Post();

        // $post->descricao = $request->descricao;
        // $post->nome_arquivo = $fileName;
        $post->responsavel_id = Auth::user()->id;
        $post->published_at = date('Y-m-d H:i:s', strtotime('now'));
        $post->isShared = true;

        $post->save();

        $share = new Share();

        $share->shared_at = date('Y-m-d H:i:s', strtotime('now'));
        $share->old_post_id = $request->post_id;
        $share->post_id = $post->id;
        $share->responsavel_id = Auth::user()->id;

        $share->save();

        $newPost = Post::leftJoin('users', 'users.id', 'posts.responsavel_id')->where('posts.id', $request->post_id)->select('users.expo_id')->first();
        $expo_id = $newPost->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' compartilhou seu post! ⚽️');

        return redirect()->back();
    }
}
