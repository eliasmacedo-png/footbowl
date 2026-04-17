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
        gap: 8px;
        padding: 24px 12px;
    }
    .item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 16px;
        width: 100%;
        background: white;
        border-radius: 5px;
        padding: 32px;
        box-shadow: 0 2px 5px 0 rgb(0 0 0 / 7%);
        color: #6c757d;
    }
    .item > i {
        font-size: 32px;
        height: 32px;
    }
    .grid > a {
        flex: 0 calc(50% - 8px);
    }
</style>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="grid">
                <a class="item" href={{ route('tutoriais.times') }}>
                    <i class="fe-shield"></i>
                    <span>Times</span>
                </a>
                <a class="item" href={{ route('tutoriais.jogadores') }}>
                    <i class="mdi mdi-soccer"></i>
                    <span>Jogadores</span>
                </a>
                <a class="item" href={{ route('tutoriais.jogos') }}>
                    <i class="mdi mdi-soccer-field"></i>
                    <span>Jogos</span>
                </a>
                <a class="item" href={{ route('tutoriais.torneios') }}>
                    <i class="mdi mdi-trophy"></i>
                    <span>Torneios</span>
                </a>
                <a class="item" href={{ route('tutoriais.ranking') }}>
                    <i class="mdi mdi-medal"></i>
                    <span>Ranking</span>
                </a>
                <a class="item" href={{ route('tutoriais.mensagens') }}>
                    <i class="mdi mdi-message"></i>
                    <span>Mensagens</span>
                </a>
            </div>
        </div>
    </div>

</div>
</div>
</div>
@endsection