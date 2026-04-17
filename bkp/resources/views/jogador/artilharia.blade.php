@extends('layouts.master')
@section('modal')

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

@section('content')
<style>
    #table-todos tr th:nth-last-child(-n+7),
    #table-todos tr td:nth-last-child(-n+7) div {
        text-align: center;
        justify-content: center;
    }

    .foto-time-table-jogo {
        margin-right: 0;
    }

    .content-time-table-jogo {
        flex-wrap: nowrap;
        overflow: hidden;
        display: flex;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .content-time-table-jogo a {
        margin-left: 8px;
    }

    .content-time-table-jogo a span {
        margin-right: 6px;
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        $('#buscar-times-2').on("submit", function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('buscar.user') }}",
                method: "POST",
                data: new FormData(this),
                dataType: 'JSON',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: false,
                cache: false,
                processData: false,
                error: function(response) {
                    alert('Erro ao pesquisar: ' + response);
                },
                success: function(response) {

                    const table = document.getElementById("inner-table-insert");

                    table.innerHTML = '';
                    table.innerHTML = response.jogadores;

                    var refresh = window.location.protocol + "//" + window.location.host + window.location.pathname;
                    window.history.pushState({
                        path: refresh
                    }, '', refresh);

                    if (document.getElementById('time-modalidade-input').value === '0') {
                        $('.pagination > li').each(function() {
                            $(this).removeClass('active')
                            if ($(this).find('.page-link').html() === '1') {
                                $(this).addClass('active')
                            }

                            var childElement = $(this).find('.page-link');

                            if (childElement.is('span')) {
                                var page = childElement.html()
                                $(this).html(`<a class="page-link" href="${refresh + '?page=' + page}">${page}</a>`)
                            }
                        })

                        document.getElementById("pagination-times").style.display = 'block';
                    } else {
                        document.getElementById("pagination-times").style.display = 'none';
                    }
                }
            });
        })


        $('#estado-2').on("change", function() {
            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let estado = $(this).val();

            $.ajax({
                type: 'POST',
                url: baseurl + 'listar/cidades',
                data: {
                    'estado': estado
                },
                dataType: 'JSON',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    console.log("Erro:\n" + response);
                },
                success: function(response) {
                    const sel = document.getElementById('cidade-2');
                    sel.innerHTML = '';

                    let option = document.createElement('option');
                    option.appendChild(document.createTextNode('Selecione uma cidade'));
                    option.value = 0;
                    sel.appendChild(option);

                    let user_cidade = <?php echo ($user->cidade_id ?? 0); ?>;

                    for (let i = 0; i < response.cidades.length; i++) {
                        let cidade = response.cidades[i];

                        let option = document.createElement('option');
                        option.appendChild(document.createTextNode(cidade.name));
                        option.value = cidade.id;

                        if (cidade.id == user_cidade) {
                            option.selected = 'selected';
                        }

                        sel.appendChild(option);
                    }
                }
            });

        });

        $('#estado').trigger('change');
        $('#estado-2').trigger('change');

    });

    function alteraViewJogos(view) {
        const abas = document.querySelector('.aba-jogadores').querySelectorAll('.menu-capa-item')
        for (let aba of abas) {
            aba.classList.remove("menu-item-selected");
        }

        document.getElementById(view + '-pane').classList.add("menu-item-selected");

        const tables = document.querySelectorAll('.galeria-jogadores')
        console.log("tables", tables)


        for (let table of tables) {
            table.style.display = 'none'
        }


        const tabs = [1, 2, 3, 4].filter(e => e != view)

        tabs.forEach(e => {
            const jogadores = document.getElementsByClassName('line-table-jogo-' + e)

            for (const jogador of jogadores) {
                jogador.classList.add('display-none')
            }
        })

        const jogadores = document.getElementsByClassName('line-table-jogo-' + view)
        for (const jogador of jogadores) {
            jogador.classList.remove('display-none')
        }

        document.getElementsByClassName('line-table-jogo' + view).display = 'contents'

    }
    document.addEventListener("DOMContentLoaded", function(event) {
        alteraViewJogos(1)
    })
</script>

