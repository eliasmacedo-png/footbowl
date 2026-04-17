<!-- MODAL DE CADASTRO DE TORNEIOS -->
@extends('layouts.master') @section('modal')
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')
@section('content')
<style>
    .outter {
        position: relative;
        height: 1500px;
        background-color: white;
        width: 20%;
    }

    .inner {
        height: 50px;
        width: 50px;
        position: sticky;
        background-color: red;
        top: 0;
    }
</style>

<body style="background-color: blue;">
    <div class="outter">
        <div class="inner"></div>
    </div>
</body>
@endsection