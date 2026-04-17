<?php

use Illuminate\Support\Facades\Auth;

$userLogged = Auth::user();
$time = App\Time::where('user_id', $userLogged ? $userLogged->id : 0)->first();
$timeJogador = $userLogged ? $userLogged->timeJogador->whereIn('status', [1, 2, 5, 6])->first() : null;

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_ALL, 'pt_BR.utf-8');

?>

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <?php /* <link rel="icon" href="{{ asset('assets/images/iconeFootbowl.png') }}" type="image/png" />
            <link rel="shortcut icon" href="{{ asset('assets/images/iconeFootbowl.png') }}"> */
    ?>

    <!-- <title>{{ env('APP_NAME') }}</title> -->
    <title>Footbowl</title>

    <!-- Scripts -->
    <!-- <script src="{{ asset('js/app.js') }}" defer></script> -->

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=PT+Mono&display=swap" rel="stylesheet">

    <!-- Styles -->
    <!-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> -->

    <!-- Plugins css -->
    <link href="{{ asset('assets/libs/flatpickr/flatpickr.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/responsive-style.css') }}" rel="stylesheet" type="text/css" />

    <!-- Lightbox css -->
    <link href="{{ asset('assets/libs/magnific-popup/magnific-popup.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('assets/libs/x-editable/bootstrap-editable.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/cropper/cropper.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-49786821-16"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-49786821-16');
    </script>
    <script>
        var searchOpened = false;

        function openMobileSearch() {
            var barra = document.getElementById('barra-de-pesquisa')
            if (searchOpened) {
                barra.classList.remove("barra-opened");
                document.querySelector('#search-users-box').style.display = 'none'
                searchOpened = false;
            } else {
                barra.classList.add("barra-opened");
                searchOpened = true;
            }
        }

        function mudaAltura() {

            var alturaPerfil = document.getElementById('perfil-card').offsetHeight
            var capa = document.getElementById('primeiro-menu')
            capa.style.height = alturaPerfil + "px"

            var larguraAtual = document.getElementById("campo").offsetWidth;
            if (larguraAtual <= 332) {
                var jogadores = document.getElementsByClassName("nomeJogador")
                let jogadors
                for (var i = 0; i < jogadores.length; i++) {
                    jogadors = jogadores[i]
                    jogadors.style.display = "none";
                }
            } else if (larguraAtual > 332) {
                var jogadores = document.getElementsByClassName("nomeJogador")
                let jogadorss
                for (var i = 0; i < jogadores.length; i++) {
                    jogadorss = jogadores[i]
                    jogadorss.style.display = "block";
                }
            }
        }

        function mudaLargura(num) {

            if (document.getElementsByClassName('num_jogador_foto')[num == 1 ? 0 : (document.getElementsByClassName(
                    'num_jogador_foto').length) - 1]) {
                var larguraNumero = document.getElementsByClassName('relative-div')[num == 1 ? 1 : (document
                    .getElementsByClassName('relative-div').length) - 1].offsetWidth * 0.28
                console.log(larguraNumero)
                var numeros = document.getElementsByClassName("num_jogador_foto")
                let jogador
                for (var i = 0; i < numeros.length; i++) {
                    jogador = numeros[i]
                    jogador.style.height = larguraNumero + "px";
                    jogador.style.width = larguraNumero + "px";
                }

                var numerosTec = document.getElementsByClassName("num_tecnico_foto")
                let jogadorTec
                for (var j = 0; j < numerosTec.length; j++) {
                    jogadorTec = numerosTec[j]
                    jogadorTec.style.height = larguraNumero + "px";
                    jogadorTec.style.width = larguraNumero + "px";
                }
            }
        }

        function onResize() {
            mudaLargura(1);
            mudaAltura();
        }


        function handleKeyUp(val) {
            if (val.length) {
                document.querySelector('#search-users-box').style.display = 'block'


                var xhr = new XMLHttpRequest();
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        var response = JSON.parse(xhr.responseText);
                        var users = response.users;
                        var times = response.times;
                        var jogadores = response.jogadores;
                        var torneios = response.torneios;
                        var body = '';

                        if (users.length || times.length || jogadores.length || torneios.length) {
                            if (users.length)
                                body += `<div class="title-search-box">Usuários</div>`
                            for (const user of users) {
                                body += `
                                    <div class="card-jogador card-search">
                                        <div class="content-jogador">
                                            <div class="foto-jogador-card" style="background-image: url(/storage/user/${user.nome_foto})">
                                                ${(user.status == 5 || user.status == 6) ? '<div class="icon-tecnico" title="Técnico">T</div>': ''}
                                                ${user.isjogador ? '<div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>' : ''}
                                            </div>
                                            <div class="infos-jogador-card col-auto">
                                                <a href="/jogador/show/${user.id}">${user.name}</a>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }
                            if (times.length)
                                body += `<div class="title-search-box">Times</div>`
                            for (const time of times) {
                                body += `
                                    <div class="card-jogador card-search">
                                        <div class="content-jogador">
                                            <div class="foto-jogador-card" style="background-image: url(/storage/user/${time.nome_foto})">
                                            </div>
                                            <div class="infos-jogador-card col-auto">
                                                <a href="/home/${time.id}">${time.name}</a>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }
                            if (jogadores.length)
                                body += `<div class="title-search-box">Jogadores</div>`
                            for (const jogador of jogadores) {
                                body += `
                                    <div class="card-jogador card-search">
                                        <div class="content-jogador">
                                            <div class="foto-jogador-card" style="background-image: url(/storage/user/${jogador.nome_foto})">
                                            </div>
                                            <div class="infos-jogador-card col-auto">
                                                <a href="/jogador/show/${jogador.id}">${jogador.name}</a>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }
                            if (torneios.length)
                                body += `<div class="title-search-box">Torneios</div>`
                            for (const torneio of torneios) {
                                body += `
                                    <div class="card-jogador card-search">
                                        <div class="content-jogador">
                                            <div class="foto-jogador-card" style="background-image: url(/storage/torneio/${torneio.nome_foto})">
                                            </div>
                                            <div class="infos-jogador-card col-auto">
                                                <a href="/torneios/${torneio.id}">${torneio.nome}</a>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }
                        } else {
                            body = `
                                    <div class="card-jogador card-search">
                                        <div class="content-jogador">
                                           Não foram encotrados usuários com esse termo, precione enter para mais resultados.
                                        </div>
                                    </div>
                                `;
                        }


                        document.getElementById('search-users-box').innerHTML = body;
                    }
                };
                xhr.open('GET', '/busca-box/' + val);
                xhr.send();
            } else {
                document.querySelector('#search-users-box').style.display = 'none'
                document.getElementById('search-users-box').innerHTML = '';
            }
        }
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
</head>

<body onresize="onResize()" onload="onResize()">
    <div id="app"></div>
    <div id="wrapper">
        <div class="navbar-custom">
            <ul class="list-unstyled topnav-menu float-right mb-0">
                <li id="barra-de-pesquisa" class="d-none d-sm-block barra-de-pesquisa">
                    <form id="barra-pesquisa" class="app-search" method="POST" action="{{ route('buscar') }}">
                        @csrf
                        <div class="app-search-box">
                            <div class="input-group">
                                <input type="text" id="text-pesquisa" class="form-control barra-busca-esq" name="text" placeholder="Pesquisar..." onkeyup="handleKeyUp(this.value)" autocomplete="off">
                                <div class="input-group-append">
                                    <div class="hide-green"></div>
                                    <button class="btn barra-busca-dir" type="button">
                                        <i class="fe-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div id="search-users-box"></div>
                        </div>
                    </form>
                </li>

                <!-- start Notifications -->
                <li class="dropdown notification-list">
                    <a class="nav-link dropdown-toggle  waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="fe-bell noti-icon" style="color:#111111"></i>
                        @yield('notifications_count')
                    </a>
                    <div class="dropdown-menu dropdown-menu-right dropdown-lg notifica" style="transform: translate3d(0, 0, 0);">

                        <!-- item-->
                        <div class="dropdown-item noti-title">
                            <h5 class="m-0">
                                <span class="float-right">
                                </span>Notificações
                            </h5>
                        </div>

                        <div class="slimscroll noti-scroll">

                            <!-- item-->
                            @yield('notificacoes')

                        </div>

                        <!-- All-->
                        <!-- <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item notify-all">
                        Ver tudo
                        <i class="fi-arrow-right"></i>
                    </a> -->
                    </div>
                </li>
                <!-- end Notifications -->

                <li class="search-responsive notification-list">
                    <a class="nav-link dropdown-toggle  waves-effect waves-light" onclick="openMobileSearch()" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <i class="fe-search noti-icon" style="color:#111111"></i>
                    </a>
                </li>

                {{-- <li class="search-responsive notification-list" id="team-button">
                    @if ($userLogged && $userLogged->time)
                    <a class="nav-link dropdown-toggle  waves-effect waves-light" href="{{ route('home', $userLogged->time->id) }}" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="{{asset('storage/user/'.$userLogged->time->nome_foto)}}" alt="" style=" width: 32px; height: 32px; border-radius: 30px;">
                </a>
                @elseif($timeJogador && $timeJogador->time)
                <a class="nav-link dropdown-toggle  waves-effect waves-light" href="{{ route('home', $timeJogador->time->id) }}">
                    <img src="{{asset('storage/user/'.$timeJogador->time->nome_foto)}}" alt="" style=" width: 32px; height: 32px; border-radius: 30px;">
                </a>
                @endif
                </li> --}}


                <!-- start TopProfile -->
                <li class="dropdown notification-list user-profile-container">
                    <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" style="
                    display: flex;
                    align-items: center;
                    height: -webkit-fill-available;
                    ">
                        @php
                        $stringCapaProfile = 'url(' . ($userLogged ? asset('storage/user/' . $userLogged->nome_foto) : asset('assets/images/perfil.png')) . ')';
                        @endphp
                        <div class="miniatura-foto-div">
                            <div class="miniatura-foto-32" style="background-image: <?php echo $stringCapaProfile; ?>"></div>
                        </div>
                        <div style="display: flex; flex-direction: column; align-items: flex-start;">
                            <span class="pro-user-name ml-1" style="line-height: initial;">{{ $userLogged ? $userLogged->name : 'Convidado' }}<i class="mdi mdi-chevron-down"></i></span>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right profile-dropdown ">

                        <!-- item-->
                        <!-- <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Bem vindo !</h6>
                        </div> -->

                        <!-- item-->

                        @if ($userLogged && $userLogged->time)
                        <a href="{{ route('home', $userLogged->time->id) }}" class="dropdown-item notify-item my-team">
                            <img src="{{ asset('storage/user/' . $userLogged->time->nome_foto) }}" alt="" style=" width: 22px; height: 22px; border-radius: 30px;">
                            <span>{{ $userLogged->time->name }}</span>
                        </a>
                        @elseif($timeJogador && $timeJogador->time)
                        <a href="{{ route('home', $timeJogador->time->id) }}" class="dropdown-item notify-item my-team">
                            <img src="{{ asset('storage/user/' . $timeJogador->time->nome_foto) }}" alt="" style=" width: 22px; height: 22px; border-radius: 30px;">
                            <span>{{ $timeJogador->time->name }}</span>
                        </a>
                        @endif

                        <div class="dropdown-divider"></div>
                        <div class="dropdown-item notify-item">
                          <h5 class="text-overflow m-0">Classificação</h5>
                        </div>
                        <a href="{{ route('rank') }}" class="dropdown-item notify-item">
                          <i class="mdi mdi-soccer"></i>
                          <span>Times</span>
                        </a>
                        <a href="{{ route('artilharia') }}" class="dropdown-item notify-item">
                            <i class="mdi mdi-medal"></i>
                            <span>Artilharia</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('users.index') }}" class="dropdown-item notify-item">
                            <i class="mdi mdi-soccer"></i>
                            <span>Jogadores</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('mensagens.inbox') }}" class="dropdown-item notify-item">
                            <i class="mdi mdi-message-outline"></i>
                            <span>Mensagens</span>
                        </a>
                        <a href="{{ route('jogadorShow', $userLogged ? $userLogged->id : 0) }}" class="dropdown-item notify-item">
                            <i class="fe-home"></i>
                            <span>Meu Perfil</span>
                        </a>
                        <a href="{{ route('minhaconta') }}" class="dropdown-item notify-item">
                            <i class="fe-user"></i>
                            <span>Editar perfil</span>
                        </a>
                        @if ($userLogged)
                        <a id="excluir-conta" href="javascript:void(0);" data-toggle="modal" data-target="#modal-delete-account" class="dropdown-item notify-item">
                            <i class="fe-x-square"></i>
                            <span>Excluir conta</span>
                        </a>
                        @endif

                        <!-- <div style="height: fit-content; width: 100%;" onclick="openMobileSearch()" class="app-search">
                            @csrf
                            <input type="hidden" class="form-control barra-busca-esq" name="text" value="">
                            <button class="dropdown-item notify-item">
                                <i class="fe-search"></i>
                                <span>Buscar</span>
                            </button>
                        </div> -->


                        <div class="dropdown-divider"></div>



                        <!-- <div class="bottom-menu-item">
                <a class="bottom-menu-link" href="{{ route('users.index') }}">
                    <i class="mdi mdi-soccer"></i>
                </a>
            </div>
            <div class="bottom-menu-item dropdown">
                <a class="bottom-menu-link" href="javascript: void(0);" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="mdi mdi-medal"></i>
                </a>

                <div class="dropdown-menu profile-dropdown">

                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Classificação</h6>
                    </div>

                    <a href="{{ route('rank') }}" class="dropdown-item notify-item">
                        <i class="fe-users"></i>
                        <span>Times</span>
                    </a>
                    <a href="{{ route('artilharia') }}" class="dropdown-item notify-item">
                        <i class="fe-star"></i>
                        <span>Artilharia</span>
                    </a>

                </div>
            </div> -->
                        <!-- item-->
                        <a href="/tutoriais" class="dropdown-item notify-item">
                            <i class="mdi mdi-school"></i>
                            <span>Tutoriais</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" name="logout" class="dropdown-item notify-item">
                                <i class="fe-log-out"></i>
                                <span>Sair</span>
                            </button>
                        </form>

                    </div>
                </li>
                <!-- end TopProfile -->

                <!-- <li class="dropdown notification-list">
                    <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">
                        <i class="fe-settings noti-icon"></i>
                    </a>
                </li> -->


            </ul>
            <style>
                .top-bar {
                    width: 24px;
                    height: 2px;
                    background-color: #fff;
                    border-radius: 20rem;
                    /*line-height: transform: rotate(45deg);
                    transform-origin: 10% 10%;*/
                }

                .middle-bar {
                    width: 24px;
                    height: 2px;
                    background-color: #fff;
                    border-radius: 20rem;
                    /*opacity: 0;*/
                }

                .bottom-bar {
                    width: 24px;
                    height: 2px;
                    background-color: #fff;
                    border-radius: 20rem;
                    /*transform: rotate(-45deg);
                    transform-origin: 10% 90%;*/
                }

                .top-bar-active {
                    transform-origin: 50% 50%;
                    transform: translate(0px, 6px)rotate(45deg);
                }

                .bottom-bar-active {
                    transform-origin: 50% 50%;
                    transform: translate(0px, -6px)rotate(-45deg);
                }

                .middle-bar-active {
                    opacity: 0;
                }

                .icon-bar {
                    transition: all 0.5s ease;
                }

                .button-menu-mobile-div {
                    height: 14px;
                    width: 24px;
                    margin: auto;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                }

                .enlarged .left-side-menu {
                    position: fixed;
                }
            </style>
            <script>
                function menuAnimation() {
                    let topMenu = document.getElementsByClassName("top-bar")[0]
                    let middleMenu = document.getElementsByClassName("middle-bar")[0]
                    let bottomMenu = document.getElementsByClassName("bottom-bar")[0]

                    if (topMenu.classList.contains("top-bar-active") && middleMenu.classList.contains("middle-bar-active") &&
                        bottomMenu.classList.contains("bottom-bar-active")) {
                        topMenu.classList.remove("top-bar-active");
                        middleMenu.classList.remove("middle-bar-active");
                        bottomMenu.classList.remove("bottom-bar-active");
                    } else if (!topMenu.classList.contains("top-bar-active") && !middleMenu.classList.contains(
                            "middle-bar-active") && !bottomMenu.classList.contains("bottom-bar-active")) {
                        topMenu.classList.add("top-bar-active");
                        middleMenu.classList.add("middle-bar-active");
                        bottomMenu.classList.add("bottom-bar-active");
                    }
                }
                document.addEventListener("DOMContentLoaded", function(event) {
                    contAbrirBusca = 0
                    $('.barra-busca-dir').on('click', (e) => {
                        let textPesquisa = document.getElementById('text-pesquisa').value
                        if (textPesquisa.length > 0) {
                            $('#barra-pesquisa').submit();
                        }

                        // if (contAbrirBusca % 2 == 0) {
                        //     $('.barra-busca-esq').addClass('barra-busca-esq-abrir')
                        // } else {
                        //     $('.barra-busca-esq').removeClass('barra-busca-esq-abrir')
                        // }
                        contAbrirBusca++;

                    })
                })
            </script>

            <ul class="list-unstyled topnav-menu topnav-menu-left m-0" style="display: flex;">
                <li>
                    <button class="button-menu-mobile waves-effect waves-light">
                        <div class="button-menu-mobile-div">
                            <!-- <i class="fe-menu"></i> -->
                            <div class="icon-bar top-bar"></div>
                            <div class="icon-bar middle-bar"></div>
                            <div class="icon-bar bottom-bar"></div>
                        </div>
                    </button>
                </li>
                <!-- LOGO -->
                <div class="logo-box">
                    <a href="{{ route('feed') }}" class="logo text-center" style="display: flex; padding-left: 8px;">
                        <span class="logo-lg">
                            <img src="{{ asset('assets/images/favicon.png') }}" alt="" height="22">
                            <!-- <span class="logo-lg-text-light">UBold</span> -->
                        </span>
                        <span class="logo-lt">
                            <img src="{{ asset('assets/images/logoFootbowl.svg') }}" alt="" height="22">
                            <!-- <span class="logo-lg-text-light">UBold</span> -->
                        </span>
                    </a>
                </div>
            </ul>
        </div>

        <div class="left-side-menu" id="left-side-menu">

            <div class="slimscroll-menu">

                <!--- Sidemenu -->
                <div id="sidebar-menu">

                    <ul class="metismenu" id="side-menu">

                        <!-- <li class="menu-title">Navegação</li> -->
                        <li>
                            @if ($userLogged && $userLogged->time)
                            <a href="{{ route('home', $userLogged->time->id) }}">
                                <img src="{{ asset('storage/user/' . $userLogged->time->nome_foto) }}" alt="" style=" width: 25px; height: 25px; margin-right: 5px; border-radius: 30px; margin-left: 3px;">

                            </a>
                            @elseif($timeJogador && $timeJogador->time)
                            <a href="{{ route('home', $timeJogador->time->id) }}">
                                <img src="{{ asset('storage/user/' . $timeJogador->time->nome_foto) }}" alt="" style=" width: 25px; height: 25px; margin-right: 5px; border-radius: 30px; margin-left: 3px;">
                                <span>{{ $timeJogador->time->name }}</span>
                            </a>
                            <a href="{{ route('times.create') }}">
                                <i class="fe-user"></i>
                                <span> Novo Time </span>
                            </a>
                            @else
                            <a href="{{ route('times.create') }}">
                                <i class="fe-user"></i>
                                <span> Novo Time </span>
                            </a>
                            @endif
                        </li>
                        <li>
                            <a href="{{ route('feed') }}" id="feed-btn">
                                <i class="mdi mdi-earth"></i>
                                @if ($userLogged && $userLogged->countPost() > 0)
                                <span class="badge badge-success badge-pill float-right">
                                    {{ $userLogged->countPost() }}
                                </span>
                                @endif
                                <span> Feed </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('times.index') }}">
                                <i class="fe-shield"></i>
                                <span> Times </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('torneios.index') }}">
                                <i class="mdi mdi-trophy"></i>
                                <!-- <span class="badge badge-pink float-right">Novo</span> -->
                                <span> Torneios </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('jogos.index') }}">
                                <i class="mdi mdi-soccer-field"></i>
                                <span> Jogos </span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('users.index') }}">
                                <i class="mdi mdi-soccer"></i>
                                <span> Jogadores </span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript: void(0);">
                                <i class="mdi mdi-medal"></i>
                                <span> Classificação </span>
                            </a>
                            <ul class="nav-second-level" aria-expanded="false">
                                <li>
                                    <a href="{{ route('rank') }}">Times</a>
                                </li>
                                <li>
                                    <a href="{{ route('artilharia') }}">Artilharia</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('mensagens.inbox') }}">
                                <i class="mdi mdi-message"></i>
                                <span> Mensagens </span>
                            </a>
                        </li>
                    </ul>

                </div>
                <!-- End Sidebar -->

                <div class="clearfix"></div>

            </div>
            <!-- Sidebar -left -->

        </div>

        <main>
            @yield('modal')
            @yield('content')
        </main>

        <div id="bottom-menu">
            <div class="bottom-menu-item">
                <a class="bottom-menu-link" href="{{ route('feed') }}">
                    <i class="mdi mdi-home"></i>
                    @if ($userLogged && $userLogged->countPost() > 0)
                    <span class="badge badge-success badge-pill float-right">
                        {{ $userLogged->countPost() }}
                    </span>
                    @endif
                    <p>Início</p>
                </a>
            </div>
            <div class="bottom-menu-item">
                <a class="bottom-menu-link" href="{{ route('times.index') }}">
                    <i class="fe-shield"></i>
                    <p>Times</p>
                </a>
            </div>
            <div class="bottom-menu-item">
                <!-- start add button -->
                {{-- @if($userLogged) --}}
                <li class="dropdown notification-list user-profile-container" id="add-button">
                    <a class="nav-link dropdown-item dropdown-toggle nav-user mr-0 waves-effect waves-light" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false" style="
                    display: flex;
                    align-items: center;
                    height: -webkit-fill-available;
                    ">
                        <div style="font-size: 21px; display: flex;
                    width: 32px; height: 32px; border-radius: 32px; background: rgba(255,255,255,0.3); justify-content: center; align-items: center;">
                            <i class="fe-plus" style="color:#111111"></i>
                        </div>
                    </a>
                    <div class="dropdown-menu profile-dropdown menu-bottom">
                      <div class=" dropdown-menu-center">
                        <!-- item-->
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Adicionar:</h6>
                        </div>

                        <!-- item-->

                        <a href="javascript:void(0);" data-toggle="modal" data-target="#modal-novo-post" class="dropdown-item notify-item">
                            <i class="fe-paperclip"></i>
                            <span>Novo post</span>
                        </a>
                        <a href="{{ route('times.create') }}" class="dropdown-item notify-item">
                            <i class="fe-shield"></i>
                            <span>Novo time</span>
                        </a>
                        <a href="/torneios?create=true" class="dropdown-item notify-item">
                            <i class="mdi mdi-trophy"></i>
                            <span>Novo torneio</span>
                        </a>
                      </div>
                    </div>
                </li>
                {{-- @endif --}}
                <!-- end add button -->
            </div>
            <div class="bottom-menu-item">
                <a class="bottom-menu-link" href="{{ route('torneios.index') }}">
                    <i class="mdi mdi-trophy"></i><p>Torneios</p>
                </a>
            </div>
            <div class="bottom-menu-item">
                <a class="bottom-menu-link" href="{{ route('jogos.index') }}">
                    <i class="mdi mdi-soccer-field"></i><p>Jogos</p>
                </a>
            </div>
            <!-- 
            <div class="bottom-menu-item dropdown">
                <a class="bottom-menu-link" href="javascript: void(0);" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                    <i class="mdi mdi-medal"></i>
                </a>

                <div class="dropdown-menu profile-dropdown">

                    <div class="dropdown-header noti-title">
                        <h6 class="text-overflow m-0">Classificação</h6>
                    </div>

                    <a href="{{ route('rank') }}" class="dropdown-item notify-item">
                        <i class="fe-users"></i>
                        <span>Times</span>
                    </a>
                    <a href="{{ route('artilharia') }}" class="dropdown-item notify-item">
                        <i class="fe-star"></i>
                        <span>Artilharia</span>
                    </a>

                </div>
            </div> -->
        </div>
    </div>

    <!-- start Imports -->
    <!-- Vendor js -->
    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>

    <!-- Plugins js-->
    <script src="{{ asset('assets/libs/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery-knob/jquery.knob.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets/libs/flot-charts/jquery.flot.js') }}"></script>
    <script src="{{ asset('assets/libs/flot-charts/jquery.flot.time.js') }}"></script>
    <script src="{{ asset('assets/libs/flot-charts/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('assets/libs/flot-charts/jquery.flot.selection.js') }}"></script>
    <script src="{{ asset('assets/libs/flot-charts/jquery.flot.crosshair.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
    <script src="{{ asset('assets/libs/x-editable/bootstrap-editable.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment-with-locales.min.js"></script>
    <script src="{{ asset('assets/libs/cropper/cropper.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootbox/bootbox.all.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery-mask-plugin/jquery.mask.min.js') }}"></script>
    <script src="{{ asset('assets/libs/autonumeric/autoNumeric-min.js') }}"></script>

    <!-- Magnific Popup-->
    <script src="{{ asset('assets/libs/magnific-popup/jquery.magnific-popup.min.js') }}"></script>


    <!-- Dashboar 1 init js-->
    <script src="{{ asset('assets/js/pages/dashboard-1.init.js') }}"></script>

    <!-- App js-->
    <script src="{{ asset('assets/js/app.min.js') }}"></script>

    <!-- Init js-->
    <script src="{{ asset('assets/js/pages/gallery.init.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form-xeditable.init.js') }}"></script>
    <script src="{{ asset('assets/js/pages/form-masks.init.js') }}"></script>
    <script src="{{ asset('assets/js/pages/custom.js') }}"></script>

    <!-- Photo upload -->
    <script src="{{ asset('assets/libs/dropify/dropify.min.js') }}"></script>
    <script>
        $('.dropify').dropify();

        $('#bottom-menu .bottom-menu-item a').each(function() {
            var pageUrl = window.location.href.split(/[?#]/)[0]
            if (pageUrl.includes('rank') || pageUrl.includes('artilharia')) pageUrl = 'javascript: void(0);'
            if (this.href == pageUrl) {
                $(this).addClass('active')
            }
        })
    </script>

    <style>
        @media(max-width: 467px) {
            .notifica {
                right: auto !important;
                left: auto !important;
                margin-left: -205px !important;
            }
        }

        a:focus-visible,
        a:focus,
        a:active,
        button:focus-visible,
        button:focus,
        button:active {
            outline: none !important;
        }
    </style>

    <!-- end Imports -->

    <!-- start Styles -->

    <!-- end Styles -->
</body>

</html>
