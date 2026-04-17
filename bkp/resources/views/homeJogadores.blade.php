@extends('layouts.master')

<?php

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use App\Jogo;

setlocale(LC_ALL, 'pt_BR.utf-8');
$userLogged = Auth::user();
$time = App\Time::where('user_id', $userLogged->id)->first();

$jogos = new Collection();
if ($time) {
    $jogos = Jogo::where('time_id', $time->id)->orWhere('time_desafiado_id', $time->id)
        ->select('jogos.id', 'jogos.data as data', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
        ->orderBy('data', 'DESC')
        ->get();
}
?>

<?php $resultado = 'Empate';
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

<!-- MODAIS -->
@section('modal')

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

<!-- CONTEUDO -->
@section('content')
<script>
    document.addEventListener("DOMContentLoaded", function(event) {

        $(".btn-seguir").on('click', function(e) {
            var acao = $(this).closest('div').find('.acao')
            var id = $(this).closest('div').find('.jogadorId').val()
            var element = $(this)
            seguirUsuario(acao, id, element)
        })
    });

    function alteraViewJogos(view) {
        switch (view) {
            case 'titulares':
                document.getElementById('table-titulares').style.display = 'flex'
                document.getElementById('table-inativos').style.display = 'none'
                document.getElementById('titulares-pane').classList.add("menu-item-selected");
                document.getElementById('inativos-pane').classList.remove("menu-item-selected");
                break;
            case 'inativos':
                document.getElementById('table-inativos').style.display = 'flex'
                document.getElementById('table-titulares').style.display = 'none'
                document.getElementById('inativos-pane').classList.add("menu-item-selected");
                document.getElementById('titulares-pane').classList.remove("menu-item-selected");
                break;
        }

    }

    function seguirUsuario(acaoClass, jogadorId, element) {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';

        let seguido_id = jogadorId;

        let seguidoTipo = 'user';

        let acao = acaoClass.val();

        let type = acao == 'follow' ? 'POST' : 'DELETE';

        $(function() {
            $.ajax({
                type: type,
                url: baseurl + 'follow/' + acao,
                data: {
                    'seguido_id': seguido_id,
                    'tipo': seguidoTipo
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    console.log("Erro:\n" + response);
                },
                statusCode: {
                    500: function (data) {
                        window.location.href = "/login";
                    }
                },
                success: function(response) {
                    if (acao == 'follow') {
                        acaoClass.val('unfollow');
                        element.text('');
                        element.append('<i class="fe-user-check"></i>');
                    } else {
                        acaoClass.val('follow');
                        element.text('Seguir');
                    }
                }
            })
        });
    }
</script>
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
            <div class="col-12 aba-jogadores" style="display: flex; justify-content: center; flex-wrap: wrap;">
                <div style="height: 35px; width: 100%; margin-bottom: 18px; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;">
                    <div class="menu-capa-item menu-item-selected" onclick="alteraViewJogos('titulares')" id="titulares-pane"><span>Ativos</span></div>
                    <div class="menu-capa-item" onclick="alteraViewJogos('inativos')" id="inativos-pane"><span>Inativos</span></div>
                </div>
                <div class="col-12 galeria-jogadores" id="table-titulares">
                    @if($jogadores->whereIn('status', [1, 2, 5, 6]))
                    @foreach($jogadores->whereIn('status', [1, 2, 5, 6])->sortByDesc(function($jogadorAtual)
                    {
                    return $jogadorAtual->follow->count();
                    }) as $jogador)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>;">
                                @if($jogador->status == 5 || $jogador->status == 6)
                                <div class="icon-tecnico" title="Técnico">T</div>
                                @endif
                                @if($jogador->isjogador)
                                <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                @endif
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/jogador/show/{{ $jogador->user_id }}">{{$jogador->name}}</a>
                                @php
                                $gols = $jogador->gol->count();
                                $varGols = $gols == 0 ? $gols.' gols' : ($gols == 1 ? $gols.' gol' : $gols.' gols');
                                $seg = $jogador->follow->count();
                                $varSegs = $seg == 0 ? $seg.' seguidores' : ($seg == 1 ? $seg.' seguidor' : $seg.' seguidores');
                                $jogos = $jogador->qtde_jogos;
                                $varJogos = $jogos == 0 ? $jogos.' jogos' : ($jogos == 1 ? $jogos.' jogo' : $jogos.' jogos');
                                @endphp
                                <span>{{ $varJogos.' '.$varGols.' '.$varSegs}}</span>
                                <div class="button-seguir">
                                    @if($jogador->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
                                    @elseif($jogador->id != Auth::user()->id)
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia">Seguir</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div></div>
                    @endif
                </div>
                <div class="col-12 galeria-jogadores" id="table-inativos" style="display: none">
                    @if($jogadores->where('status', 3))
                    @foreach($jogadores->where('status', 3) as $jogador)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>;">
                                @if($jogador->isjogador)
                                <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                @endif
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/jogador/show/{{ $jogador->user_id }}">{{$jogador->name}}</a>
                                @php
                                $gols = $jogador->gol->count();
                                $varGols = $gols == 0 ? $gols.' gols' : ($gols == 1 ? $gols.' gol' : $gols.' gols');
                                $seg = $jogador->follow->count();
                                $varSegs = $seg == 0 ? $seg.' seguidores' : ($seg == 1 ? $seg.' seguidor' : $seg.' seguidores');
                                $jogos = $jogador->qtde_jogos;
                                $varJogos = $jogos == 0 ? $jogos.' jogos' : ($jogos == 1 ? $jogos.' jogo' : $jogos.' jogos');
                                @endphp
                                <span>{{ $varJogos.' '.$varGols.' '.$varSegs}}</span>
                                <div class="button-seguir">
                                    @if($jogador->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
                                    @else
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia">Seguir</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection