<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MultimidiaController extends Controller
{
    public function incrementViewCount(Request $request)
    {
        $json = $request->all();

        $video = $json['video_id'];

        $views = DB::table('multimidias')
            ->where('id', $video)
            ->increment('view_count');

        return response()->json(['views' => $views]);
    }
}
