<?php

use App\Jogo;
use App\Time;
use App\TorneioTime;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = Auth::user();
$time = $user ? Time::where('user_id', $user->id)->first() : null;

?>

<div id="clone-node-alal" class="row" style="display: none; width: 100%;">
    <div class="col-md-5 form-group">
        <h5 class="text-center">Ação</h5>
        <select style="width: 100%;" class="select-acao custom-select" name="acao[]" data-toggle="select2">
            <option value="gol">Gol</option>
            <option value="assistencia">Assistencia</option>
            <option value="defesa">Defesa</option>
            <option value="amarelo">Cartão amarelo</option>
            <option value="vermelho">Cartão vermelho</option>
        </select>
    </div>
    <div class="col-md-5 form-group">
        <h5 class="text-center">Jogador</h5>
        <select style="width: 100%;" class="select-jogador custom-select" name="jogador[]" data-toggle="select2">
            <optgroup label="{{ $jogoLancar->time->name}}">
                @foreach($jogoLancar->time->timeJogador->whereIn('status', [1, 2]) as $jogoJogador)
                <option value="{{$jogoJogador->user->id}}">{{$jogoJogador->numero}} -
                    {{$jogoJogador->user->name}}</option>
                @endforeach
            </optgroup>
            <optgroup label="{{ $jogoLancar->time_desafiado->name}}">
                @foreach($jogoLancar->time_desafiado->timeJogador->whereIn('status', [1, 2]) as $jogoJogador)
                <option value="{{$jogoJogador->user->id}}">{{$jogoJogador->numero}} -
                    {{$jogoJogador->user->name}}</option>
                @endforeach
            </optgroup>
        </select>
    </div>
    <div class="col-md-2 form-group">
        <h5 class="text-center">Tempo</h5>
        <input type="number" name="tempo[]" min='1' max="90" class="form-control" required>
    </div>
</div>
