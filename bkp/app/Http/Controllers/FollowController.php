<?php

namespace App\Http\Controllers;

use App\Follow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    public function follow(Request $request)
    {
        if (!Auth::user()) {
            return response()->status(500);
        }

        $json = $request->all();

        $seguido_id = $json['seguido_id'];
        $tipo       = $json['tipo'];

        $val = Follow::where([
            ['seguidor_id', Auth::user()->id],
            ['seguido_id', $seguido_id],
            ['tipo', $tipo]
        ])->count();

        if ($val > 0)
            return response()->json(['seguido' => $seguido_id]);
            
        $follow = new Follow();

        $follow->seguidor_id = Auth::id();
        $follow->seguido_id = $seguido_id;
        $follow->tipo = $tipo;

        $follow->save();

        return response()->json(['seguido' => $seguido_id]);
    }

    public function unfollow(Request $request)
    {
        $json = $request->all();

        $seguido_id = $json['seguido_id'];

        Follow::where([
            ['seguidor_id', Auth::user()->id],
            ['seguido_id', $seguido_id]
        ])->delete();

        return response()->json(['unfollow' => $seguido_id]);
    }
}
