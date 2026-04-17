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
                    <h3>Como faço para marcar um jogo?</h3>
                    <span>Para criar um jogo, primeiramente você deve ser proprietário de um time.
                        <br /><br />
                        Acesse o perfil do time a ser desafiado, utilizando a barra de pesquisa:</span>
                    <img loading="lazy" src="https://imgur.com/mFYj9Bk.png" alt="">
                    <span>Clique em "Desafiar time":</span>
                    <img loading="lazy" src="https://imgur.com/f75igPq.png" alt="">
                    <span>Informe a data e horário da partida:</span>
                    <img loading="lazy" src="https://imgur.com/I5i8rrS.png" alt="">
                    <span>O proprietário do time desafiado irá receber uma notificação informando sobre o convite:</span>
                    <img loading="lazy" src="https://imgur.com/RHJdtrM.png" alt="">
                    
                    <h3>Como funciona o jogo?</h3>
                    <span>Assim que o proprietário do time desafiado aceitar o convite, você receberá uma notificação alertando sobre o jogo:</span>
                    <img loading="lazy" src="https://imgur.com/soGASs0.png" alt="">
                    <span>Após o jogo ter acontecido, você irá receber uma notificação para lançar os resultados do jogo:</span>
                    <img loading="lazy" src="https://imgur.com/W4kAhnS.png" alt="">
                    <span>Ao clicar na notificação, você poderá adicionar o número de gols de cada time e selecionar o campo do jogo:</span>
                    <img loading="lazy" src="https://imgur.com/dBN5xJp.png" alt="">
                    <span>Você também poderá adicionar quais jogadores marcaram os gols ou receberam cartão clicando no botão "Nova ação"
                        <br/><br/>
                        Se o jogo tiver terminado em empate, você também poderá adicionar o resultado dos pênaltis:
                    </span>
                    <img loading="lazy" src="https://imgur.com/voqRYlk.png" alt="">

                    <h3>Como posso rever o resultado do jogo?</h3>
                    <span>Através da página "Jogos" ou através da página do time, você poderá acompanhar o resumo individual de cada jogo clicando nele:</span>
                    <img loading="lazy" src="https://imgur.com/80RzguY.png" alt="">
                    <span>Confira também os próximos jogos de ambos os times!</span>
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection
