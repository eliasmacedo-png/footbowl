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
                            <span class="titulo-sem">Responder Mensagem</span>
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($msg))
            <div class="row">
                <div class="col-12 mb-5">
                    <div class="alert alert-{{ $type }}">{{ $msg }}</div>
                </div>
            </div>
            @endif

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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form method="post" action="{{ route('mensagens.answer', $message->id) }}">
                @csrf
                @method('POST')

                <div class="row">
                    <div class="col-12">
                        <div class="pl-2 pr-4 mb-3" style="width: 100%;">
                            <div class="card-box text-center" style="position: relative;">
                                <div class="content-perfil" style="margin: auto; padding: 3px;">

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <textarea id="text" class="form-control" name="text" rows="7" maxlength="500" placeholder="Digite aqui a sua resposta para {{ $from->name }}!"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-9"></div>
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                <input type="hidden" class="userId" name="userId" value="{{$from->id}}">
                                                <input type="hidden" class="messageId" name="messageId" value="{{$message->id}}">


                                                <button type="submit" class="btn btn-block btn-success">Enviar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection