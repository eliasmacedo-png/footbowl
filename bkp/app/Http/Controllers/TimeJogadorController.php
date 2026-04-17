<?php

namespace App\Http\Controllers;

use App\TimeJogador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TimeJogadorController extends Controller
{
    public function atualizaJogador(Request $request, $id)
    {
        $time = Auth::user()->time;
        if (!$time)
            return redirect()->back()
                ->withErrors('Erro: Time não encontrado');

        $timejogador = TimeJogador::where([['user_id', $id], ['time_id', $time->id]])->whereIn('status', [1, 2, 5, 6])->first();
        if (!$timejogador)
            return redirect()->back()
                ->withErrors('Erro: Jogador não encontrado');

        $regras = [
            'numeroJog'    =>  'required',
            'foto'    =>  'image|mimes:jpeg,png,jpg|max:4096'
        ];
        $mensagens = [
            'numeroJog.required'  => 'O número é obrigatório',
            'foto.image'  => 'Escolha um arquivo válido para a foto',
            'foto.mimes'  => 'A imagem da foto é inválida',
            'foto.max'  => 'A imagem da foto é muito grande, o tamanho máximo é 4MB',
        ];
        $request->validate($regras, $mensagens);

        $nomeFoto = null;
        if ($request->foto != null) {

            $nomeFoto = date("Y_m_d-H_i_s-") . '-jogador-' . Str::kebab($timejogador->user->name) . '-foto.' . $request->foto->extension();
            $upload = $request->foto->storeAs('public/user', $nomeFoto);

            if (!$upload) {
                return redirect()->back()
                    ->withErrors('Erro ao fazer upload da imagem');

                Storage::delete('public/user/' . $timejogador->nome_foto);
            }
        }

        $timejogador->numero = $request->numeroJog;

        if ($request->foto)
            $timejogador->nome_foto = $nomeFoto;

        $timejogador->update();

        return redirect()->back()
            ->withSuccess('Jogador atualizado com sucesso!');
    }

    public function demiteJogador(Request $request, $id)
    {
        $time = Auth::user()->time;
        if (!$time)
            return redirect()->back()
                ->withErrors('Erro: Time não encontrado');

        TimeJogador::where([['user_id', $id], ['time_id', Auth::user()->time->id]])->whereIn('status', [1, 2, 5, 6])->update(['status' => 4]);

        return redirect()->back()
            ->withSuccess('Jogador demitido');
    }

    public function aceitar($id)
    {
        $timejogador = TimeJogador::findOrFail($id);

        TimeJogador::where('user_id', $timejogador->user_id)->whereIn('status', [1, 2, 5, 6])->update(['status' => 4]);

        $status = 2;
        if ($timejogador->funcao == 'Tecnico') {
            $status = 6;
        } elseif (!empty($timejogador->adicionadoem)) {
            $status = $timejogador->adicionadoem;
        }
        $timejogador->status = $status;
        $timejogador->update();

        TimeJogador::where([['user_id', $timejogador->user_id], ['status', 10]])->delete();

        return redirect()->back();
    }

    public function negar($id)
    {
        $timejogador = TimeJogador::findOrFail($id);
        $timejogador->delete();

        return redirect()->back();
    }


    private function formatBytes($bytes, $to, $decimal_places = 2)
    {
        $formulas = array(
            'K' => number_format($bytes / 1024, $decimal_places),
            'M' => number_format($bytes / 1048576, $decimal_places),
            'G' => number_format($bytes / 1073741824, $decimal_places)
        );
        return isset($formulas[$to]) ? $formulas[$to] : 0;
    }
}
