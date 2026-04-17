<?php

use App\Jogo;
use App\Time;
use App\TorneioTime;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

$user = Auth::user();
$time = $user ? Time::where('user_id', $user->id)->first() : null;
$stringCapaProfile = 'url(' . ($user ? asset('storage/user/' . $user->nome_foto) : asset('assets/images/capa-profile.png')) . ')';

$convites = new Collection();
if ($time) {
    $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
}

$jogosLancar = $user ? Jogo::where([['user_id', $user->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get() : null;

?>

<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        $(".cadastrarAcao").on('click', function(e) {
            var id = $(this).attr('data-id');
            $('#clone-node' + id).clone().css('display', 'flex').appendTo("#acoes-container" + id);
        })

        $(".addPenaltys").on('click', function(e) {
            $(this).parent().parent().remove();
            var id = $(this).attr('data-id');
            $("#penaltysContent" + id).show();
        })

        var uploadField = document.getElementById("file-input");

        // uploadField.onchange = function() {
        //     for (let index = 0; index < this.files.length; index++) {
        //         if(this.files[index].size > (4 * 1024 * 1024)){
        //             alert("Um dos arquivos é muito grande!");
        //             this.value = ''
        //         }
        //     }
        // };

    });
</script>

<!-- MODAL LANÇAR JOGOS -->
@if ($jogosLancar)
    @foreach ($jogosLancar as $jogoLancar)
        <div id="lancarJogo{{ $jogoLancar->id }}" class="modal fade" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Lançar resultado</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <form action="{{ route('lancar.resultado', $jogoLancar->id) }}" method="POST">
                        {{ method_field('PUT') }}
                        @csrf
                        <div class="modal-body p-4 py-0">
                            <div class="row" style="margin-bottom: 24px;">
                                <div class="col-md-12">
                                    <h4 class="modal-title">Resultado da partida</h4>
                                </div>
                            </div>
                            <div class="row" style="margin-bottom: 24px;">
                                <div class="col-md-5 text-center">
                                    <div class="foto-time-header m-auto" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogoLancar->time->nome_foto) . ')'; ?>">
                                    </div>
                                    <label>{{ $jogoLancar->time->name }}</label>
                                    <input type="number" name="gols_time" class="form-control" placeholder="Gols"
                                        required>
                                </div>
                                <div class="col-md-2 text-center"
                                    style="display: flex; justify-content: center; align-items: center">
                                    &times;
                                </div>
                                <div class="col-md-5 text-center">
                                    <div class="foto-time-header m-auto" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogoLancar->time_desafiado->nome_foto) . ')'; ?>">
                                    </div>
                                    <label>{{ $jogoLancar->time_desafiado->name }}</label>
                                    <input type="number" name="gols_time_desafiado" class="form-control"
                                        placeholder="Gols" required>
                                </div>
                            </div>

                            <div>
                                <div class="row" style="margin-bottom: 24px;">
                                    <div class="col-md-12">
                                        <h4 class="modal-title">Confirme as informações</h4>
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 24px;">
                                    <div class="col-md-6 text-center">
                                        <label class="control-label">Horario</label>
                                        <input type="time" name="horario" class="form-control"
                                            placeholder="Seleciona a data" value="{{ $jogoLancar->horario }}">
                                    </div>
                                    @if (!$jogoLancar->torneio || !$jogoLancar->torneio->campo_padrao)
                                        <div class="col-md-6 text-center">
                                            <label for="field-2" class="control-label">Campo</label>
                                            <select class="custom-select" name="campo">
                                                <option value="0">A definir</option>
                                                <?php
                                                $camposMatch = App\Campo::where('cidade_id', $jogoLancar->time->cidade_id)
                                                    ->orWhere('cidade_id', $jogoLancar->time_desafiado->cidade_id)
                                                    ->get();
                                                ?>
                                                @foreach ($camposMatch as $campo)
                                                    <option value="{{ $campo->id }}"
                                                        {{ $jogoLancar->campo_id == $campo->id ? 'selected' : '' }}>
                                                        {{ $campo->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @else
                                        <input type="hidden" value="0" name="campo">
                                    @endif
                                </div>
                            </div>

                            <div id="penaltysContent{{ $jogoLancar->id }}" style="display: none; margin-bottom: 24px;">
                                <div class="row" style="margin-bottom: 24px;">
                                    <div class="col-md-12">
                                        <h4 class="modal-title">Penaltys</h4>
                                    </div>
                                </div>
                                <div class="row" style="margin-bottom: 24px;">
                                    <div class="col-md-5 text-center">
                                        <div class="foto-time-header m-auto"
                                            style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogoLancar->time->nome_foto) . ')'; ?>">
                                        </div>
                                        <label>{{ $jogoLancar->time->name }}</label>
                                        <input type="number" name="time_penaltys" class="form-control"
                                            placeholder="Gols">
                                    </div>
                                    <div class="col-md-2 text-center"
                                        style="display: flex; justify-content: center; align-items: center">
                                        &times;
                                    </div>
                                    <div class="col-md-5 text-center">
                                        <div class="foto-time-header m-auto"
                                            style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogoLancar->time_desafiado->nome_foto) . ')'; ?>">
                                        </div>
                                        <label>{{ $jogoLancar->time_desafiado->name }}</label>
                                        <input type="number" name="time_desafiado_penaltys" class="form-control"
                                            placeholder="Gols">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <button data-id="{{ $jogoLancar->id }}" type="button"
                                        class="addPenaltys btn btn-success waves-effect waves-light"
                                        style="width: 100%;display: flex;justify-content: center;align-items: center;">Adicionar
                                        Penaltys</button>
                                </div>
                            </div>

                            <div id="acoes-container{{ $jogoLancar->id }}" class="row"
                                style="margin-bottom: 24px; justify-content: center;">

                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" data-id="{{ $jogoLancar->id }}"
                                        class="cadastrarAcao btn btn-success waves-effect waves-light"
                                        style="width: 100%;display: flex;justify-content: center;align-items: center;">Nova
                                        ação <i class="fe-plus mr-1"
                                            style="font-size: 18px;margin-left: 5px;"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary waves-effect"
                                data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-info waves-effect waves-light">Salvar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="clone-node{{ $jogoLancar->id }}" class="row" style="display: none; width: 100%;">
            <div class="col-md-5 form-group">
                <h5 class="text-center">Ação</h5>
                <select style="width: 100%;" class="select-acao custom-select" name="acao[]" data-toggle="select2">
                    <option value="gol">Gol</option>
                    <option value="assistencia">Assistencia</option>
                    <option value="defesa">Defesa</option>
                    <option value="amarelo">Cartão amarelo</option>
                    <option value="vermelho">Cartão vermelho</option>
                </select>
            </div>
            <div class="col-md-5 form-group">
                <h5 class="text-center">Jogador</h5>
                <select style="width: 100%;" class="select-jogador custom-select" name="jogador[]"
                    data-toggle="select2">
                    <optgroup label="{{ $jogoLancar->time->name }}">
                        @foreach ($jogoLancar->time->timeJogador->whereIn('status', [1, 2]) as $jogoJogador)
                            <option value="{{ $jogoJogador->user->id }}">{{ $jogoJogador->numero }} -
                                {{ $jogoJogador->user->name }}</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="{{ $jogoLancar->time_desafiado->name }}">
                        @foreach ($jogoLancar->time_desafiado->timeJogador->whereIn('status', [1, 2]) as $jogoJogador)
                            <option value="{{ $jogoJogador->user->id }}">{{ $jogoJogador->numero }} -
                                {{ $jogoJogador->user->name }}</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
            <div class="col-md-2 form-group">
                <h5 class="text-center">Tempo</h5>
                <input type="number" name="tempo[]" min='1' max="90" class="form-control" required>
            </div>
        </div>

        <!-- /.modal -->
    @endforeach
@endif

@if ($convites)
    @foreach ($convites as $convite)
        <div class="modal fade" id="convite{{ $convite->id }}" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ $convite->torneio->user->name }} convidou
                            seu time para um torneio</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 class="text-center">Torneio - {{ $convite->torneio->nome }}</h4>
                            </div>
                        </div>
                        <div class="row">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Times convidados</th>
                                        <th scope="col">Responsavel</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($convite->torneio->times as $team)
                                        <tr>
                                            <td>{{ $team->time->name }}</td>
                                            <td>{{ $team->time->user->name }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif

<!-- Modal novo post -->
<div id="modal-novo-post" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Criar novo post</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form action="{{ route('posts.store') }}" method="POST" class="comment-area-box mt-2 mb-3"
                enctype="multipart/form-data" id="new-post-form">
                {!! csrf_field() !!}
                <span class="escreva-alguma-coisa">
                    <div class="miniatura-foto-div">
                        <div class="miniatura-foto" style="background-image: <?php echo $stringCapaProfile; ?>"></div>
                    </div>
                    <textarea rows="3" class="form-control" name="descricao" placeholder="Escreva alguma coisa..."></textarea>
                </span>
                <div class="comment-area-btn d-flex align-items-center">
                    <div class="ml-auto order-3">
                        <button type="submit" class="btn btn-sm btn-dark waves-effect waves-light">Postar</button>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <a href="javascript:void(0)" class="btn btn-sm btn-light text-black-50 shadow-none">
                            <label style="margin: 0; cursor: pointer;" for="file-input">
                                <i class="fa fa-camera"></i>
                            </label>
                            <input id="file-input" style="display: none;" name="arquivo[]" type="file" maxlength="3" multiple>
                        </a>
                        <div id="div-previas" style="display: flex;">
                            <!-- <div class="img-previa" style="background-image: <?php echo 'url(' . asset('assets/images/ney.jpg') . ')'; ?>"></div> -->
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($user)
    <div id="modal-delete-account" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Deletar conta</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="col-md-5 form-group">
                    <h3 class="text-center font-weight-normal mb-3">Tem certeza que deseja excluir sua conta? Essa
                        é uma ação irreversível!</h3>
                    <div class="row px-2">
                        <button type="button" class="btn btn-secondary btn-lg btn-block"
                            data-dismiss="modal">Cancelar</button>
                        <form action="{{ route('users.destroy', Auth::user()->id) }}" method="POST"
                            class="comment-area-box w-100" id="delete-account-form">
                            {{ method_field('DELETE') }}
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg btn-block mt-2">Excluir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
