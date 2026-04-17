<!-- MODAL DE CADASTRO DE TORNEIOS -->
<?php

use App\Jogo;
use App\TorneioTime;

use Illuminate\Support\Facades\Auth;

$userLogged = Auth::user();

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_ALL, 'pt_BR.utf-8');

?>
@extends('layouts.master') @section('modal')

<script>
    window.addEventListener('load', ()=>{
        const queryString = window.location.search;
        const urlParams = new URLSearchParams(queryString);
        if(urlParams.get('create')){
            $("#con-close-modal").modal()
        }
    })
</script>

<!-- MODAL CADASTRO TORNEIO -->
<div id="con-close-modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('torneios.store') }}" method="POST" enctype="multipart/form-data">
                {!! csrf_field() !!}
                <div class="modal-header">
                    <h4 class="modal-title">Cadastrar torneio</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="field-1" class="control-label">Nome *</label>
                                <input type="text" class="form-control" id="field-1" placeholder="Footbowl" name="nome" value="{{ old('nome') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Modalidade *</label>
                                <select id="modalidade" name="modalidade" class="custom-select" onchange="alteraTimes()">
                                    @foreach($modalidades as $modalidade)
                                    <option value="{{ $modalidade->id }}">{{ $modalidade->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Categoria *</label>
                                <select id="categoria" name="categoria" class="custom-select" onchange="alteraTimes()">
                                    @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label">UF *</label>
                                <select class="custom-select" id="estado" name="estado" required>
                                    @foreach($estados as $estado)
                                    <option value="{{ $estado->id }}" {{ old('estado') == $estado->id ? 'selected' : '' }}>
                                        {{ $estado->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="field-4" class="control-label">Cidade *</label>
                                <select class="custom-select" id="cidade" name="cidade" required>
                                </select>
                                <!-- <input name="cidade" type="text" class="form-control" id="field-4" placeholder="Belo Horizonte" value="{{ old('cidade') }}" required> -->
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="field-6" class="control-label">Bairro *</label>
                                <input name="bairro" type="text" class="form-control" id="field-6" placeholder="Savassi" required value="{{ old('bairro') }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="qtdtimes">Quantidade de times *</label>
                                <input id="qtdtimes" min="0" max="32" type="number" class="form-control" name="qtdtimes" value="{{ old('qtdtimes') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tipo de torneio *</label>
                                <div class="tipo-torneio-options">
                                    <div class="radio">
                                        <input type="radio" name="formato" id="pontoscorridos" value="pontoscorridos" required="" {{ old('formato') == 'pontoscorridos' ? 'checked' : '' }}>
                                        <label for="pontoscorridos">
                                            Pontos corridos
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <input type="radio" name="formato" id="matamata" value="matamata" {{ old('formato') == 'matamata' ? 'checked' : '' }}>
                                        <label for="matamata">
                                            Mata-mata
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <input type="radio" name="formato" id="misto" value="misto" {{ old('formato') == 'misto' ? 'checked' : '' }}>
                                        <label for="misto">
                                            Misto
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Campo Padrão</label>
                                <div class="tipo-torneio-options">
                                    <div class="radio">
                                        <input type="radio" name="is_campo_padrao" id="yes_campo_padrao" value="1" {{ old('campo_padrao') !== '' ? 'checked' : '' }}>
                                        <label for="yes_campo_padrao">
                                            Sim
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <input type="radio" name="is_campo_padrao" id="not_campo_padrao" value="0" {{ old('campo_padrao') == '' ? 'checked' : '' }}>
                                        <label for="not_campo_padrao">
                                            Não
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group" style="display: flex;flex-direction: column;">
                                <label>Brasão do torneio</label>
                                <div style="width: 100%; display: flex;">
                                    <a href="javascript:void(0)" class="btn btn-sm btn-light text-black-50 shadow-none" style="width: 30%;">
                                        <label style="margin: 0; cursor: pointer;" for="file-input">
                                            <i class="fa fa-camera"></i>
                                        </label>
                                        <input id="file-input" style="display: none;" name="foto" type="file">
                                    </a>
                                    <div id="div-previas" style="display: flex; width: 60%;">
                                        <!-- <div class="img-previa" style="background-image: "></div> -->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row" id="campo_padrao_box" style="display: none">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="campo_padrao" class="control-label">Nome e Endereço - Campo padrão</label>
                                <textarea class="form-control" id="campo_padrao" name="campo_padrao" placeholder="Informe o nome e o endereço do campo que o torneio será realizado.">{{ old('campo_padrao') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-7" class="control-label">Descrição</label>
                                <textarea class="form-control" id="field-7" name="descricao" placeholder="Escreva algo que descreva seu torneio">{{ old('descricao') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group no-margin">
                                <label for="field-7" class="control-label">Convide os times que irão participar</label>
                                <!-- SELECT TIMES -->
                                <div id="select-times" class="form-group">
                                    <select id="select-times-convite" class="form-control" data-toggle="select2" multiple="multiple" data-placeholder="Escolha os times ..." name="times[]">
                                    </select>
                                </div>
                                <style>
                                    .sem-posts {
                                        padding: 30px 0;
                                    }

                                    #select-times .select2-container--default {
                                        width: 100% !important;
                                    }

                                    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
                                        color: #fff !important;
                                    }

                                    .select2-container .select2-selection--multiple .select2-selection__choice {
                                        background-color: #5ace2f !important;
                                        border: inherit !important;
                                    }

                                    #select-times .select2-container--default span span ul li input {
                                        width: inherit !important;
                                    }

                                    .select2-container--default .select2-results__option--highlighted[aria-selected] {
                                        background-color: #5ace2f !important;
                                        color: white;
                                    }
                                </style>
                                <!-- FIM SELECT TIMES -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info waves-effect waves-light">Criar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL PRETORNEIO -->
@if(count($meusTorneios->where('status', 'pretorneio')))
@foreach($meusTorneios->where('status', 'pretorneio') as $pretorneio)
<div class="modal fade" id="pretorneio{{$pretorneio->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Torneio em fase de preparação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="text-center">Torneio - {{ $pretorneio->nome }}</h4>
                    </div>
                </div>
                <h6>Formato</h6>
                <p>{{ $pretorneio->formato == 'matamata' ? 'Torneio Mata-mata' : ($pretorneio->formato == 'pontoscorridos' ? 'Torneio Pontos corridos' : 'Torneio Misto') }}</p>
                <hr>
                <h6>Modalidade</h6>
                <p>{{ $pretorneio->modalidade->descricao }}</p>
                <hr>
                <h6>Categoria</h6>
                <p>{{ $pretorneio->categoria->name }}</p>
                <hr>
                <h6>Endereço</h6>
                <p>{{ $pretorneio->estado->name . ' - ' . $pretorneio->cidade->name . ' - ' . $pretorneio->bairro }}</p>
                <hr>
                <h6>Status</h6>
                <p>{{ $pretorneio->status == 'pretorneio' ? 'Torneio em preparação' : ($pretorneio->formato == 'andamento' ? 'Torneio em andamento' : 'Torneio Encerrado') }}</p>


                <!-- inicio table -->
                <div id="table-convidados">
                    <table style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="width: 40%; padding-top: 2px;"></td>
                                <td style="width: 40%; padding-top: 2px;"></td>
                                <td style="width: 20%; padding-top: 2px;"></td>
                            </tr>

                            <tr>
                                <th class="titulo-table-jogos">
                                    <div>Times convidados</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Responsável</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Status</div>
                                </th>
                            </tr>

                            @foreach($pretorneio->times as $timeConvidado)

                            <tr class="line-table-jogo">
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $timeConvidado->time->nome_foto) . ')'); ?>"></div>
                                        <span>{{$timeConvidado->time->name}}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $timeConvidado->time->user->nome_foto) . ')'); ?>"></div>
                                        <span>{{$timeConvidado->time->user->name}}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{$timeConvidado->status}}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- end table -->
            </div>
            <div class="modal-footer">
                <?php /*
                @if((Auth::user())->id == 2)
                <form action="{{ route('godmode.aceitar', $pretorneio->id) }}" method="POST" style="margin-right: 15px;">
                    {{ method_field('PUT') }}
                    @csrf
                    <button type="submit" class="btn btn-success">Aceitar convites (GodMode)</button>
                </form>
                @endif */ ?>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar janela</button>

                <form action="{{ route('torneios.destroy', $pretorneio->id) }}" method="POST">
                    {{ method_field('DELETE') }}
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-danger">Deletar torneio</button>
                </form>

                <form action="{{ route('torneios.update', $pretorneio->id) }}" method="POST">
                    {{ method_field('PUT') }}
                    {!! csrf_field() !!}
                    <?php
                    $convitesAberto = TorneioTime::where([['torneio_id', $pretorneio->id], ['status', 'aberto']])->count();
                    ?>
                    <button type="submit" class="btn btn-success" {{ $convitesAberto > 0 ? "disabled title=Existem_convites_em_aberto " : "" }}>Iniciar torneio</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endif


<!-- MODAL TORNEIO EM ANDAMENTO -->
@if(count($meusTorneios->where('status', 'andamento')))
@foreach($meusTorneios->where('status', 'andamento') as $pretorneio)
<div class="modal fade" id="andTorneio{{$pretorneio->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Torneio em andamento</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                <div class="row">
                    <div class="col-md-12">
                        <h4 class="text-center">Torneio - {{ $pretorneio->nome }}</h4>
                    </div>
                </div>
                <h6>Formato</h6>
                <p>{{ $pretorneio->formato == 'matamata' ? 'Torneio Mata-mata' : ($pretorneio->formato == 'pontoscorridos' ? 'Torneio Pontos corridos' : 'Torneio Misto') }}</p>
                <hr>
                <h6>Modalidade</h6>
                <p>{{ $pretorneio->modalidade->descricao }}</p>
                <hr>
                <h6>Categoria</h6>
                <p>{{ $pretorneio->categoria->name }}</p>
                <hr>
                <h6>Endereço</h6>
                <p>{{ $pretorneio->estado->name . ' - ' . $pretorneio->cidade->name . ' - ' . $pretorneio->bairro }}</p>
                <hr>
                <h6>Status</h6>
                <p>{{ $pretorneio->status == 'pretorneio' ? 'Torneio em preparação' : ($pretorneio->status == 'andamento' ? 'Torneio em andamento' : 'Torneio Encerrado') }}</p>


                <div style="height: 35px; width: 100%; display: flex; justify-content: space-between; min-width: 280px; margin-bottom: 15px; border-bottom: 1px solid #E1E6EB;">
                    <div class="menu-capa-item menu-item-selected jogos-and-pane" onclick="alteraViewJogos('jogos-and')" id="jogos-and-pane" style="width: 100%;"><span>Jogos</span></div>
                    <div class="menu-capa-item times-and-pane" onclick="alteraViewJogos('times-and')" id="times-and-pane" style="width: 100%;"><span>Times</span></div>
                </div>
                <div id="table-convidados" class="table-convidados" style="display: none;">
                    <table style="width: 100%;">
                        <tbody>
                            <tr>
                                <td style="width: 40%; padding-top: 2px;"></td>
                                <td style="width: 40%; padding-top: 2px;"></td>
                                <td style="width: 20%; padding-top: 2px;"></td>
                            </tr>

                            <tr>
                                <th class="titulo-table-jogos">
                                    <div>Times convidados</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Responsável</div>
                                </th>
                                <th class="titulo-table-jogos">
                                    <div>Status</div>
                                </th>
                            </tr>
                            @foreach($pretorneio->times as $timeConvidado)

                            <tr class="line-table-jogo">
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $timeConvidado->time->nome_foto) . ')'); ?>"></div>
                                        <span>{{$timeConvidado->time->name}}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <div class="foto-time-table-jogo" style="background-image: <?php echo ('url(' . asset('storage/user/' . $timeConvidado->time->user->nome_foto) . ')'); ?>"></div>
                                        <span>{{$timeConvidado->time->user->name}}</span>
                                    </div>
                                </td>
                                <td class="time-table-jogo">
                                    <div class="content-time-table-jogo">
                                        <span>{{$timeConvidado->status}}</span>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div id="jogos-and-table" class="jogos-and-table" style="flex-wrap: wrap;">
                    <?php
                    $jogos = App\Jogo::where('torneio_id', $pretorneio->id)->orderByDesc('data')->get();
                    $arrayJogosId = array();
                    if (count($jogos)) {
                        foreach ($jogos as $jogo) {
                            array_push($arrayJogosId, $jogo['id']);
                        }
                    }
                    $golsEmJogos = App\Gol::whereIn('jogo_id', $arrayJogosId)->get();

                    $timesTorneio = TorneioTime::where('torneio_id', $pretorneio->id)->get();
                    $timesTorneioCount = $timesTorneio->count();
                    $camposTorneio = App\Campo::where('cidade_id', $pretorneio->cidade_id)->selectRaw('id as value, name as text')->get();
                    $camposTorneio = $camposTorneio->count() > 0 ? '[{value: 0, text: "A definir"}, ' . explode('[', $camposTorneio)[1] : '[{value: 0, text: "A definir"}]';
                    ?>
                    <style>
                        #jogos-and-table .row-jogo:last-child {
                            border-bottom: none;
                        }
                    </style>
                    @if($jogos->count())
                    @foreach($jogos as $jogo) <div class="row-jogo" style="align-items: center; margin: 0; border-bottom: 1px solid #E1E6EB; flex-direction: row; flex-wrap: wrap; justify-content: center;">
                        @if(!$pretorneio->campo_padrao)
                        <div class="date-picker-jogos" style="width: 22.5%;">
                            <a href="#" class="picker-campo" data-type="select" data-pk="{{ $jogo->id }}" data-source="{{ $camposTorneio }}" data-value="" data-title="Select sex">{{ $jogo->campo ? $jogo->campo->name : ' A Definir' }}</a>
                        </div>
                        @endif
                        <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}" style="min-width: 310px; width: 55%;">
                            <div class="time-col esq">
                                <div class="foto-time-col" style="width: 28px; height: 28px; min-width: 28px; min-height: 28px; background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                                </div>
                                <div class="nome-time-col width-bug-fix" style="width: 40% !important;">
                                    <span>{{$jogo->time->name}}</span>
                                </div>
                            </div>
                            <div class="placar-col" style="width: 20% !important;">
                                <div class="placar-content">
                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                </div>
                            </div>
                            <div class="time-col dir width-bug-fix" style="width: 40% !important;">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time_desafiado->name}}</span>
                                </div>
                            </div>
                        </a>
                        <div class="date-picker-jogos" style="width: 22.5%;">
                            <a href="#" class="datepicker-jogo" data-type="combodate" data-template="D MMM YYYY  HH:mm" data-format="YYYY-MM-DD HH:mm" data-viewformat="MMM D, YYYY, HH:mm" data-pk="{{ $jogo->id }}" data-title="Setup event date and time">
                                {{ $jogo->data ? date('M d, Y H:i', strtotime($jogo->data . ' ' . $jogo->horario)) : '' }}
                            </a>
                        </div>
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
                <!-- end table -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                <form id="novoJogo" action="{{ route('jogos.matamata', $pretorneio->id) }}" method="POST" style="margin: 0 15px;">
                    {{ method_field('POST') }}
                    {!! csrf_field() !!}
                    <?php $jogosValidados = Jogo::where([['torneio_id', $pretorneio->id], ['resultado', NULL]])->count(); ?>
                    @if($pretorneio->formato != "pontoscorridos")
                    <div class="row justify-content-center">
                        <button type="submit" class="btn btn-success" {{$jogosValidados > 0 ? 'disabled title=Há_jogos_pendentes_nesta_fase' : ''}}>Próxima fase</button>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endif

<!-- MODAL PRETORNEIOS -->
@if(count($meusTorneios->where('status', 'pretorneio')))
<div class="modal fade" id="pretorneios" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Torneio em fase de preparação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                @foreach($meusTorneios->where('status', 'pretorneio') as $pretorneio)
                <div style="    justify-content: center;" class="torneio-preparacao-btn" type="button" type="button" class="btn btn-success btn-block waves-effect waves-light" data-dismiss="modal" data-toggle="modal" data-target="#pretorneio{{$pretorneio->id}}">
                    <span>{{ $pretorneio->nome }}</span>
                </div>
                @endforeach
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- MODAL ANDAMENTOS -->
@if(count($meusTorneios->where('status', 'andamento')))
<div class="modal fade" id="andamentos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Torneio em andamento</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                @foreach($meusTorneios->where('status', 'andamento') as $pretorneio)
                <div style="    justify-content: center;" class="torneio-preparacao-btn" type="button" type="button" class="btn btn-success btn-block waves-effect waves-light" data-dismiss="modal" data-toggle="modal" data-target="#andTorneio{{$pretorneio->id}}">
                    <span>{{ $pretorneio->nome }}</span>
                </div>
                @endforeach
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

<!-- INICIO CONTENT TORNEIO -->
@section('content')

<script type="text/javascript">
    var modalidade = 1;

    function clickFoto() {
        $('#foto-time-table-jogo').click()
        setTimeout(clickFoto, 4000)
    }

    function animationWinner() {

        let buttonFoto = document.getElementById("foto-time-table-jogo");
        $('#foto-time-table-jogo').click()

        subirCrown();

        setTimeout(clickFoto, 4000)
    }

    function alteraTimes() {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';

        $(function() {
            $.ajax({
                type: 'POST',
                url: baseurl + 'torneio/times/filtrar',
                data: {
                    'categoria_id': document.getElementById('categoria').value,
                    'modalidade_id': document.getElementById('modalidade').value,
                    'estado_id': document.getElementById('estado').value
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {},
                success: function(response) {
                    document.getElementById("select-times-convite").innerHTML = "";

                    $.each(response.times, function(index, value) {
                        console.log(value);
                        let indice = index - 1;
                        if (index == 0) {
                            indice = 0;
                        }
                        let optgroup = document.createElement('optgroup');
                        optgroup.label = value.cidade.name;
                        if ((value.cidade.id != response.times[indice].cidade.id) || (index == 0)) {

                            let option = document.createElement('option');
                            option.value = value.id;
                            option.innerHTML = value.name;

                            optgroup.appendChild(option);

                            document.getElementById("select-times-convite").appendChild(optgroup);
                        } else {
                            let option = document.createElement('option');
                            option.value = value.id;
                            option.innerHTML = value.name;

                            $("#select-times-convite").find('optgroup').last().append(option);

                        }
                    });
                }
            })
        });
    }

    function alteraViewJogos(view) {
        switch (view) {
            case 'jogos':
                if (document.getElementById("table-jogos"))
                    document.getElementById('table-jogos').style.display = 'flex'
                if (document.getElementById("chaveamento"))
                    document.getElementById('chaveamento').style.display = 'none'
                if (document.getElementById("grupos"))
                    document.getElementById('grupos').style.display = 'none'
                if (document.getElementById("corridos"))
                    document.getElementById('corridos').style.display = 'none'
                if (document.getElementById("jogos-pane"))
                    document.getElementById('jogos-pane').classList.add("menu-item-selected");
                if (document.getElementById("chaveamento-pane"))
                    document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                if (document.getElementById("corridos-pane"))
                    document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                if (document.getElementById("grupos-pane"))
                    document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                break;
            case 'chaveamento':
                if (document.getElementById("chaveamento"))
                    document.getElementById('chaveamento').style.display = 'flex'
                if (document.getElementById("table-jogos"))
                    document.getElementById('table-jogos').style.display = 'none'
                if (document.getElementById("grupos"))
                    document.getElementById('grupos').style.display = 'none'
                if (document.getElementById("corridos"))
                    document.getElementById('corridos').style.display = 'none'
                if (document.getElementById("chaveamento-pane"))
                    document.getElementById('chaveamento-pane').classList.add("menu-item-selected");
                if (document.getElementById("jogos-pane"))
                    document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                if (document.getElementById("grupos-pane"))
                    document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                if (document.getElementById("corridos-pane"))
                    document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                break;
            case 'corridos':
                if (document.getElementById("corridos"))
                    document.getElementById('corridos').style.display = 'flex'
                if (document.getElementById("chaveamento"))
                    document.getElementById('chaveamento').style.display = 'none'
                if (document.getElementById("grupos"))
                    document.getElementById('grupos').style.display = 'none'
                if (document.getElementById("table-jogos"))
                    document.getElementById('table-jogos').style.display = 'none'
                if (document.getElementById("corridos-pane"))
                    document.getElementById('corridos-pane').classList.add("menu-item-selected");
                if (document.getElementById("jogos-pane"))
                    document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                if (document.getElementById("chaveamento-pane"))
                    document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                if (document.getElementById("grupos-pane"))
                    document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                break;
            case 'grupos':
                if (document.getElementById("grupos"))
                    document.getElementById('grupos').style.display = 'flex'
                if (document.getElementById("chaveamento"))
                    document.getElementById('chaveamento').style.display = 'none'
                if (document.getElementById("table-jogos"))
                    document.getElementById('table-jogos').style.display = 'none'
                if (document.getElementById("corridos"))
                    document.getElementById('corridos').style.display = 'none'
                if (document.getElementById("grupos-pane"))
                    document.getElementById('grupos-pane').classList.add("menu-item-selected");
                if (document.getElementById("chaveamento-pane"))
                    document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                if (document.getElementById("corridos-pane"))
                    document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                if (document.getElementById("jogos-pane"))
                    document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                break;
            case 'jogos-and':
                if (document.querySelectorAll(".jogos-and-table"))
                    document.querySelectorAll('.jogos-and-table').forEach(el => {
                        el.style.display = 'flex'
                    })
                if (document.querySelectorAll(".table-convidados"))
                    document.querySelectorAll('.table-convidados').forEach(el => {
                        el.style.display = 'none'
                    })
                if (document.querySelectorAll(".jogos-and-pane"))
                    document.querySelectorAll('.jogos-and-pane').forEach(el => {
                        el.classList.add("menu-item-selected");
                    })
                if (document.querySelectorAll(".times-and-pane"))
                    document.querySelectorAll('.times-and-pane').forEach(el => {
                        el.classList.remove("menu-item-selected")
                    });
                break;
            case 'times-and':
                if (document.querySelectorAll(".jogos-and-table"))
                    document.querySelectorAll('.jogos-and-table').forEach(el => {
                        el.style.display = 'none'
                    })
                if (document.querySelectorAll(".table-convidados"))
                    document.querySelectorAll('.table-convidados').forEach(el => {
                        el.style.display = 'flex'
                    })
                if (document.querySelectorAll(".jogos-and-pane"))
                    document.querySelectorAll('.jogos-and-pane').forEach(el => {
                        el.classList.remove("menu-item-selected")
                    });
                if (document.querySelectorAll(".times-and-pane"))
                    document.querySelectorAll('.times-and-pane').forEach(el => {
                        el.classList.add("menu-item-selected")
                    });
                break;
        }
    }

    function seguirUsuario(acaoClass, torneioId, element) {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';

        let seguido_id = torneioId;

        let seguidoTipo = 'torneio';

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

        $(document).on('click', '.btn-seguir', function(e) {
            var acao = $(this).closest('div').find('.acao')
            var id = $(this).closest('div').find('.torneioId').val()
            var element = $(this)
            seguirUsuario(acao, id, element)
        })

        moment.locale('pt-BR');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.fn.combodate.defaults.minYear = <?php echo (date('Y')); ?>;
        $.fn.combodate.defaults.maxYear = <?php echo (date('Y', strtotime('+1 year'))); ?>;

        $(".datepicker-jogo").editable({
            format: 'YYYY-MM-DD',
            viewformat: 'DD.MM.YYYY',
            template: 'D / MMMM / YYYY',
            placement: "right",
            mode: "inline",
            combodate: {
                firstItem: "name"
            },
            inputclass: "form-control-sm",
            emptytext: 'Defina a data do jogo',
            name: 'data',
            ajaxOptions: {
                type: 'PUT',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                }
            },
            url: "{{ route('jogo.atualiza.data') }}",
        })

        $(".picker-campo").editable({
            mode: "inline",
            prepend: 'Escolha o campo',
            inputclass: "form-control-sm",
            emptytext: 'Defina o campo do jogo',
            name: 'data',
            ajaxOptions: {
                type: 'PUT',
                dataType: 'json',
                success: function(response) {
                    console.log(response);
                }
            },
            url: "{{ route('jogo.atualiza.campo') }}",
        })

        $('.select2').select2();

        $('#select-times-convite').select2({
            closeOnSelect: false
        });


        $('.torneio-square').on('click', function() {
            $(this).find('form').submit();
        });

        $('.torneio-circle').on('click', function() {
            $(this).find('form').submit();
        });

        let buttonFoto = document.getElementById("foto-time-table-jogo");

        // buttonFoto.addEventListener("click", function(e) {
        //     e.preventDefault();
        //     /*this.classList.toggle("activeChampion");*/
        //     generateClones(this, document.getElementById("Capa_22"));
        // });

        $('#chaveamento').bind('mouseenter', function() {
            setTimeout(animationWinner, 800)
        })

        $('#file-input').on("change", function() {
            const fileInput = document.getElementById("file-input");
            const divPrevias = document.getElementById("div-previas");

            const _validFileExtensions = [".jpg", ".jpeg", ".gif", ".png", ".mp4"];

            var $preview = $('#div-previas').empty();
            if (this.files && ValidateSingleInput(fileInput)) $.each(this.files, readAndPreview);

            function ValidateSingleInput(oInput) {
                if (oInput.type == "file") {
                    var sFileName = oInput.value;
                    if (sFileName.length > 0) {
                        var blnValid = false;
                        for (var j = 0; j < _validFileExtensions.length; j++) {
                            var sCurExtension = _validFileExtensions[j];
                            if (sFileName.substr(sFileName.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
                                blnValid = true;
                                break;
                            }
                        }

                        if (!blnValid) {
                            alert("Desculpe, " + sFileName + " é inválido, as extensões permitidas são: " + _validFileExtensions.join(", "));
                            oInput.value = "";
                            return false;
                        }
                    }
                }
                return true;
            }

            function readAndPreview(i, file) {

                var reader = new FileReader();

                $(reader).on("load", function() {
                    $preview.append($('<div class="img-previa" style="background-image:url(' + this.result + ')">'));
                });

                reader.readAsDataURL(file);

            }
        });
        var isFirst = true;
        $('#buscar-torneio').on("submit", function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('buscar.torneio') }}",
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
                    // alert('Erro ao pesquisar: ' + response);
                },
                success: function(response) {

                    const table = document.getElementById("table-titulares");

                    table.innerHTML = '';
                    if (response.torneios.length > 1) {
                        table.innerHTML = response.torneios;
                        isFirst = false;
                    } else {
                        if (isFirst) {
                            if(modalidade >= 4){
                                isFirst = false;
                                modalidade = 1
                            }else{
                                modalidade++;
                            }
                            alteraViewJogos(modalidade.toString())
                        }
                    }
                }
            });
        })

        $('#estado').on("change", function() {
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
                    const sel = document.getElementById('cidade');
                    sel.innerHTML = '';

                    let old_cidade = <?php echo (old('cidade') ? old('cidade') : 0); ?>;

                    for (let i = 0; i < response.cidades.length; i++) {
                        let cidade = response.cidades[i];

                        let option = document.createElement('option');
                        option.appendChild(document.createTextNode(cidade.name));
                        option.value = cidade.id;

                        if (cidade.id == old_cidade) {
                            option.selected = 'selected';
                        }

                        sel.appendChild(option);
                    }
                }
            });

            alteraTimes();
        });

        $('input[name="is_campo_padrao"]').change(function(){
            if($(this).val() === '1'){
                $("#campo_padrao_box").show()
            }else{
                $("#campo_padrao_box").hide()
            }
        })

        $('#estado').trigger('change');

    });

   

    function alteraViewJogos(view) {
        const abas = document.querySelector('.aba-times').querySelectorAll('.menu-capa-item')
        for (let aba of abas) {
            aba.classList.remove("menu-item-selected");
        }

        document.getElementById(view + '-pane').classList.add("menu-item-selected");
        document.getElementById('time-modalidade-input').value = view;
        $('#buscar-torneio').trigger('submit');
    }

    
    window.onload = function() {
        alteraViewJogos(modalidade.toString())
    };
</script>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
            <!-- start Conteúdo -->
            @if (count($errors) > 0)
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Houve um erro.</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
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
                <div class="card-box" id="pag-torneios" style="width: 100%;">
                    <div class="header-pag-torneios" style="flex-wrap: nowrap; overflow-x: auto;">
                        <h1 style="min-width: 170px;">Torneios</h1>
                        <div class="row" style="flex-wrap: nowrap;">
                            <div class="torneio-preparacao-btn" style="margin-bottom: 0;" type="button" class="btn btn-success btn-block waves-effect waves-light" data-toggle="modal" data-target="#pretorneios">
                                <div class="nome-aba-torneio">
                                    <span>Em preparação</span>
                                </div>
                                <div class="num-torneios  {{count($meusTorneios->where('status', 'pretorneio')) > 0 ? 'num-torneios' : 'vazio-torneio'}}">{{count($meusTorneios->where('status', 'pretorneio'))}}</div>
                            </div>
                            <div class="torneio-preparacao-btn" style="margin-bottom: 0;" type="button" class="btn btn-success btn-block waves-effect waves-light" data-toggle="modal" data-target="#andamentos">
                                <div class="nome-aba-torneio">
                                    <span>Em andamento</span>
                                </div>
                                <div class="num-torneios  {{count($meusTorneios->where('status', 'andamento')) > 0 ? 'num-torneios' : 'vazio-torneio'}}">{{count($meusTorneios->where('status', 'andamento'))}}</div>
                            </div>
                        </div>
                        @if($userLogged)
                        <button style="min-width: 170px;" type="button" class="btn btn-success waves-effect waves-light" data-toggle="modal" data-target="#con-close-modal"><i class="fas fa-plus mr-1"></i> Cadastrar torneio</button>
                        @else
                        <button style="min-width: 170px;" class="btn btn-success waves-effect waves-light" onclick="window.location.href = '/login';"><i class="fas fa-plus mr-1"></i> Cadastrar torneio</button>
                        @endif
                    </div>
                    <div class="col-12">
                        <div class="aba-times" style="height: 35px; width: 100%; margin-bottom: 18px; display: flex; min-width: 280px; border-bottom: 1px solid #E1E6EB;">
                            <!-- <div class="menu-capa-item menu-item-selected" onclick="alteraViewJogos('0')" id="0-pane"><span>Meus Torneios</span></div> -->
                            @foreach($modalidades as $key => $mod)
                            <div class="menu-capa-item" onclick="alteraViewJogos({{$mod->id}})" id="{{$mod->id}}-pane"><span>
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

                    <div class="div-torneios">

                        <div class="header-torneios">
                            <h6 class="text-muted"></h6>
                            <form id="buscar-torneio" method="POST" action="{{ route('buscar.torneio') }}">
                                @csrf
                                <div class="right-btns-torneio">
                                    <input type="hidden" value="0" name="modalidade" id="time-modalidade-input">
                                </div>
                            </form>
                        </div>
                        <?php /*<div class="setas-carrossel" style="margin-top: 25px;">
                            <i class="mdi mdi-chevron-left" style="font-size: 25px;z-index:2;"></i>
                            <i class="mdi mdi-chevron-right" style="font-size: 25px;z-index:2;"></i>
                        </div> */ ?>
                        <div class="col-12 galeria-jogadores" id="table-titulares">
                            @if(count($meusTorneios))
                            @foreach($meusTorneios as $torneio)
                            <div class="col-12 col-md-6 col-lg-4 card-jogador">
                                <div class="content-jogador">
                                    <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $torneio->nome_foto) . ')'); ?>;">
                                    </div>
                                    <div class="infos-jogador-card">
                                        <a href="{{ route('torneios.show', $torneio->id) }}">{{$torneio->nome}}</a>
                                        @php
                                        $times = $torneio->times->count();
                                        $varTimes = $times == 0 ? $times.' times' : ($times == 1 ? $times.' time' : $times.' times');
                                        $jogos = $torneio->jogos->count();
                                        $varJogos = $jogos == 0 ? $jogos.' jogos' : ($jogos == 1 ? $jogos.' jogo' : $jogos.' jogos');
                                        $seguidores = $torneio->userFantasma->follow->count();
                                        $varSeguidores = $seguidores == 0 ? $seguidores.' seguidores' : ($seguidores == 1 ? $seguidores.' seguidor' : $seguidores.' seguindo');
                                        @endphp
                                        <span>{{ $varTimes.' '.$varJogos.' '.$varSeguidores }}</span>
                                        <div class="button-seguir">
                                        @if($user && $torneio->userFantasma->isFollowed())
                                            <input type="hidden" class="acao" value="unfollow">
                                            <input type="hidden" class="torneioId" value="{{$torneio->userFantasma->id}}">
                                            <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
                                            @else
                                            <input type="hidden" class="acao" value="follow">
                                            <input type="hidden" class="torneioId" value="{{$torneio->userFantasma->id}}">
                                            <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia">Seguir</button>
                                        @endif
                                        </div>
                                    </div>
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
                            @endforeach
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- end Conteúdo -->
</div>
@endsection
<!-- FIM CONTENT TORNEIO -->