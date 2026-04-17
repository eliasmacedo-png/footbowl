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
                    <h3>Como faço para criar meu time?</h3>
                    <img src="https://imgur.com/3RcUFDB.png" alt="">
                    <span>Para cadastrar seu time basta clicar no botão "+" no menu superior e selecionar a opção "Novo
                        time".
                        <br /><br />
                        Após ser redirecionado para a tela de criação de time, preencha os dados do seu time, selecione o
                        seu brasão e convide seus amigos.</span>

                    <h3>Como adiciono um amigo para jogar no meu time?</h3>

                    <span>Antes de qualquer coisa, peça que seu amigo crie uma conta no Footbowl, afinal, ele merece fazer
                        parte dessa história!
                        <br /> <br />
                        Para poder entrar no mercado, seu amigo deve ter ativado a opção
                        "Jogador", encontrada facilmente
                        na aba "Editar perfil"</span>
                    <img src="https://imgur.com/5akrDEO.png" alt="">

                    <span>Na página do seu time, clique em "Adicionar jogador":</span>
                    <img src="https://imgur.com/GB8zzHh.png" alt="">

                    <span>Pesquise pelo nome do seu amigo</span>
                    <img src="https://imgur.com/6XQCm85.png" alt="">

                    <span>Clique no botão "Convidar"</span>
                    <img src="https://imgur.com/YxgKxcN.png" alt="">

                    <span>Após fazer o convite, seu amigo deve aceitá-lo através das notificações</span>
                    <img src="https://imgur.com/ZnIyyUi.png" alt="">

                    <span>Assim que todos seus amigos tiverem aceitado o convite, basta selecionar a escalação no perfil do time</span>
                    <img src="https://imgur.com/j1xnJTr.png" alt="">
                    
                    <span>E agora é hora de dar uma de técnico e montar sua escalação, selecionando qual jogador atuará em cada posição do campo</span>
                    <img src="https://imgur.com/3eTdkPu.png" alt="">

                </div>
            </div>
        </div>

    </div>
    </div>
    </div>
@endsection
