@extends('layouts.master')
@section('modal')

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

@section('content')
<script>
    var usuarios = parseInt("<?php

                                use Illuminate\Support\Facades\Auth;

                                echo $users->count(); ?>");
    var times = parseInt("<?php echo $times->count(); ?>");

    function alteraViewJogos(view) {
        switch (view) {
            case 'usuarios':
                if (document.getElementById('table-usuarios'))
                    document.getElementById('table-usuarios').style.display = 'flex';
                if (document.getElementById('table-times'))
                    document.getElementById('table-times').style.display = 'none';
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'none';
                if (document.getElementById('table-jogadores'))
                    document.getElementById('table-jogadores').style.display = 'none';
                if (document.getElementById('filtros-top'))
                    document.getElementById('filtros-top').style.display = 'none';
                if (document.getElementById('filtros-hidden'))
                    document.getElementById('filtros-hidden').style.display = 'flex';

                if (document.getElementById('usuarios-pane'))
                    document.getElementById('usuarios-pane').classList.add("menu-item-selected");
                if (document.getElementById('times-pane'))
                    document.getElementById('times-pane').classList.remove("menu-item-selected");
                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('jogadores-pane'))
                    document.getElementById('jogadores-pane').classList.remove("menu-item-selected");
                var textoBusca = document.getElementById("textoBusca");
                textoBusca.placeholder = "Buscar usuários";
                textoBusca.focus();
                break;
            case 'times':
                if (document.getElementById('table-times'))
                    document.getElementById('table-times').style.display = 'flex'
                if (document.getElementById('table-usuarios'))
                    document.getElementById('table-usuarios').style.display = 'none'
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'none'
                if (document.getElementById('table-jogadores'))
                    document.getElementById('table-jogadores').style.display = 'none'
                if (document.getElementById('filtros-top'))
                    document.getElementById('filtros-top').style.display = 'flex'
                if (document.getElementById('filtros-hidden'))
                    document.getElementById('filtros-hidden').style.display = 'none';


                if (document.getElementById('times-pane'))
                    document.getElementById('times-pane').classList.add("menu-item-selected");
                if (document.getElementById('usuarios-pane'))
                    document.getElementById('usuarios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('jogadores-pane'))
                    document.getElementById('jogadores-pane').classList.remove("menu-item-selected");
                var textoBusca = document.getElementById("textoBusca");
                textoBusca.placeholder = "Buscar times";
                textoBusca.focus();
                break;
            case 'torneios':
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'flex'
                if (document.getElementById('table-times'))
                    document.getElementById('table-times').style.display = 'none'
                if (document.getElementById('table-usuarios'))
                    document.getElementById('table-usuarios').style.display = 'none'
                if (document.getElementById('table-jogadores'))
                    document.getElementById('table-jogadores').style.display = 'none'
                if (document.getElementById('filtros-top'))
                    document.getElementById('filtros-top').style.display = 'flex'
                if (document.getElementById('filtros-hidden'))
                    document.getElementById('filtros-hidden').style.display = 'none';


                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.add("menu-item-selected");
                if (document.getElementById('usuarios-pane'))
                    document.getElementById('usuarios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('times-pane'))
                    document.getElementById('times-pane').classList.remove("menu-item-selected");
                if (document.getElementById('jogadores-pane'))
                    document.getElementById('jogadores-pane').classList.remove("menu-item-selected");
                var textoBusca = document.getElementById("textoBusca");
                textoBusca.placeholder = "Buscar torneios";
                textoBusca.focus();
                break;
            case 'jogadores':
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'none'
                if (document.getElementById('table-times'))
                    document.getElementById('table-times').style.display = 'none'
                if (document.getElementById('table-usuarios'))
                    document.getElementById('table-usuarios').style.display = 'none'
                if (document.getElementById('table-jogadores'))
                    document.getElementById('table-jogadores').style.display = 'flex'
                if (document.getElementById('filtros-top'))
                    document.getElementById('filtros-top').style.display = 'none'
                if (document.getElementById('filtros-hidden'))
                    document.getElementById('filtros-hidden').style.display = 'flex';

                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('usuarios-pane'))
                    document.getElementById('usuarios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('times-pane'))
                    document.getElementById('times-pane').classList.remove("menu-item-selected");
                if (document.getElementById('jogadores-pane'))
                    document.getElementById('jogadores-pane').classList.add("menu-item-selected");
                var textoBusca = document.getElementById("textoBusca");
                textoBusca.placeholder = "Buscar jogadores";
                textoBusca.focus();
                break;
        }
    }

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
                /*statusCode: {
                    500: function (data) {
                        window.location.href = "/login";
                    }
                },*/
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
        $(document).on('click', '.btn-seguir', function(e) {
            console.log('oi');
            var acao = $(this).closest('div').find('.acao')
            var id = $(this).closest('div').find('.torneioId').val()
            var element = $(this)
            seguirUsuario(acao, id, element)
        });

        let activeAba = 'usuarios'

        if (usuarios == 0) {
            activeAba = 'times'
            if (times == 0) {
                activeAba = 'jogadores'
            }
        }
        alteraViewJogos(activeAba)
    })
