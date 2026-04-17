<?php

namespace App\Http\Controllers;

use App\Comment;
use App\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\NotificationController;
use App\Jogo;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $comment = new Comment();

        $jogo = NULL;
        if($request->jogo_id){
            $jogo = $request->jogo_id;
        }
        $post = NULL;
        if($request->post_id){
            $post = $request->post_id;
        }
        if($request->descricao == NULL){
            return redirect()->back()->withErrors('Você não pode fazer um comentário vazio!');
        }

        $comment->commented_at = DB::raw('now()');
        $comment->descricao = $request->descricao;
        $comment->post_id = $post;
        $comment->jogo_id = $jogo;
        if($request->isTime){
            $comment->responsavel_id = Auth::user()->time->userFantasma->id;
        } else {
            $comment->responsavel_id = Auth::user()->id;
        }

        $comment->save();

        $newPost = NULL;
        if($post !== NULL){
            $newPost = Post::leftJoin('users', 'users.id', 'posts.responsavel_id')->where('posts.id', $post)->select('users.expo_id')->first();
        } else {
            $newPost = Jogo::leftJoin('users', 'users.id', 'jogos.user_id')->where('jogos.id', $jogo)->select('users.expo_id')->first();
        }
        $expo_id = $newPost->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' comentou "' . $request->descricao . '" no seu post! 💬');

        return redirect()->back();
    }
}
