@extends('layouts.master')

<?php

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

setlocale(LC_ALL, 'pt_BR.utf-8');
$userLogged = Auth::user();
?>


<!-- MODAIS -->
@section('modal')
    <!-- MODAIS CONVITE E JOGOS A LANCAR -->
    @include('components.modal')
@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

<!-- CONTEUDO -->
@section('content')
    <style>
        .grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            padding: 24px 12px;
        }

        .grid>img {
            width: 100%;
            object-fit: contain;
            border-radius: 5px;
            box-shadow: 0 2px 5px 0 rgb(0 0 0 / 7%);
        }
    </style>

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="grid">
                    <h3>Como faço para subir no ranking?</h3>
                    <span>Para evoluir nos jogos basta marcar mais gols nos jogos agendados através do Footbowl!
                        <br /><br />
                        Após o jogo, o proprietário do time desafiante lançará os gols da partida e, automaticamente, seu score de gols aumentará na aba "Ranking":</span>
                    <img src="https://imgur.com/cyFRcp2.png" alt="">
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection
