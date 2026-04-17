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
<script>
    function seguirUsuario(acaoClass, torneioId, element) {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';

        let seguido_id = torneioId;

        let seguidoTipo = element.data('type');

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

    document.addEventListener("DOMContentLoaded", function(event) {
        const urlParams = new URLSearchParams(window.location.search);
        let element = document.getElementById("categoria-dropdown");
        element.value = urlParams.get('categoria') || 0;
        $(document).on('click', '.btn-seguir', function(e) {
            var acao = $(this).closest('div').find('.acao')
            var id = $(this).closest('div').find('.torneioId').val()
            var element = $(this)
            seguirUsuario(acao, id, element)
        });
    })

    function alteraViewJogos(view) {
        const abas = document.querySelector('.aba-jogadores').querySelectorAll('.menu-capa-item')
        for (let aba of abas) {
            aba.classList.remove("menu-item-selected");
        }

        document.getElementById(view + '-pane').classList.add("menu-item-selected");

        const tables = document.querySelectorAll('.galeria-jogadores')

        for (let table of tables) {
            table.style.display = 'none'
        }

        document.getElementById('table-' + view).style.display = 'flex'
    }

    function filterReload() {
        var e = document.getElementById("categoria-dropdown");
        var value = e.value;
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.set('categoria', value);
        window.location.search = urlParams;
    }
</script>
<div class="content-page">
    <div class="content">
        <div class="container-fluid" id="jogadores-container-fluid">
            <div class="spacement"></div>
            <div class="col-12 aba-jogadores" style="display: flex; justify-content: center; flex-wrap: wrap;">
                <div class="header-jogos" style="flex:1;">
                    <h1>Times</h1>
                    <div id="buscar-times-2" class="w-fade" style=" width: 100%;display: flex !important;">
                        <div class="filter-wrapper" >
                            <div class="right-btns-torneio col-12" style="padding-bottom: 0 !important; padding-left: 16px;">
                                <div class="dropdown col-5 col-md-3" style="margin-right: 12px; padding-right: 62px !important; min-width: 196px !important;">
                                    <select class="custom-select" name="categoria" id="categoria-dropdown">
                                        <option value="0">Categoria</option>
                                        @foreach($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">
                                            {{ $categoria->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                            </div>
                        </div>
                        <div class="app-search-box col-12 col-md-1" style="right: 12px;">
                            <div class="input-group">
                                <div class="input-group-append">
                                    <button class="btn" onclick="filterReload()">
                                        Filtrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div style="height: 35px; width: 100%; margin-bottom: 18px; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;">
                    @foreach($modalidades as $key => $mod)
                    <div class="menu-capa-item {{ ($key == 0) ? 'menu-item-selected' : ''}}" onclick="alteraViewJogos({{$mod->id}})" id="{{$mod->id}}-pane"><span>
                            @switch($mod->id)
                            @case(1)
                            Campo
                            @break

                            @case(2)
                            Areia
                            @break

                            @case(3)
                            Salão
                            @break

                            @case(4)
                            Society
                            @break

                            @default
                            Campo
                            @endswitch
                        </span></div>
                    @endforeach
                </div>
                @foreach($modalidades as $key => $mod)
                <div class="col-12 galeria-jogadores" id="table-{{$mod->id}}" style="display: {{ ($key == 0) ? 'flex' : 'none'}}">
                    @if($times->where('modalidade_id', $mod->id)->count())
                    @foreach($times->where('modalidade_id', $mod->id) as $time)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="border-radius:0; background-image: <?php echo ('url(' . asset('storage/user/' . $time->nome_foto) . ')'); ?>;">
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/home/{{ $time->id }}">{{$time->name}}</a>
                                @php
                                $jogos = $time->jogo->count();
                                $varJogos = $jogos == 0 ? $jogos.' jogos' : ($jogos == 1 ? $jogos.' jogo' : $jogos.' jogos');
                                $seguidores = $time->userFantasma->follow->count();
                                $varSeguidores = $seguidores == 0 ? $seguidores.' seguidores' : ($seguidores == 1 ? $seguidores.' seguidor' : $seguidores.' seguindo');
                                @endphp
                                <span>{{ $varJogos.' '.$varSeguidores}}</span>
                                <div class="button-seguir">
                                    @if($user && $time->userFantasma->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="torneioId" value="{{$time->userFantasma->id}}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="time"><i class="fe-user-check"></i></button>
                                    @else
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="torneioId" value="{{$time->userFantasma->id}}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="time">Seguir</button>
                                    @endif
                                </div>
                            </div>

                            <div class="modalidade-icon">
                                @if($time->modalidade_id == 1)
                                <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                @elseif($time->modalidade_id == 2)
                                <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                @elseif($time->modalidade_id == 3)
                                <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                @elseif($time->modalidade_id == 4)
                                <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <div class="sem-posts" style="margin-top: 18px;">
                        <!-- <div class="barra-sem"></div>
                        <div class="text-sem">
                            <span class="titulo-sem">Não há outros times a serem exibidos...</span>
                            <span class="subtitulo-sem">Mude de aba ou aguarde outros times se cadastrarem na plataforma e ele será exibido aqui!</span> <!-- Só exibir no seu feed -->
                    <!--</div>-->
                    </div>
                    @endif
                </div>
                @endforeach
        </div>
    </div>
</div>
@endsection