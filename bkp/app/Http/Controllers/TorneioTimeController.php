<?php

namespace App\Http\Controllers;

use App\TorneioTime;
use Illuminate\Http\Request;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;

class TorneioTimeController extends Controller
{
    public function aceitar($id)
    {
        $convite = TorneioTime::findOrFail($id);
        $convite->status = 'aceito';
        $convite->update();

        $expo_id = $convite->time->user->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' aceitou seu covite para o torneio ' . $convite->torneio->nome . '! 🤩');
        
        return redirect()->back();
    }
    
    public function negar(Request $request, $id)
    {
        $convite = TorneioTime::find($id);
        $convite->status = 'negado';
        $convite->update();

        $expo_id = $convite->time->user->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' recusou seu covite para o torneio ' . $convite->torneio->nome . '! 😔');

        return redirect()->back();
    }

    // GODMODE FUNCTION

    public function aceitarAll($id)
    {
        $convite = TorneioTime::where('torneio_id', $id)->update(['status' => 'aceito']);
        
        return redirect()->back();
    }

    // GODMODE FUNCTION
    public function abrirAll($id)
    {
        $convite = TorneioTime::where('torneio_id', $id)->update(['status' => 'aberto']);
        
        return redirect()->back();
    }
}
