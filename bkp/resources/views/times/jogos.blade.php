@extends('layouts.master') @section('modal')
    <?php
    
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Database\Eloquent\Collection;
    
    setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
    date_default_timezone_set('America/Sao_Paulo');
    setlocale(LC_ALL, 'pt_BR.utf-8');
    
    $resultado = 'Empate';
    $userLogged = Auth::user();
    
    $actualModalidade = 1;
    
    $contVits = 0;
    $contDerrs = 0;
    $contEmps = 0; ?>


    <!-- MODAIS CONVITE E JOGOS A LANCAR -->
    @include('components.modal')
@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

@section('content')
    <style>
        nav[role="navigation"] {
            display: none;
        }

        .sem-posts {
            padding: 30px 0;
        }

        .table-jogos-div {
            margin-top: 1.5rem;
        }

        .data-jogo-content {
            font-size: 12px;
            line-height: 12px;
            margin-right: 12px;
            color: #888;
            white-space: nowrap;
            position: absolute;
            left: 0;
            bottom: 0;
            top: 0;
            align-items: center;
            display: flex;
        }

        .time-col {
            padding: 0;
        }

        .foto-time-col {
            width: 20px;
            height: 20px;
        }

        .nome-time-col {
            font-size: 16px;
            color: #141E28;
            display: flex;
            align-items: center;
            line-height: 28px;
            font-weight: 100;
        }

        .placar-content {
            font-size: 16px;
        }

        .placar-col {
            padding: 0;
        }

        .row-jogo {
            margin-top: 0;
            border-bottom: 1px solid #ddd;
        }

        .jogo-prev {
            margin: 0;
            padding: 12px 0px;
            position: relative;
        }

        @media(max-width: 576px) {

            .jogo-prev {
                padding-top: 36px;
            }

            .data-jogo-content {
                bottom: inherit;
                right: 0;
                top: 12px;
                justify-content: center;
                margin-right: 0;
            }
        }
    </style>
    <?php
    $mod_count = [];
    $mods_count = [$jogosCampo->count(), $jogosAreia->count(), $jogosSociety->count(), $jogosSalao->count()];
    
    ?>
    <script>
        var mods = JSON.parse('<?php echo json_encode($mods_count); ?>')

        function alteraViewJogos(view) {
            const abas = document.querySelector('.aba-partidas').querySelectorAll('.menu-capa-item')
            for (let aba of abas) {
                aba.classList.remove("menu-item-selected");
            }

            document.getElementById(view + '-pane').classList.add("menu-item-selected");

            const tables = document.querySelectorAll('.table-jogos-div')

            for (let table of tables) {
                table.style.display = 'none'
            }

            document.getElementById('table-' + view).style.display = 'block'
        }

        function loadMoreFn(el) {
            var mod = $(el).attr('aria-mod')
            var page = parseInt($(el).attr('aria-page'));
            var posts = $("#table-" + mod);
            $.get(`/jogos?page=${page + 1}`, function(response) {
                $(el).attr('aria-page', parseInt(page) + 1);
                var newPostsTable = $(response).find("#table-" + mod)
                var newPostsArr = $(newPostsTable).find(".row-jogo")

                posts.remove($(el).parent());
                posts.append(newPostsArr);
                posts.append($(el).parent());
            });
        };

        function alteraViewJogos1() {
            alteraViewJogos(1)
            @php
                $actualModalidade = 1;
            @endphp
        }

        function alteraViewJogos2() {
            alteraViewJogos(2)
            @php
                $actualModalidade = 2;
            @endphp
        }

        function alteraViewJogos3() {
            alteraViewJogos(3)
            @php
                $actualModalidade = 3;
            @endphp
        }

        function alteraViewJogos4() {
            alteraViewJogos(4)
            @php
                $actualModalidade = 4;
            @endphp
        }

        document.addEventListener("DOMContentLoaded", function(event) {
            const urlParams = new URLSearchParams(window.location.search);
            let element = document.getElementById("categoria-dropdown");
            element.value = urlParams.get('categoria') || 0;
            for (let index = 0; index < mods.length; index++) {
                if (mods[index] > 0) {
                    alteraViewJogos(index + 1)
                    break
                }
            }
        })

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

                <!-- Início nova exibição de jogo -->
                <div class="header-jogos tabs-without-class">
                    <h1>Jogos</h1>
                    <div id="buscar-times-2" class="w-fade" style=" width: 100%;display: flex !important;">
                        <div class="filter-wrapper">
                            <div class="right-btns-torneio col-12"
                                style="padding-bottom: 0 !important; padding-left: 16px;">
                                <div class="dropdown col-5 col-md-3"
                                    style="margin-right: 12px; padding-right: 62px !important; min-width: 196px !important;">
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

                <div class="aba-partidas tabs-without-class"
                    style=" height: 35px; width: 100%; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;overflow-x: auto; overflow-y: hidden;">
                    @foreach ($modalidades as $key => $mod)
                        <div class="menu-capa-item {{ $key == 0 ? 'menu-item-selected' : '' }}"
                            onclick="alteraViewJogos{{ $mod->id }}()" id="{{ $mod->id }}-pane"><span>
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

                <div class="table-jogos-div" id="table-1" style="display: {{ $key === 0 ? 'block' : 'none' }}">
                    @if ($jogosCampo->count())
                        @foreach ($jogosCampo as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                    {{-- @if ($jogosCampo->count() > 0) --}}
                        {{-- $jogosCampo->links() --}}
                        <!--<div class="load-more-container">
                            <button class="load-more-btn" aria-mod="1" aria-page="1" onclick="loadMoreFn(this)">Carregar
                                mais</button>
                        </div>-->
                    {{-- @endif --}}

                    @if ($jogosFuturos->where('modalidade_id', 1)->count())
                        <h3 style="margin-left: 16px; margin-top: 30px;">Próximas</h3>
                        @foreach ($jogosFuturos->where('modalidade_id', 1) as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="table-jogos-div" id="table-2" style="display: {{ $key === 0 ? 'block' : 'none' }}">
                    @if ($jogosAreia->count())
                        @foreach ($jogosAreia as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                    {{-- @if ($jogosAreia->count() > 0) --}}
                        {{-- $jogosAreia->links() --}}
                        <!-- <div class="load-more-container">
                            <button class="load-more-btn" aria-mod="2" aria-page="2" onclick="loadMoreFn(this)">Carregar
                                mais</button>
                        </div> -->
                    {{-- @endif --}}
                    @if ($jogosFuturos->where('modalidade_id', 2)->count())
                        <h3 style="margin-left: 16px; margin-top: 30px;">Próximas</h3>
                        @foreach ($jogosFuturos->where('modalidade_id', 2) as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif

                </div>

                <div class="table-jogos-div" id="table-3" style="display: {{ $key === 0 ? 'block' : 'none' }}">
                    @if ($jogosSociety->count())
                        @foreach ($jogosSociety as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif

                    {{-- @if ($jogosSociety->count() > 0) --}}
                        {{-- $jogosSociety->links() --}}
                        <!--<div class="load-more-container">
                            <button class="load-more-btn" aria-mod="3" aria-page="3"
                                onclick="loadMoreFn(this)">Carregar
                                mais</button>
                        </div>-->
                    {{-- @endif --}}

                    @if ($jogosFuturos->where('modalidade_id', 1)->count())
                        <h3 style="margin-left: 16px; margin-top: 30px;">Próximas</h3>
                        @foreach ($jogosFuturos->where('modalidade_id', 3) as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                </div>
                <div class="table-jogos-div" id="table-4" style="display: {{ $key === 0 ? 'block' : 'none' }}">
                {{ $jogosSalao->count() }}
                    @if ($jogosSalao->count())
                        @foreach ($jogosSalao as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif

                    {{-- @if ($jogosSalao->count() > 0)
                        {{-- $jogosSalao->links() --}}
                        <!-- <div class="load-more-container">
                            <button class="load-more-btn" aria-mod="4" aria-page="4"
                                onclick="loadMoreFn(this)">Carregar
                                mais</button>
                        </div> -->
                    {{-- @endif --}}
                    @if ($jogosFuturos->where('modalidade_id', 4)->count())
                        <h3 style="margin-left: 16px; margin-top: 30px;">Próximas</h3>
                        @foreach ($jogosFuturos->where('modalidade_id', 4) as $jogo)
                            <div class="row-jogo">
                                <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                    <div class="data-jogo-content">
                                        {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                        {{ substr($jogo->horario, 0, 5) }}</div>
                                    <div class="time-col esq">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time->name }}</span>
                                        </div>
                                    </div>
                                    <div class="placar-col">
                                        <div class="placar-content">
                                            @if ($jogo->time_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_penaltys }})</span>
                                            @endif
                                            {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            @if ($jogo->time_desafiado_penaltys !== null)
                                                <span class="penalty">({{ $jogo->time_desafiado_penaltys }})</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="time-col dir">
                                        <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>"></div>
                                        <div class="nome-time-col">
                                            <span>{{ $jogo->time_desafiado->name }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    @endif
                </div>
                <!-- Final nova exibição de jogo -->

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
