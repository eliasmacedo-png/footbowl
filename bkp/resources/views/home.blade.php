@extends('layouts.master') @section('modal')

@php
$atacantes = $jogadores->where('status', 1)->filter(function($value, $key){
return substr($value->funcao, 0, -1) == 'atacante';
});
$meias = $jogadores->where('status', 1)->filter(function($value, $key){
return substr($value->funcao, 0, -1) == 'meiaUp';
});
$meiasDown = $jogadores->where('status', 1)->filter(function($value, $key){
return substr($value->funcao, 0, -1) == 'meiaDown';
});
$zagueiros = $jogadores->where('status', 1)->filter(function($value, $key){
return substr($value->funcao, 0, -1) == 'zagueiro';
});
$goleiro = $jogadores->where('status', 1)->where('funcao', 'goleiro');

$atacantes = $atacantes->sortBy('funcao');
$meias = $meias->sortBy('funcao');
$zagueiros = $zagueiros->sortBy('funcao');
$goleiro = $goleiro->first();
@endphp

<?php

use App\User;
use Illuminate\Support\Facades\Auth;

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_ALL, 'pt_BR.utf-8');

$torneiosTime = new Illuminate\Database\Eloquent\Collection();
if ($time)
    $torneiosTime = App\TorneioTime::with('torneio')->get()->where('time_id', $time->id)->where('torneio.status', 'andamento');

?>

@if(Auth::user() && Auth::user()->time)
<div id="modal-novo-jogo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Jogo amistoso contra {{ $time->name }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form method="POST" action="{{ route('desafio.amistoso') }}">
                @csrf
                <input type="hidden" name="time" value="{{ $time->id }}">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Data</label>
                                <input type="date" name="data" class="form-control" placeholder="Seleciona a data">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Horario</label>
                                <input type="time" name="horario" class="form-control" placeholder="Seleciona a data">
                            </div>
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Campo</label>
                                <select class="custom-select" name="campo">
                                    @if(Auth::user()->time->campo)
                                    <option value="{{ Auth::user()->time->campo->id  }}">{{ Auth::user()->time->campo->name  }}</option>
                    @endif
                    @if($time->campo)
                    <option value="{{ $time->campo->id }}">{{ $time->campo->name }}</option>
                    @endif
                    </select>
                </div>
        </div>
    </div> --}}
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
    <button type="submit" class="btn btn-info waves-effect waves-light">Desafiar</button>
</div>
</form>
</div>
</div>
</div><!-- /.modal -->
@endif

<!-- Modal novo time -->
<div class="modal fade" id="modal-alterar-time" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Alterar dados do time</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('times.update', $time->id) }}" method="POST">
                    {{ method_field('PUT') }}
                    {!! csrf_field() !!}
                    <input name="user_id" type="hidden" value="{{ $user->id }}">
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="field-1" class="control-label">Nome *</label>
                                    <input name="nome" type="text" class="form-control" id="field-1" placeholder="Footbowl" value="{{ old('nome') ? old('nome') : $time->name }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">UF *</label>
                                    <select class="custom-select" id="estado-atualiza-time" name="estado" required>
                                        @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}" {{ old('estado') ? (old('estado') == $estado->id ? 'selected' : '') : ($time->state_id == $estado->id ? 'selected' : '') }}>
                                            {{ $estado->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="field-4" class="control-label">Cidade *</label>
                                    <select class="custom-select" id="cidade-atualiza-time" name="cidade" required>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="field-6" class="control-label">Bairro *</label>
                                    <input name="bairro" type="text" class="form-control" id="field-6" placeholder="Savassi" value="{{ old('bairro') ? old('bairro') : $time->bairro }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="control-label">Rua/Av *</label>
                                    <input type="text" name="rua" class="form-control" placeholder="Av. Getúlio Vargas" value="{{ old('rua') ? old('rua') : (substr($time->rua_numero,0,(strpos($time->rua_numero, ', ')))) }}" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">Nº</label>
                                    <input type="number" name="numero" class="form-control" placeholder="1993" value="{{old('rua') ? old('rua') :  (old('numero') ? old('numero') : (substr($time->rua_numero,(strpos($time->rua_numero, ', '))+2))) }}" min=1>

                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">Fundação</label>
                                    <input type="number" name="fundacao" class="form-control" placeholder="1985" value="{{ old('fundacao') ? old('fundacao') : $time->ano_fundacao }}" min=1800 max="{{ date('Y') }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="field-7" class="control-label">História</label>
                                    <textarea name="historia" class="form-control" id="field-7" placeholder="Escreva a história do seu time">{{ old('historia') ? old('historia') : $time->historia }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Atualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($time)
<div id="modal-novo-jogador" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header pb-0">
                <ul class="nav nav-pills" id="myTab" role="tablist">
                    <!--<li class="nav-item">
                        <a class="nav-link " id="criar-jogador-tab" data-toggle="tab" href="#criarJogador" role="tab" aria-selected="false">Criar jogador</a>
                    </li>-->
                    <li class="nav-item">
                        <a class="nav-link active" id="convidar-jogador-tab" data-toggle="tab" href="#convidarJogador" role="tab" aria-selected="true">Convidar jogador</a>
                    </li>
                </ul>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="tab-content p-0" id="myTabContent">
                <div class="tab-pane fade show" role="tabpanel" id="criarJogador">
                    <form id="cadastroJogador">
                        <input type="hidden" value="{{ $time->id }}" name="time_id">
                        <div class="modal-body p-4">
                            <div class="row">
                                <div class="col">
                                    <div class="form-group">
                                        <label>Nome *</label>
                                        <input type="text" class="form-control" name="nomeJog" placeholder="Nome do jogador">
                                    </div>
                                </div>
                                <!-- <div class="col-md-6">
                            <div class="form-group">
                                <label>Apelido</label>
                                <input type="text" class="form-control" name="apelidoJog" placeholder="Apelido do jogador">
                            </div>
                        </div> -->
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Idade *</label>
                                        <input type="text" class="form-control" name="idadeJog" placeholder="Idade do jogador">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Peso</label>
                                        <input type="text" class="form-control" name="pesoJog" placeholder="Peso do jogador">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Altura</label>
                                        <input type="text" class="form-control" name="alturaJog" placeholder="Altura do jogador">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Posição *</label>
                                        <select class="custom-select" name="posicaoJog">
                                            <option value="Tecnico">Tecnico</option>
                                            <option value="Goleiro">Goleiro</option>
                                            <option value="Zagueiro">Zagueiro</option>
                                            <option value="Lateral direito">Lateral direito</option>
                                            <option value="Lateral esquerdo">Lateral esquerdo</option>
                                            <option value="Lateral esquerdo">Volante</option>
                                            <option value="Lateral esquerdo">Meia</option>
                                            <option value="Lateral esquerdo">Atacante</option>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Numero *</label>
                                        <input type="number" class="form-control" name="numeroJog" placeholder="Numero da camisa">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <input type="file" class="dropify" data-height="100" name="foto" data-max-file-size="2M" />
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-info waves-effect waves-light">Criar</button>
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade show active" role="tabpanel" id="convidarJogador">
                    <form id="conviteJogador">
                        <input type="hidden" value="{{ $time->id }}" name="time_id">
                        <input type="hidden" value="1" name="adicionadoem">
                        <div class="modal-body p-4">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label>Nome *</label>
                                        <input type="text" class="form-control" name="nomeJog" placeholder="Nome do jogador">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Posição *</label>
                                        <select class="custom-select" name="posicaoJog">
                                            <option value="Geral">Geral</option>
                                            <option value="Tecnico">Tecnico</option>
                                            <option value="Goleiro">Goleiro</option>
                                            <option value="Zagueiro">Zagueiro</option>
                                            <option value="Lateral direito">Lateral direito</option>
                                            <option value="Lateral esquerdo">Lateral esquerdo</option>
                                            <option value="Lateral esquerdo">Volante</option>
                                            <option value="Lateral esquerdo">Meia</option>
                                            <option value="Lateral esquerdo">Atacante</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col md-2">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-info btn-block waves-effect waves-light">Pesquisar</button>
                                </div>
                            </div>
                            <div class="d-flex mt-2" style="overflow: auto;">
                                <table class="table table-hover">
                                    <thead>
                                        <th scope="col" colspan="1">Foto</th>
                                        <th scope="col" colspan="3">Nome</th>
                                        <th scope="col" colspan="2">Idade</th>
                                        <th scope="col" colspan="2">Altura</th>
                                        <th scope="col" colspan="2">Cidade</th>
                                        <th scope="col" colspan="1">Tem time?</th>
                                        <th scope="col" colspan="2">Opções</th>
                                    </thead>
                                    <tbody id="resultado-pesquisa">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div><!-- /.modal -->
@foreach($jogadores as $jogadorAtual)
<div id="modal-editar-jogador-{{$jogadorAtual->user_id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header pb-0">
                <h4 class="modal-title">Editar jogador</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="tab-content p-0" id="myTabContent">
                <form class="editJogador" method="POST" action="{{route('jogador.atualiza', $jogadorAtual->user_id)}}" enctype="multipart/form-data">
                    {{ method_field('PUT') }}
                    @csrf
                    <input type="hidden" value="{{ $jogadorAtual->user_id }}" name="jogador_id">
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Numero *</label>
                                    <input type="number" class="form-control" required value="{{$jogadorAtual->numero ? $jogadorAtual->numero : '0'}}" name="numeroJog" placeholder="Numero da camisa">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <input type="file" class="dropify" data-height="100" name="foto" data-max-file-size="2M" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info waves-effect waves-light">Salvar</button>
                    </div>
                </form>
                <form action="{{route('jogador.demite', $jogadorAtual->user_id)}}" method="POST">
                    {{ method_field('PUT') }}
                    @csrf
                    <button style="position: absolute; bottom: 1rem; left: 1rem;" type="submit" class="btn btn-danger waves-effect">Demitir</button>
                </form>
            </div>
        </div>
    </div>
</div><!-- /.modal -->
@endforeach
@endif

<div class="toast" role="alert" aria-live="assertive" data-delay="3000" aria-atomic="true" style="position: fixed; z-index: 1000; bottom: 75px; left: 32px; right: 32px; pointer-events: none;">
    <div class="toast-header">
      <img src="/assets/images/favicon.png" class="rounded mr-2" alt="...">
      <strong class="mr-auto">Denúncia</strong>
      <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="toast-body">
      Recebemos sua denúncia com sucesso!
      Iremos analisar o perfil do usuário e tomar as medidas necessárias.
    </div>
</div>


@if(Auth::user() && $user->id == Auth::user()->id)
<style>
    .dropify-wrapper {
        border: none;
    }
</style>
@if($time)
<div id="modal-trocar-foto" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Alterar foto</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form id="form-editable-image" action="{{ route('times.alteraFoto', $userTime->id) }}" method="post" enctype="multipart/form-data" class="dropzone" style="border: none; margin: 0; border-radius: 0;">
                @csrf
                <input type="hidden" value="{{$user->id}}" name="id">
                <style>
                    .box-2-modal {
                        padding: 0.5em;
                    }

                    .options-modal label,
                    .options-modal input {
                        width: 4em;
                        padding: 0.5em 1em;
                    }

                    .img-result img {
                        max-width: 100%;
                    }

                    .hide {
                        display: none;
                    }

                    .result2 .cropper-view-box {
                        border-radius: 100rem;
                    }
                </style>
                <script>
                    document.addEventListener("DOMContentLoaded", function(event) {
                        $('.toast').toast({
                            delay: 2500
                        });
                        
                        $('.adc-titular').on('click', (e) => {
                            $('input[name="adicionadoem"]').val('1');
                        });
                        $('.adc-reserva').on('click', (e) => {
                            $('input[name="adicionadoem"]').val('2');
                        });


                        $('#submit-form-button-2').on('click', (e) => {
                            e.preventDefault();

                            let imgSrc = jImg.cropper('getCroppedCanvas')
                            $('#file-input-foto-dois').val(imgSrc.toDataURL('image/png'))
                            $('#form-editable-image').submit()
                        });
                        $('#submit-form-button-3').on('click', (e) => {
                            e.preventDefault();

                            let preview = document.querySelector('.preview-upload')
                            let resultDiv = document.querySelector('.result2')
                            let btn1 = document.querySelector('#submit-form-button-3')
                            let btn2 = document.querySelector('#submit-form-button-2')

                            preview.classList.add('hide')
                            resultDiv.classList.remove('hide')
                            btn1.classList.add('hide')
                            btn2.classList.remove('hide')

                            let result = document.querySelector('.result2'),
                                img_result = document.querySelector('.img-result'),
                                img_w = document.querySelector('.img-w'),
                                img_h = document.querySelector('.img-h'),
                                cropped = document.querySelector('#cropped'),
                                dwn = document.querySelector('.download'),
                                upload = document.querySelector('#file-input-foto')

                            var cropper = ''
                            if (document.getElementById('file-input-foto').files.length) {
                                var widthContainer = ($('#form-editable-image').width() - 14)
                                var heightContainer = ((widthContainer * 9) / 16)

                                // start file reader
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    if (e.target.result) {
                                        // create new image
                                        let img = document.createElement('img');
                                        img.id = 'image';
                                        img.src = e.target.result
                                        // clean result before
                                        result.innerHTML = '';
                                        // append new image
                                        result.appendChild(img);
                                        $(result).height(heightContainer)
                                        // init cropper
                                        jImg = $(img)
                                        jImg.cropper({
                                            aspectRatio: 1 / 1,
                                            minContainerWidth: widthContainer,
                                            minContainerHeight: heightContainer,
                                            zoomable: false,
                                            viewMode: 1,
                                            background: false,
                                            guides: false,
                                            center: false
                                        });
                                        cropper = jImg.data('cropper');
                                    }
                                };
                                reader.readAsDataURL(document.getElementById('file-input-foto').files[0]);
                            }
                        })
                    });
                </script>
                <!-- <input type="file" id="file-input-foto" name="foto_dois" /> -->
                <div class="preview-upload">
                    <input type="file" id="file-input-foto" class="dropify" data-height="300" name="foto_dois" />
                </div>
                <input type="hidden" id="file-input-foto-dois" name="foto_cortada" />
                <div class="box-2-modal">
                    <div class="result2"></div>
                </div>
                <!-- input file -->
                <div class="box">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                    <button type="button" id="submit-form-button-2" class="btn btn-info waves-effect waves-light hide">Salvar</button>
                    <button type="button" id="submit-form-button-3" class="btn btn-info waves-effect waves-light">Próximo</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div id="modal-trocar-capa" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Alterar capa</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form id="form-editable-image-2" action="{{ route('times.alteraCapa', $userTime->id) }}" method="post" enctype="multipart/form-data" class="dropzone" style="border: none; margin: 0; border-radius: 0;">
                @csrf
                <input type="hidden" value="{{$user->id}}" name="id">
                <style>
                    .box-2-modal {
                        padding: 0.5em;
                    }

                    .options-modal label,
                    .options-modal input {
                        width: 4em;
                        padding: 0.5em 1em;
                    }

                    .img-result img {
                        max-width: 100%;
                    }

                    .hide {
                        display: none;
                    }
                </style>
                <script>
                    document.addEventListener("DOMContentLoaded", function(event) {
                        // vars
                        /*if (contEdits > 0) {
                            let result = document.querySelector('.result'),
                                img_result = document.querySelector('.img-result'),
                                img_w = document.querySelector('.img-w'),
                                img_h = document.querySelector('.img-h'),
                                cropped = document.querySelector('#cropped'),
                                dwn = document.querySelector('.download'),
                                upload = document.querySelector('#file-input-capa'),
                                cropper = '';

                            // on change show image with crop options'
                            upload.addEventListener('change', (e) => {
                                var cropper = ''
                                if (e.target.files.length) {
                                    var widthContainer = ($('#form-editable-image').width() - 14)
                                    var heightContainer = ((widthContainer * 9) / 16)

                                    // start file reader
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        if (e.target.result) {
                                            // create new image
                                            let img = document.createElement('img');
                                            img.id = 'image';
                                            img.src = e.target.result
                                            // clean result before
                                            result.innerHTML = '';
                                            // append new image
                                            result.appendChild(img);
                                            $(result).height(heightContainer)
                                            // show save btn and options
                                            // init cropper
                                            jImg = $(img)
                                            jImg.cropper({
                                                aspectRatio: 16 / 9,
                                                minContainerWidth: widthContainer,
                                                minContainerHeight: heightContainer,
                                                zoomable: false,
                                                viewMode: 1,
                                                background: false,
                                                guides: false,
                                                center: false
                                            });
                                            cropper = jImg.data('cropper');
                                        }
                                    };
                                    reader.readAsDataURL(e.target.files[0]);
                                }
                            });
                        }*/

                        // save on click
                        $('#submit-form-button').on('click', (e) => {
                            e.preventDefault();
                            /*let imgSrc = jImg.cropper('getCroppedCanvas').toBlob(function(blob) {

                                var formData = new FormData(document.getElementById('form-editable-image'));
                                formData.append('croppedImage', blob);
                                let that = this;

                                $.ajax({
                                    url: "{{ route('times.alteraFoto', $userTime->id) }}",
                                    method: "POST",
                                    data: formData,
                                    dataType: 'JSON',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    contentType: false,
                                    cache: false,
                                    processData: false,
                                    error: function(response) {
                                        alert('Erro ao cadastrar o jogador: ' + response);
                                    },
                                    success: function(data) {
                                        window.luquinha = data
                                        //alert('Cadastro de jogador efetuado com sucesso');
                                        //that.reset();
                                    }
                                });

                            }, 'image/jpeg')*/
                            let imgSrc = jImg.cropper('getCroppedCanvas')
                            $('#file-input-capa-dois').val(imgSrc.toDataURL('image/jpeg'))
                            $('#form-editable-image-2').submit()
                        });
                        $('#submit-form-button-1').on('click', (e) => {
                            e.preventDefault();

                            let preview = document.querySelector('.preview-upload-1')
                            let resultDiv = document.querySelector('.result-t')
                            let btn1 = document.querySelector('#submit-form-button-1')
                            let btn2 = document.querySelector('#submit-form-button')

                            preview.classList.add('hide')
                            resultDiv.classList.remove('hide')
                            btn1.classList.add('hide')
                            btn2.classList.remove('hide')

                            let result = document.querySelector('.result-t'),
                                img_result = document.querySelector('.img-result'),
                                img_w = document.querySelector('.img-w'),
                                img_h = document.querySelector('.img-h'),
                                cropped = document.querySelector('#cropped'),
                                dwn = document.querySelector('.download'),
                                upload = document.querySelector('#file-input-capa')

                            var cropper = ''
                            if (document.getElementById('file-input-capa').files.length) {
                                var widthContainer = ($('#form-editable-image-2').width() - 14)
                                var heightContainer = ((widthContainer * 9) / 16)

                                // start file reader
                                const reader = new FileReader();
                                reader.onload = (e) => {
                                    if (e.target.result) {
                                        // create new image
                                        let img = document.createElement('img');
                                        img.id = 'image';
                                        img.src = e.target.result
                                        // clean result before
                                        result.innerHTML = '';
                                        // append new image
                                        result.appendChild(img);
                                        $(result).height(heightContainer)
                                        // init cropper
                                        jImg = $(img)
                                        jImg.cropper({
                                            aspectRatio: 16 / 9,
                                            minContainerWidth: widthContainer,
                                            minContainerHeight: heightContainer,
                                            zoomable: false,
                                            viewMode: 1,
                                            background: false,
                                            guides: false,
                                            center: false
                                        });
                                        cropper = jImg.data('cropper');
                                    }
                                };
                                reader.readAsDataURL(document.getElementById('file-input-capa').files[0]);
                            }
                        })
                    });
                </script>
                <!-- <input type="file" id="file-input-capa" name="foto_dois" /> -->
                <div class="preview-upload-1">
                    <input type="file" id="file-input-capa" class="dropify" data-height="300" name="foto_dois" />
                </div>
                <input type="hidden" id="file-input-capa-dois" name="foto_cortada" />
                <div class="box-2-modal">
                    <div class="result-t"></div>
                </div>
                <!-- input file -->
                <div class="box">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                    <button type="button" id="submit-form-button" class="btn btn-info waves-effect waves-light hide">Salvar</button>
                    <button type="button" id="submit-form-button-1" class="btn btn-info waves-effect waves-light">Próximo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endif

<!-- modal compatilhar -->
@foreach($posts as $post)
@php
if(get_class($post) == 'App\Jogo'){ continue; }
if($post->isShared) {
$post = App\Post::find( App\Share::where('post_id', $post->id)->value('old_post_id') ) ;
}
@endphp

@if($post)
<div class="modal fade" id="modalPost{{$post->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Deseja compartilhar essa postagem?</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('shares.store') }}" method="POST">
                    {!! csrf_field() !!}
                    <input name="post_id" type="hidden" value="{{ $post->id }}">
                    <div class="border border-light p-2 mb-3">
                        <div class="media">
                            <img  class="mr-2 avatar-sm rounded-circle" src="{{ asset('storage/user/' . $post->responsavel->nome_foto) }}" alt="Generic placeholder image">
                            <div class="media-body">
                                <h5 class="m-0">{{$post->responsavel->name}}</h5>
                                <p class="text-muted">
                                    <small>
                                        @php

                                        if( strtotime($post->published_at) > strtotime('-1 hour') ) {

                                        echo ( ceil( abs(strtotime($post->published_at) - strtotime('now')) / (60) ). ' minutos atrás');

                                        } elseif( strtotime($post->published_at) > strtotime('-1 day') ) {

                                        echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60) ). ' horas atrás');

                                        } elseif( strtotime($post->published_at) > strtotime('-1 week') ) {

                                        echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');

                                        } elseif( strtotime($post->published_at) > strtotime('-1 month')) {

                                        echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');

                                        } elseif( strtotime($post->published_at) > strtotime('-1 year') ) {

                                        echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');

                                        } else {

                                        echo ( ceil( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');

                                        }
                                        @endphp
                                    </small>
                                </p>
                            </div>
                        </div>
                        <p>{{ $post->descricao }}</p>

                        @foreach( $post->multimidia as $multimidia )
                        @if($multimidia->tipo == 'image')
                        <img  src="{{ asset('storage/multimidia/' . $multimidia->nome_arquivo ) }}" alt="post-img" class="rounded" height="60" />
                        @else
                        <video  controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="img-fluid border-0"></video>
                        @endif
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Compartilhar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@endforeach

<!-- MODAL FORMACAO -->
@if($time)
<div class="modal fade" id="modalCampo" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Atualizar formação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('time.formacao') }}" method="POST">
                {{ method_field('PUT') }}
                @csrf
                <div class="modal-body">
                    <input type="hidden" value="{{$time->id}}" name="time_id">
                    <input id="tatica" type="hidden" value="{{$time->tatica}}" name="tatica">

                    @php
                    $allAtacantes = $jogadores->whereIn('status', [1, 2])->sortBy('name')->sortBy('status');

                    $allMeias = $jogadores->whereIn('status', [1, 2])->sortBy('name')->sortBy('status');

                    $allZagueiros = $jogadores->whereIn('status', [1, 2])->sortBy('name')->sortBy('status');

                    $allGoleiros = $jogadores->whereIn('status', [1, 2])->sortBy('name')->sortBy('status');

                    $allTecnicos = $jogadores->whereIn('status', [5, 6])->sortBy('name')->sortBy('status');
                    @endphp

                    <!-- Create maximum possibilities and then hide them on click -->
                    <!-- Atacantes -->
                    <div class="row justify-content-center">
                        @for($i = 1; $i<=5; $i++) <!-- -->
                            <div class="form-group col-2">
                                <label>Atacante - {{ $i }}</label>
                                <select name="atacante{{ $i }}" class="form-control">
                                    <option value="0"></option>
                                    @if(count($allAtacantes) > 0)
                                    @foreach($allAtacantes as $jogador)
                                    <option value="{{$jogador->user_id}}">
                                        {{ $jogador->name }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            @endfor
                    </div>
                    <!-- Meias -->
                    <div class="row justify-content-center">
                        @for($i = 1; $i<=5; $i++) <!-- -->
                            <div class="form-group col-2">
                                <label>Meia - {{ $i }}</label>
                                <select name="meiaUp{{ $i }}" class="form-control">
                                    <option value="0"></option>
                                    @if(count($allMeias) > 0)
                                    @foreach($allMeias as $jogador)
                                    <option value="{{$jogador->user_id}}">
                                        {{ $jogador->name }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            @endfor
                    </div>
                    <div class="row justify-content-center">
                        @for($i = 1; $i<=5; $i++) <!-- -->
                            <div class="form-group col-2">
                                <label>Meia - {{ $i }}</label>
                                <select name="meiaDown{{ $i }}" class="form-control">
                                    <option value="0"></option>
                                    @if(count($allMeias) > 0)
                                    @foreach($allMeias as $jogador)
                                    <option value="{{$jogador->user_id}}">
                                        {{ $jogador->name }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            @endfor
                    </div>
                    <div class="row justify-content-center">
                        @for($i = 1; $i<=5; $i++) <!-- -->
                            <div class="form-group col-2">
                                <label>Zagueiro - {{ $i }}</label>
                                <select name="zagueiro{{ $i }}" class="form-control">
                                    <option value="0"></option>
                                    @if(count($allZagueiros) > 0)
                                    @foreach($allZagueiros as $jogador)
                                    <option value="{{$jogador->user_id}}">
                                        {{ $jogador->name }}
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            @endfor
                    </div>
                    <div class="row justify-content-center">
                        <div class="form-group col-2">
                            <label>Goleiro</label>
                            <select name="goleiro" class="form-control">
                                <option value="0"></option>
                                @if(count($allGoleiros) > 0)
                                @foreach($allGoleiros as $jogador)
                                <option value="{{$jogador->user_id}}">
                                    {{ $jogador->name }}
                                </option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="row justify-content-start">
                        <div class="form-group col-3">
                            <label>Tecnico</label>
                            <select name="tecnico" class="form-control">
                                @if(count($allTecnicos) > 0)
                                @foreach($allTecnicos as $jogador)
                                <option value="{{$jogador->user_id}}">
                                    {{ $jogador->name }}
                                </option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-primary">Salvar mudanças</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if($time)
<div id="modal-mudar-campo" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Configurar campo</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form action="{{ $campo ? route('campos.update', $time->campo->id) : route('campos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <?php

                $nome = '';
                $estado_id = '';
                $cidade_id = '';
                $bairro = '';
                $foto = '';
                $contato = '';
                $nome_responsavel = '';

                if ($campo) {
                    echo (method_field('PUT'));
                    $nome = $campo->name;
                    $estado_id = $campo->state_id;
                    $cidade_id = $campo->cidade_id;
                    $bairro = $campo->bairro;
                    $nome_responsavel = $campo->nome_responsavel;
                    $contato = $campo->contato;
                }
                ?>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-1" class="control-label">Nome</label>
                                <input type="text" name="name" class="form-control" placeholder="Nome do campo" value="{{ $nome }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>UF</label>
                                <select class="custom-select" id="estado" name="estado">
                                    @foreach($estados as $estado)
                                    <option value="{{ $estado->id }}" {{ $estado_id == $estado->id ? 'selected' : '' }}>
                                        {{ $estado->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Cidade</label>
                                <select class="custom-select" id="cidade" name="cidade">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Bairro</label>
                                <input class="form-control" type="text" name="bairro" placeholder="Bairro" value="{{ $bairro }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nome do responsável</label>
                                <input class="form-control" type="text" name="nome_responsavel" placeholder="Nome do responsável pelo campo" value="{{ $nome_responsavel }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Contato do responsável</label>
                                <input class="form-control" type="text" name="contato" placeholder="Contato do responsável pelo campo" value="{{ $contato }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <style>
                                .box-2-modal-2 {
                                    padding: 0;
                                }

                                .options-modal label,
                                .options-modal input {
                                    width: 4em;
                                    padding: 0.5em 1em;
                                }

                                .img-result img {
                                    max-width: 100%;
                                }

                                .hide {
                                    display: none !important;
                                }

                                #foto-campo {
                                    display: flex;
                                    justify-content: center;
                                    position: relative;
                                }

                                #foto-campo img {
                                    width: 300px;
                                    height: 200px;
                                    object-fit: cover;
                                }
                            </style>

                            @if($campo)
                            <input type="file" id="file-input-capa" class="dropify" data-height="300" name="arquivo[]" multiple />
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info waves-effect waves-light">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

@section('content')

<script>
    function nextTorneio() {
        let selected = document.getElementsByClassName('torneio-square-selected')[0]
        let selectedNext = document.getElementsByClassName('torneio-square-selected')[0].nextElementSibling
        if (selected && selectedNext) {
            selected.classList.add("torneio-square-lefted");
            selected.classList.remove("torneio-square-selected");
            selectedNext.classList.add("torneio-square-selected");
        }
    }

    function prevTorneio() {
        let selected = document.getElementsByClassName('torneio-square-selected')[0]
        let selectedPrev = document.getElementsByClassName('torneio-square-selected')[0].previousElementSibling
        if (selected && selectedPrev) {
            selectedPrev.classList.remove("torneio-square-lefted");
            selected.classList.remove("torneio-square-selected");
            selectedPrev.classList.add("torneio-square-selected");
        }
    }

    function alteraView(view) {
        switch (view) {
            case 'sobre':
                document.getElementById('sobre').style.display = 'block'
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('seguidores').style.display = 'none'
                document.getElementById('trofeus').style.display = 'none'

                document.getElementById('postagens').style.display = 'none'
                document.getElementById('fotos').style.display = 'none'
                document.getElementById('video').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.add("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.add("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");
                document.getElementById('trofeus-pane').classList.remove("menu-item-selected");
                document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");
                break;
            case 'trofeus':
                document.getElementById('sobre').style.display = 'none'
                document.getElementById('trofeus').style.display = 'block'
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('seguidores').style.display = 'none'

                document.getElementById('postagens').style.display = 'none'
                document.getElementById('fotos').style.display = 'none'
                document.getElementById('video').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.add("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.add("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");

                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");

                // document.getElementById('sobre').scrollIntoView({
                //     behavior: "smooth"
                // });
                break;
            case 'torneios':
                document.getElementById('sobre').style.display = 'none'
                document.getElementById('torneios').style.display = 'block'
                document.getElementById('seguidores').style.display = 'none'
                document.getElementById('trofeus').style.display = 'none'


                document.getElementById('postagens').style.display = 'none'
                document.getElementById('fotos').style.display = 'none'
                document.getElementById('video').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.add("menu-item-selected");
                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.add("menu-item-selected");

                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");

                // document.getElementById('carousel-trophys').scrollIntoView({
                //     behavior: "smooth",
                //     block: "start"
                // });
                break;
            case 'seguindo':
                document.getElementById('sobre').style.display = 'none'
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('seguidores').style.display = 'none'
                document.getElementById('postagens').style.display = 'none'
                document.getElementById('fotos').style.display = 'none'
                document.getElementById('video').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");


                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");
                break;
            case 'seguidores':
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('trofeus').style.display = 'none'
                document.getElementById('sobre').style.display = 'none'
                document.getElementById('seguidores').style.display = 'block'

                document.getElementById('postagens').style.display = 'none'
                document.getElementById('fotos').style.display = 'none'
                document.getElementById('video').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");


                document.getElementById('seguidores-pane').classList.add("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.add("menu-item-selected");

                document.getElementById('historico-de-jogadores').scrollIntoView({
                    behavior: "smooth"
                });
                break;
            case 'postagens':
                document.getElementById('postagens').style.display = 'block'
                document.getElementById('fotos').style.display = 'none'
                document.getElementById('video').style.display = 'none'

                document.getElementById('sobre').style.display = 'none'
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('seguidores').style.display = 'none'
                document.getElementById('trofeus').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.add("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");


                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");
                break;
            case 'fotos':
                document.getElementById('postagens').style.display = 'none'
                document.getElementById('video').style.display = 'none'
                document.getElementById('fotos').style.display = 'block'

                document.getElementById('sobre').style.display = 'none'
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('seguidores').style.display = 'none'
                document.getElementById('trofeus').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.add("menu-item-selected");
                document.getElementById('videos-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");


                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");
                break;
            case 'video':
                document.getElementById('video').style.display = 'block'
                document.getElementById('postagens').style.display = 'none'
                document.getElementById('fotos').style.display = 'none'

                document.getElementById('sobre').style.display = 'none'
                document.getElementById('torneios').style.display = 'none'
                document.getElementById('seguidores').style.display = 'none'
                document.getElementById('trofeus').style.display = 'none'

                if (document.getElementById("sobre-pane"))
                    document.getElementById('sobre-pane').classList.remove("menu-item-selected");
                if (document.getElementById("sobre-pane-2"))
                    document.getElementById('sobre-pane-2').classList.remove("menu-item-selected");

                document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                document.getElementById('videos-pane').classList.add("menu-item-selected");

                if (document.getElementById("trofeus-pane"))
                    document.getElementById('trofeus-pane').classList.remove("menu-item-selected");

                if (document.getElementById("trofeus-pane-2"))
                    document.getElementById('trofeus-pane-2').classList.remove("menu-item-selected");

                if (document.getElementById("torneios-pane"))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById("torneios-pane-2"))
                    document.getElementById('torneios-pane-2').classList.remove("menu-item-selected");


                document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                document.getElementById('seguidores-pane-2').classList.remove("menu-item-selected");
                break;
        }
    }

    function alteraViewTitular(view) {
        switch (view) {
            case 'titulares':
                document.getElementById('gallery-titulares').style.display = 'flex'
                document.getElementById('gallery-reservas').style.display = 'none'
                document.getElementById('titulares-pane').classList.add("menu-item-selected");
                document.getElementById('reservas-pane').classList.remove("menu-item-selected");
                mudaLargura(1)
                break;
            case 'reservas':
                document.getElementById('gallery-reservas').style.display = 'flex'
                document.getElementById('gallery-titulares').style.display = 'none'
                document.getElementById('reservas-pane').classList.add("menu-item-selected");
                document.getElementById('titulares-pane').classList.remove("menu-item-selected");
                mudaLargura()
                break;
        }
    }

    function alteraViewJogadores(view) {
        switch (view) {
            case 'ativos':
                document.getElementById('gallery-ativos').style.display = 'flex'
                document.getElementById('gallery-inativos').style.display = 'none'
                document.getElementById('ativos-pane').classList.add("menu-item-selected");
                document.getElementById('reservas-pane').classList.remove("menu-item-selected");
                break;
            case 'inativos':
                document.getElementById('gallery-inativos').style.display = 'flex'
                document.getElementById('gallery-ativos').style.display = 'none'
                document.getElementById('inativos-pane').classList.add("menu-item-selected");
                document.getElementById('ativos-pane').classList.remove("menu-item-selected");
                break;
        }
    }

    function alteraViewJogos(view) {
        switch (view) {
            case 'todos':
                document.getElementById('table-todos').style.display = 'flex'
                //document.getElementById('table-proximos').style.display = 'none'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('todos-pane').classList.add("menu-item-selected");
                //document.getElementById('prox-pane').classList.remove("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'proximos':
                document.getElementById('table-proximos').style.display = 'flex'
                document.getElementById('table-todos').style.display = 'none'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('prox-pane').classList.add("menu-item-selected");
                document.getElementById('todos-pane').classList.remove("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'mandante':
                document.getElementById('table-mandante').style.display = 'flex'
                //document.getElementById('table-proximos').style.display = 'none'
                document.getElementById('table-todos').style.display = 'none'
                document.getElementById('table-visitante').style.display = 'none'
                document.getElementById('mandante-pane').classList.add("menu-item-selected");
                document.getElementById('todos-pane').classList.remove("menu-item-selected");
                //document.getElementById('prox-pane').classList.remove("menu-item-selected");
                document.getElementById('visitante-pane').classList.remove("menu-item-selected");
                break;
            case 'visitante':
                document.getElementById('table-visitante').style.display = 'flex'
                //document.getElementById('table-proximos').style.display = 'none'
                document.getElementById('table-todos').style.display = 'none'
                document.getElementById('table-mandante').style.display = 'none'
                document.getElementById('visitante-pane').classList.add("menu-item-selected");
                document.getElementById('todos-pane').classList.remove("menu-item-selected");
                //document.getElementById('prox-pane').classList.remove("menu-item-selected");
                document.getElementById('mandante-pane').classList.remove("menu-item-selected");
                break;
        }
    }

    document.addEventListener("DOMContentLoaded", function(event) {

        $('.dropify').dropify();

        $(".btn-torneios").on('click', function(e) {
            e.preventDefault()

            let valor = $(this).val()
            let text = $(this).text()
            $("#formacao-title-campo2 .title-form").remove()
            $("#formacao-title-campo2 .subtitle-form").remove()
            $("#formacao-title-campo2").append('<span class="title-form">' + text + '</span> <span class="subtitle-form"></span>')

            $("#idTorneioSelected").val(valor)

            $("#torneioSelect").submit()
        })

        $('#cadastroJogador').on('submit', function(event) {
            event.preventDefault();

            let that = this;

            $.ajax({
                url: "{{ route('jogador.novo') }}",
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
                    alert('Erro ao cadastrar o jogador: ' + response);
                },
                success: function(data) {
                    alert('Cadastro de jogador efetuado com sucesso');
                    that.reset();
                }
            });
        });

        $('#conviteJogador').on('submit', function(event) {
            event.preventDefault();

            let that = this;

            $.ajax({
                url: "{{ route('buscar.jogador') }}",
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
                    alert('Erro ao pesquisar:\n' + response);
                },
                success: function(data) {
                    document.getElementById('resultado-pesquisa').innerHTML = data.jogadores;
                }
            });
        })

        <?php /* $('.editJogador').each(function(index) {
            $(this).on('submit', function(event) {
                event.preventDefault();

                let that = this;

                $.ajax({
                    url: "{{ route('jogador.atualiza',"+  $(this).find('input[name$="jogador_id"]').val() + "{{ ) }}",
                    method: "PUT",
                    data: new FormData(this),
                    dataType: 'JSON',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    contentType: false,
                    cache: false,
                    processData: false,
                    error: function(response) {
                        alert('Erro ao atualizar:\n' + response);
                    },
                    success: function(data) {
                        bootbox.alert({
                            message: data.response,
                            backdrop: true,
                            locale: 'pt-BR'
                        });
                    }
                });
            });
        }) */ ?>

        $(document).on('click', '.btn-convidar', function(event) {
            let jogador_id = $(this).data('id');

            let button = this;

            $.ajax({
                type: 'POST',
                url: "{{ route('jogador.convidar') }}",
                data: {
                    'time_id': '{{ $time->id }}',
                    'jogador_id': jogador_id,
                    'adicionadoem': $('input[name="adicionadoem"]').val()
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    alert("Erro ao convidar:\n" + response);
                },
                success: function(response) {
                    console.log(response);
                    if (response.success) {
                        let tbody = document.getElementById('resultado-pesquisa');

                        let tr = button.parentNode.parentNode;

                        tbody.removeChild(tr);

                        bootbox.alert({
                            message: "Jogador convidado",
                            backdrop: true,
                            locale: 'pt-BR'
                        });


                    } else if (response.error) {

                        bootbox.alert({
                            message: response.error,
                            backdrop: true,
                            locale: 'pt-BR'
                        });

                    }
                }
            })
        })

        <?php if ($torneiosTime->count() > 0) { ?>
            $(function() {
                let baseurl = window.location.protocol + '//' + window.location.host + '/';
                $.ajax({
                    url: baseurl + 'torneio/table/' + $('#idTorneioSelected').val() + '/' + $('#idTimeSelected').val(),
                    method: "GET",
                    dataType: 'HTML',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    contentType: false,
                    cache: false,
                    processData: false,
                    error: function(response) {
                        // alert('Erro ao carregar o torneio inicial');
                    },
                    success: function(data) {
                        $('#torneio-table-dynamic').children().remove();
                        $('#torneio-table-dynamic').append(data);
                    }
                });
            });
        <?php } ?>

        $('#torneioSelect').on('submit', function(event) {
            event.preventDefault();

            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let that = this;

            $.ajax({
                url: baseurl + 'torneio/table/' + $('#idTorneioSelected').val() + '/' + $('#idTimeSelected').val(),
                method: "GET",
                data: new FormData(this),
                dataType: 'HTML',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: false,
                cache: false,
                processData: false,
                error: function(response) {
                    //alert('Erro ao carregar o torneio');
                    alert(baseurl + 'torneio/table/' + $('#torneioSelectBtn').val() + '/' + $('#idTimeSelected').val());
                },
                success: function(data) {
                    $('#torneio-table-dynamic').children().remove();
                    $('#torneio-table-dynamic').append(data);
                }
            });
        });

        $('.btn-like').on('click', function(e) {

            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let post_id = $(this).data("post");
            let jogo_id = $(this).data("jogo");

            let button = e.target;
            if (e.target.tagName != 'BUTTON')
                button = e.target.parentElement;

            // let acao = document.getElementById('acao').value;

            if (button.value == 'like') {
                like(button, baseurl, post_id, jogo_id);
            } else {
                dislike(button, baseurl, post_id, jogo_id)
            }

            $(this).toggleClass('text-muted');
            $(this).toggleClass('text-danger');
            $(this).find('i').toggleClass('mdi-heart');
            $(this).find('i').toggleClass('mdi-heart-outline');


        });

        $('video.link-feed').on('play', function(e) {

            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let video_id = $(this).data("id");

            view(e.target, baseurl, video_id);

        })

        $('.custom-file-input').on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        $('#file-input').on("change", function() {
            const fileInput = document.getElementById("file-input");
            const divPrevias = document.getElementById("div-previas");

            var $preview = $('#div-previas').empty();
            if (this.files) $.each(this.files, readAndPreview);

            function readAndPreview(i, file) {

                /*if (!/\.(jpe?g|png|gif)$/i.test(file.name)) {
                    return alert(file.name + " is not an image");
                } */

                var reader = new FileReader();

                $(reader).on("load", function() {
                    $preview.append($('<div class="img-previa" style="background-image:url(' + this.result + ')">'));
                });

                reader.readAsDataURL(file);

            }
        });



        $('.form-excluir-post').on("submit", function(e) {
            e.preventDefault();
            let currentForm = this;
            bootbox.confirm({
                title: "Excluir esse post?",
                message: "Tem certeza que deseja excluir esse post? Essa ação não pode ser desfeita.",
                backdrop: true,
                buttons: {
                    cancel: {
                        label: '<i class="fa fa-times"></i> Cancelar',
                        className: 'btn-secondary btn-default bootbox-cancel order-2 mx-2'
                    },
                    confirm: {
                        label: '<i class="fa fa-check"></i> Sim',
                        className: 'btn-danger order-1'
                    }
                },
                callback: function(result) {
                    if (result)
                        currentForm.submit();
                },
                locale: 'pt-BR'
            });
        })

        $('.select-tatica').on('click', function() {
            let selected = $(this).data('value');

            $('input#tatica').val(selected);

            $('#formacao-title-campo > span.title-form').text(selected);

            let qtdeAtacantes = 0;
            let qtdeMeiasUp = 0;
            let qtdeMeiasDown = 0;

            <?php if ($time->modalidade_id == 1) { ?>

                if (selected.length == 7) {
                    qtdeAtacantes = selected[6];
                    qtdeMeiasUp = selected[4];
                    qtdeMeiasDown = selected[2];
                } else {
                    qtdeAtacantes = selected[4];
                    qtdeMeiasUp = selected[2];
                    qtdeMeiasDown = null;
                }

            <?php } else { ?>

                if (selected.length == 5) {
                    qtdeMeiasUp = selected[4];
                    qtdeMeiasDown = selected[2];
                } else {
                    qtdeMeiasUp = selected[2];
                    qtdeMeiasDown = null;
                }


            <?php } ?>

            let qtdeZagueiros = selected[0];

            $('select[name^="atacante"]').each(function(index, element) {
                if ((index + 1) > qtdeAtacantes)
                    element.parentElement.style.display = 'none';
                else
                    element.parentElement.style.display = 'block';

            });

            $('select[name^="meiaUp"]').each(function(index, element) {
                if ((index + 1) > qtdeMeiasUp)
                    element.parentElement.style.display = 'none';
                else
                    element.parentElement.style.display = 'block';
            });

            $('select[name^="meiaDown"]').each(function(index, element) {
                if ((index + 1) > qtdeMeiasDown)
                    element.parentElement.style.display = 'none';
                else
                    element.parentElement.style.display = 'block';
            });

            $('select[name^="zagueiro"]').each(function(index, element) {
                if ((index + 1) > qtdeZagueiros)
                    element.parentElement.style.display = 'none';
                else
                    element.parentElement.style.display = 'block';
            });

            $('#modalCampo').modal("show"); //Open Modal

        });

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

                    let campo_cidade = <?php echo ($campo ? ($campo->cidade_id ? $campo->cidade_id : 0) : 0); ?>;

                    for (let i = 0; i < response.cidades.length; i++) {
                        let cidade = response.cidades[i];

                        let option = document.createElement('option');
                        option.appendChild(document.createTextNode(cidade.name));
                        option.value = cidade.id;

                        if (cidade.id == campo_cidade) {
                            option.selected = 'selected';
                        }

                        sel.appendChild(option);
                    }
                }
            })
        });

        $('#estado').trigger('change');

        $('#estado-atualiza-time').on("change", function() {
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
                    const sel = document.getElementById('cidade-atualiza-time');
                    sel.innerHTML = '';

                    let time_cidade = <?php echo (old('cidade') ? old('cidade') : $time->cidade_id); ?>;

                    for (let i = 0; i < response.cidades.length; i++) {
                        let cidade = response.cidades[i];

                        let option = document.createElement('option');
                        option.appendChild(document.createTextNode(cidade.name));
                        option.value = cidade.id;

                        if (cidade.id == time_cidade) {
                            option.selected = 'selected';
                        }

                        sel.appendChild(option);
                    }
                }
            })
        });

        $('#estado-atualiza-time').trigger('change');

    });

    function like(self, baseurl, post_id, jogo_id) {
        $(function() {
            $.ajax({
                type: 'POST',
                url: baseurl + 'like/like',
                data: {
                    'post_id': post_id,
                    'jogo_id': jogo_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    console.log("Erro:\n" + response);
                },
                success: function(response) {
                    // self.data('acao', 'dislike');
                    self.value = 'dislike';

                    let likeCount = self.children[1].innerHTML;
                    likeCount = parseInt(likeCount) + 1;

                    self.children[1].innerHTML = likeCount;
                }
            })
        });
    }

    function dislike(self, baseurl, post_id, jogo_id) {
        $(function() {
            $.ajax({
                type: 'DELETE',
                url: baseurl + 'like/dislike',
                data: {
                    'post_id': post_id,
                    'jogo_id': jogo_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    console.log("Erro:\n" + response);
                },
                success: function(response) {
                    // self.data('acao', 'like');
                    self.value = 'like';

                    let likeCount = self.children[1].innerHTML;
                    likeCount = parseInt(likeCount) - 1;

                    self.children[1].innerHTML = likeCount;
                }
            })
        });
    }

    function seguirUsuario() {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';

        let seguido_id = document.getElementById('userTime_id').value;

        let seguidoTipo = 'time';

        let acao = document.getElementById('acao').value;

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
                        document.getElementById('acao').value = 'unfollow';
                        document.getElementById('btn-follow').innerHTML = '<i class="fe-user-check"></i>';

                    } else {
                        document.getElementById('acao').value = 'follow';
                        document.getElementById('btn-follow').innerHTML = 'Seguir';

                    }
                }
            })
        });
    }

    function alteraTatica() {
        let modalidade = document.getElementById('modalidade').value;

        switch (modalidade) {
            case "1":
                document.getElementById('optgroup1').style.display = 'block';
                document.getElementById('optgroup2').style.display = 'none';
                document.getElementById('optgroup3').style.display = 'none';
                document.getElementById('optgroup4').style.display = 'none';
                document.getElementById('optgroup1').disabled = false;
                document.getElementById('optgroup2').disabled = true;
                document.getElementById('optgroup3').disabled = true;
                document.getElementById('optgroup4').disabled = true;
                break;
            case "3":
                document.getElementById('optgroup1').style.display = 'none';
                document.getElementById('optgroup2').style.display = 'block';
                document.getElementById('optgroup3').style.display = 'none';
                document.getElementById('optgroup4').style.display = 'none';
                document.getElementById('optgroup1').disabled = true;
                document.getElementById('optgroup2').disabled = false;
                document.getElementById('optgroup3').disabled = true;
                document.getElementById('optgroup4').disabled = true;
                break;
            case "2":
                document.getElementById('optgroup1').style.display = 'none';
                document.getElementById('optgroup2').style.display = 'none';
                document.getElementById('optgroup3').style.display = 'block';
                document.getElementById('optgroup4').style.display = 'none';
                document.getElementById('optgroup1').disabled = true;
                document.getElementById('optgroup2').disabled = true;
                document.getElementById('optgroup3').disabled = false;
                document.getElementById('optgroup4').disabled = true;
                break;
            case "4":
                document.getElementById('optgroup1').style.display = 'none';
                document.getElementById('optgroup2').style.display = 'none';
                document.getElementById('optgroup3').style.display = 'none';
                document.getElementById('optgroup4').style.display = 'block';
                document.getElementById('optgroup1').disabled = true;
                document.getElementById('optgroup2').disabled = true;
                document.getElementById('optgroup3').disabled = true;
                document.getElementById('optgroup4').disabled = false;
                break;
            default:
                break;
        }
        $('#select-tatica').children('optgroup:enabled').children('option:enabled').eq(0).prop('selected', true);
    }

    function view(self, baseurl, video_id) {
        $(function() {
            $.ajax({
                type: 'PUT',
                url: baseurl + 'viewcount/increment',
                data: {
                    'video_id': video_id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    console.log("Erro:\n" + response);
                },
                success: function(response) {
                    let viewCount = self.nextElementSibling.innerHTML;
                    viewCount = parseInt(viewCount) + 1;

                    self.nextElementSibling.innerHTML = viewCount;
                }
            })
        });
    }
</script>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement <?php if($time){echo('perfil-card-time');} ?>"></div>
            <!-- start Conteúdo -->
            @if (count($errors) > 0)
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-danger">
                        <strong>Whoops!</strong> Ouve um erro.
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            @endif
            <style>
                .posicao-peq {
                    font-size: 85%;
                    padding: 0;
                    line-height: 1;
                }

                .editar-jogador-btn {
                    color: #fff;
                    font-size: 3em;
                }

                .foto-carousel-edit {
                    position: relative;
                }

                .foto-carousel-edit:hover .editar-jogador-btn {
                    display: flex !important;
                }
            </style>
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ Session::get('success') }}
                <button type="button" class="close" data-dismiss='alert' arial-label="Close">
                    <span aria-hidden="true"> &times; </span>
                </button>
            </div>
            @endif
            <div class="row">
                <div class="col-lg-4 col-xl-4 <?php if($time){echo('perfil-card-time');} ?>">
                    <div class="card-box text-center <?php if($time){echo('perfil-card-time');} ?>" id="perfil-card" style="position: relative;">
                        <div class="content-perfil">
                            <div class="col-12" id="capa-responsive" style="display: none; background-image: <?php echo ('url(' . asset('storage/user/' . $time->nome_capa) . ')'); ?>">
                                @if(Auth::user() && $user->id == Auth::user()->id)
                                <div class="editar-foto-btn btn-editar-capa" data-toggle="modal" data-target="#modal-trocar-capa" style="top: 10px !important;">
                                    <!--<span class="editar-foto-texto">Editar capa</span>-->
                                    <i class="mdi mdi-camera"></i>
                                </div>
                                @endif
                            </div>
                            @if($time)
                            <?php

                            $stringCapaProfile = 'url(' . asset('storage/user/' . $time->nome_foto) . ')'

                            ?>
                            <div style="width: 12rem; height: 12rem; margin: auto; padding: 3px;" id="foto-perfil-responsive">
                                <div class="capaProfile" style="
                        background-image: <?php echo ($stringCapaProfile) ?>;
                        width: 100%;
                        height: 100%;
                        background-position: center;
                        background-size: cover;
                        position: relative;
                        ">
                                    @if(Auth::user() && Auth::user()->id == $user->id)
                                    <div class="editar-foto-btn" data-toggle="modal" data-target="#modal-trocar-foto">
                                        <i class="mdi mdi-camera"></i>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <input type="hidden" id="time_id" value="{{ $time->id }}">
                            <input type="hidden" id="userTime_id" value="{{ $userTime->id }}">
                            @endif
                            <input type="hidden" id="user_id" value="{{ $user->id }}">
                            @if($time)
                            <h4 class="mb-0" style="font-size: 1.4rem;letter-spacing: 0.5px;">{{ $time->name }}</h4>
                            <p style="font-size: 0.9em;margin-top: 0;margin-bottom: 0; font-weight: bold;">Classificação</p>
                            <p style="font-size: 0.8em;margin-top: 0; margin-bottom: 14px; font-weight: bold;">({{ $time->rank() }}|{{ $time->pontos }}P)</p>
                            <?php /*<div class="modalidade-time">
                                <span>{{$time->modalidade->descricao}}</span>
                            </div>*/ ?>
                            @else
                            <h4 class="mb-0" style="font-size: 1.4rem;letter-spacing: 0.5px;">{{ $user->name }}</h4>
                            @endif
                            @if(Auth::user() && $user->id != Auth::user()->id)
                            <div class="btns-perfil mb-0 mt-0">
                                @if(Auth::user()->time)
                                <button type="button" class="btn btn-danger btn-xs waves-effect  waves-light" data-toggle="modal" data-target="#modal-novo-jogo">Desafiar time</button>
                                @endif
                                @if($userTime->isFollowed())
                                <input type="hidden" id="acao" value="unfollow">
                                <button id="btn-follow" type="button" class="btn btn-outline-secondary btn-xs waves-effect  waves-light" onclick="seguirUsuario()"><i class="fe-user-check"></i></button>
                                @else
                                <input type="hidden" id="acao" value="follow">
                                <button id="btn-follow" type="button" class="btn btn-outline-secondary btn-xs waves-effect  waves-light btn-garantia" onclick="seguirUsuario()">Seguir</button>
                                @endif
                                <button class="btn btn-secondary btn-xs waves-effect  waves-light " onclick="$('.toast').toast('show');">Denunciar perfil</button>
                            </div>
                            @else
                            <div style="height: 25px; width: 100%;"></div>
                            @endif

                            @if($time)
                            <div style="margin-top: 14px;">
                                <!-- <h4 class="font-15 text-uppercase">Fundado em 2019</h4> -->
                                <p class="text-muted mb-0 font-13"><strong>
                                        @php
                                        $endereco = $time->bairro . ' - ' . $time->cidade->name . ' - ' . $time->estado->abbreviation ;
                                        echo( $endereco );
                                        @endphp
                                    </strong></p>
                            </div>
                            <div class="col-12">
                                <p class="text-muted mb-2 font-13"><strong>
                                        ({{$time->modalidade->descricao}})
                                    </strong>
                                </p>
                            </div>
                            @if(Auth::user() && Auth::user()->id == $user->id)
                            <div class="editar-foto-btn" data-toggle="modal" data-target="#modal-alterar-time">
                                <i class=" mdi mdi-pencil"></i>
                            </div>
                            @endif
                            @elseif(Auth::user() && $user->id == Auth::user()->id)
                            <div class="mt-3">
                                <!-- <button type="button" data-toggle="modal" data-target="#modalNovoTime" class="btn btn-success btn-block waves-effect waves-light">Criar Time</button> -->
                                <button type="button" data-toggle="modal" data-target="#modal-trocar-foto" class="btn btn-success btn-block waves-effect waves-light">Trocar foto</button>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if($time)
                    <div class="row">
                        <div class="col-12">
                            <!-- <div class="text-center filter-menu" style="display: flex;">
                                <a href="javascript: void(0);" class="filter-menu-item active" data-rel="all">Titulares</a>
                                <a href="javascript: void(0);" class="filter-menu-item" data-rel="web">Reservas</a>
                            </div> -->
                            <div id="titulare-reservas" style="height: 35px; width: 100%; display: flex; border-bottom: 1px solid #ddd; justify-content: space-between; margin-bottom: 1.5rem">
                                <div class="menu-capa-item menu-item-selected" onclick="alteraViewTitular('titulares')" id="titulares-pane"><span>Titulares</span></div>
                                <div class="menu-capa-item" onclick="alteraViewTitular('reservas')" id="reservas-pane">
                                    <span>Reservas</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row filterable-content" id="gallery-titulares" style="min-height: 192px;">
                        @if(count($jogadores->whereIn('status', [1, 5])))
                        @foreach($jogadores->where('status', 1) as $jogador)
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <?php
                                if ($jogador->nome_foto_2 == 'default-user.png') {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')';
                                } else {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto_2) . ')';
                                }
                                ?>
                                <!-- <a href="{{ asset('storage/jogador/'.$jogador->nome_foto) }}" class="image-popup" title="Screenshot-1"> -->
                                <div class="relative-div">
                                    @if(Auth::user() && Auth::user()->id == $time->user_id )
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#modal-editar-jogador-{{$jogador->user_id}}" class="fotos-carousel foto-carousel-edit" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                        <div class="editar-jogador-btn" style="position:absolute; border-radius: 100rem; display:none;background-color: #0009; transition: 0.2s; width: 100%; height: 100%; justify-content:center; align-items: center; "><i class=" mdi mdi-pencil"></i></div>
                                        @else
                                        <a href="/jogador/show/{{ $jogador->user_id }}" class="fotos-carousel" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                            @endif
                                        </a>
                                        <div class="num_jogador_foto">
                                            {{$jogador->numero}}
                                        </div>
                                        @if($jogador->isjogador)
                                        <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                        @endif
                                </div>
                                <div class="gall-info">
                                    <div>
                                        <span>{{$jogador->name}}</span>
                                    </div>
                                    <div class="posicao-peq">
                                        <?php
                                        $funcaoJogador = $jogador->funcao;
                                        if (substr($funcaoJogador, 0, 4) == 'meia') {
                                            $funcaoJogador = 'meia1';
                                        }
                                        if (substr($funcaoJogador, 0, 3) == 'gol') {
                                            $funcaoJogador = 'goleiro1';
                                        }
                                        ?>
                                        <span>{{ucfirst(substr($funcaoJogador, 0, -1))}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if(count($jogadores->where('status', 5)))
                        @foreach($jogadores->where('status', 5) as $jogador)
                        <?php $numeroT = $jogador->numero;
                        if ($jogador->numero == 1000) {
                            $numeroT = 'T';
                        } ?>
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <?php
                                if ($jogador->nome_foto_2 == 'default-user.png') {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')';
                                } else {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto_2) . ')';
                                }
                                ?>
                                <!-- <a href="{{ asset('storage/jogador/'.$jogador->nome_foto) }}" class="image-popup" title="Screenshot-1"> -->
                                <div class="relative-div">
                                    @if(Auth::user() && Auth::user()->id == $time->user_id )
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#modal-editar-jogador-{{$jogador->user_id}}" class="fotos-carousel foto-carousel-edit" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                        <div class="editar-jogador-btn" style="position:absolute; border-radius: 100rem; display:none;background-color: #0009; transition: 0.2s; width: 100%; height: 100%; justify-content:center; align-items: center; "><i class=" mdi mdi-pencil"></i></div>
                                        @else
                                        <a href="/jogador/show/{{ $jogador->user_id }}" class="fotos-carousel" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                            @endif
                                        </a>
                                        <div class="num_tecnico_foto">
                                            T</div>
                                        @if($jogador->isjogador)
                                        <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                        @endif
                                </div>
                                <div class="gall-info">
                                    <div>
                                        <span>{{$jogador->name}}</span>
                                    </div>
                                    <div class="posicao-peq">
                                        <span>Técnico</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                        @elseif(Auth::user() && $user->id != Auth::user()->id)
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <div class="relative-div">
                                    <a class="fotos-carousel mais-parent" style="
                                background-image: url(<?php echo (asset('storage/user/default-user.png')); ?>);
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                cursor: pointer;
                                position: relative;
                                ">

                                        <div class="mais-icon" style="position: absolute;font-size: 3em;color: white;transition: 0.2s ease; width: 100%; height: 100%; background:rgba(0, 0, 0, .60); display:none; justify-content: center; align-items: center;">

                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(Auth::user() && $user->id == Auth::user()->id)
                        <?php
                        $temAdd = false;
                        if ($time->modalidade->id == 1 && count($jogadores->whereIn('status', [1, 5])) < 12) {
                            $temAdd = true;
                        }
                        if (($time->modalidade->id == 2 || $time->modalidade->id == 3) && count($jogadores->whereIn('status', [1, 5])) < 6) {
                            $temAdd = true;
                        }
                        if ($time->modalidade->id == 4 && count($jogadores->whereIn('status', [1, 5])) < 8) {
                            $temAdd = true;
                        }
                        ?>
                        @if($temAdd)
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <div class="relative-div">
                                    <a data-toggle="modal" data-target="#modal-novo-jogador" class="fotos-carousel mais-parent adc-titular" style="
                                background-image: url(<?php echo (asset('storage/user/default-user.png')); ?>);
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                cursor: pointer;
                                position: relative;
                                ">
                                        <style>
                                            .mais-parent:hover .mais-icon {
                                                display: flex !important;
                                            }
                                        </style>
                                        <div class="mais-icon" style="position: absolute;font-size: 3em;color: white;transition: 0.2s ease; width: 100%; height: 100%; background:rgba(0, 0, 0, .60); display:none; justify-content: center; align-items: center;">
                                            <i class="fe-plus-circle"></i>
                                        </div>
                                    </a>
                                </div>
                                <div class="gall-info-add">
                                    <div>
                                        <span style="display:block;   position:relative;   ">Adicionar Jogador</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endif
                    </div>
                    <div class="row filterable-content" id="gallery-reservas" style="display: none; min-height: 192px;">
                        @if(count($jogadores->whereIn('status', [2, 5])))
                        @foreach($jogadores->where('status', 2) as $jogador)
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <?php
                                if ($jogador->nome_foto_2 == 'default-user.png') {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')';
                                } else {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto_2) . ')';
                                }
                                ?>
                                <!-- <a href="{{ asset('storage/jogador/'.$jogador->nome_foto) }}" class="image-popup" title="Screenshot-1"> -->
                                <div class="relative-div">
                                    @if(Auth::user() && Auth::user()->id == $time->user_id )
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#modal-editar-jogador-{{$jogador->user_id}}" class="fotos-carousel foto-carousel-edit" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                        <div class="editar-jogador-btn" style="position:absolute; border-radius: 100rem; display:none;background-color: #0009; transition: 0.2s; width: 100%; height: 100%; justify-content:center; align-items: center; "><i class=" mdi mdi-pencil"></i></div>
                                        @else
                                        <a href="/jogador/show/{{ $jogador->user_id }}" class="fotos-carousel" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                            @endif
                                        </a>
                                        <div class="num_jogador_foto">{{$jogador->numero}}</div>
                                        @if($jogador->isjogador)
                                        <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                        @endif
                                </div>
                                <div class="gall-info">
                                    <div>
                                        <span>{{$jogador->name}}</span>
                                    </div>
                                    <div class="posicao-peq">
                                        <span>{{$jogador->posicao}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if(count($jogadores->where('status', 6)))
                        @foreach($jogadores->where('status', 6) as $jogador)
                        <?php $numeroT = $jogador->numero;
                        if ($jogador->numero == 1000) {
                            $numeroT = 'T';
                        } ?>
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <?php
                                if ($jogador->nome_foto_2 == 'default-user.png') {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto) . ')';
                                } else {
                                    $stringFotoJogador = 'url(' . asset('storage/user/' . $jogador->nome_foto_2) . ')';
                                }
                                ?>
                                <!-- <a href="{{ asset('storage/jogador/'.$jogador->nome_foto) }}" class="image-popup" title="Screenshot-1"> -->
                                <div class="relative-div">@if(Auth::user() && Auth::user()->id == $time->user_id )
                                    <a href="javascript:void(0)" data-toggle="modal" data-target="#modal-editar-jogador-{{$jogador->user_id}}" class="fotos-carousel foto-carousel-edit" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                        <div class="editar-jogador-btn" style="position:absolute; border-radius: 100rem; display:none;background-color: #0009; transition: 0.2s; width: 100%; height: 100%; justify-content:center; align-items: center; "><i class=" mdi mdi-pencil"></i></div>
                                        @else
                                        <a href="/jogador/show/{{ $jogador->user_id }}" class="fotos-carousel" style="
                                background-image: <?php echo ($stringFotoJogador); ?>;
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                ">
                                            @endif
                                        </a>
                                        <div class="num_tecnico_foto">
                                            T</div>
                                        @if($jogador->isjogador)
                                        <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                        @endif
                                </div>
                                <div class="gall-info">
                                    <div>
                                        <span>{{$jogador->name}}</span>
                                    </div>
                                    <div class="posicao-peq">
                                        <span>{{$jogador->posicao}}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif
                        @elseif(Auth::user() && $user->id != Auth::user()->id)
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <div class="relative-div">
                                    <a class="fotos-carousel mais-parent" style="
                                background-image: url(<?php echo (asset('storage/user/default-user.png')); ?>);
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                cursor: pointer;
                                position: relative;
                                ">


                                        <div class="mais-icon" style="position: absolute;font-size: 3em; color: white;transition: 0.2s ease; width: 100%; height: 100%; background:rgba(0, 0, 0, .60); display:none; justify-content: center; align-items: center;">

                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if(Auth::user() && $user->id == Auth::user()->id)
                        <?php
                        $temAdd = false;
                        if ($time->modalidade->id == 1 && count($jogadores->whereIn('status', [2, 6])) < 12) {
                            $temAdd = true;
                        }
                        if (($time->modalidade->id == 2 || $time->modalidade->id == 3) && count($jogadores->whereIn('status', [2, 6])) < 6) {
                            $temAdd = true;
                        }
                        if ($time->modalidade->id == 4 && count($jogadores->whereIn('status', [2, 6])) < 8) {
                            $temAdd = true;
                        }
                        ?>
                        @if($temAdd)
                        <div class="col-sm-4 col-xl-4 filter-item all web illustrator gallery-item">
                            <div class="gal-box">
                                <div class="relative-div">
                                    <a data-toggle="modal" data-target="#modal-novo-jogador" class="fotos-carousel mais-parent adc-reserva" style="
                                background-image: url(<?php echo (asset('storage/user/default-user.png')); ?>);
                                background-size: cover;
                                background-position: center;
                                margin: auto;
                                cursor: pointer;
                                position: relative;
                                ">
                                        <style>
                                            .mais-parent:hover .mais-icon {
                                                display: flex !important;
                                            }
                                        </style>
                                        <div class="mais-icon" style="position: absolute;font-size: 3em; color: white;transition: 0.2s ease; width: 100%; height: 100%; background:rgba(0, 0, 0, .60); display:none; justify-content: center; align-items: center;">
                                            <i class="fe-plus-circle"></i>
                                        </div>
                                    </a>
                                </div>
                                <div class="gall-info-add">
                                    <div>
                                        <span style="display:block;   position:relative;   ">Adicionar Jogador</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        @endif
                    </div>
                    <div style="justify-content: flex-end; padding-right: 12px; padding-top: 8px; display: flex;">
                        <a href="{{ route('homejogadores', $time->id) }}" class="btn-ver-todos">Ver todos</a>
                    </div>

                    <?php

                    $numLinhas = $time->modalidade->id != 1 ? 3 : (strlen($time->tatica) < 7 ? 4  : 5);
                    if ($numLinhas == 5) {
                        $atacantesQtd = substr($time->tatica, -1);
                        $meiasFrenteQtd = substr($time->tatica, -3, 1);
                        $meiasQtd = substr($time->tatica, -5, 1);
                        $zagQtd = substr($time->tatica, -7, 1);
                    } else if ($numLinhas == 4) {
                        $atacantesQtd = substr($time->tatica, -1);
                        $meiasQtd = substr($time->tatica, -3, 1);
                        $zagQtd = substr($time->tatica, -5, 1);
                    } else {
                        $atacantesQtd = substr($time->tatica, -1);
                        $meiasQtd = 0;
                        $zagQtd = substr($time->tatica, -5, 1);
                    }
                    ?>
                    @if($time->modalidade->id == 1)
                    <div class="row">
                        @if(Auth::user() && $user->id == Auth::user()->id)
                        <div class="select-formacao">
                            <div class="dropdown" id="">
                                <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div id="formacao-title-campo" class="formacao-title"><span class="title-form">{{ $time->tatica }}</span><span class="subtitle-form">{{ $time->modalidade->descricao }}</span></div> <i class="mdi mdi-chevron-down" id="chevron-form"></i>
                                </button>
                                <div class="dropdown-menu" id="dropDownAreaForm" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item select-tatica" data-value="4-2-2-2" href="#">4-2-2-2</a>
                                    <a class="dropdown-item select-tatica" data-value="4-3-2-1" href="#">4-3-2-1</a>
                                    <a class="dropdown-item select-tatica" data-value="4-1-4-1" href="#">4-1-4-1</a>
                                    <a class="dropdown-item select-tatica" data-value="4-3-3" href="#">4-3-3</a>
                                    <a class="dropdown-item select-tatica" data-value="4-2-1-3" href="#">4-2-1-3</a>
                                    <a class="dropdown-item select-tatica" data-value="4-4-2" href="#">4-4-2</a>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($time->modalidade->id == 3)
                        <style>
                            .grandearea,
                            .grandeareab,
                            .field {
                                background-color: #057fb6 !important;
                            }
                        </style>
                        @else
                        @if($time->modalidade->id == 2)
                        <style>
                            .grandearea,
                            .grandeareab,
                            .field {
                                background-color: #ECD7AC !important;
                            }

                            .nomeJogador {
                                color: #717171 !important;
                            }
                        </style>
                        @endif
                        @endif
                        <div class="campo" id="campo">
                            <div class="field">
                                <div class="meiocampo">
                                    <div class="meialua"></div>
                                    <div class="grandearea"></div>
                                    <div class="pequenaarea"></div>
                                    <div class="centro"></div>
                                    <div class="divisormeio"></div>

                                    <span>
                                        <div class="linha" style="height:<?php if ($numLinhas == 4 || ($atacantes->count() == 0 || $meias->count() == 0)) {
                                                                                echo ("54%");
                                                                            } else {
                                                                                echo ("40%");
                                                                            }; ?>;">
                                            <div class="linha1">
                                                <?php $numJogadores = $atacantes->count();
                                                $i = 1; ?>
                                                @if($atacantes->count() > 0)
                                                @foreach($atacantes as $atacante)
                                                <div class="jogador <?php if (($numJogadores == 4 && ($i == 2 || $i == 3))) {
                                                                        echo ("subirJogador");
                                                                    } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                                echo ("25%");
                                                                                            } else if ($numJogadores == 3) {
                                                                                                echo ("33%");
                                                                                            } else if ($numJogadores == 3) {
                                                                                                echo ("50%");
                                                                                            } else {
                                                                                                echo ("100%");
                                                                                            }  ?>">
                                                    <?php if ($atacante->nome_foto_2 == 'default-user.png') {
                                                        $stringFotoJogador = $atacante->nome_foto;
                                                    } else {
                                                        $stringFotoJogador = $atacante->nome_foto_2;
                                                    } ?>
                                                    <div class="fotoJogador">
                                                        <div class="numJogador" style="background-color: {{$atacante->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $atacante->numero }}</div>
                                                        <img  src="{{ asset('storage/user/'.$stringFotoJogador) }}" />
                                                    </div>
                                                    <div class="nomeJogador">
                                                        {{ $atacante->name }}
                                                    </div>
                                                </div>
                                                <?php $i++; ?>
                                                @endforeach
                                                @else
                                                @for($i = 0; $i < 2; $i++) <div class="jogador " style="max-width:50%;">
                                                    <div class="fotoJogador">
                                                        <div class="numJogador">?</div>
                                                        <img  src="{{ asset('storage/user/default-user.png') }}" />
                                                    </div>
                                                    <div class="nomeJogador">
                                                        Indefinido
                                                    </div>
                                            </div>
                                            @endfor
                                            @endif
                                        </div>
                                </div>

                                <div class="linha" style="display: <?php if ($time->modalidade->id != 1) {
                                                                        echo ("display: none;");
                                                                    }; ?>;height:<?php if ($numLinhas == 4 || $meias->count() == 0) {
                                                                                        echo ("54%");
                                                                                    } else {
                                                                                        echo ("40%");
                                                                                    }; ?>;">
                                    <div class="linha1">
                                        <?php
                                        $numJogadores = $meias->count();
                                        $i = 1;
                                        ?>
                                        @if($meias->count() > 0)
                                        @foreach($meias as $meia)
                                        <div class="jogador <?php if (($numJogadores == 3 && $i == 2) || ($numJogadores == 2 && $atacantesQtd == 1) || ($numJogadores == 4 && ($i == 1 || $i == 4))) {
                                                                echo ("subirJogador");
                                                            } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                        echo ("25%");
                                                                                    } else if ($numJogadores == 3) {
                                                                                        echo ("33%");
                                                                                    } else if ($numJogadores == 3) {
                                                                                        echo ("50%");
                                                                                    } else {
                                                                                        echo ("100%");
                                                                                    }  ?>">
                                            <?php if ($meia->nome_foto_2 == 'default-user.png') {
                                                $stringFotoJogador = $meia->nome_foto;
                                            } else {
                                                $stringFotoJogador = $meia->nome_foto_2;
                                            } ?>
                                            <div class="fotoJogador">
                                                <div class="numJogador" style="background-color: {{$meia->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $meia->numero }}</div>
                                                <img  src="{{ asset('storage/user/'.$stringFotoJogador) }}" />
                                            </div>
                                            <div class="nomeJogador">
                                                {{ $meia->name }}
                                            </div>
                                        </div>
                                        @php
                                        $i++;
                                        @endphp
                                        @endforeach
                                        @elseif($time->modalidade->id == 1)
                                        @for($i = 0; $i < 4; $i++) <div class="jogador <?php if ($i == 0 || $i == 3) {
                                                                                            echo ("subirJogador");
                                                                                        } ?>" style="max-width:<?php
                                                                                                                echo ("25%");
                                                                                                                ?>">
                                            <div class="fotoJogador">
                                                <div class="numJogador">?</div>
                                                <img  src="{{ asset('storage/user/default-user.png') }}" />
                                            </div>
                                            <div class="nomeJogador">
                                                Indefinido
                                            </div>
                                    </div>
                                    @endfor
                                    @endif
                                </div>
                            </div>
                            @if($meiasDown->count() > 0)
                            <div class="linha" style="height:<?php if ($numLinhas == 4) {
                                                                    echo ("54%");
                                                                } else {
                                                                    echo ("40%");
                                                                }; ?>;">
                                <div class="linha1">
                                    <?php
                                    $numJogadores = $meiasQtd;
                                    $i = 1;
                                    ?>
                                    @foreach($meiasDown as $meiaD)
                                    <div class="jogador <?php if (($numJogadores == 4 && ($i == 1 || $i == 4)) || ($numJogadores == 3 && ($i == 1 || $i == 3))) {
                                                            echo ("subirJogador");
                                                        } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                    echo ("25%");
                                                                                } else if ($numJogadores == 3) {
                                                                                    echo ("33%");
                                                                                } else if ($numJogadores == 3) {
                                                                                    echo ("50%");
                                                                                } else {
                                                                                    echo ("100%");
                                                                                }  ?>">
                                        <?php if ($meiaD->nome_foto_2 == 'default-user.png') {
                                            $stringFotoJogador = $meiaD->nome_foto;
                                        } else {
                                            $stringFotoJogador = $meiaD->nome_foto_2;
                                        } ?>
                                        <div class="fotoJogador">
                                            <div class="numJogador" style="background-color: {{$meiaD->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $meiaD->numero }}</div>
                                            <img  src="{{ asset('storage/user/'.$stringFotoJogador) }}" />
                                        </div>
                                        <div class="nomeJogador">
                                            {{ $meiaD->name }}
                                        </div>
                                    </div>
                                    @php
                                    $i++;
                                    @endphp
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            <div class="linha" style="height:<?php if ($numLinhas == 4 || ($zagueiros->count() == 0) || $meias->count() == 0) {
                                                                    echo ("54%");
                                                                } else {
                                                                    echo ("40%");
                                                                }; ?>;">
                                <div class="linha1">
                                    <?php $numJogadores = $zagQtd;
                                    $i = 1; ?>
                                    @if($zagueiros->count() > 0)
                                    @foreach($zagueiros as $zagueiro)
                                    <div class="jogador <?php if ($numJogadores == 4 && ($i == 1 || $i == 4)) {
                                                            echo ("subirJogador");
                                                        } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                    echo ("25%");
                                                                                } else if ($numJogadores == 3) {
                                                                                    echo ("33%");
                                                                                } else if ($numJogadores == 3) {
                                                                                    echo ("50%");
                                                                                } else {
                                                                                    echo ("100%");
                                                                                }  ?>">
                                        <?php if ($zagueiro->nome_foto_2 == 'default-user.png') {
                                            $stringFotoJogador = $zagueiro->nome_foto;
                                        } else {
                                            $stringFotoJogador = $zagueiro->nome_foto_2;
                                        } ?>
                                        <div class="fotoJogador">
                                            <div class="numJogador" style="background-color: {{$zagueiro->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $zagueiro->numero }}</div>
                                            <img  src="{{ asset('storage/user/'.$stringFotoJogador) }}" />
                                        </div>
                                        <div class="nomeJogador">
                                            {{ $zagueiro->name }}
                                        </div>
                                    </div>
                                    @php
                                    $i++;
                                    @endphp
                                    @endforeach
                                    @elseif($time->modalidade->id == 1)
                                    @for($i = 0; $i < 4; $i++) <div class="jogador <?php if ($i == 0 || $i == 3) {
                                                                                        echo ("subirJogador");
                                                                                    } ?>" style="max-width:<?php
                                                                                                            echo ("25%");
                                                                                                            ?>">
                                        <div class="fotoJogador">
                                            <div class="numJogador" z>?</div>
                                            <img  src="{{ asset('storage/user/default-user.png') }}" />
                                        </div>
                                        <div class="nomeJogador">
                                            Indefinido
                                        </div>
                                </div>
                                @endfor
                                @endif
                            </div>
                        </div>
                        <div class="linha goleiro" style="height:<?php if ($numLinhas == 4 || $goleiro == false) {
                                                                        echo ("54%");
                                                                    } else {
                                                                        echo ("40%");
                                                                    }; ?>;">
                            <div class="linha1">
                                <div class="jogador">
                                    @if($goleiro)
                                    <?php if ($goleiro->nome_foto_2 == 'default-user.png') {
                                        $stringFotoJogador = $goleiro->nome_foto;
                                    } else {
                                        $stringFotoJogador = $goleiro->nome_foto_2;
                                    } ?>
                                    <div class="fotoJogador">
                                        <div class="numJogador" style="background-color: {{$goleiro->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $goleiro->numero }}</div>
                                        <img  src="{{ asset('storage/user/'.$stringFotoJogador) }}" />
                                    </div>
                                    <div class="nomeJogador">
                                        {{ $goleiro->name }}
                                    </div>
                                    @else
                                    <div class="fotoJogador">
                                        <div class="numJogador">?</div>
                                        <img  src="{{ asset('storage/user/default-user.png') }}" />
                                    </div>
                                    <div class="nomeJogador">
                                        Indefinido
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        </span>
                    </div>
                    <div class="meiocampo">
                        <div class="meialuab"></div>
                        <div class="grandeareab"></div>
                        <div class="pequenaareab"></div>
                    </div>
                    @else
                    <div class="row">
                        @if(Auth::user() && $user->id == Auth::user()->id)
                        <div class="select-formacao">
                            <div class="dropdown" id="">
                                <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div id="formacao-title-campo" class="formacao-title"><span class="title-form">{{ $time->tatica }}</span><span class="subtitle-form">{{ $time->modalidade->descricao }}</span></div> <i class="mdi mdi-chevron-down" id="chevron-form"></i>
                                </button>
                                @if($time->modalidade->id == 2 || $time->modalidade->id == 3)
                                <div class="dropdown-menu" id="dropDownAreaForm" aria-labelledby="dropdownMenuButton">
                                    <!--<a class="dropdown-item select-tatica" data-value="4-0" href="#">4-0</a>-->
                                    <a class="dropdown-item select-tatica" data-value="1-2-1" href="#">1-2-1</a>
                                    <a class="dropdown-item select-tatica" data-value="3-1" href="#">3-1</a>
                                    <a class="dropdown-item select-tatica" data-value="2-2" href="#">2-2</a>
                                </div>
                                @else
                                <div class="dropdown-menu" id="dropDownAreaForm" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item select-tatica" data-value="3-3" href="#">3-3</a>
                                    <a class="dropdown-item select-tatica" data-value="3-1-2" href="#">3-1-2</a>
                                    <a class="dropdown-item select-tatica" data-value="3-2-1" href="#">3-2-1</a>
                                    <a class="dropdown-item select-tatica" data-value="4-2" href="#">4-2</a>
                                    <a class="dropdown-item select-tatica" data-value="2-3-1" href="#">2-3-1</a>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                        @if($time->modalidade->id == 3)
                        <style>
                            .grandearea,
                            .grandeareab,
                            .field {
                                background-color: #057fb6 !important;
                            }
                        </style>
                        @else
                        @if($time->modalidade->id == 2)
                        <style>
                            .grandearea,
                            .grandeareab,
                            .field {
                                background-color: #ECD7AC !important;
                            }

                            .nomeJogador {
                                color: #717171 !important;
                            }
                        </style>
                        @endif
                        @endif
                        <div class="campo" id="campo">
                            <div class="field">
                                <div class="meiocampo">
                                    <div class="meialua"></div>
                                    <div class="grandearea"></div>
                                    <div class="pequenaarea"></div>
                                    <div class="centro"></div>
                                    <div class="divisormeio"></div>

                                    <span>
                                        <div class="linha" style="height: 40%;">
                                            <div class="linha1">

                                            </div>
                                        </div>

                                        <div class="linha" style="height:40%;">
                                            <div class="linha1">
                                                <?php
                                                $numJogadores = $meias->count();
                                                $i = 1;
                                                ?>
                                                @if($meias->count() > 0)
                                                @foreach($meias as $meia)
                                                <div class="jogador <?php if (($numJogadores == 3 && $i == 2) || ($numJogadores == 2 && $atacantesQtd == 1) || ($numJogadores == 4 && ($i == 1 || $i == 4))) {
                                                                        echo ("subirJogador");
                                                                    } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                                echo ("25%");
                                                                                            } else if ($numJogadores == 3) {
                                                                                                echo ("33%");
                                                                                            } else if ($numJogadores == 3) {
                                                                                                echo ("50%");
                                                                                            } else {
                                                                                                echo ("100%");
                                                                                            }  ?>">
                                                    <div class="fotoJogador">
                                                        <div class="numJogador" style="background-color: {{$meia->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $meia->numero }}</div>
                                                        <img  src="{{ asset('storage/user/'.$meia->nome_foto) }}" />
                                                    </div>
                                                    <div class="nomeJogador">
                                                        {{ $meia->name }}
                                                    </div>
                                                </div>
                                                @php
                                                $i++;
                                                @endphp
                                                @endforeach
                                                @elseif($time->modalidade->id == 1)
                                                @for($i = 0; $i < 4; $i++) <div class="jogador <?php if ($i == 0 || $i == 3) {
                                                                                                    echo ("subirJogador");
                                                                                                } ?>" style="max-width:<?php
                                                                                                                        echo ("25%");
                                                                                                                        ?>">
                                                    <div class="fotoJogador">
                                                        <div class="numJogador">?</div>
                                                        <img  src="{{ asset('storage/user/default-user.png') }}" />
                                                    </div>
                                                    <div class="nomeJogador">
                                                        Indefinido
                                                    </div>
                                            </div>
                                            @endfor
                                            @endif
                                        </div>
                                </div>
                                @if($meiasDown->count() > 0)
                                <div class="linha" style="height:40%;">
                                    <div class="linha1">
                                        <?php
                                        $numJogadores = $meiasQtd;
                                        $i = 1;
                                        ?>
                                        @foreach($meiasDown as $meiaD)
                                        <div class="jogador <?php if (($numJogadores == 4 && ($i == 1 || $i == 4)) || ($numJogadores == 3 && ($i == 1 || $i == 3))) {
                                                                echo ("subirJogador");
                                                            } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                        echo ("25%");
                                                                                    } else if ($numJogadores == 3) {
                                                                                        echo ("33%");
                                                                                    } else if ($numJogadores == 3) {
                                                                                        echo ("50%");
                                                                                    } else {
                                                                                        echo ("100%");
                                                                                    }  ?>">
                                            <div class="fotoJogador">
                                                <div class="numJogador" style="background-color: {{$meiaD->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $meiaD->numero }}</div>
                                                <img  src="{{ asset('storage/user/'.$meiaD->nome_foto) }}" />
                                            </div>
                                            <div class="nomeJogador">
                                                {{ $meiaD->name }}
                                            </div>
                                        </div>
                                        @php
                                        $i++;
                                        @endphp
                                        @endforeach
                                    </div>
                                </div>
                                @else
                                <div class="linha" style="height:40%">
                                    <div class="linha1">
                                    </div>
                                </div>
                                @endif
                                <div class="linha" style="height:40%;">
                                    <div class="linha1">
                                        <?php $numJogadores = $zagQtd;
                                        $i = 1; ?>
                                        @if($zagueiros->count() > 0)
                                        @foreach($zagueiros as $zagueiro)
                                        <div class="jogador <?php if ($numJogadores == 4 && ($i == 1 || $i == 4)) {
                                                                echo ("subirJogador");
                                                            } ?>" style="max-width:<?php if ($numJogadores == 4) {
                                                                                        echo ("25%");
                                                                                    } else if ($numJogadores == 3) {
                                                                                        echo ("33%");
                                                                                    } else if ($numJogadores == 3) {
                                                                                        echo ("50%");
                                                                                    } else {
                                                                                        echo ("100%");
                                                                                    }  ?>">
                                            <div class="fotoJogador">
                                                <div class="numJogador" style="background-color: {{$zagueiro->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $zagueiro->numero }}</div>
                                                <img  src="{{ asset('storage/user/'.$zagueiro->nome_foto) }}" />
                                            </div>
                                            <div class="nomeJogador">
                                                {{ $zagueiro->name }}
                                            </div>
                                        </div>
                                        @php
                                        $i++;
                                        @endphp
                                        @endforeach
                                        @elseif($time->modalidade->id == 1)
                                        @for($i = 0; $i < 4; $i++) <div class="jogador <?php if ($i == 0 || $i == 3) {
                                                                                            echo ("subirJogador");
                                                                                        } ?>" style="max-width:<?php
                                                                                                                echo ("25%");
                                                                                                                ?>">
                                            <div class="fotoJogador">
                                                <div class="numJogador" z>?</div>
                                                <img  src="{{ asset('storage/user/default-user.png') }}" />
                                            </div>
                                            <div class="nomeJogador">
                                                Indefinido
                                            </div>
                                    </div>
                                    @endfor
                                    @endif
                                </div>
                            </div>
                            <div class="linha goleiro" style="height:<?php if ($numLinhas == 4 || $goleiro == false) {
                                                                            echo ("54%");
                                                                        } else {
                                                                            echo ("40%");
                                                                        }; ?>;">
                                <div class="linha1">
                                    <div class="jogador">
                                        @if($goleiro)
                                        <div class="fotoJogador">
                                            <div class="numJogador" style="background-color: {{$goleiro->tipo == 'user' ? '#2c96eacc' : '#000000cc' }};">{{ $goleiro->numero }}</div>
                                            <img  src="{{ asset('storage/user/'.$jogador->nome_foto) }}" />
                                        </div>
                                        <div class="nomeJogador">
                                            {{ $goleiro->name }}
                                        </div>
                                        @else
                                        <div class="fotoJogador">
                                            <div class="numJogador">?</div>
                                            <img  src="{{ asset('storage/user/default-user.png') }}" />
                                        </div>
                                        <div class="nomeJogador">
                                            Indefinido
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            </span>
                        </div>
                        <div class="meiocampo">
                            <div class="meialuab"></div>
                            <div class="grandeareab"></div>
                            <div class="pequenaareab"></div>
                        </div>
                        @endif
                    </div>

                </div>
            </div>

            <style>
                .campo {
                    width: 100%;
                    height: 440px;
                    padding: 0 12px;
                    margin-bottom: 24px;
                }

                .field {
                    background-color: #5ace2f;
                    height: 100%;
                    padding: 0 12px;
                }

                .meiocampo {
                    position: relative;
                    width: 100%;
                    height: 50%;
                }

                .meialua {
                    top: 13.6%;
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                    border-radius: 48%;
                    height: 16%;
                    margin-left: 40%;
                    width: 20%;
                }

                .grandearea {
                    border-top-color: rgba(0, 0, 0, 0);
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                    margin-left: 25%;
                    width: 50%;
                    height: 25%;
                    background-color: #5ace2f;
                }

                .pequenaarea {
                    border-top-color: rgba(0, 0, 0, 0);
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                    margin-left: 40%;
                    width: 20%;
                    height: 10.3%;
                }

                .centro {
                    border-bottom-color: transparent;
                    border-left-color: transparent;
                    bottom: 0;
                    transform: translateY(50%) rotate(-45deg);
                    margin-left: 40%;
                    width: 20%;
                    height: 0;
                    padding-top: 20%;
                    border-radius: 50%;
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                }

                .divisormeio {
                    position: absolute;
                    width: 100%;
                    height: 2px;
                    background-color: rgba(255, 255, 255, .3);
                    bottom: 0;
                    z-index: 1;
                }

                .meialuab {
                    bottom: 13.6%;
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                    border-radius: 48%;
                    height: 16%;
                    margin-left: 40%;
                    width: 20%;
                }

                .grandeareab {
                    bottom: 0;
                    border-bottom-color: rgba(0, 0, 0, 0);
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                    margin-left: 25%;
                    width: 50%;
                    height: 25%;
                    background-color: #5ace2f;
                }

                .pequenaareab {
                    bottom: 0;
                    border-bottom-color: rgba(0, 0, 0, 0);
                    position: absolute;
                    border: 2px solid rgba(255, 255, 255, .3);
                    margin-left: 40%;
                    width: 20%;
                    height: 10.3%;
                }

                .linha {
                    position: relative;
                    z-index: 5;
                    display: flex;
                    align-items: center;
                }

                .linha1 {
                    width: 100%;
                    height: 80%;
                    display: flex;
                    justify-content: space-between;
                }

                .jogador {
                    width: inherit;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-direction: column;
                }

                .nomeJogador {
                    font-family: arial, sans-serif;
                    color: #fff;
                    text-align: center;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    width: 100%;
                }

                .fotoJogador {
                    width: 30px;
                    border-radius: 15px;
                    border-width: 2px;
                    border-color: #fff;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    overflow: hidden;
                    border: 2px solid #fff;
                    height: 30px;
                }

                .fotoJogador img {
                    height: 30px;
                }

                .numJogador {
                    display: none;
                }

                .fotoJogador:hover .numJogador {
                    position: absolute;
                    background: rgba(0, 0, 0, 0.6);
                    width: 26px;
                    height: 26px;
                    border-radius: 13px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    color: #fff;
                }

                .subirJogador {
                    margin-top: -65px;
                }

                .goleiro {
                    height: 36% !important;
                }
            </style>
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
            <style>
                .menu-capa-item {
                    height: 100%;
                    width: fit-content;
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
                    width: 100%;
                    margin: auto;
                    overflow-x: auto;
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
            </style>

            <style>
                .sem-posts {
                    margin: 18px 0;
                }

                .titulo-sem {
                    font-size: 18px;
                }

                .nome-time-col {
                    width: 100%;
                    font-size: 14px;
                    overflow: hidden;
                    white-space: nowrap;
                }

                .placar-col {
                    font-size: 14px;
                }

                .jogo-prev {
                    margin: 0;
                }

                .foto-time-col {
                    min-width: 24px;
                    width: 24px;
                    height: 24px;
                }

                .placar-content {
                    font-size: 14px !important;
                }

                .placar-content .penalty {
                    font-size: 12px !important;
                }

                .time-col {
                    padding: 2px;
                    width: 42%;
                }

                .placar-col {
                    padding: 0;
                    width: 35%;
                }

                #table-pontos-corridos {
                    max-height: 300px;
                    overflow: auto;
                    margin-bottom: 46px;
                }

                .indicador-verde {
                    background-color: #5ace2f;
                }

                #torneioSelect {
                    display: flex;
                    flex-wrap: wrap;
                }

                #table-pontos-corridos tr th:nth-last-child(-n+9),
                #table-pontos-corridos tr td:nth-last-child(-n+9) {
                    text-align: center;
                }

                .menus-peq {
                    min-width: inherit;
                    width: 100%;
                }
            </style>
            <div style="height: 35px; width: 100%; display: flex; justify-content: space-between; border-bottom: 1px solid #E1E6EB;">
                <div class="menu-capa-item menus-peq menu-item-selected" onclick="alteraViewJogos('todos')" id="todos-pane"><span>Todos</span></div>
                <?php /* <div class="menu-capa-item " onclick="alteraViewJogos('proximos')" id="prox-pane"><span>Próximos</span></div> */ ?>
                <div class="menu-capa-item menus-peq" onclick="alteraViewJogos('mandante')" id="mandante-pane"><span>Mandante</span></div>
                <div class="menu-capa-item menus-peq" onclick="alteraViewJogos('visitante')" id="visitante-pane"><span>Visitante</span></div>
            </div>
            <style>
                #jogos-square-1 .table-jogos-div .row-jogo:first-child {
                    margin-top: 10px;
                }
            </style>
            <div class="row card" id="jogos-square-1" style="margin-top: 24px; padding: 0.5rem 1.5rem;overflow-y: auto; height: 315px;">
                <div class="table-jogos-div" id="table-todos">
                    @if(($jogos->count() + $jogosFuturos->count()) > 0)
                    @foreach($jogosFuturos->merge($jogos) as $jogo) <div class="row-jogo">
                        <div class="data-jogo">

                            <div class="data-jogo-content"><?php echo (strftime('%A, %d de %B', strtotime($jogo->data)) . ' / ' . substr($jogo->horario, 0, 5)); ?></div>
                            <div class="linha-jogo"></div>
                        </div>
                        <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                            <div class="time-col esq">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                                </div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time->name}}</span>
                                </div>
                            </div>
                            <div class="placar-col">
                                <div class="placar-content">
                                    @if($jogo->time_penaltys !== null)
                                    <span class="penalty">({{$jogo->time_penaltys}})</span> 
                                    @endif
                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                    @if($jogo->time_desafiado_penaltys !== null)
                                    <span class="penalty">({{$jogo->time_desafiado_penaltys}})</span> 
                                    @endif
                                </div>
                            </div>
                            <div class="time-col dir">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time_desafiado->name}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    @else
                    <div></div>
                    @endif
                </div>
                <?php /*
            <div class="table-jogos-div" id="table-proximos" style="display: none;">
                @if($jogosFuturos->count())
                @foreach($jogosFuturos as $jogo) <div class="row-jogo">
                    <div class="data-jogo">
                        <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                        <div class="linha-jogo"></div>
                    </div>
                    <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                        <div class="time-col esq">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                            </div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time->name}}</span>
                            </div>
                        </div>
                        <div class="placar-col">
                            <div class="placar-content">
                                {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                            </div>
                        </div>
                        <div class="time-col dir">
                            <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                            <div class="nome-time-col">
                                <span>{{$jogo->time_desafiado->name}}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
                @else
                <div class="sem-posts">
                    <div class="barra-sem"></div>
                    <div class="text-sem">
                        <span class="titulo-sem">Não há jogos a serem exibidos...</span>
                        <span class="subtitulo-sem">Desafie algum time ou participe de algum torneio para que os jogos apareçam aqui!</span> <!-- Só exibir no seu feed -->
                    </div>
                </div>
                @endif
            </div>
            */ ?>
                <div class="table-jogos-div" id="table-mandante" style="display: none;">
                    @if($jogos->where('time_id', $time->id)->count())
                    @foreach($jogos->where('time_id', $time->id) as $jogo) <div class="row-jogo">
                        <div class="data-jogo">
                            <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                            <div class="linha-jogo"></div>
                        </div>
                        <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                            <div class="time-col esq">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                                </div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time->name}}</span>
                                </div>
                            </div>
                            <div class="placar-col">
                                <div class="placar-content">
                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                </div>
                            </div>
                            <div class="time-col dir">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time_desafiado->name}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    @else
                    <div></div>
                    @endif
                </div>
                <div class="table-jogos-div" id="table-visitante" style="display: none;">
                    @if($jogos->where('time_desafiado_id', $time->id)->count())
                    @foreach($jogos->where('time_desafiado_id', $time->id) as $jogo) <div class="row-jogo">
                        <div class="data-jogo">
                            <div class="data-jogo-content">{{strftime ( '%A, %d de %B', strtotime($jogo->data))}} / {{substr($jogo->horario, 0, 5)}}</div>
                            <div class="linha-jogo"></div>
                        </div>
                        <a class="jogo-prev" href="{{route('jogos.show', $jogo->id)}}">
                            <div class="time-col esq">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
                                </div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time->name}}</span>
                                </div>
                            </div>
                            <div class="placar-col">
                                <div class="placar-content">
                                    {{$jogo->time_gols . '-' . $jogo->time_desafiado_gols}}
                                </div>
                            </div>
                            <div class="time-col dir">
                                <div class="foto-time-col" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>"></div>
                                <div class="nome-time-col">
                                    <span>{{$jogo->time_desafiado->name}}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    @else
                    <div></div>
                    @endif
                </div>
            </div>
            <a href="{{ route('homejogos', $time->id) }}" class="btn-ver-todos">Ver todos</a>
            @endif

        </div>

        <?php

        if ($time)
            $stringCapa = 'url(' . asset('storage/user/' . $time->nome_capa) . ')';
        else
            $stringCapa = 'url(' . asset('assets/images/default-capa.png');
        ?>
        <div class="col-lg-8 col-xl-8" id="menu-time-feed" >
            <div class="card-box text-center" id="primeiro-menu" style="display: flex; flex-direction: column; height: 345px; padding: 0.7rem; padding-bottom: 0;">
                <div class="capa-perfil" style="background-image: <?php echo ($stringCapa) ?> ">
                    @if(Auth::user() && $user->id == Auth::user()->id)
                    <div class="editar-foto-btn btn-editar-capa" data-toggle="modal" data-target="#modal-trocar-capa" style="padding: 0 !important; width: 30px !important; height: 30px !important;">
                        <!-- <span class="editar-foto-texto">Editar capa</span> -->
                        <i class="mdi mdi-camera"></i>
                    </div>
                    @endif
                </div>
                <div id="primeiro-menu-scroll" style="width: 100%; display: flex; justify-content: space-between;padding: 1% 0;  overflow: auto;">
                    <div style="min-width: 640px; display: flex; width: 100%;">
                        @if($time)
                        <div class="menu-capa-item" onclick="alteraView('sobre')" id="sobre-pane"><span>Campo</span></div>
                        <div class="menu-capa-item" onclick="alteraView('trofeus')" id="trofeus-pane"><span>Troféus ({{$trofeus->count()}})</span></div>
                        <div class="menu-capa-item" onclick="alteraView('torneios')" id="torneios-pane"><span>Torneios ({{$torneios->count()}})</span></div>
                        @endif
                        <div class="menu-capa-item" onclick="alteraView('seguidores')" id="seguidores-pane"><span>Seguidores ({{$seguidores->count()}})</span></div>
                    </div>
                </div>
            </div>
            <style>
                .capa-perfil {
                    width: 100%;
                    height: 88%;
                    overflow: hidden;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    background-size: cover;
                    background-position: center;
                    border-radius: .25rem;
                    position: relative;
                }

                .menu-capa-item {
                    height: 100%;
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
            </style>
            <div class="card-box">
                <ul class="nav nav-pills navtab-bg nav-justified" id="menu-responsivo-social">
                   
                    <div class="tab-content" style="width: 100%; padding: 0;">
                        <!-- Início sobre -->
                        <div id="sobre" style="display: none;">
                            @if($time)
                            <div class="row" style="margin-bottom: 1.5rem;">
                                <div class="col-12" id="infos-sobre">
                                    <div class="col-12 p-0">
                                        <div class="clearfix">
                                            <?php /*
                                                <h6 class="super-title mt-0">Sobre o time</h6>
                                                <div class="divisor-sobre col-12 p-0"></div>

                                                <h6 class="time-historia mb-1">
                                                    @if($time)
                                                    {{ $time->historia }}
                                                    @endif
                                                </h6>

                                             */?>
                                        </div>
                                    </div>
                                    <div class="margin-bottom-infos col-12 p-0">
                                        <div class="clearfix">
                                            <h6 class="title-info mt-0">Responsável</h6>
                                            @if($time)
                                            <h6 class="text-info mb-1">
                                                <a href="/jogador/show/{{ $user->id }}">{{$user->name}}</a>
                                            </h6>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="margin-bottom-infos col-12 p-0">
                                        <div class="clearfix">
                                            <h6 class="mt-0 title-info">Fundação</h6>
                                            @if($time)
                                            <h6 class="mb-1 text-info">
                                                {{$time->ano_fundacao}}
                                            </h6>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-12 p-0">
                                        <div class="clearfix">
                                            <h6 class="title-info mt-0">Sede</h6>
                                            @if($time)
                                            <h6 class="text-info mb-1">
                                                {{ $time->bairro . ' - ' . $time->cidade->name . ' - ' . $time->estado->abbreviation }}
                                            </h6>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="sobre-campo">
                                <div class="row" style="margin-bottom: 24px; position: relative; width: 100%; justify-content: center;">
                                    <div class="col-12 " style=" display: flex;">
                                        <div class="clearfix col-12 p-0">
                                            <h6 class="mt-0 title-info">Campo {{ $campo ? $campo->name : ''}}</h6>

                                            <h6 class="text-info">
                                                @if($campo)
                                                {{ 'Endereço: '.$campo->estado->name.' - '.$campo->cidade->name.' - '.$campo->bairro }}<br>
                                                {{ 'Responsável: '.$campo->nome_responsavel }}<br>
                                                {{ 'Contato: '.$campo->contato }}<br>
                                                @else
                                                Este time não possui um campo.
                                                <br><br>
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                    @if($campo)
                                    @if($campo->fotos->count())
                                    <div class="col-12 " style="display: flex; max-width: 450px;">
                                        <div class="clearfix" style="padding: 0px; display: flex; justify-content: flex-end; height: 100%;">
                                            <div class="col-12 carousel slide p-0" class="carousel slide" data-ride="carousel" data-interval="3000" style="padding: 0;">
                                                <ol class="carousel-indicators" style="align-items: flex-end;">
                                                    <?php $contFotos = 0; ?>
                                                    @foreach($campo->fotos as $fotoForeach)
                                                    <li data-target="#carouselExampleIndicators" style="min-width: 5px; margin: 0 4px !important;padding: 0 !important;" data-slide-to="{{$contFotos}}" class="{{$contFotos == 0 ? 'active' : ''}}"></li>
                                                    <?php $contFotos++; ?>
                                                    @endforeach
                                                </ol>
                                                <div class="carousel-inner" role="listbox">
                                                    @foreach($campo->fotos as $fotoForeach)
                                                    <div class="carousel-item {{$fotoForeach->id == $campo->fotos->first()->id ? 'active' : ''}}">
                                                        <a href="{{ asset('storage/campo/' . $fotoForeach->nome_arquivo ) }}" class="image-popup col link-feed" style="box-shadow: none !important;-webkit-box-shadow: none !important;">
                                                            <img  src="{{asset('storage/campo/'.$fotoForeach->nome_arquivo )}}" alt="" style="width: 100%;object-fit: contain; border-radius: 0.25rem;">
                                                        </a>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    @if(Auth::user() && Auth::user()->id == $user->id)
                                    <div class="editar-foto-btn" data-toggle="modal" data-target="#modal-mudar-campo" style="right: 10px;bottom: -10px;">
                                        <i class=" mdi mdi-pencil"></i>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>

                        <div id="torneios" style="display: none;">
                            @if($time)
                            <div id="torneio-table-dynamic">
                            </div>
                            @endif
                        </div>

                        <div id="trofeus" style="display: none;">
                            @if($time)
                            <!-- trophys -->
                            <h6 class="text-muted" style="margin-bottom: 12px;">Troféus</h6>
                            <div class="row filterable-content" id="carousel-trophys" style="padding-bottom: 12px; margin-bottom: 24px;">
                                @if(count($trofeus))
                                @foreach($trofeus as $trofeu) <div class="filter-item all web illustrator trophy-photo">
                                    <div class="div-trophy-parent">
                                        <img  src="{{ asset('assets/images/trophy.png') }}" class="img-fluid img-trophy" alt="work-thumbnail">
                                    </div>
                                    <div class="gall-info text-trophy">
                                        <h4 class="font-14 mt-0">Torneio {{ $trofeu->name }}</h4>
                                        <span style="font-size: 11px">({{ $trofeu->ano }})</span>
                                    </div>
                                </div>
                                @endforeach
                                @else

                                @endif
                            </div>
                            @endif

                        </div>

                        <div id="seguidores" style="display: none; padding-bottom:20px">
                            @if($time)
                            <!-- gallery seguidores -->
                            <h6 class="text-muted" style="margin-bottom: 12px;">Seguidores ({{$seguidores->count()}})</h6>

                            <div style="display: flex;
                                    flex-direction: row;
                                    flex-wrap: nowrap;
                                    overflow-x: auto;">

                                @if(count($seguidores))
                                @foreach($seguidores as $seguidor)
                                <!---->
                                @php
                                $rota = '#';
                                if($seguidor->tipo == 'jogador')
                                $rota = '/jogador/show/' . $seguidor->jogador_id;
                                else
                                $rota = ('/jogador/show/' . $seguidor->id);
                                @endphp
                                <div class="col-sm-6 col-xl-6 filter-item all web illustrator gallery-item">
                                    <div class="content-jogador">
                                        <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/user/' . $seguidor->nome_foto) . ')'); ?>;">
                                            @if($seguidor->status == 5 || $seguidor->status == 6)
                                            <div class="icon-tecnico" title="Técnico">T</div>
                                            @endif
                                            @if($seguidor->isjogador)
                                            <div class="verified" title="Perfil oficial do jogador"><i class="fas fa-check"></i></div>
                                            @endif
                                        </div>
                                        <div class="infos-jogador-card">
                                            <a href="/jogador/show/{{ $seguidor->id }}">{{$seguidor->name}}</a>
                                           
                                            
                                        </div>
                                    </div>
                                    <?php /*
                                    <div class="gal-box">
                                        <a href="{{ $rota }}" class="fotos-carousel" style="
                                                background-image: <?php echo ("url(" . asset('storage/user/' . $seguidor->nome_foto) . ")"); ?>;
                                                background-size: cover;
                                                background-position: center;
                                                margin: auto;
                                                "></a>
                                        <div class="gall-info">
                                            <div>
                                                <span>{{ $seguidor->name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    */?>
                                </div>
                                @endforeach
                                @else
                                <h6 style="font-weight: 300; line-height: 16px; margin-left: 15px;">Não há seguidores</h6>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>

                    <div style="height: 45px; width: 100%; display: flex; justify-content: space-between; border-bottom: 1px solid #ddd; margin-bottom: 1.5rem; overflow-x: auto;">
                        <div class="menu-capa-item menu-item-selected" onclick="alteraView('postagens')" id="postagens-pane" style="width: 100%"><span>Postagens ({{$posts->count()}})</span></div>
                        <div class="menu-capa-item" onclick="alteraView('fotos')" id="fotos-pane" style="width: 100%"><span>Fotos ({{$fotos->count()}})</span></div>
                        <div class="menu-capa-item" onclick="alteraView('video')" id="videos-pane" style="width: 100%"><span>Vídeos ({{$videos->count()}})</span></div>
                        @if($time)
                        <div class="menu-capa-item item-responsive" onclick="alteraView('sobre')" id="sobre-pane-2" style="display: none;"><span>Sobre</span></div>
                        <div class="menu-capa-item item-responsive" onclick="alteraView('trofeus')" id="trofeus-pane-2" style="display: none;"><span>Troféus ({{$trofeus->count()}})</span></div>
                        <div class="menu-capa-item item-responsive" onclick="alteraView('torneios')" id="torneios-pane-2" style="display: none;"><span>Torneios ({{$torneios->count()}})</span></div>
                        @endif
                        <div class="menu-capa-item item-responsive" onclick="alteraView('seguidores')" id="seguidores-pane-2" style="display: none;"><span>Seguidores ({{$seguidores->count()}})</span></div>
                    </div>
                    <!-- Fim sobre -->
                    <!-- início fotos -->
                    <div id="fotos" style="display: none; width:100%;">

                        @if($fotos->count() > 0)
                        <div class="row filterable-content" id="gallery-vid">
                            @foreach($fotos as $foto)
                            <div class="border border-light p-2 mb-3">
                                <div class="media">

                                    @if ($foto->post->responsavel->tipo == 'time')
                                    @php $stringFoto = 'url(' . asset('storage/user/' . $foto->post->responsavel->timeFantasma->nome_foto) . ')'; @endphp
                                    <div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div>
                                    @else
                                    @php $stringFoto = 'url(' . asset('storage/user/' . $foto->post->responsavel->nome_foto) . ')'; @endphp
                                    <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                    @endif

                                    <div class="media-body">
                                        <h5 class="m-0">
                                            @if(get_class($foto->post)== 'App\Post')
                                            {{ $foto->post->responsavel->name }}
                                            @else
                                            {{ $foto->post->time->name }}
                                            @endif
                                        </h5>
                                        <p class="text-muted">
                                            <small>
                                                @php

                                                if( strtotime($foto->post->published_at) > strtotime('-1 hour') ) {

                                                echo ( ceil( abs(strtotime($foto->post->published_at) - strtotime('now')) / (60) ). ' minutos atrás');

                                                } elseif( strtotime($foto->post->published_at) > strtotime('-1 day') ) {

                                                echo ( floor( abs(strtotime($foto->post->published_at) - strtotime('now')) / (60*60) ). ' horas atrás');

                                                } elseif( strtotime($foto->post->published_at) > strtotime('-1 week') ) {

                                                echo ( floor( abs(strtotime($foto->post->published_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');

                                                } elseif( strtotime($foto->post->published_at) > strtotime('-1 month')) {

                                                echo ( floor( abs(strtotime($foto->post->published_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');

                                                } elseif( strtotime($foto->post->published_at) > strtotime('-1 year') ) {

                                                echo ( floor( abs(strtotime($foto->post->published_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');

                                                } else {

                                                echo ( ceil( abs(strtotime($foto->post->published_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');

                                                }
                                                @endphp
                                            </small>
                                        </p>
                                    </div>
                                </div>
                                @if($foto->post->descricao)
                                <p>{{ $foto->post->descricao }}</p>
                                @endif

                                <div class="row-fotos-feed row">
                                    @foreach( $foto->post->multimidia as $multimidia)
                                    @if($multimidia->tipo == 'image')
                                    <a href="{{ asset('storage/multimidia/' . $multimidia->nome_arquivo ) }}" class="image-popup col link-feed" title="{{$post->descricao ? $post->descricao : ''}}">
                                        <img  src="{{ asset('storage/multimidia/' . $multimidia->nome_arquivo ) }}" class="img-fluid col img-feed-fluid" alt="work-thumbnail">
                                    </a>
                                    @else
                                    @continue
                                    @endif
                                    @endforeach
                                </div>

                                @if(Auth::user() && (!Auth::user()->time || Auth::user()->time->id != $time->id))
                                <div class="mt-2">
                                    <button data-post="{{ get_class($foto->post) == 'App\Post'? $foto->post->id : NULL }}" data-jogo="{{ get_class($foto->post) == 'App\Jogo' ? $foto->post->id : NULL }}" value="{{ Auth::user() != null && $foto->post->like->contains('responsavel_id', Auth::user()->id) ? 'dislike' : 'like' }}" class="btn-like btn btn-sm btn-link {{ $foto->post->like->contains('responsavel_id',Auth::user()->id) ? 'text-danger' : 'text-muted' }}">
                                        <i class="mdi {{ $foto->post->like->contains('responsavel_id',Auth::user()->id) ? 'mdi-heart' : 'mdi-heart-outline' }}"></i>
                                        Curtir (<span>{{$foto->post->like->count()}} </span>)
                                    </button>
                                    @if(get_class($foto->post) == 'App\Post')
                                    <a href="javascript: void(0);" data-toggle="modal" data-target="#modalPost{{$foto->post->id}}" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-share-variant"></i> Compartilhar</a>
                                    @endif
                                </div>
                                @endif

                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($foto->post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php
                                            if ($comment->responsavel->tipo == 'time') {
                                                $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->timeFantasma->nome_foto) . ')';
                                            ?><div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                        } else {
                                                                                                                                                            $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')';
                                                                                                                                                            ?><div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                            ?>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $comment->responsavel->name }}<small class="text-muted">
                                                        @php
                                                        if( strtotime($comment->commented_at) > strtotime('-1 hour') ) {
                                                        echo ( ceil( abs(strtotime($comment->commented_at) - strtotime('now')) / (60) ). ' minutos atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 day') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60) ). ' horas atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 week') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 month')) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 year') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');
                                                        } else {
                                                        echo ( ceil( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');
                                                        }
                                                        @endphp
                                                    </small></h5>
                                                {{ $comment->descricao }}

                                                <br />
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($foto->post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $foto->post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $foto->post->id }}">
                                        @endif
                                        @if(Auth::user())
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php
                                                if (Auth::user() && Auth::id() == $user->id) {
                                                    $stringFoto = 'url(' . asset('storage/user/' . Auth::user()->time->nome_foto) . ')';
                                                ?>
                                                    <div class="miniatura-foto-32" style="border-radius: 0; background-image: <?php echo ($stringFoto); ?>"></div>
                                                <?php
                                                } else {
                                                    $stringFoto = 'url(' . asset('storage/user/' . Auth::user()->nome_foto) . ')';
                                                ?><div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div><?php } ?>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                        @endif
                                        @if(Auth::user() && Auth::user()->time)
                                        @if(Auth::user()->time->id == $time->id)
                                        <input type="hidden" name="isTime" value="true">
                                        @endif
                                        @endif
                                    </form>
                                </div>

                            </div>
                            @endforeach
                        </div>
                        @else
                        <div></div>
                        @endif
                    </div>
                    <!-- fim fotos -->
                    <!-- início videos -->
                    <div id="video" style="display: none; width:100%;">

                        @if($videos->count() > 0)
                        <div class="row filterable-content" id="gallery-vid">
                            @foreach($videos as $video)
                            <div class="border border-light p-2 mb-3">
                                <div class="media">

                                    @if ($video->post->responsavel->tipo == 'time')
                                    @php $stringFoto = 'url(' . asset('storage/user/' . $video->post->responsavel->timeFantasma->nome_foto) . ')'; @endphp
                                    <div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div>
                                    @else
                                    @php $stringFoto = 'url(' . asset('storage/user/' . $video->post->responsavel->nome_foto) . ')'; @endphp
                                    <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                    @endif

                                    <div class="media-body">
                                        <h5 class="m-0">
                                            @if(get_class($video->post)== 'App\Post')
                                            {{ $video->post->responsavel->name }}
                                            @else
                                            {{ $video->post->time->name }}
                                            @endif
                                        </h5>
                                        <p class="text-muted">
                                            <small>
                                                @php

                                                if( strtotime($video->post->published_at) > strtotime('-1 hour') ) {

                                                echo ( ceil( abs(strtotime($video->post->published_at) - strtotime('now')) / (60) ). ' minutos atrás');

                                                } elseif( strtotime($video->post->published_at) > strtotime('-1 day') ) {

                                                echo ( floor( abs(strtotime($video->post->published_at) - strtotime('now')) / (60*60) ). ' horas atrás');

                                                } elseif( strtotime($video->post->published_at) > strtotime('-1 week') ) {

                                                echo ( floor( abs(strtotime($video->post->published_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');

                                                } elseif( strtotime($video->post->published_at) > strtotime('-1 month')) {

                                                echo ( floor( abs(strtotime($video->post->published_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');

                                                } elseif( strtotime($video->post->published_at) > strtotime('-1 year') ) {

                                                echo ( floor( abs(strtotime($video->post->published_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');

                                                } else {

                                                echo ( ceil( abs(strtotime($video->post->published_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');

                                                }
                                                @endphp
                                            </small>
                                        </p>
                                    </div>
                                </div>
                                @if($video->post->descricao)
                                <p>{{ $video->post->descricao }}</p>
                                @endif

                                <!-- <iframe src='https://player.vimeo.com/video/87993762' height='300' class="img-fluid border-0"></iframe> -->
                                @foreach( $video->post->multimidia as $multimidia)
                                @if($multimidia->tipo == 'image')
                                @continue
                                @else
                                <video  controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="img-fluid border-0"></video>
                                @endif
                                @endforeach

                                @if(Auth::user() && (!Auth::user()->time || Auth::user()->time->id != $time->id))
                                <div class="mt-2">
                                    <button data-post="{{ get_class($video->post) == 'App\Post'? $video->post->id : NULL }}" data-jogo="{{ get_class($video->post) == 'App\Jogo' ? $video->post->id : NULL }}" value="{{ $video->post->like->contains('responsavel_id',Auth::user()->id) ? 'dislike' : 'like' }}" class="btn-like btn btn-sm btn-link {{ $video->post->like->contains('responsavel_id',Auth::user()->id) ? 'text-danger' : 'text-muted' }}">
                                        <i class="mdi {{ $video->post->like->contains('responsavel_id',Auth::user()->id) ? 'mdi-heart' : 'mdi-heart-outline' }}"></i>
                                        Curtir (<span>{{$video->post->like->count()}} </span>)
                                    </button>
                                    @if(get_class($video->post) == 'App\Post')
                                    <a href="javascript: void(0);" data-toggle="modal" data-target="#modalPost{{$video->post->id}}" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-share-variant"></i> Compartilhar</a>
                                    @endif
                                </div>
                                @endif
                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($video->post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php
                                            if ($comment->responsavel->tipo == 'time') {
                                                $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->timeFantasma->nome_foto) . ')';
                                            ?><div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                        } else {
                                                                                                                                                            $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')';
                                                                                                                                                            ?><div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                            ?>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $comment->responsavel->name }}<small class="text-muted">
                                                        @php
                                                        if( strtotime($comment->commented_at) > strtotime('-1 hour') ) {
                                                        echo ( ceil( abs(strtotime($comment->commented_at) - strtotime('now')) / (60) ). ' minutos atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 day') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60) ). ' horas atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 week') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 month')) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 year') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');
                                                        } else {
                                                        echo ( ceil( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');
                                                        }
                                                        @endphp
                                                    </small></h5>
                                                {{ $comment->descricao }}

                                                <br />
                                                <!-- <a href="javascript: void(0);" class="text-muted font-13 d-inline-block mt-2"><i class="mdi mdi-reply"></i> Reply</a> -->

                                                <!-- <div class="media mt-3">
                                            <a class="pr-2" href="#">
                                                <img  src="{{ asset('assets/images/users/user-4.jpg') }}" class="avatar-sm rounded-circle" alt="Generic placeholder image">
                                            </a>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $comment->responsavel->name }} <small class="text-muted">5 hours ago</small></h5>
                                                {{ $comment->descricao}}
                                            </div>
                                        </div> -->
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($video->post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $video->post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $video->post->id }}">
                                        @endif
                                        @if(Auth::user())
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php
                                                if (Auth::user() && Auth::user()->time && Auth::user()->time->id == $time->id) {
                                                    $stringFoto = 'url(' . asset('storage/user/' . Auth::user()->time->nome_foto) . ')';
                                                ?><div class="miniatura-foto-32" style="border-radius: 0; background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                } else {
                                                $stringFoto = 'url(' . asset('storage/user/' . Auth::user()->nome_foto) . ')';
                                                ?><div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div><?php } ?>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                        @endif
                                        @if(Auth::user() && Auth::user()->time && Auth::user()->time->id == $time->id)
                                        <input type="hidden" name="isTime" value="true">
                                        @endif
                                    </form>
                                </div>

                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="sem-posts">
                            <div class="barra-sem"></div>
                            <div class="text-sem">
                                <span class="titulo-sem">
                                    <!-- Não há vídeos nesse perfil... -->
                                </span>
                                @if($isThisUser)
                                <span class="subtitulo-sem">Publique um vídeo clicando na aba postagens!</span> <!-- Só exibir no seu feed -->
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                    <!-- fim videos -->

                    <!-- end about me section content -->

                    <div id="postagens" style="width:100%; max-width: inherit;">
                        @if(Auth::user() && Illuminate\Support\Facades\Auth::user()->id == $user->id)
                        <div class="tab-pane show active" id="postagens">
                            <form action="{{ route('posts.store') }}" method="POST" class="comment-area-box mt-2 mb-3" enctype="multipart/form-data">
                                {!! csrf_field() !!}
                                <span class="escreva-alguma-coisa">
                                    <div class="miniatura-foto-div">
                                        <?php $stringCapaProfile = 'url(' . asset('storage/user/' . $time->nome_foto) . ')'; ?>
                                        <div class="miniatura-foto" style="border-radius: 0;background-image: <?php echo ($stringCapaProfile); ?>"></div>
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
                                            <input id="file-input" style="display: none;" name="arquivo[]" type="file" multiple>
                                        </a>
                                        <div id="div-previas" style="display: flex;">
                                            <!-- <div class="img-previa" style="background-image: <?php echo ("url(" . asset('assets/images/ney.jpg') . ")"); ?>"></div> -->
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" value='true' name='isTime'>
                            </form>
                            <!-- end comment box -->
                            @endif
                            <!-- Story Box-->
                            @if($posts->count() > 0)
                            @php $contPost = 0; @endphp
                            @foreach($posts as $post)
                            @php
                            $newPost = $post;
                            if($post->isShared) {
                            $post = App\Post::find( App\Share::where('post_id', $post->id)->value('old_post_id') ) ;
                            }
                            @endphp
                            <div class="border border-light p-2 mb-3">
                                <div class="media">
                                    @if(get_class($post)== 'App\Post')
                                    <?php
                                    if ($post->responsavel->tipo == 'time') {
                                        $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->timeFantasma->nome_foto) . ')';
                                    ?><div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                } else {
                                                                                                                                                    $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->nome_foto) . ')';
                                                                                                                                                    ?><div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                    ?>
                                    @else
                                    <img  class="mr-2 avatar-sm" src="{{ asset('storage/user/' . $post->time->nome_foto) }}" alt="User image">
                                    @endif
                                    <div class="media-body">
                                        @if($newPost->isShared)
                                        <h5 class="m-0">
                                            {{ $newPost->responsavel->name }} - Compartilhou o post de {{ $post->responsavel->name }}
                                        </h5>
                                        @else
                                        <h5 class="m-0">
                                            @if(get_class($post)== 'App\Post')
                                            {{ $post->responsavel->name }}
                                            @else
                                            {{ $post->time->name }}
                                            @endif
                                        </h5>
                                        @endif
                                        <p class="text-muted">
                                            <small>
                                                @php

                                                if( strtotime($post->published_at) > strtotime('-1 hour') ) {

                                                echo ( ceil( abs(strtotime($post->published_at) - strtotime('now')) / (60) ). ' minutos atrás');

                                                } elseif( strtotime($post->published_at) > strtotime('-1 day') ) {

                                                echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60) ). ' horas atrás');

                                                } elseif( strtotime($post->published_at) > strtotime('-1 week') ) {

                                                echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');

                                                } elseif( strtotime($post->published_at) > strtotime('-1 month')) {

                                                echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');

                                                } elseif( strtotime($post->published_at) > strtotime('-1 year') ) {

                                                echo ( floor( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');

                                                } else {

                                                echo ( ceil( abs(strtotime($post->published_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');

                                                }
                                                @endphp
                                            </small>
                                        </p>
                                    </div>
                                    @if(get_class($post) == 'App\Post')
                                    @if(Auth::user() && $post->responsavel->id == Auth::user()->id)
                                    <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="form-excluir-post">
                                        @csrf
                                        {{ method_field('DELETE') }}
                                        <button type="submit" href="#" class="excluir-btn" title="Excluir o post">
                                            <i class="mdi mdi-trash-can-outline"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @endif
                                </div>
                                @if($post->descricao)
                                <p>{{ $post->descricao }}</p>
                                @endif
                                @if(get_class($post) == 'App\Jogo')
                                <a href="{{ route('jogos.show', $post->id) }}" class="match-header">
                                    @if($post->torneio)
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0">
                                        <div class="nome-torneio">
                                            <div class="content-torneio">
                                                <div class="brasao-torneio" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $post->torneio->nome_foto) . ')'); ?>;"></div>
                                                {{$post->torneio->nome}}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <div class="time-header" href="{{ route('home', $post->time->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time->name}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                        <div class="score-horario"><span>{{substr($post->horario, 0, 5)}}</span></div>
                                        <div class="score-main">
                                            <span>{{$post->time_gols . '-' . $post->time_desafiado_gols}}</span>
                                        </div>
                                        @if($post->time_penaltys !== null || $post->time_desafiado_penaltys !== null)
                                            <div style="margin-bottom: 10px">
                                                <div class="score-data"><span>Penaltis</span></div>
                                                <div class="score-data">
                                                    @if($post->time_penaltys !== null)
                                                    <span class="penalty">{{$post->time_penaltys}}</span> 
                                                    @endif
                                                    <span>X</span>
                                                    @if($post->time_desafiado_penaltys !== null)
                                                    <span class="penalty">{{$post->time_desafiado_penaltys}}</span> 
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                        <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($post->data))}}</span></div>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <div class="time-header" href="{{ route('home', $post->time_desafiado->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time_desafiado->name}}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                @else
                                @php $qtdImgs = $post->multimidia->count(); @endphp
                                <div class="gallery-div-feed" style="position: relative;">
                                    <div class="row-fotos-feed row">
                                        @foreach( $post->multimidia->where('tipo', 'image') as $multimidia)
                                        <a href="{{ asset('storage/multimidia/' . $multimidia->nome_arquivo ) }}" class="image-popup col link-feed" title="{{$post->descricao ? $post->descricao : ''}}">
                                            <img  src="{{ asset('storage/multimidia/' . $multimidia->nome_arquivo ) }}" class="img-fluid col img-feed-fluid" alt="work-thumbnail">
                                        </a>
                                        @endforeach
                                    </div>
                                    <div class="row-videos-feed row">
                                        @foreach( $post->multimidia->where('tipo', 'video') as $multimidia)
                                        <video  data-id="{{ $multimidia->id }}" controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="img-fluid border-0 col-12 img-feed-fluid link-feed"></video>
                                        <span>{{ $multimidia->view_count }}</span>&nbsp;<span>views</span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                                @if(Auth::user() && (!Auth::user()->time || Auth::user()->time->id != $time->id))
                                <div class="mt-2">
                                    <button data-post="{{ get_class($post) == 'App\Post'? $post->id : NULL }}" data-jogo="{{ get_class($post) == 'App\Jogo' ? $post->id : NULL }}" value="{{ $post->like->contains('responsavel_id',Auth::user()->id) ? 'dislike' : 'like' }}" class="btn-like btn btn-sm btn-link {{ $post->like->contains('responsavel_id',Auth::user()->id) ? 'text-danger' : 'text-muted' }}">
                                        <i class="mdi {{ $post->like->contains('responsavel_id',Auth::user()->id) ? 'mdi-heart' : 'mdi-heart-outline' }}"></i>
                                        Curtir (<span>{{$post->like->count()}} </span>)
                                    </button>
                                    @if(get_class($post) == 'App\Post')
                                    <a href="javascript: void(0);" data-toggle="modal" data-target="#modalPost{{$post->id}}" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-share-variant"></i> Compartilhar</a>
                                    @endif
                                </div>
                                @endif
                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php
                                            if ($comment->responsavel->tipo == 'time') {
                                                $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->timeFantasma->nome_foto) . ')';
                                            ?><div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                        } else {
                                                                                                                                                            $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')';
                                                                                                                                                            ?><div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div><?php
                                                                                                                                                                                                                                                        }
                                                                                                                                                                                                                                                            ?>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $comment->responsavel->name }}<small class="text-muted">
                                                        @php
                                                        if( strtotime($comment->commented_at) > strtotime('-1 hour') ) {
                                                        echo ( ceil( abs(strtotime($comment->commented_at) - strtotime('now')) / (60) ). ' minutos atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 day') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60) ). ' horas atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 week') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24) ). ' dias atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 month')) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*7) ). ' semanas atrás');
                                                        } elseif( strtotime($comment->commented_at) > strtotime('-1 year') ) {
                                                        echo ( floor( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*30) ). ' meses atrás');
                                                        } else {
                                                        echo ( ceil( abs(strtotime($comment->commented_at) - strtotime('now')) / (60*60*24*30*12) ). ' anos atrás');
                                                        }
                                                        @endphp
                                                    </small></h5>
                                                {{ $comment->descricao }}

                                                <br />
                                                <!-- <a href="javascript: void(0);" class="text-muted font-13 d-inline-block mt-2"><i class="mdi mdi-reply"></i> Reply</a> -->

                                                <!-- <div class="media mt-3">
                                            <a class="pr-2" href="#">
                                                <img  src="{{ asset('assets/images/users/user-4.jpg') }}" class="avatar-sm rounded-circle" alt="Generic placeholder image">
                                            </a>
                                            <div class="media-body">
                                                <h5 class="mt-0">{{ $comment->responsavel->name }} <small class="text-muted">5 hours ago</small></h5>
                                                {{ $comment->descricao}}
                                            </div>
                                        </div> -->
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        @endif
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php
                                                if (Auth::user() && Auth::user()->time) {
                                                    if (Auth::user()->time->id == $time->id) {
                                                        $stringFoto = 'url(' . asset('storage/user/' . Auth::user()->time->nome_foto) . ')';
                                                ?><div class="miniatura-foto-32" style="border-radius: 0; background-image: <?php echo ($stringFoto); ?>"></div><?php                                                                                                         } else {
                                                                                                                                                                $stringFoto = 'url(' . asset('storage/user/' . Auth::user()->nome_foto) . ')'; ?><div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div><?php }
                                                                                                                                                                                                                                                                                                                                        } ?>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                        @if(Auth::user() && Auth::user()->time)
                                        @if(Auth::user()->time->id == $time->id)
                                        <input type="hidden" name="isTime" value="true">
                                        @endif
                                        @endif
                                    </form>
                                </div>

                            </div>
                            @if($contPost == 1)
                            @if($timesProx->count() > 0)
                            <div id="times-proximos-mobile" style="display: none;">
                                <div class="col-12" style="margin-bottom: 12px;">
                                    <th class="titulo-table-jogos">
                                        <div>Clubes próximos</div>
                                    </th>
                                </div>
                                <div class="col-12" style="display: flex;width: 100%;overflow-x: auto;">

                                    @foreach($timesProx as $torneioForeach)
                                    <tr class="line-table-jogo">
                                        <td class="time-table-jogo">
                                            <div class="content-time-table-jogo carrossel-times card-box">
                                                @if($torneioForeach->nome_foto)
                                                <div class="foto-time-table-jogo foto-carrossel-time" style="background-image: <?php echo ('url(' . asset('storage/user/' . $torneioForeach->nome_foto) . ')'); ?>"></div>
                                                @else
                                                <div class="foto-time-table-jogo foto-carrossel-time" style="border-radius:100rem;background-image: <?php echo ('url(' . asset('storage/user/default-user.png') . ')'); ?>"></div>
                                                @endif
                                                <a href="{{route('home', $torneioForeach->id)}}">
                                                    <span> {{$torneioForeach->name}}</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            @endif
                            @php $contPost++; @endphp
                            @endforeach
                            @else
                            <div></div>
                            @endif

                        </div> <!-- end postagens -->


                    </div> <!-- end tab-content -->
                    
                </ul>
            </div> <!-- end tab-pane -->

        </div>
    </div>
    <!-- end Conteúdo -->
</div>
</div>
</div>
<style>
    .match-header {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 32px;
    }

    .content-torneio {
        display: flex;
        color: #323C46;
        font-size: 12px;
        font-weight: bold;
        align-items: center;
    }

    .brasao-torneio {
        width: 26px;
        height: 26px;
        border-radius: 13px;
        background-position: center;
        background-size: cover;
        margin-right: 6px;
    }

    .padding0 {
        padding: 0;
    }

    .time-header {
        text-decoration: none;
        margin-top: 24px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: center;
        font-size: 18px;
        font-weight: 700;
    }

    .foto-time-header {
        width: 42px;
        height: 42px;
        background-size: cover;
        background-position: center;
    }

    .nome-time-header {
        margin-top: 12px;
        text-align: center;
    }

    .nome-time-header h4 {
        color: #8C96A0;
    }

    .score-horario,
    .score-data {
        font-size: 14px;
        font-weight: 300;
        color: #8C96A0;
        display: flex;
        width: 100%;
        text-align: center;
        justify-content: center;
        line-height: 1.6;
    }

    .score-main {
        color: #2b343d;
        font-size: 30px;
        font-weight: 700;
        display: flex;
        width: 100%;
        text-align: center;
        justify-content: center;
        margin: 6px 0;
    }

    .score-main span.penalty {
        color: #5c6268;
        font-size: 16px;
        font-weight: 700;
        margin: 10px 5px;
    }

    .score-data span.penalty {
        color: #5c6268;
        font-size: 16px;
        font-weight: 700;
        margin: 0 5px;
    }

    .score-div {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    #postagens {
        max-width: 630px;
        margin: auto;
    }
</style>
@endsection