@extends('layouts.master')

<?php

use App\Jogo;
use Illuminate\Database\Eloquent\Collection;

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_ALL, 'pt_BR.utf-8');

//Possibilidades
//Derrota em casa
//Derrota fora de casa
//Vitoria em casa
//Vitoria fora de casa
//Empate em casa
//Empate fora de casa

$jogo->data = $jogo->data == NULL ? date('Y-m-d H:i:s') : $jogo->data;

$jogosMandanteUltimos = new Collection();
$jogosVisitanteUltimos = new Collection();

$jogosMandanteUltimos = Jogo::where([['time_id', $jogo->time->id], ['resultado', '!=', null], ['data', '<', $jogo->data], ['id', '!=', $jogo->id]])->orWhere([['time_desafiado_id', $jogo->time->id], ['resultado', '!=', null], ['data', '<', $jogo->data], ['id', '!=', $jogo->id]])->orderBy('data', 'DESC')->orderBy('horario', 'DESC')->take(10)->get();
$jogosVisitanteUltimos = Jogo::where([['time_id', $jogo->time_desafiado->id], ['resultado', '!=', null], ['data', '<', $jogo->data], ['id', '!=', $jogo->id]])->orWhere([['time_desafiado_id', $jogo->time_desafiado->id], ['resultado', '!=', null], ['data', '<', $jogo->data], ['id', '!=', $jogo->id]])->orderBy('data', 'DESC')->orderBy('horario', 'DESC')->take(10)->get();


$JMU = new Collection();
foreach ($jogosMandanteUltimos as $jogos) {
    if ($jogo->time_id == $jogos->time_id) {
        if ($jogos->resultado == 'Vitoria') {
            $JMU->push('Vitoria');
        } else if ($jogos->resultado == 'Derrota') {
            $JMU->push('Derrota');
        } else {
            $JMU->push('Empate');
        }
    } else {
        if ($jogos->resultado == 'Vitoria') {
            $JMU->push('Derrota');
        } else if ($jogos->resultado == 'Derrota') {
            $JMU->push('Vitoria');
        } else {
            $JMU->push('Empate');
        }
    }
}

$JVU = new Collection();
foreach ($jogosVisitanteUltimos as $jogos) {
    if ($jogo->time_desafiado_id == $jogos->time_id) {
        if ($jogos->resultado == 'Vitoria') {
            $JVU->push('Vitoria');
        } else if ($jogos->resultado == 'Derrota') {
            $JVU->push('Derrota');
        } else {
            $JVU->push('Empate');
        }
    } else {
        if ($jogos->resultado == 'Vitoria') {
            $JVU->push('Derrota');
        } else if ($jogos->resultado == 'Derrota') {
            $JVU->push('Vitoria');
        } else {
            $JVU->push('Empate');
        }
    }
}

$sequenciaMandante = 0;
for ($i = 0; $i < $JMU->count(); $i++) {
    if ($i == 0) {
        $sequenciaMandante++;
    } else {
        if ($JMU[$i] == $JMU[$i - 1]) {
            $sequenciaMandante++;
        } else {
            break;
        }
    }
}

$sequenciaVisitante = 0;
for ($i = 0; $i < $JVU->count(); $i++) {
    if ($i == 0) {
        $sequenciaVisitante++;
    } else {
        if ($JVU[$i] == $JVU[$i - 1]) {
            $sequenciaVisitante++;
        } else {
            break;
        }
    }
}

$mensagemMandante = NULL;
$mensagemVisitante = NULL;


if ($JMU->count()) {

    // Texto do mandante
    $mensagemMandante = 'A Equipe do ' . $jogo->time->name;
    if ($JMU->first() == 'Vitoria') {
        $mensagemMandante .= ' entra nesta partida motivado depois de ';
    } else if ($JMU->first() == 'Derrota') {
        $mensagemMandante .= ' entra nesta partida desmotivado depois de ';
    } else {
        $mensagemMandante .= ' entra nesta partida um pouco desmotivado depois ';
    }
    if ($JMU->first() == 'Vitoria') {
        if ($sequenciaMandante > 1) {
            $mensagemMandante .= $sequenciaMandante . ' vitórias';
        } else {
            $mensagemMandante .= $sequenciaMandante . ' vitória';
        }
    } else if ($JMU->first() == 'Derrota') {
        if ($sequenciaMandante > 1) {
            $mensagemMandante .= $sequenciaMandante . ' derrotas';
        } else {
            $mensagemMandante .= $sequenciaMandante . ' derrota';
        }
    } else {
        if ($sequenciaMandante > 1) {
            $mensagemMandante .= $sequenciaMandante . ' empates';
        } else {
            $mensagemMandante .= $sequenciaMandante . ' empate';
        }
    }
    $mensagemMandante .= '. O último jogo';
    if ($jogosMandanteUltimos->first()->campo) {
        $mensagemMandante .= ' que ocorreu no';
        if (strtolower(substr($jogosMandanteUltimos->first()->campo->name, 0, 5)) == 'campo') {
            $mensagemMandante .= ' ' . $jogosMandanteUltimos->first()->campo->name;
        } else {
            $mensagemMandante .= ' campo ' . $jogosMandanteUltimos->first()->campo->name;
        }
    }
    $mensagemMandante .= ' ficou com o placar de ';
    if ($jogosMandanteUltimos->first()->time_gols > $jogosMandanteUltimos->first()->time_desafiado_gols) {
        $mensagemMandante .=  $jogosMandanteUltimos->first()->time_gols . 'x' . $jogosMandanteUltimos->first()->time_desafiado_gols;
    } else {
        $mensagemMandante .=  $jogosMandanteUltimos->first()->time_desafiado_gols . 'x' . $jogosMandanteUltimos->first()->time_gols;
    }
    $mensagemMandante .= ' contra a equipe do ';
    $mensagemMandante .= $jogosMandanteUltimos->first()->time->name;
    $mensagemMandante .= ' no dia ';
    $mensagemMandante .= strftime('%d de %B', strtotime($jogosMandanteUltimos->first()->data));
    if ($jogosMandanteUltimos->first()->torneio_id == null) {
        $mensagemMandante .= ' em um jogo amistoso ';
    } else {
        $mensagemMandante .= ' pelo torneio ' . $jogosMandanteUltimos->first()->torneio->nome;
    }
    $mensagemMandante .= '. O time mandante costuma jogar no sistema tático ';
    $mensagemMandante .= $jogo->time->tatica;
    $mensagemMandante .= '; Neste jogo dentro de casa, o técnico ';
    if ($jogo->time->timeJogador->where('status', 5)->first()) {
        $mensagemMandante .= $jogo->time->timeJogador->where('status', 5)->first()->user->name;
    } else {
        $mensagemMandante .= '  ainda não definido';
    }
    if ($JMU->first() == 'Vitoria') {
        $mensagemMandante .= ' deverá optar por uma estratégia Ofensiva, procurando
        atacar o máximo nos primeiros 20 minutos da partida, visando assim explorar o fator casa
        para desestabilizar o oponente, privilegiando as transições rápidas, principalmente através
        dos lados. Um dos pontos fortes do conjunto visitante é a forma como conseguem reagir a
        uma situação de desvantagem.';
    } else if ($JMU->first() == 'Derrota') {
        $mensagemMandante .= ' deverá optar por uma estratégia Ofensiva, procurando atacar o máximo nos
        primeiros 20 minutos da partida, visando assim explorar o fator casa para desestabilizar o
        oponente, privilegiando as transições rápidas, principalmente através dos lados. Um dos
        pontos fortes do conjunto visitante é a forma como conseguem reagir a uma situação de
        desvantagem.';
    } else {
        $mensagemMandante .= ' deverá optar por uma estratégia Ofensiva, procurando
        atacar o máximo nos primeiros 20 minutos da partida, visando assim explorar o fator casa
        para desestabilizar o oponente, privilegiando as transições rápidas, principalmente através
        dos lados. Um dos pontos fortes do conjunto visitante é a forma como conseguem reagir a
        uma situação de desvantagem.';
    }
}
if ($JVU->count()) {
    $mensagemVisitante = 'A Equipe do ' . $jogo->time_desafiado->name;
    if ($JVU->first() == 'Vitoria') {
        $mensagemVisitante .= ' entra nesta partida motivado depois de ';
    } else if ($JVU->first() == 'Derrota') {
        $mensagemVisitante .= ' entra nesta partida desmotivado depois de ';
    } else {
        $mensagemVisitante .= ' entra nesta partida um pouco motivado depois de ';
    }
    if ($JVU->first() == 'Vitoria') {
        if ($sequenciaVisitante > 1) {
            $mensagemVisitante .= $sequenciaVisitante . ' vitórias';
        } else {
            $mensagemVisitante .= $sequenciaVisitante . ' vitória';
        }
    } else if ($JVU->first() == 'Derrota') {
        if ($sequenciaVisitante > 1) {
            $mensagemVisitante .= $sequenciaVisitante . ' derrotas';
        } else {
            $mensagemVisitante .= $sequenciaVisitante . ' derrota';
        }
    } else {
        if ($sequenciaVisitante > 1) {
            $mensagemVisitante .= $sequenciaVisitante . ' empates';
        } else {
            $mensagemVisitante .= $sequenciaVisitante . ' empate';
        }
    }
    $mensagemVisitante .= '. O último jogo';
    if ($jogosVisitanteUltimos->first()->campo) {
        $mensagemVisitante .= ' que ocorreu no';
        if (strtolower(substr($jogosVisitanteUltimos->first()->campo->name, 0, 5)) == 'campo') {
            $mensagemVisitante .= ' ' . $jogosVisitanteUltimos->first()->campo->name;
        } else {
            $mensagemVisitante .= ' campo ' . $jogosVisitanteUltimos->first()->campo->name;
        }
    }
    $mensagemVisitante .= ' ficou com o placar de ';
    if ($jogosVisitanteUltimos->first()->time_gols > $jogosVisitanteUltimos->first()->time_desafiado_gols) {
        $mensagemVisitante .=  $jogosVisitanteUltimos->first()->time_gols . 'x' . $jogosVisitanteUltimos->first()->time_desafiado_gols;
    } else {
        $mensagemVisitante .=  $jogosVisitanteUltimos->first()->time_desafiado_gols . 'x' . $jogosVisitanteUltimos->first()->time_gols;
    }
    $mensagemVisitante .= ' contra a equipe do ';
    $mensagemVisitante .= $jogosVisitanteUltimos->first()->time->name;
    $mensagemVisitante .= ' no dia ';
    $mensagemVisitante .= strftime('%d de %B', strtotime($jogosVisitanteUltimos->first()->data));
    if ($jogosVisitanteUltimos->first()->torneio_id == null) {
        $mensagemVisitante .= ' em um jogo amistoso ';
    } else {
        $mensagemVisitante .= ' pelo torneio ' . $jogosVisitanteUltimos->first()->torneio->nome;
    }
    $mensagemVisitante .= '. O time visitante costuma jogar no sistema tático ';
    $mensagemVisitante .= $jogo->time_desafiado->tatica;
    $mensagemVisitante .= '; Neste jogo dentro de casa, o técnico ';
    if ($jogo->time_desafiado->timeJogador->where('status', 5)->first()) {
        $mensagemVisitante .= $jogo->time_desafiado->timeJogador->where('status', 5)->first()->user->name;
    } else {
        $mensagemVisitante .= '  ainda não definido';
    }
    if ($JVU->first() == 'Vitoria') {
        $mensagemVisitante .= ' deverá optar por uma estratégia defensiva, procurando somente o contra-
            ataque, visando assim explorar os espaços deixados pelo seu oponente,
            privilegiando as transições rápidas, principalmente através dos lados. Um dos pontos fortes
            do conjunto visitante é a forma como conseguem reagir a uma situação de desvantagem.';
    } else if ($JVU->first() == 'Derrota') {
        $mensagemVisitante .= ' deverá optar por uma estratégia defensiva, procurando somente o contra-
            ataque, visando assim explorar os espaços deixados pelo seu oponente,
            privilegiando as transições rápidas, principalmente através dos lados. Um dos pontos fortes
            do conjunto visitante é a forma como conseguem reagir a uma situação de desvantagem.';
    } else {
        $mensagemVisitante .= ' deverá optar por uma estratégia defensiva, procurando somente
            o contra-ataque, visando assim explorar os espaços deixados pelo seu oponente,
            privilegiando as transições rápidas, principalmente através dos lados. Um dos pontos fortes
            do conjunto visitante é a forma como conseguem reagir a uma situação de desvantagem.';
    }


    $escalacaoMandante = 'Escalação: ';
    $escalacaoVisitante = 'Escalação: ';
    $contador = 0;
    $jogadoresMandante = $jogo->time->timeJogador->where('status', 1)->merge($jogo->time->timeJogador->where('status', 5));
    if ($jogadoresMandante->count()) {
        foreach ($jogadoresMandante as $jogador) {
            if (($contador + 1) == $jogadoresMandante->count()) {
                $escalacaoMandante .= $jogador->user->name . ' - Técnico.';
            } else {
                $escalacaoMandante .= $jogador->user->name . ' ' . $jogador->numero . ', ';
            }
            $contador++;
        }
    } else {
        $escalacaoMandante .= 'não definida.';
    }
    $contador = 0;
    $jogadoresDesafiado = $jogo->time_desafiado->timeJogador->where('status', 1)->merge($jogo->time_desafiado->timeJogador->where('status', 5));
    if ($jogadoresDesafiado->count()) {
        foreach ($jogadoresDesafiado as $jogador) {
            if (($contador + 1) == $jogadoresDesafiado->count()) {
                $escalacaoVisitante .= $jogador->user->name . ' - Técnico.';
            } else {
                $escalacaoVisitante .= $jogador->user->name . ' ' . $jogador->numero . ', ';
            }
            $contador++;
        }
    } else {
        $escalacaoMandante .= 'não definida.';
    }
    $contador = 0;
}
?>

@section('modal')

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

<!-- INICIO CONTENT -->
@section('content')
<script>
    function alteraViewJogos(view) {
        switch (view) {
            case 'mandante':
                document.getElementById('table-mandante').style.display = 'flex'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('mandante-pane').classList.add("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'visitante':
                document.getElementById('table-visitante').style.display = 'flex'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('visitante-pane').classList.add("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                break;
        }
    }
    
</script>

@if($user && !$jogo->torneio && $jogo->grupo && !$jogo->resultado && $jogo->user_id === $user->id)
<div id="modal-editar-jogo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Editar Partida</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form method="POST" action="{{ route('jogo.editar', $jogo->id) }}">
                @csrf
                <input type="hidden" name="time" value="{{ $time->id }}">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Data</label>
                                <input type="date" name="data" class="form-control" placeholder="Seleciona a data" value="{{$jogo->data}}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Horario</label>
                                <input type="time" name="horario" class="form-control" placeholder="Seleciona a data" value="{{$jogo->horario}}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Campo</label>
                                <select class="custom-select" name="campo">
                                    <option value="0">A definir</option>
                                    <?php 
                                        $camposMatch = App\Campo::where('cidade_id', $jogo->time->cidade_id)->orWhere('cidade_id', $jogo->time_desafiado->cidade_id)->get()    
                                    ?>
                                    @foreach($camposMatch as $campo)
                                        <option value="{{ $campo->id }}">{{ $campo->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info waves-effect waves-light">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div><!-- /.modal -->
@endif

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>

            @if (count($errors) > 0)
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> Ouve um erro.
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif

            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ Session::get('success') }}
                <button type="button" class="close" data-dismiss='alert' arial-label="Close">
                    <span aria-hidden="true"> &times; </span>
                </button>
            </div>
            @endif
            <div class="row">
                <div class="card-box" style="width: 100%; display:flex; padding: 1rem; flex-wrap: wrap;">
                    <!-- Começo esquerda-->
                    <div class="col-12 col-sm-12 col-md-7 col-lg-8 content-esq padding0">
                        <div style="position: absolute; width: 20px; height: 20px; right: 0; top: -28px;">
                            <div class="modalidade-icon">
                                @if($jogo->time->modalidade_id == 1)
                                <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                @elseif($jogo->time->modalidade_id == 2)
                                <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                @elseif($jogo->time->modalidade_id == 3)
                                <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                @elseif($jogo->time->modalidade_id == 4)
                                <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                @endif
                            </div>
                        </div>
                        <div class="match-header">
                            @if($jogo->torneio)
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0">
                                <div class="nome-torneio">
                                    <div class="content-torneio">
                                        <div class="brasao-torneio" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $jogo->torneio->nome_foto) . ')'); ?>;"></div>
                                        {{$jogo->torneio->nome}}
                                    </div>
                                </div>
                            </div>
                            @endif
                            <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                <a class="time-header" href="{{ route('home', $jogo->time->id) }}">
                                    <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>;"></div>
                                    <div class="nome-time-header">
                                        <h4>{{$jogo->time->name}}</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                <div class="score-horario"><span>{{substr($jogo->horario, 0, 5)}}</span></div>
                                <div class="score-main">
                                    <span>
                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                    </span>
                                </div>
                                @if($jogo->time_penaltys !== null || $jogo->time_desafiado_penaltys !== null)
                                    <div style="margin-bottom: 10px">
                                        <div class="score-data"><span>Penaltis</span></div>
                                        <div class="score-data">
                                            @if($jogo->time_penaltys !== null)
                                            <span class="penalty">{{$jogo->time_penaltys}}</span> 
                                            @endif
                                            <span>X</span>
                                            @if($jogo->time_desafiado_penaltys !== null)
                                            <span class="penalty">{{$jogo->time_desafiado_penaltys}}</span> 
                                            @endif
                                        </div>
                                    </div>
                                @endif
                                <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($jogo->data))}}</span></div>
                            </div>
                            <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                <a class="time-header" href="{{ route('home', $jogo->time_desafiado->id) }}">
                                    <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                    <div class="nome-time-header">
                                        <h4>{{$jogo->time_desafiado->name}}</h4>
                                    </div>
                                </a>
                            </div>
                            @if($user && $user->id == $jogo->user_id && !$jogo->resultado && strtotime($jogo->data . ' ' . $jogo->horario) < strtotime(now()) && $jogo->grupo != "Desafiado")
                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center">
                                    <button type="button" class="btn btn-success btn-xs waves-effect  waves-light" data-toggle="modal" data-target="#lancarJogo{{$jogo->id}}">Lançar resultado</button>
                                </div>
                            @endif
                        </div> <!-- Final Match header -->
                        <hr class="hr-jogo">
                        <!-- Início destaques -->
                        <div class="match-statistics">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="title-destaques">
                                    <h2>Destaques</h2>
                                </div>
                            </div>
                            <!-- Gols-->
                            @if(count($jogo->cartao->where('tipo', 'Vermelho')) + count($jogo->gol) + count($jogo->cartao->where('tipo', 'Amarelo')))
                            @if(count($jogo->gol))
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 line-destaques">
                                <div class="col-5 col-sm-5 col-md-5 col-lg-5">
                                    @foreach($jogo->gol->where('time_id', $jogo->time->id)->sortBy('tempo') as $gol)
                                    <div class="nome-destaque esq">
                                        <a href="{{ route('jogadorShow', $gol->user->id) }}">
                                            <span>{{$gol->user->name.' '.$gol->tempo."'"}}</span>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="col-2 col-sm-2 col-md-2 col-lg-2 icons-destaques-div">
                                    <img  src="{{asset('assets/images/soccer-ball.png')}}" alt="" style="width: 24px; height: 24px;">
                                </div>
                                <div class="col-5 col-sm-5 col-md-5 col-lg-5">
                                    @foreach($jogo->gol->where('time_id', $jogo->time_desafiado->id)->sortBy('tempo') as $gol)
                                    <a href="{{ route('jogadorShow', $gol->user->id) }}">
                                        <div class="nome-destaque dir">
                                            <span>{{$gol->user->name.' '.$gol->tempo."'"}}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            <!-- Cartões amarelos -->
                            @if(count($jogo->cartao->where('tipo', 'Amarelo')))
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 line-destaques">
                                <div class="col-5 col-sm-5 col-md-5 col-lg-5">
                                    @foreach($jogo->cartao->where('tipo', 'Amarelo')->where('time_id', $jogo->time_id)->sortBy('tempo') as $cartao)
                                    <a href="{{ route('jogadorShow', $cartao->user->id) }}">
                                        <div class="nome-destaque esq">
                                            <span>{{$cartao->user->name.' '.$cartao->tempo."'"}}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                                <div class="col-2 col-sm-2 col-md-2 col-lg-2 icons-destaques-div">
                                    <img  src="{{asset('assets/images/yellow-card.svg')}}" alt="" style="width: 24px; height: 24px;">
                                </div>
                                <div class="col-5 col-sm-5 col-md-5 col-lg-5">
                                    @foreach($jogo->cartao->where('tipo', 'Amarelo')->where('time_id', $jogo->time_desafiado_id)->sortBy('tempo') as $cartao)
                                    <a href="{{ route('jogadorShow', $cartao->user->id) }}">
                                        <div class="nome-destaque dir">
                                            <span>{{$cartao->user->name.' '.$cartao->tempo."'"}}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            <!-- Cartões vermelhos -->
                            @if(count($jogo->cartao->where('tipo', 'Vermelho')))
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12 line-destaques">
                                <div class="col-5 col-sm-5 col-md-5 col-lg-5">
                                    @foreach($jogo->cartao->where('tipo', 'Vermelho')->where('time_id', $jogo->time_id)->sortBy('tempo') as $cartao)
                                    <a href="{{ route('jogadorShow', $cartao->user->id) }}">
                                        <div class="nome-destaque esq">
                                            <span>{{$cartao->user->name.' '.$cartao->tempo."'"}}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                                <div class="col-2 col-sm-2 col-md-2 col-lg-2 icons-destaques-div">
                                    <img  src="{{asset('assets/images/red-card.svg')}}" alt="" style="width: 24px; height: 24px;">
                                </div>
                                <div class="col-5 col-sm-5 col-md-5 col-lg-5">
                                    @foreach($jogo->cartao->where('tipo', 'Vermelho')->where('time_id', $jogo->time_desafiado_id)->sortBy('tempo') as $cartao)
                                    <a href="{{ route('jogadorShow', $cartao->user->id) }}">
                                        <div class="nome-destaque dir">
                                            <span>{{$cartao->user->name.' '.$cartao->tempo."'"}}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            @else
                            <div class="col-12" style="display: flex; flex-wrap: wrap;">
                                <div class="col-12 col-lg-6" style="border-right: 1px solid #E1E6EB;">
                                    @if($jogosMandanteCasa->count())
                                    <div class="ultimos-mandante-visitante">Ultimos jogos do mandante em casa</div>
                                    @foreach($jogosMandanteCasa as $jogoForeach) <div class="row-jogo">
                                        <div class="data-jogo">
                                            <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogoForeach->data))}} / {{substr($jogoForeach->horario, 0, 5)}}</div>
                                            <div class="linha-jogo"></div>
                                        </div>
                                        <a class="jogo-prev" href="{{route('jogos.show', $jogoForeach->id)}}">
                                            <div class="time-col esq">
                                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogoForeach->time->nome_foto) . ')'); ?>">
                                                </div>
                                                <div class="nome-time-col">
                                                    <span>{{$jogoForeach->time->name}}</span>
                                                </div>
                                            </div>
                                            <div class="placar-col">
                                                <div class="placar-content">
                                                    @if($jogoForeach->time_penaltys !== null)
                                                    <span class="penalty">({{$jogoForeach->time_penaltys}})</span> 
                                                    @endif
                                                    {{$jogoForeach->time_gols . '-' . $jogoForeach->time_desafiado_gols}}
                                                    @if($jogoForeach->time_desafiado_penaltys !== null)
                                                    <span class="penalty">({{$jogoForeach->time_desafiado_penaltys}})</span> 
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="time-col dir">
                                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogoForeach->time_desafiado->nome_foto) . ')'); ?>"></div>
                                                <div class="nome-time-col">
                                                    <span>{{$jogoForeach->time_desafiado->name}}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
                                    @else
                                    <div class="sem-posts">
                                        <div class="barra-sem"></div>
                                        <div class="text-sem">
                                            <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                                            <span class="subtitulo-sem">Esse time ainda não jogou nenhum jogo!</span> <!-- Só exibir no seu feed -->
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-12 col-lg-6">
                                    @if($jogosVisitanteFora->count())
                                    <div class="ultimos-mandante-visitante">Ultimos jogos do Visitante fora de casa</div>
                                    @foreach($jogosVisitanteFora as $jogoForeach2) <div class="row-jogo">
                                        <div class="data-jogo">
                                            <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogoForeach2->data))}} / {{substr($jogoForeach2->horario, 0, 5)}}</div>
                                            <div class="linha-jogo"></div>
                                        </div>
                                        <a class="jogo-prev" href="{{route('jogos.show', $jogoForeach2->id)}}">
                                            <div class="time-col esq">
                                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogoForeach2->time->nome_foto) . ')'); ?>">
                                                </div>
                                                <div class="nome-time-col">
                                                    <span>{{$jogoForeach2->time->name}}</span>
                                                </div>
                                            </div>
                                            <div class="placar-col">
                                                <div class="placar-content">
                                                    @if($jogoForeach2->time_penaltys !== null)
                                                    <span class="penalty">({{$jogoForeach2->time_penaltys}})</span> 
                                                    @endif
                                                    {{$jogoForeach2->time_gols . '-' . $jogoForeach2->time_desafiado_gols}}
                                                    @if($jogoForeach2->time_desafiado_penaltys !== null)
                                                    <span class="penalty">({{$jogoForeach2->time_desafiado_penaltys}})</span> 
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="time-col dir">
                                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogoForeach2->time_desafiado->nome_foto) . ')'); ?>"></div>
                                                <div class="nome-time-col">
                                                    <span>{{$jogoForeach2->time_desafiado->name}}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
                                    @else
                                    <div class="sem-posts">
                                        <div class="barra-sem"></div>
                                        <div class="text-sem">
                                            <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                                            <span class="subtitulo-sem">Esse time ainda não jogou nenhum jogo!</span> <!-- Só exibir no seu feed -->
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @endif
                        </div>
                        @if($jogo->resultado == null)
                        <!-- Final destaques -->
                        <hr class="hr-jogo">
                        <!-- Início análise -->
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                            <div class="title-destaques">
                                <h2>Análise</h2>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 line-analise">
                            <div class="titulo-analise-time">
                                <h6>Análise do {{$jogo->time->name}}</h6>
                            </div>
                            @if($JMU->count())
                            <div class="analise-time-texto">
                                <span>{{$mensagemMandante}}</span>
                            </div>
                            <div class="analise-time-texto" style="margin-top: 10px;">
                                <span>{{$escalacaoMandante ?? 'Escalação não encontrada' }}</span>
                            </div>
                            @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <span class="titulo-sem">Não temos uma previsão...</span>
                                    <span class="subtitulo-sem">Esse time ainda não jogou nenhum jogo!</span> <!-- Só exibir no seu feed -->
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 line-analise">
                            <div class="titulo-analise-time">
                                <h6>Análise do {{$jogo->time_desafiado->name}}</h6>
                            </div>
                            @if($JVU->count())
                            <div class="analise-time-texto">
                                <span>{{$mensagemVisitante}}</span>
                            </div>
                            <div class="analise-time-texto" style="margin-top: 10px;">
                                <span>{{$escalacaoVisitante ?? 'Escalação não encontrada' }}</span>
                            </div>
                            @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                                    <span class="subtitulo-sem">Esse time ainda não jogou nenhum jogo!</span> <!-- Só exibir no seu feed -->
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif
                        <!-- Final análise -->
                    </div>
                    <!-- Final esquerda-->
                    <!-- Começo direita-->
                    <div class="col-12 col-sm-12 col-md-5 col-lg-4 match-info" style="padding: 0;">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 match-info">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="title-infos">
                                    <h2>INFORMAÇÕES DA PARTIDA</h2>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <div class="infos-partida">
                                    <h6>Data</h6>
                                    <span>{{strftime ( '%A, %d de %B', strtotime($jogo->data))}}, {{substr($jogo->horario, 0, 5)}}</span>
                                </div>
                            </div>
                            <div class="col-6 col-sm-6 col-md-6 col-lg-6">
                                <div class="infos-partida">
                                    <h6>Campo</h6>
                                    @if($jogo->torneio && $jogo->torneio->campo_padrao)
                                        <span>{{$jogo->torneio->campo_padrao}}</span>
                                    @else
                                        @if($jogo->campo)
                                        <span>{{$jogo->campo->name}}</span>
                                        @else
                                        <span>Não definido</span>
                                        @endif
                                    @endif
                                </div>
                                @if($user && !$jogo->torneio && $jogo->grupo && !$jogo->resultado && $jogo->user_id === $user->id)
                                    <button type="button" class="btn btn-danger btn-xs waves-effect  waves-light" data-toggle="modal" data-target="#modal-editar-jogo">Editar</button>
                                @endif
                            </div>
                           
                        </div>
                        <hr class="hr-jogo">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 match-info">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="title-infos">
                                    <h2>Últimas partidas</h2>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <div style="height: 35px; width: 100%; display: flex; justify-content: space-between; min-width: 280px; border-bottom: 1px solid #E1E6EB;  ">
                                    <div class="menu-capa-item menu-item-selected" onclick="alteraViewJogos('mandante')" id="mandante-pane"><span>Mandante</span></div>
                                    <div class="menu-capa-item" onclick="alteraViewJogos('visitante')" id="visitante-pane"><span>Visitante</span></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="table-jogos-div" id="table-mandante">
                                    @if($jogosMandante->count())
                                    @foreach($jogosMandante as $jogo) <div class="row-jogo">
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
                                                    @if($jogo->time_penaltys !== null)
                                                    <span class="penalty">({{$jogo->time_penaltys}})</span> 
                                                    @endif
                                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                                    @if($jogo->time_desafiado_penaltys !== null)
                                                    <span class="penalty">({{$jogo->time_desafiado_penaltys}})</span> 
                                                    @endif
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
                                    <div class="sem-posts">
                                        <div class="barra-sem"></div>
                                        <div class="text-sem">
                                            <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                                            <span class="subtitulo-sem">Esse time ainda não jogou nenhum jogo!</span> <!-- Só exibir no seu feed -->
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="table-jogos-div" id="table-visitante" style="display: none;">
                                    @if($jogosVisitante->count())
                                    @foreach($jogosVisitante as $jogo) <div class="row-jogo">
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
                                                    @if($jogo->time_penaltys !== null)
                                                    <span class="penalty">({{$jogo->time_penaltys}})</span> 
                                                    @endif
                                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                                    @if($jogo->time_desafiado_penaltys !== null)
                                                    <span class="penalty">({{$jogo->time_desafiado_penaltys}})</span> 
                                                    @endif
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
                                    <div class="sem-posts">
                                        <div class="barra-sem"></div>
                                        <div class="text-sem">
                                            <!--<span class="titulo-sem">Não há jogos a serem exibidos...</span>-->
                                            <span class="subtitulo-sem">Esse time ainda não jogou nenhum jogo!</span> <!-- Só exibir no seu feed -->
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .analise-time-texto span {
        line-height: 1.5em !important;
        font-size: 0.9em !important;
        color: #4f5358 !important;
    }

    .titulo-analise-time h6 {
        font-size: 1.3em !important;
        color: #4f5358 !important;
    }

    .content-esq {
        border-right: 1px solid #E1E6EA;
    }

    .match-header {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
    }

    .nome-torneio {
        padding: 0 6px;
    }

    .content-torneio {
        display: flex;
        margin-bottom: 12px;
        color: #323C46;
        font-size: 12px;
        font-weight: bold;
        align-items: center;
    }

    .brasao-torneio {
        width: 26px;
        height: 26px;
        border-radius: 13px;
        background-position: center;
        background-size: cover;
        margin-right: 6px;
    }

    .padding0 {
        padding: 0;
    }

    .time-header {
        text-decoration: none;
        margin-top: 24px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: center;
        font-size: 18px;
        font-weight: 700;
    }

    .foto-time-header {
        width: 42px;
        height: 42px;
        background-size: cover;
        background-position: center;
    }

    .nome-time-header {
        margin-top: 12px;
        text-align: center;
    }

    .nome-time-header h4 {
        color: #8C96A0;
    }

    .score-horario,
    .score-data {
        font-size: 14px;
        font-weight: 300;
        color: #8C96A0;
        display: flex;
        width: 100%;
        text-align: center;
        justify-content: center;
        line-height: 1.6;
    }

    .score-main {
        color: #2b343d;
        font-size: 30px;
        font-weight: 700;
        display: flex;
        width: 100%;
        text-align: center;
        justify-content: center;
        margin: 6px 0;
    }

    .score-data span.penalty {
        color: #5c6268;
        font-size: 16px;
        font-weight: 700;
        margin: 0 5px;
    }

    .score-div {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .padding18 {
        padding: 0 18px;
    }

    .title-infos {
        width: 100%;
        display: flex;
        justify-content: flex-start;
    }

    .title-infos h2,
    .title-destaques h2 {
        font-size: 18px;
        line-height: 1.4;
        color: #2b343d;
        margin-bottom: 18px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .infos-partida h6 {
        color: #8C96A0;
        font-size: 14px;
        margin-bottom: 6px;
        line-height: 1.4;
        font-weight: 500;
    }

    .infos-partida span {
        color: #323C46;
        line-height: 1.5;
        font-weight: 300;
    }

    .infos-partida {
        margin-bottom: 18px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: flex-start;
    }

    .match-info {
        display: flex;
        flex-wrap: wrap;
        height: fit-content;
    }

    .match-statistics {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
    }

    .hr-jogo {
        background: #E1E6EA;
        height: 1px;
        width: 100%;
        margin: 24px 0;
        border-top: 0;
    }

    .title-destaques {
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .icons-destaques-div {
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .nome-destaque {
        margin-top: 5px;
    }

    .nome-destaque span {
        color: #8C96A0;
        font-size: 12px;
        line-height: 14px;
        font-weight: 300;
    }

    .dir {
        display: flex;
        justify-content: flex-end;
        text-align: right;
    }

    .esq {
        display: flex;
        justify-content: flex-start;
        text-align: left;
    }

    .line-destaques {
        padding-top: 18px;
        display: flex;
        flex-wrap: wrap;
    }

    .line-destaques:last-child {
        margin-bottom: 10px;
    }

    @media (max-width: 576px) {
        .card-box {
            padding: 1rem 0.5rem !important;
        }

        .line-destaques {
            padding: 18px 0 0 0;
        }

        .line-destaques div:nth-child(1) {
            padding-left: 0;
        }

        .line-destaques div:nth-child(3) {
            padding-right: 0;
        }

        .title-infos {
            justify-content: center;
        }

        .match-info {
            padding: 0 !important;
        }
    }

    .titulo-analise-time,
    .analise-time-texto {
        width: 100%;
        display: flex;
        justify-content: flex-start;
        text-align: left;
    }

    .titulo-analise-time h6 {
        color: #8C96A0;
        font-size: 14px;
        margin-bottom: 6px;
        line-height: 1.4;
        font-weight: 500;
    }

    .analise-time-texto span {
        color: #8C96A0;
        font-size: 12px;
        line-height: 14px;
        font-weight: 300;
    }

    .line-analise {
        margin-bottom: 18px;
        padding-right: 18px;
    }

    .sem-posts {
        margin: 18px 0;
    }

    .titulo-sem {
        font-size: 18px;
    }

    .nome-time-col {
        width: 100%;
        font-size: 14px;
        overflow: hidden;
        white-space: nowrap;
    }

    .placar-col {
        font-size: 14px;
    }

    .jogo-prev {
        margin: 0;
    }

    .foto-time-col {
        min-width: 24px;
        width: 24px;
        height: 24px;
    }

    .placar-content {
        font-size: 14px !important;
    }

    .placar-content .penalty {
        font-size: 12px !important;
    }

    .time-col {
        padding: 2px;
        width: 42%;
    }

    .placar-col {
        padding: 0;
        width: 35%;
    }
</style>
@endsection