<div class="content-page">
    <div class="content">
        <div class="container-fluid" id="jogadores-container-fluid">
            <div class="spacement"></div>
            <div class="col-12 aba-jogadores">
                <div>
                    <div class="header-jogos" style="flex:1; padding-left: 12px;">
                        <h1>Artilharia</h1>
                    </div>
                    <form id="buscar-times-2" method="POST" action="{{ route('buscar.user') }}" style=" width: 100%;display: flex;">
                        <div class="filter-wrapper">
                            @csrf
                            <div class="right-btns-torneio col-12">
                                <div class="dropdown col-5 col-md-2" style="margin-right: 12px; margin-left: 12px;">
                                    <select class="custom-select" id="estado-2" name="estado">
                                        <option value="0">Estado</option>
                                        @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}" {{ $user && $estado->id == $user->state_id ? 'selected' : '' }}>
                                            {{ $estado->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="dropdown col-5 col-md-2" style="margin-right: 12px;">
                                    <select class="custom-select" id="cidade-2" name="cidade">
                                        <option value="0">Cidade</option>
                                    </select>
                                </div>
                                <input type="hidden" value="0" name="modalidade" id="time-modalidade-input">
                                <div class="dropdown col-5 col-md-3" style="margin-right: 12px;">
                                    <select class="custom-select" name="categoria">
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
                        <div class="app-search-box col-12 col-md-1">
                            <div class="input-group">
                                <div class="input-group-append">
                                    <button class="btn" type="submit">
                                        Filtrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div style="display: flex; justify-content: center; flex-wrap: wrap;">
                    <div class="jogadores-tabs" style="height: 35px; width: 100%; margin-bottom: 18px; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;">
                        @foreach($modalidades as $key => $mod)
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
                </div>
            </div>
            <div class="row" id="inner-table-insert" style="margin: 0; margin-bottom: 18px;overflow-x:auto; ">
                <div class="header-torneios">
                    <h4 class="text-muted" style="font-weight:bold">Classificação geral</h4>
                </div>
                <div id="table-todos">
                    <table style="width: 100%;">
                        <tbody id="tbody-jogadores">
                            <tr>
                                <td style="width: 51%; padding-top: 2px; min-width: 210px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                                <td style="width: 7%;  padding-top: 2px; min-width: 70px;"></td>
                            </tr>

                            <tr>
                                <th class="titulo-table-jogos">
                                    <div>Jogador</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Clube</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Gols</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Jogos</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div title="Gols em casa">Gols Casa</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div title="Gols em fora de casa">Gols Fora</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div title="Jogos por gols">%</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Seguidores</div>
                                </th>
                            </tr>
                            <!-- End of table header -->
                            <?php $num = 1; ?>
                            @foreach ($jogadoresCampo->where('state_id', Auth::user()->state_id ?? 13)->where('isjogador', '1') as $jogador)
                            <tr class="line-table-jogo-1">
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="content-time-table-jogo" style="width: 32px;">
                                            <span>{{ $num++ }}</span>
                                            <!--<span>{{ $jogador->rank() }}</span>-->
                                        </div>
                                        <div class="foto-time-table-jogo foto-sombra" style="border-radius:100rem; background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>"></div>
                                        <a href="{{ route('jogadorShow', $jogador->id) }}">
                                            <span> {{ $jogador->name }}</span>
                                        </a>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        @if($jogador->timeJogador->whereIn('status', [1, 2])->first())
                                        <span>
                                            <div title="{{ $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->name }}" class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->nome_foto) . ')'); ?>"></div>
                                        </span>
                                        @else
                                        <span>Sem clube</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->gol_count }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <?php
                                        $golsCasa = 0;
                                        $golsFora = 0;
                                        foreach ($jogador->gol as $gol) {
                                            if ($gol->time->id == $gol->jogo->time_id) {
                                                $golsCasa++;
                                            } else {
                                                $golsFora++;
                                            }
                                        }
                                        ?>
                                        <span>{{ $golsCasa }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $golsFora }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos != 0 ?  round( (($jogador->gol_count / $jogador->qtde_jogos) * 100) ) : 0 }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->follow->count() }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            <?php $num = 1; ?>
                            @foreach ($jogadoresAreia->where('state_id', Auth::user()->state_id ?? 13)->where('isjogador', '1') as $jogador)
                            <tr class="line-table-jogo-2">
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="content-time-table-jogo" style="width: 32px;">
                                            <span>{{ $num++ }}</span>
                                            <!--<span>{{ $jogador->rank() }}</span>-->
                                        </div>
                                        <div class="foto-time-table-jogo foto-sombra" style="border-radius:100rem; background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>"></div>
                                        <a href="{{ route('jogadorShow', $jogador->id) }}">
                                            <span> {{ $jogador->name }}</span>
                                        </a>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        @if($jogador->timeJogador->whereIn('status', [1, 2])->first())
                                        <span>
                                            <div title="{{ $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->name }}" class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->nome_foto) . ')'); ?>"></div>
                                        </span>
                                        @else
                                        <span>Sem clube</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->gol_count }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <?php
                                        $golsCasa = 0;
                                        $golsFora = 0;
                                        foreach ($jogador->gol as $gol) {
                                            if ($gol->time->id == $gol->jogo->time_id) {
                                                $golsCasa++;
                                            } else {
                                                $golsFora++;
                                            }
                                        }
                                        ?>
                                        <span>{{ $golsCasa }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $golsFora }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos != 0 ?  round( (($jogador->gol_count / $jogador->qtde_jogos) * 100) ) : 0 }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->follow->count() }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            <?php $num = 1; ?>
                            @foreach ($jogadoresSalao->where('state_id', Auth::user()->state_id ?? 13)->where('isjogador', '1') as $jogador)
                            <tr class="line-table-jogo-3">
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="content-time-table-jogo" style="width: 32px;">
                                            <span>{{ $num++ }}</span>
                                            <!--<span>{{ $jogador->rank() }}</span>-->
                                        </div>
                                        <div class="foto-time-table-jogo foto-sombra" style="border-radius:100rem; background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>"></div>
                                        <a href="{{ route('jogadorShow', $jogador->id) }}">
                                            <span> {{ $jogador->name }}</span>
                                        </a>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        @if($jogador->timeJogador->whereIn('status', [1, 2])->first())
                                        <span>
                                            <div title="{{ $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->name }}" class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->nome_foto) . ')'); ?>"></div>
                                        </span>
                                        @else
                                        <span>Sem clube</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->gol_count }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <?php
                                        $golsCasa = 0;
                                        $golsFora = 0;
                                        foreach ($jogador->gol as $gol) {
                                            if ($gol->time->id == $gol->jogo->time_id) {
                                                $golsCasa++;
                                            } else {
                                                $golsFora++;
                                            }
                                        }
                                        ?>
                                        <span>{{ $golsCasa }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $golsFora }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos != 0 ?  round( (($jogador->gol_count / $jogador->qtde_jogos) * 100) ) : 0 }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->follow->count() }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            <?php $num = 1; ?>
                            @foreach ($jogadoresSociety->where('state_id', Auth::user()->state_id ?? 13)->where('isjogador', '1') as $jogador)
                            <tr class="line-table-jogo-4">
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="content-time-table-jogo" style="width: 32px;">
                                            <span>{{ $num++ }}</span>
                                            <!--<span>{{ $jogador->rank() }}</span>-->
                                        </div>
                                        <div class="foto-time-table-jogo foto-sombra" style="border-radius:100rem; background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>"></div>
                                        <a href="{{ route('jogadorShow', $jogador->id) }}">
                                            <span> {{ $jogador->name }}</span>
                                        </a>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        @if($jogador->timeJogador->whereIn('status', [1, 2])->first())
                                        <span>
                                            <div title="{{ $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->name }}" class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->timeJogador->whereIn('status', [1, 2])->first()->time->nome_foto) . ')'); ?>"></div>
                                        </span>
                                        @else
                                        <span>Sem clube</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->gol_count }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <?php
                                        $golsCasa = 0;
                                        $golsFora = 0;
                                        foreach ($jogador->gol as $gol) {
                                            if ($gol->time->id == $gol->jogo->time_id) {
                                                $golsCasa++;
                                            } else {
                                                $golsFora++;
                                            }
                                        }
                                        ?>
                                        <span>{{ $golsCasa }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $golsFora }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->qtde_jogos != 0 ?  round( (($jogador->gol_count / $jogador->qtde_jogos) * 100) ) : 0 }}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{ $jogador->follow->count() }}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-12 flexCol" style="display: flex; justify-content: space-between;">
                <div style="margin-right:18px;" id="pagination-times">
                    <?php /*{{ $jogadores->links() }} */ ?>
                </div>
                <style>
                    .right-btns-torneio .dropdown {
                        padding: 0;
                    }

                    @media (max-width: 767.98px) {
                        .right-btns-torneio {
                            width: 100%;
                            padding: 0;
                        }

                        .right-btns-torneio .dropdown {
                            width: 100%;
                            min-width: 50%;
                            margin-right: 0 !important;
                            padding: 0 6px;
                        }

                        .flexCol {
                            flex-direction: column;
                        }



                        #pagination-times {
                            display: flex;
                            justify-content: center;
                        }
                    }
                </style>
            </div>
        </div>
    </div>
    @endsection