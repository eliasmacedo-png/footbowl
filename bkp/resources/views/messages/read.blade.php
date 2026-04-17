@extends('layouts.master')

@include('components.notifications')

@section('content')
<div class="content-page" id="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
            <!-- start Conteúdo -->

            <div class="row">
                <div class="col-12 mb-5">
                    <div class="sem-posts">
                        <div class="text-sem">
                            <span class="titulo-sem">Mensagem</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">

                    <div class="row content-jogador mx-2 mb-3" style="width: 100%;">
                        <div class="col-12">

                            <div class="row">
                                <?php
                                $from = $message->from;
                                $stringCapaProfile = 'url(' . asset('storage/user/' . $from->nome_foto) . ')';
                                ?>
                                <div class="media">
                                    <div class="miniatura-foto-36" style="background-image: <?= $stringCapaProfile ?>"></div>
                                    <div class="media-body">
                                        <h5 class="m-0">
                                            <a href="/jogador/show/{{ $from->id }}" class="text-dark">
                                                <strong>
                                                    {{ $from->name }}
                                                </strong>
                                            </a>
                                        </h5>
                                        <p class="text-muted mb-0">
                                            <span>{{strftime ('%d/%m/%Y - %R', strtotime($message->sended_at))}}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-1">
                                <div class="col-12 px-0">
                                    <span>
                                        <?= nl2br($message->text) ?>
                                    </span>

                                    <div class="nome-perfil-div mt-2">
                                        <a title="Responder" href="{{ route('mensagens.reply', $message->id) }}" class="ml-0">
                                            <button type="button" class="edit-perfil btn-outline-secondary">
                                                <i class="fe-send"></i>
                                            </button>
                                        </a>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection