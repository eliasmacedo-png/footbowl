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
                    <h3>Como faço para criar um torneio?</h3>
                    <span>Para criar um torneio acesse a opção "Torneios" no menu inferior.
                        <br /><br />
                        Nessa tela conseguiremos ver nossos torneios criados, em andamento e todos os torneios acontecendo na plataforma nesse momento. Vamos selecionar a opção "Cadastrar torneio":</span>
                    <img src="https://imgur.com/O5O1stW.png" alt="">
                    <span>Preencha os dados do torneio, selecione o formato (mata-mata ou chaveamento) e convide os times para participar:</span>
                    <img src="https://imgur.com/dXG3pdI.png" alt="">
                    <span>Assim que todos os times tiverem aceitado os convites (conforme explicado no tutorial "Jogos") e você tiver iniciado o torneio na aba "Torneios em preparação" (localizado na página "Torneios" do menu inferior), você e todos os outros jogadores poderão acompanhar o torneio na íntegra:</span>
                    <img src="https://imgur.com/T5F9kv5.png" alt="">
                    <span>Acompanhe os resultados, notícias e jogos de todos os torneios em tempo real!</span>
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection
