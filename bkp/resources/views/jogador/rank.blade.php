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
                    500: function(data) {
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
        alteraViewJogos(1)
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

    function loadMoreFn(el) {
        var mod = $(el).attr('aria-mod')
        var page = parseInt($(el).attr('aria-page'));
        var posts = $("#table-" + mod);
        $.get(`/users?page=${page + 1}`, function(response) {
            $(el).attr('aria-page', parseInt(page) + 1);
            var newPostsTable = $(response).find("#table-" + mod)
            var newPostsArr = $(newPostsTable).find(".card-jogador")

            posts.remove($(el).parent());
            posts.append(newPostsArr);
            posts.append($(el).parent());
        });
    };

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
                    <h1>Jogadores</h1>
                    <div id="buscar-times-2" class="w-fade" style=" width: 100%;display: flex !important;">
                        <div class="filter-wrapper">
                            <div class="right-btns-torneio col-12" style="padding-bottom: 0 !important; padding-left: 16px;">
                                <div class="dropdown col-5 col-md-3" style="margin-right: 12px; padding-right: 62px !important; min-width: 196px !important;">
                                    <select class="custom-select" name="categoria" id="categoria-dropdown">
                                        <option value="0">Categoria</option>
                                        @foreach ($categorias as $categoria)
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
                <div style="height: 35px; width: 100%; margin-bottom: 18px; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;" class="jogadores-tabs">
                    @foreach ($modalidades as $key => $mod)
                    <div class="menu-capa-item {{ $key == 0 ? 'menu-item-selected' : '' }}" onclick="alteraViewJogos({{ $mod->id }})" id="{{ $mod->id }}-pane"><span>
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

                <div class="col-12 galeria-jogadores" id="table-1" style="display: {{ $key == 0 ? 'flex' : 'none' }}">

                    @foreach ($jogadoresCampo as $jogador)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')'; ?>;">
                                @if ($jogador->status == 5 || $jogador->status == 6)
                                <div class="icon-tecnico" title="Técnico">T</div>
                                @endif
                                @if ($jogador->isjogador)
                                <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                @endif
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/jogador/show/{{ $jogador->id }}">{{ $jogador->name }}</a>
                                @php
                                $gols = $jogador->gol_count;
                                $varGols = $gols == 0 ? $gols . ' gols' : ($gols == 1 ? $gols . ' gol' : $gols . ' gols');
                                $seg = $jogador->follow->count();
                                $varSegs = $seg == 0 ? $seg . ' seguidores' : ($seg == 1 ? $seg . ' seguidor' : $seg . ' seguidores');
                                $jogos = $jogador->qtde_jogos;
                                $varJogos = $jogos == 0 ? $jogos . ' jogos' : ($jogos == 1 ? $jogos . ' jogo' : $jogos . ' jogos');
                                @endphp
                                <span>{{ $varJogos . ' ' . $varGols . ' ' . $varSegs }}</span>
                                <div class="button-seguir">
                                    @if ($user && $jogador->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="user"><i class="fe-user-check"></i></button>
                                    @elseif(!$user || ($user && $jogador->id != Auth::user()->id))
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="user">Seguir</button>
                                    @endif
                                </div>
                            </div>
                            <div class="modalidade-icon">
                                @if ($jogador->modalidade_id == 1)
                                <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                @elseif($jogador->modalidade_id == 2)
                                <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                @elseif($jogador->modalidade_id == 3)
                                <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                @elseif($jogador->modalidade_id == 4)
                                <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    {{-- @if ($jogadoresCampo->count() > 0) --}}
                    {{-- $jogadoresCampo->links() --}}
                    <!--<div class="load-more-container">
                        <button class="load-more-btn" aria-mod="1" aria-page="1" onclick="loadMoreFn(this)">Carregar
                            mais</button>
                    </div>-->
                    {{-- @endif --}}
                </div>
                <div class="col-12 galeria-jogadores" id="table-2" style="display: {{ $key == 0 ? 'flex' : 'none' }}">

                    @foreach ($jogadoresAreia as $jogador)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')'; ?>;">
                                @if ($jogador->status == 5 || $jogador->status == 6)
                                <div class="icon-tecnico" title="Técnico">T</div>
                                @endif
                                @if ($jogador->isjogador)
                                <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                @endif
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/jogador/show/{{ $jogador->id }}">{{ $jogador->name }}</a>
                                @php
                                $gols = $jogador->gol_count;
                                $varGols = $gols == 0 ? $gols . ' gols' : ($gols == 1 ? $gols . ' gol' : $gols . ' gols');
                                $seg = $jogador->follow->count();
                                $varSegs = $seg == 0 ? $seg . ' seguidores' : ($seg == 1 ? $seg . ' seguidor' : $seg . ' seguidores');
                                $jogos = $jogador->qtde_jogos;
                                $varJogos = $jogos == 0 ? $jogos . ' jogos' : ($jogos == 1 ? $jogos . ' jogo' : $jogos . ' jogos');
                                @endphp
                                <span>{{ $varJogos . ' ' . $varGols . ' ' . $varSegs }}</span>
                                <div class="button-seguir">
                                    @if ($user && $jogador->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="user"><i class="fe-user-check"></i></button>
                                    @elseif(!$user || ($user && $jogador->id != Auth::user()->id))
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="user">Seguir</button>
                                    @endif
                                </div>
                            </div>
                            <div class="modalidade-icon">
                                @if ($jogador->modalidade_id == 1)
                                <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                @elseif($jogador->modalidade_id == 2)
                                <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                @elseif($jogador->modalidade_id == 3)
                                <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                @elseif($jogador->modalidade_id == 4)
                                <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    {{-- @if ($jogadoresAreia->count() > 0) --}}
                    {{-- $jogadoresAreia->links() --}}
                    <!--<div class="load-more-container">
                        <button class="load-more-btn" aria-mod="2" aria-page="2" onclick="loadMoreFn(this)">Carregar
                            mais</button>
                    </div>-->
                    {{-- @endif --}}
                </div>
                <div class="col-12 galeria-jogadores" id="table-3" style="display: {{ $key == 0 ? 'flex' : 'none' }}">

                    @foreach ($jogadoresSociety as $jogador)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')'; ?>;">
                                @if ($jogador->status == 5 || $jogador->status == 6)
                                <div class="icon-tecnico" title="Técnico">T</div>
                                @endif
                                @if ($jogador->isjogador)
                                <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                @endif
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/jogador/show/{{ $jogador->id }}">{{ $jogador->name }}</a>
                                @php
                                $gols = $jogador->gol_count;
                                $varGols = $gols == 0 ? $gols . ' gols' : ($gols == 1 ? $gols . ' gol' : $gols . ' gols');
                                $seg = $jogador->follow->count();
                                $varSegs = $seg == 0 ? $seg . ' seguidores' : ($seg == 1 ? $seg . ' seguidor' : $seg . ' seguidores');
                                $jogos = $jogador->qtde_jogos;
                                $varJogos = $jogos == 0 ? $jogos . ' jogos' : ($jogos == 1 ? $jogos . ' jogo' : $jogos . ' jogos');
                                @endphp
                                <span>{{ $varJogos . ' ' . $varGols . ' ' . $varSegs }}</span>
                                <div class="button-seguir">
                                    @if ($user && $jogador->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="user"><i class="fe-user-check"></i></button>
                                    @elseif(!$user || ($user && $jogador->id != Auth::user()->id))
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="user">Seguir</button>
                                    @endif
                                </div>
                            </div>
                            <div class="modalidade-icon">
                                @if ($jogador->modalidade_id == 1)
                                <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                @elseif($jogador->modalidade_id == 2)
                                <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                @elseif($jogador->modalidade_id == 3)
                                <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                @elseif($jogador->modalidade_id == 4)
                                <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    {{-- @if ($jogadoresSociety->count() > 0) --}}
                    {{-- $jogadoresSociety->links() --}}
                    <!-- <div class="load-more-container">
                        <button class="load-more-btn" aria-mod="3" aria-page="3" onclick="loadMoreFn(this)">Carregar
                            mais</button>
                    </div> -->
                    {{-- @endif --}}
                </div>
                <div class="col-12 galeria-jogadores" id="table-4" style="display: {{ $key == 0 ? 'flex' : 'none' }}">

                    @foreach ($jogadoresSalao as $jogador)
                    <div class="col-12 col-md-6 col-lg-4 card-jogador">
                        <div class="content-jogador">
                            <div class="foto-jogador-card" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')'; ?>;">
                                @if ($jogador->status == 5 || $jogador->status == 6)
                                <div class="icon-tecnico" title="Técnico">T</div>
                                @endif
                                @if ($jogador->isjogador)
                                <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                @endif
                            </div>
                            <div class="infos-jogador-card">
                                <a href="/jogador/show/{{ $jogador->id }}">{{ $jogador->name }}</a>
                                @php
                                $gols = $jogador->gol_count;
                                $varGols = $gols == 0 ? $gols . ' gols' : ($gols == 1 ? $gols . ' gol' : $gols . ' gols');
                                $seg = $jogador->follow->count();
                                $varSegs = $seg == 0 ? $seg . ' seguidores' : ($seg == 1 ? $seg . ' seguidor' : $seg . ' seguidores');
                                $jogos = $jogador->qtde_jogos;
                                $varJogos = $jogos == 0 ? $jogos . ' jogos' : ($jogos == 1 ? $jogos . ' jogo' : $jogos . ' jogos');
                                @endphp
                                <span>{{ $varJogos . ' ' . $varGols . ' ' . $varSegs }}</span>
                                <div class="button-seguir">
                                    @if ($user && $jogador->isFollowed())
                                    <input type="hidden" class="acao" value="unfollow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="user"><i class="fe-user-check"></i></button>
                                    @elseif(!$user || ($user && $jogador->id != Auth::user()->id))
                                    <input type="hidden" class="acao" value="follow">
                                    <input type="hidden" class="torneioId" value="{{ $jogador->id }}">
                                    <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="user">Seguir</button>
                                    @endif
                                </div>
                            </div>
                            <div class="modalidade-icon">
                                @if ($jogador->modalidade_id == 1)
                                <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                @elseif($jogador->modalidade_id == 2)
                                <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                @elseif($jogador->modalidade_id == 3)
                                <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                @elseif($jogador->modalidade_id == 4)
                                <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                    {{-- @if ($jogadoresSalao->count() > 0) --}}
                    {{-- $jogadoresSalao->links() --}}
                    <!-- <div class="load-more-container">
                        <button class="load-more-btn" aria-mod="4" aria-page="4" onclick="loadMoreFn(this)">Carregar
                            mais</button>
                    </div> -->
                    {{-- @endif --}}
                </div>
            </div>
        </div>

    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        $(function() {
            var $ul = $('nav[role="navigation"]');
            $ul.hide(); // Prevent the default Laravel paginator from showing, but we need the links...
        });
    })
</script>
@endsection