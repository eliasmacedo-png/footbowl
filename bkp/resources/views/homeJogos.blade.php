@extends('layouts.master') @section('modal')

<?php

use Illuminate\Support\Facades\Auth;

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_ALL, 'pt_BR.utf-8');

$resultado = 'Empate';
$userLogged = Auth::user();

$contVits = 0;
$contDerrs = 0;
$contEmps = 0; ?>
@if(count($jogos))
@foreach($jogos as $jogo)
<?php
if ($jogo->time_id == $time->id) {
    $resultado = $jogo->resultado;
} else {
    if ($jogo->resultado == 'Vitoria') {
        $resultado = 'Derrota';
    } else if ($jogo->resultado == 'Derrota') {
        $resultado = 'Vitoria';
    }
}

if ($resultado == 'Vitoria') {
    $contVits++;
}
if ($resultado == 'Derrota') {
    $contDerrs++;
}
if ($resultado == 'Empate') {
    $contEmps++;
}
?>
@endforeach
@endif

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

@section('content')
<style>
    .sem-posts {
        padding: 30px 0;
    }

    .table-jogos-div {
        margin-top: 15px;
    }
</style>
<script>
    function alteraViewJogos(view) {
        switch (view) {
            case 'todos':
                document.getElementById('table-todos').style.display = 'flex'
                document.getElementById('table-proximos').style.display = 'none'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('todos-pane').classList.add("menu-item-selected");
                document.getElementById('prox-pane').classList.remove("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'proximos':
                document.getElementById('table-proximos').style.display = 'flex'
                document.getElementById('table-todos').style.display = 'none'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('prox-pane').classList.add("menu-item-selected");
                document.getElementById('todos-pane').classList.remove("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'mandante':
                document.getElementById('table-mandante').style.display = 'flex'
                document.getElementById('table-proximos').style.display = 'none'
                document.getElementById('table-todos').style.display = 'none'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('mandante-pane').classList.add("menu-item-selected");
                document.getElementById('todos-pane').classList.remove("menu-item-selected");
                document.getElementById('prox-pane').classList.remove("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'visitante':
                document.getElementById('table-visitante').style.display = 'flex'
                document.getElementById('table-proximos').style.display = 'none'
                document.getElementById('table-todos').style.display = 'none'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('visitante-pane').classList.add("menu-item-selected");
                document.getElementById('todos-pane').classList.remove("menu-item-selected");
                document.getElementById('prox-pane').classList.remove("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                break;
        }
    }


    document.addEventListener("DOMContentLoaded", function(event) {

    });
</script>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
            <!-- <div class="p-0 col-12" style="display: flex; justify-content: end; flex-wrap: wrap;">
                <a href="{{ route('home', $time->id) }}" class="btn-ver-todos">Voltar</a>
            </div> -->
            <!-- start Conteúdo -->
            @if (count($errors) > 0)
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> Ouve um erro.
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
            @if(0 && $time)
            <div class="card-box header-jogos-desktop" style="display: flex; justify-content: flex-end; align-items:center; padding: .5rem 1.5rem">
                <div style="display: flex; justify-content: space-between; width: 100%;" class="topo-section">
                    <div style="width: 40%; display: flex; justify-content: space-between;" class="placar-geral-topo">
                        <div style="display: flex; justify-content: center; align-items: center; height: 100%; margin-right: 15px;">
                            <div style="width: 2rem; display: flex;
                            height: 2rem; background: #5ace2f;
                            border-radius: 50%; justify-content: center;
                            align-items: center;color: #fff;
                            font-size: 18px;">
                                <?php echo ($contVits); ?>
                            </div>
                            <span style="margin-left: 5px;">Vitórias</span>
                        </div>
                        <div style="display: flex; justify-content: center; align-items: center; height: 100%; margin-right: 15px;">
                            <div style="width: 2rem; display: flex;
                            height: 2rem; background: #f1556c;
                            border-radius: 50%; justify-content: center;
                            align-items: center;color: #fff;
                            font-size: 18px;">
                                <?php echo ($contDerrs); ?>
                            </div>
                            <span style="margin-left: 5px;">Derrotas</span>
                        </div>
                        <div style="display: flex; justify-content: center; align-items: center; height: 100%; margin-right: 15px;">
                            <div style="width: 2rem; display: flex;
                            height: 2rem; background: #ddd;
                            border-radius: 50%; justify-content: center;
                            align-items: center;color: #fff;
                            font-size: 18px;">
                                <?php echo ($contEmps); ?>
                            </div>
                            <span style="margin-left: 5px;">Empates</span>
                        </div>
                    </div>
                    <div style="display: flex;">
                        <div style="display: flex; align-items: flex-end; justify-content: center; flex-direction: column; margin-right: 15px;">
                            <h2 style="margin: 0; font-size:16px;">{{ $time->name }}</h2>
                            <h4 style="color: #5ace2f; font-size:12px; margin: 0;">#{{ $time->rank() }}</h4>
                        </div>
                        <?php $stringCapaProfile = 'url(' . asset('storage/user/' . $time->nome_foto) . ')' ?>
                        <div style="width: 4rem; height: 4rem; border-radius: 50%; padding: 3px; border: 1px solid #ddd;">
                            <div class="capaProfile" style="
                        background-image: <?php echo ($stringCapaProfile); ?>;
                        width: 100%;
                        height: 100%;
                        border-radius: 50%;
                        background-position: center;
                        background-size: cover;
                        padding: 0;
                        "></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-success alert-heading" role="alert">
                        Seu time: {{ $time->name }} - Rank: {{ $time->rank() }}
                    </div>
                </div>
            </div> -->
            @endif

            <!-- Início nova exibição de jogo -->
            <div class="header-jogos">
                <h1>Partidas</h1>
                <div style="display: none;">
                    <div style="display: flex; align-items: flex-end; justify-content: center; flex-direction: column; margin-right: 15px;">
                        <h2 style="margin: 0; font-size:16px;">{{ $time->name }}</h2>
                        <h4 style="color: #5ace2f; font-size:12px; margin: 0;">#{{ $time->rank() }}</h4>
                    </div>
                    <?php $stringCapaProfile = 'url(' . asset('storage/user/' . $time->nome_foto) . ')' ?>
                    <div style="width: 4rem; height: 4rem; border-radius: 50%; padding: 3px; border: 1px solid #ddd;">
                        <div class="capaProfile" style="
                        background-image: <?php echo ($stringCapaProfile); ?>;
                        width: 100%;
                        height: 100%;
                        border-radius: 50%;
                        background-position: center;
                        background-size: cover;
                        padding: 0;
                        "></div>
                    </div>
                </div>
            </div>

            <div style=" height: 35px; width: 100%; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;overflow-x: auto; overflow-y: hidden;">
                <div class="menu-capa-item menu-item-selected" onclick="alteraViewJogos('todos')" id="todos-pane"><span>Todos</span></div>
                <div class="menu-capa-item " onclick="alteraViewJogos('proximos')" id="prox-pane"><span>Próximos</span></div>
                <div class="menu-capa-item" onclick="alteraViewJogos('mandante')" id="mandante-pane"><span>Mandante</span></div>
                <div class="menu-capa-item" onclick="alteraViewJogos('visitante')" id="visitante-pane"><span>Visitante</span></div>
            </div>
            <div class="table-jogos-div" id="table-todos">
                @if($jogos->count())
                @foreach($jogos as $jogo) <div class="row-jogo">
                    <div class="data-jogo">
                        <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                        <div class="linha-jogo"></div>
                    </div>
                    <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                        <div class="time-col esq">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                            </div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time->name}}</span>
                            </div>
                        </div>
                        <div class="placar-col">
                            <div class="placar-content">
                                {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                            </div>
                        </div>
                        <div class="time-col dir">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time_desafiado->name}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
                @else
                {{-- <div class="sem-posts">
                    <div class="barra-sem"></div>
                    <div class="text-sem">
                        <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                        <span class="subtitulo-sem">Desafie algum time ou participe de algum torneio para que os jogos apareçam aqui!</span> <!-- Só exibir no seu feed -->
                    </div>
                </div> --}}
                @endif
            </div>
            <div class="table-jogos-div" id="table-proximos" style="display: none;">

                @if($jogosFuturos->count())
                @foreach($jogosFuturos as $jogo) <div class="row-jogo">
                    <div class="data-jogo">
                        <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                        <div class="linha-jogo"></div>
                    </div>
                    <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                        <div class="time-col esq">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                            </div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time->name}}</span>
                            </div>
                        </div>
                        <div class="placar-col">
                            <div class="placar-content">
                                {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                            </div>
                        </div>
                        <div class="time-col dir">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time_desafiado->name}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
                @else
                {{-- <div class="sem-posts">
                    <div class="barra-sem"></div>
                    <div class="text-sem">
                        <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                        <span class="subtitulo-sem">Desafie algum time ou participe de algum torneio para que os jogos apareçam aqui!</span> <!-- Só exibir no seu feed -->
                    </div>
                </div> --}}
                @endif
            </div>
            <div class="table-jogos-div" id="table-mandante" style="display: none;">
                @if($jogos->where('time_id', $time->id)->count())
                @foreach($jogos->where('time_id', $time->id) as $jogo) <div class="row-jogo">
                    <div class="data-jogo">
                        <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                        <div class="linha-jogo"></div>
                    </div>
                    <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                        <div class="time-col esq">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                            </div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time->name}}</span>
                            </div>
                        </div>
                        <div class="placar-col">
                            <div class="placar-content">
                                {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                            </div>
                        </div>
                        <div class="time-col dir">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time_desafiado->name}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
                @else
                {{-- <div class="sem-posts">
                    <div class="barra-sem"></div>
                    <div class="text-sem">
                        <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                        <span class="subtitulo-sem">Desafie algum time ou participe de algum torneio para que os jogos apareçam aqui!</span> <!-- Só exibir no seu feed -->
                    </div>
                </div> --}}
                @endif
            </div>
            <div class="table-jogos-div" id="table-visitante" style="display: none;">
                @if($jogos->where('time_desafiado_id', $time->id)->count())
                @foreach($jogos->where('time_desafiado_id', $time->id) as $jogo) <div class="row-jogo">
                    <div class="data-jogo">
                        <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                        <div class="linha-jogo"></div>
                    </div>
                    <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                        <div class="time-col esq">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                            </div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time->name}}</span>
                            </div>
                        </div>
                        <div class="placar-col">
                            <div class="placar-content">
                                {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                            </div>
                        </div>
                        <div class="time-col dir">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time_desafiado->name}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
                @else
                {{-- <div class="sem-posts">
                    <div class="barra-sem"></div>
                    <div class="text-sem">
                        <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                        <span class="subtitulo-sem">Desafie algum time ou participe de algum torneio para que os jogos apareçam aqui!</span> <!-- Só exibir no seu feed -->
                    </div>
                </div> --}}
                @endif
            </div>
            <!-- Final nova exibição de jogo -->

        </div>
    </div>
</div>

@endsection