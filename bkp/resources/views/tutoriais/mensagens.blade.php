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
                    <h3>Como faço para criar conversas no Footbowl?</h3>
                    <span>Para iniciar um bate-papo, primeiro procure pelo nome do seu amigo na barra de busca:</span>
                    <img loading="lazy" src="https://imgur.com/mFYj9Bk.png" alt="">
                    <span>Clique no botão com o ícone de "Iniciar conversa" e digite a mensagem desejada</span>

                    <h3>Como faço para ver meus chats?</h3>
                    <span>Para ver suas conversas, clique na sua foto no menu superior, depois selecione a opção "Conversas":</span>
                    <img src="https://imgur.com/mFETqz3.png" alt="">
                    <span>Selecione a conversa desejada na lista:</span>
                    <img src="https://imgur.com/yULDYqT.png" alt="">
                    <span>Agora é só continuar a resenha</span>
                    <img src="https://imgur.com/4bs2AWY.png" alt="">
                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection
