@extends('layouts.master')

<?php

use App\Gol;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use App\Jogo;

$userLogged = Auth::user();
$time = $userLogged ? App\Time::where('user_id', $userLogged->id)->first() : null;

$jogos = new Collection();
if ($times) {
    $jogos = Jogo::whereIn('time_id', $times->pluck('id'))->orWhereIn('time_desafiado_id', $times->pluck('id'))->get();
}
$gols = Gol::with(['jogo', 'jogo.time_desafiado'])->whereIn('time_id', $times->pluck('id'))->get();

?>

<?php $resultado = 'Empate';
$contVits = 0;
$contDerrs = 0;
$contEmps = 0; ?>
@if(count($jogos) && $time)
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
        $('#buscar-times-2').on("submit", function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('buscar.time') }}",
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
                    table.innerHTML = response.times;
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

        $('#estado-2').trigger('change');
    });

    function alteraViewJogos(view) {
        const abas = document.querySelector('.aba-times').querySelectorAll('.menu-capa-item')
        for (let aba of abas) {
            aba.classList.remove("menu-item-selected");
        }

        document.getElementById(view + '-pane').classList.add("menu-item-selected");

        document.getElementById('time-modalidade-input').value = view;
        $('#buscar-times-2').trigger('submit');
    }

    window.onload = function() {
        alteraViewJogos('1')
    };
</script>

<div class="content-page">
    <div class="content">
        <div class="container-fluid" id="jogadores-container-fluid">
            <div class="spacement"></div>
            <style>
                .menu-capa-item {
                    height: 100%;
                    width: 100%;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    font-weight: 400;
                    line-height: 2.5;
                }

                .menu-capa-item span {
                    cursor: pointer;
                }

                .menu-capa-item a {
                    color: inherit;
                }

                .menu-item-selected {
                    font-weight: 600;
                    color: #5ace2f;
                    border-bottom: 3px solid #5ace2f;
                }

                .top-menu-jogo {
                    padding: 0.5rem 1.5rem;
                    width: 50%;
                    margin: auto;
                    min-width: 400px;
                }

                .titulo-table-jogos {
                    color: rgba(0, 0, 0, .54);
                    text-align: left;
                    border-bottom: 1px solid #f1f3f4;
                    font-size: 12px;
                    line-height: 12px;
                    padding-bottom: 8px;
                    padding-right: 0;
                    vertical-align: middle;
                    font-weight: normal;
                }

                .time-table-jogo {

                    border-bottom: 1px solid #f1f3f4;
                    color: rgba(0, 0, 0, .75);
                    font-size: 14px;
                    line-height: 14px;
                    height: 46px;
                    padding: 0;
                    vertical-align: middle;
                }

                .line-table-jogo:last-child .time-table-jogo {
                    border-bottom: none;
                }

                .content-time-table-jogo {
                    display: flex;
                    justify-content: flex-start;
                    align-items: center;
                }

                .content-time-table-jogo {
                    width: 100%;
                    flex-wrap: nowrap;
                    overflow: hidden;
                    display: flex;
                    white-space: nowrap;
                    text-overflow: ellipsis;
                }

                .foto-time-table-jogo {
                    background-size: cover;
                    background-position: center;
                    height: 32px;
                    width: 32px;
                    /*border-radius: 50%;
                    border: 2px solid #fff;
                    -webkit-box-shadow: 0 1px 4px 0 rgba(0, 0, 0, .1);
                    box-shadow: 0 1px 4px 0 rgba(0, 0, 0, .1);*/
                    margin-right: 10px;
                }

                .line-table-jogo:hover {
                    background-color: #fafafa;
                }

                #table-todos {
                    overflow-x: auto;
                }

                /*#table-todos tr th:nth-child(-n+)
                #table-todos tr td:first-child div {
                    text-align: center;
                    justify-content: center;
                    min-width: 32px;
                }*/

                #table-todos tr th:nth-last-child(-n+10),
                #table-todos tr td:nth-last-child(-n+10) div {
                    text-align: center;
                    justify-content: center;
                }

                #table-todos tr th:nth-last-child(-n+10) {
                    min-width: 32px
                }

                .partidas-table-circles div:nth-child(-n+4) {
                    margin-right: 5px;
                }
            </style>
            <div class="col-12 tab-navigator-classificacao" >
                <div>
                    <div class="header-jogos" style="flex:1; padding-left: 12px;">
                        <h1>Classificação de times</h1>
                    </div>
                    <form id="buscar-times-2" method="POST" action="{{ route('buscar.time') }}" style=" width: 100%;display: flex;">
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
                <div class="aba-times" style="height: 35px; width: 100%; margin-bottom: 18px; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;">
                    @foreach($modalidades as $key => $mod)
                    <div class="menu-capa-item {{$mod->id === 1 ? 'menu-item-selected': ''}}" onclick="alteraViewJogos({{$mod->id}})" id="{{$mod->id}}-pane"><span>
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
            <div class="col-12" id="inner-table-insert"></div>
        </div>
        <div class="col-12 flexCol" style="display: flex; justify-content: space-between;">
            <div style="margin-right:18px;" id="pagination-times">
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
</div>
@endsection