</script>
<style>
    .modalidadetooltip {
        position: relative;
        display: inline-block;
        border-bottom: 1px dotted black;
    }

    .modalidadetooltip .tooltiptext {
        visibility: hidden;
        width: 120px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 0;

        /* Position the tooltip */
        position: absolute;
        z-index: 1;
    }

    .modalidadetooltip:hover .tooltiptext {
        visibility: visible;
    }
</style>
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
            <!-- start Conteúdo -->

            <div class="row">
                <style>
                    .right-btns-torneio {
                        flex-wrap: wrap;
                    }

                    @media (max-width: 767.98px) {

                        .right-btns-torneio .dropdown,
                        .right-btns-torneio .col-especial {
                            width: 100%;
                        }

                        .col-especial {
                            margin-right: 0 !important;
                            padding-right: 6px !important;
                            margin-bottom: 6px !important;
                            padding-left: 12px !important;
                        }

                        .app-search-box {
                            padding: 0 !important;
                            padding-right: 6px !important;
                            margin-top: 6px !important;
                            padding-left: 12px !important;
                        }

                        .app-search-box button {
                            width: 100%;
                        }

                        /* .dropdown {
                            margin-right: 6px !important;
                            margin-left: 6px !important;
                            padding: 0 3px;
                        } */

                        .left-0 {
                            /*margin-right: 0 !important;
                            margin-left: 12px !important;*/
                            margin-left: 0px !important;
                            margin-right: 0px !important;
                            padding-left: 6px !important;
                        }

                        #filtros-top {
                            padding-left: 6px;
                        }

                        #meu-campo-4 {
                            padding-left: 12px !important;
                            padding-right: 0px !important;
                        }

                        #meu-campo-5 {
                            padding-right: 12px !important;
                            padding-left: 0 !important;
                        }

                        #meu-campo-3 {
                            margin: 0 !important;
                            padding: 0px 6px !important;
                        }

                        #meu-campo-2 {
                            margin: 0 !important;
                            padding-left: 12px !important;
                        }
                    }

                    /*.right-btns-torneio .dropdown,
                    .right-btns-torneio .col-especial {
                        min-width: 100px;
                    }*/
                </style>
                <div class="col-12">
                    <div style="flex-wrap: wrap; display: flex;">
                        @if($users->count())
                        <div class="title-search-box">Usuários</div>
                        @foreach($users as $usuarioJogador)
                        <div class="col-12 col-md-6 col-lg-4 card-jogador">
                            <div class="content-jogador" <?php if ($usuarioJogador->id == Auth::user()->id) {
                                                                echo ('style="height: 100%;"');
                                                            } ?>>
                                <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/user/' . $usuarioJogador->nome_foto) . ')'); ?>;">
                                    @if($usuarioJogador->status == 5 || $usuarioJogador->status == 6)
                                    <div class="icon-tecnico" title="Técnico">T</div>
                                    @endif
                                    @if($usuarioJogador->isjogador)
                                    <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                    @endif
                                </div>
                                <div class="infos-jogador-card">
                                    <a href="/jogador/show/{{ $usuarioJogador->id }}">{{$usuarioJogador->name}}</a>
                                    @php
                                    if($usuarioJogador->isjogador)
                                    {
                                    $gols = $usuarioJogador->gol->count();
                                    $varGols = $gols == 0 ? $gols.' gols' : ($gols == 1 ? $gols.' gol' : $gols.' gols');
                                    $jogos = $usuarioJogador->qtde_jogos;
                                    $varJogos = $jogos == 0 ? $jogos.' jogos' : ($jogos == 1 ? $jogos.' jogo' : $jogos.' jogos');
                                    }else{
                                    $varGols = "";
                                    $varJogos = "";
                                    }
                                    $seg = $usuarioJogador->follow->count();
                                    $varSegs = $seg == 0 ? $seg.' seguidores' : ($seg == 1 ? $seg.' seguidor' : $seg.' seguidores');

                                    @endphp
                                    <span>{{ $varJogos.' '.$varGols.' '.$varSegs}}</span>
                                    <div class="button-seguir">
                                        @if($usuarioJogador->isFollowed())
                                        <input type="hidden" class="acao" value="unfollow">
                                        <input type="hidden" class="torneioId" value="{{$usuarioJogador->id}}">
                                        <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="user"><i class="fe-user-check"></i></button>
                                        @elseif($usuarioJogador->id != Auth::user()->id)
                                        <input type="hidden" class="acao" value="follow">
                                        <input type="hidden" class="torneioId" value="{{$usuarioJogador->id}}">
                                        <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="user">Seguir</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <div></div>
                        @endif
                        @if($torneios->count())
                        <div class="title-search-box">Torneios</div>
                        @foreach($torneios as $torneio)
                        <div class="col-12 col-md-6 col-lg-4 card-jogador">
                            <div class="content-jogador">
                                <div class="foto-jogador-card" style=" background-image: <?php echo ('url(' . asset('storage/torneio/' . $torneio->nome_foto) . ')'); ?>;">
                                </div>
                                <div class="infos-jogador-card">
                                    <a href="/torneios/{{ $torneio->id }}">{{$torneio->nome}}</a>
                                    <div class="modalidade-icon">
                                        @if($torneio->modalidade_id == 1)
                                        <i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>
                                        @elseif($torneio->modalidade_id == 2)
                                        <i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>
                                        @elseif($torneio->modalidade_id == 3)
                                        <i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>
                                        @elseif($torneio->modalidade_id == 4)
                                        <i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <div></div>
                        @endif
                        @if($jogadores->count())
                        <div class="title-search-box">Jogadores</div>
                        @foreach($jogadores as $jogador)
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
                                    <a href="/jogador/show/{{ $jogador->id }}">{{$jogador->name}}</a>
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
                                        <input type="hidden" class="torneioId" value="{{$jogador->id}}">
                                        <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="user"><i class="fe-user-check"></i></button>
                                        @elseif($jogador->id != Auth::user()->id)
                                        <input type="hidden" class="acao" value="follow">
                                        <input type="hidden" class="torneioId" value="{{$jogador->id}}">
                                        <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="user">Seguir</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <div></div>
                        @endif
                        @if($times->count())
                        <div class="title-search-box">Times</div>
                        @foreach($times as $time)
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
                                    <span>{{ $varJogos.' '.$varSeguidores}} </span>


                                    <div class="button-seguir">
                                        @if($time->userFantasma->isFollowed())
                                        <input type="hidden" class="acao" value="unfollow">
                                        <input type="hidden" class="torneioId" value="{{$time->userFantasma->id}}">
                                        <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir" data-type="time"><i class="fe-user-check"></i></button>
                                        @else
                                        <input type="hidden" class="acao" value="follow">
                                        <input type="hidden" class="torneioId" value="{{$time->userFantasma->id}}">
                                        <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia" data-type="time">Seguir</button>
                                        @endif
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