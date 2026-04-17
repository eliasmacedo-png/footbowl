<!-- MODAL DE CADASTRO DE TORNEIOS -->
@extends('layouts.master') @section('modal')
@foreach($posts as $post)
@php
if(get_class($post) == 'App\Jogo'){ continue; }
if($post->isShared) {
$post = App\Post::find( App\Share::where('post_id', $post->id)->value('old_post_id') ) ;
}
setlocale(LC_ALL, 'pt_BR.utf-8');
@endphp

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
                            <?php $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->nome_foto) . ')'; ?>
                            <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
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
                        <img  id="img-gallery-feed" src="{{ asset('storage/multimidia/' . $multimidia->nome_arquivo ) }}" alt="post-img" class="rounded" height="60" />
                        @else
                        <div class="col link-feed">
                            <video controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="col img-fluid border-0"></video>
                        </div>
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
@endforeach

<!-- MODAL EDITAR FOTO -->
@if($user == Auth::user())

<div id="modal-trocar-foto" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Alterar foto</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <form id="form-editable-image" action="{{ route('user.alteraFoto') }}" method="post" enctype="multipart/form-data" class="dropzone" style="border: none; margin: 0; border-radius: 0;">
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
@endif
<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

<!-- INICIO CONTENT TORNEIO -->
@section('content')
<script type="text/javascript">
    function seguirUsuario(acaoClass, torneioId, element) {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';

        let seguido_id = torneioId;

        let seguidoTipo = 'user';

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
                        element.children('i').remove();
                        element.append('<i class="fe-user-check"></i>');
                    } else {
                        acaoClass.val('follow');
                        element.children('i').remove();
                        element.append('<i class="fe-user-x"></i>');
                    }
                }
            })
        });
    }

    document.addEventListener("DOMContentLoaded", function(event) {
        notification()

        $(".video-miniatura").on('play', function(e) {
            e.target.style.objectFit = 'contain';
        })

        $(".btn-seguir").on('click', function(e) {
            var acao = $(this).closest('div').find('.acao')
            var id = $(this).closest('div').find('.jogadorId').val()
            var element = $(this)
            seguirUsuario(acao, id, element)
        })

        $('.img-gallery-feed').magnificPopup({
            type: 'inline',
            midClick: true // Allow opening popup on middle mouse click. Always set it to true if you don't provide alternative source in href.
        })

        $('.btn-like').on('click', function(e) {

            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let post_id = $(this).data("post");
            let jogo_id = $(this).data("jogo");

            let button = e.target;
            if (e.target.tagName != 'BUTTON')
                button = e.target.parentElement;

            if (button.value == 'like') {
                like(button, baseurl, post_id, jogo_id);
            } else {
                dislike(button, baseurl, post_id, jogo_id);
            }

            $(this).toggleClass('text-muted');
            $(this).toggleClass('text-danger');
            $(this).find('i').toggleClass('mdi-heart');
            $(this).find('i').toggleClass('mdi-heart-outline');


        });

        $('video.link-feed').on('play', function(e) {

            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let video_id = $(this).data("id");

            setTimeout(view(e.target, baseurl, video_id), 5000);
        })

        $('#file-input').on("change", function() {
            const fileInput = document.getElementById("file-input");
            const divPrevias = document.getElementById("div-previas");

            const _validFileExtensions = [".jpg", ".jpeg", ".gif", ".png", ".mp4"];

            var $preview = $('#div-previas').empty();
            if (this.files && ValidateSingleInput(fileInput))
                $.each(this.files, readAndPreview);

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
        });

    });

    function alteraViewJogos(view) {
        switch (view) {
            case 'postagens':
                if (document.getElementById('postagens'))
                    document.getElementById('postagens').style.display = 'block'
                if (document.getElementById('table-jogos'))
                    document.getElementById('table-jogos').style.display = 'none'
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'none'
                if (document.getElementById('table-alta'))
                    document.getElementById('table-alta').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('table-stats'))
                    document.getElementById('table-stats').style.display = 'none'
                if (document.getElementById('postagens-pane'))
                    document.getElementById('postagens-pane').classList.add("menu-item-selected");
                if (document.getElementById('jogos-pane'))
                    document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('alta-pane'))
                    document.getElementById('alta-pane').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane'))
                    document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane'))
                    document.getElementById('videos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('stats-pane'))
                    document.getElementById('stats-pane').classList.remove("menu-item-selected");
                break;
            case 'jogos':
                if (document.getElementById('table-jogos'))
                    document.getElementById('table-jogos').style.display = 'block'
                if (document.getElementById('postagens'))
                    document.getElementById('postagens').style.display = 'none'
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'none'
                if (document.getElementById('table-alta'))
                    document.getElementById('table-alta').style.display = 'none'
                if (document.getElementById('jogos-pane'))
                    document.getElementById('jogos-pane').classList.add("menu-item-selected");
                if (document.getElementById('postagens-pane'))
                    document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('alta-pane'))
                    document.getElementById('alta-pane').classList.remove("menu-item-selected");
                break;
            case 'torneios':
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'block'
                if (document.getElementById('table-jogos'))
                    document.getElementById('table-jogos').style.display = 'none'
                if (document.getElementById('postagens'))
                    document.getElementById('postagens').style.display = 'none'
                if (document.getElementById('table-alta'))
                    document.getElementById('table-alta').style.display = 'none'
                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.add("menu-item-selected");
                if (document.getElementById('postagens-pane'))
                    document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                if (document.getElementById('jogos-pane'))
                    document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('alta-pane'))
                    document.getElementById('alta-pane').classList.remove("menu-item-selected");
                break;
            case 'alta':
                if (document.getElementById('table-alta'))
                    document.getElementById('table-alta').style.display = 'block'
                if (document.getElementById('table-jogos'))
                    document.getElementById('table-jogos').style.display = 'none'
                if (document.getElementById('postagens'))
                    document.getElementById('postagens').style.display = 'none'
                if (document.getElementById('table-torneios'))
                    document.getElementById('table-torneios').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('alta-pane'))
                    document.getElementById('alta-pane').classList.add("menu-item-selected");
                if (document.getElementById('postagens-pane'))
                    document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                if (document.getElementById('jogos-pane'))
                    document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('torneios-pane'))
                    document.getElementById('torneios-pane').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane'))
                    document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane'))
                    document.getElementById('videos-pane').classList.remove("menu-item-selected");
                break;
            case 'fotos':
                if (document.getElementById('table-alta'))
                    document.getElementById('table-alta').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'block'
                if (document.getElementById('postagens'))
                    document.getElementById('postagens').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('alta-pane'))
                    document.getElementById('alta-pane').classList.remove("menu-item-selected");
                if (document.getElementById('postagens-pane'))
                    document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane'))
                    document.getElementById('fotos-pane').classList.add("menu-item-selected");
                if (document.getElementById('videos-pane'))
                    document.getElementById('videos-pane').classList.remove("menu-item-selected");
                break;
            case 'videos':
                if (document.getElementById('table-alta'))
                    document.getElementById('table-alta').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('postagens'))
                    document.getElementById('postagens').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'block'
                if (document.getElementById('alta-pane'))
                    document.getElementById('alta-pane').classList.remove("menu-item-selected");
                if (document.getElementById('postagens-pane'))
                    document.getElementById('postagens-pane').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane'))
                    document.getElementById('fotos-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane'))
                    document.getElementById('videos-pane').classList.add("menu-item-selected");
                break;
            case 'stats':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'none'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('table-stats'))
                    document.getElementById('table-stats').style.display = 'block'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('stats-pane'))
                    document.getElementById('stats-pane').classList.add("menu-item-selected");
                break;
        }
    }

    function alteraViewFeed(view) {
        switch (view) {
            case 'feed':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'block'
                if (document.getElementById('table-stats'))
                    document.getElementById('table-stats').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'none'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.add("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('stats-pane'))
                    document.getElementById('stats-pane').classList.remove("menu-item-selected");
                break;
            case 'seguindo':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'block'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.add("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.remove("menu-item-selected");
                break;
            case 'seguidores':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'none'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'block'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.add("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.remove("menu-item-selected");
                break;
            case 'videos':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'none'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'block'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.add("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.remove("menu-item-selected");
                break;
            case 'fotos':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'none'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'block'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'block'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.add("menu-item-selected");
                break;
            case 'stats':
                if (document.getElementById('posts-feed'))
                    document.getElementById('posts-feed').style.display = 'none'
                if (document.getElementById('table-seguindo'))
                    document.getElementById('table-seguindo').style.display = 'none'
                if (document.getElementById('table-seguidores'))
                    document.getElementById('table-seguidores').style.display = 'none'
                if (document.getElementById('table-videos'))
                    document.getElementById('table-videos').style.display = 'none'
                if (document.getElementById('table-fotos'))
                    document.getElementById('table-fotos').style.display = 'none'
                if (document.getElementById('table-stats'))
                    document.getElementById('table-stats').style.display = 'block'
                if (document.getElementById('feed-pane'))
                    document.getElementById('feed-pane').classList.remove("menu-item-selected");
                if (document.getElementById('stats-pane'))
                    document.getElementById('stats-pane').classList.add("menu-item-selected");
                if (document.getElementById('seguido-pane'))
                    document.getElementById('seguido-pane').classList.remove("menu-item-selected");
                if (document.getElementById('seguidores-pane'))
                    document.getElementById('seguidores-pane').classList.remove("menu-item-selected");
                if (document.getElementById('videos-pane-resp'))
                    document.getElementById('videos-pane-resp').classList.remove("menu-item-selected");
                if (document.getElementById('fotos-pane-resp'))
                    document.getElementById('fotos-pane-resp').classList.remove("menu-item-selected");
                break;
        }
    }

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

    function notification() {
        let baseurl = window.location.protocol + '//' + window.location.host + '/';
        $(function() {
            $.ajax({
                type: 'PUT',
                url: baseurl + 'notification',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                error: function(response) {
                    console.log("Erro:\n" + response);
                },
                success: function(response) {}
            })
        })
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

<div class="content-page" id="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
            <!-- start Conteúdo -->
            <div class="row">
                <div class="col-12">
                    <div class="col-12 header-feed" style="justify-content: flex-start; margin-bottom: 0;">
                        <?php

                        use Illuminate\Support\Facades\Auth;

                        $stringCapaProfile = 'url(' . asset('storage/user/' . $user->nome_foto) . ')'
                        ?>
                        <style>
                            .nome-perfil-div span {
                                line-height: 37px;
                            }

                            @media (max-width: 576px) {
                                .nome-perfil-div span {
                                    max-width: 100%;
                                }
                            }
                        </style>
                        <div class="col-4" style="display: flex; justify-content: center;">
                            <div class="foto-perfil-div col-12" style="max-width: 175px;">
                                <div class="foto-perfil-feed-div">
                                    <div class="foto-perfil-feed" style="background-image: <?php echo ($stringCapaProfile); ?>">
                                        @if($user == Auth::user())
                                        <div class="editar-foto-btn" data-toggle="modal" data-target="#modal-trocar-foto">
                                            <i class="mdi mdi-camera"></i>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="infos-perfil-div col-8" style="display: flex; align-items: flex-start; padding-left: 6px;">
                            <div class="col-12" style="padding: 0; margin: 0 auto;">
                                <div class="col-12 nome-perfil-div">
                                    <span class="nome-perfil" title="{{$user->name}}" style="margin-top: 8px; font-size: 34px;max-width: 100%;">{{$user->name}}</span>
                                    @if($user == Auth::user())
                                    <a href="/conta">
                                        <button class="edit-perfil">
                                            <i class=" mdi mdi-pencil"></i>
                                        </button>
                                    </a>
                                    @else
                                    <div class="button-seguir" id="div-seguir-1" style="width: fit-content; margin-left: 20px; padding-top: 14px;">
                                        @if(Auth::user() && $user->isFollowed())
                                        <input type="hidden" class="acao" value="unfollow">
                                        <input type="hidden" class="jogadorId" value="{{$user->id}}">
                                        <button id="btn-follow-responsive" type="button" class="edit-perfil btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
                                        @else
                                        <input type="hidden" class="acao" value="follow">
                                        <input type="hidden" class="jogadorId" value="{{$user->id}}">
                                        <button id="btn-follow-responsive" type="button" class="edit-perfil btn-outline-secondary btn-seguir btn-garantia"><i class="fe-user-x"></i></button>
                                        @endif

                                        <a title="Escrever Mensagem" href="{{ route('mensagens.compose', $user->id) }}">
                                            <button type="button" class="edit-perfil btn-outline-secondary">
                                                <i class="fe-message-square"></i>
                                            </button>
                                        </a>

                                    </div>
                                    @endif
                                </div>
                                @php
                                $gols = $user->gol->count();
                                $varGols = $gols == 1 ? ' gol' : ' gols';
                                $seg = $user->follow->count();
                                $varSegs = $seg == 1 ? ' seguidor' : ' seguidores';
                                $jogos = $user->qtde_jogos;
                                $varJogos = $jogos == 1 ? ' jogo' : ' jogos';
                                $seguindo = $user->following->count();
                                @endphp
                                <ul class="col-12 metricas-perfil-div" style="margin: 0;     padding-top: 16px;">
                                    <?php /*
                                      <li class="metrica-row">
                                      <span class="num-metricas">{{$jogos}}</span> {{$varJogos}}
                                      </li>
                                      <li class="metrica-row">
                                      <span class="num-metricas">{{$gols}}</span> {{$varGols}}
                                      </li>
                                     */ ?>
                                    <li class="metrica-row" style="    font-size: 1.2em;    font-weight: 300;    margin-right: 40px;">
                                        <span class="num-metricas">{{$seg}}</span> {{$varSegs}}
                                    </li>
                                    <li class="metrica-row" style="font-size: 1.2em;font-weight: 300;margin-right: 40px;">
                                        <span class="num-metricas">{{$seguindo}}</span> seguindo
                                    </li>

                                </ul>
                                <ul class="col-12 metricas-perfil-div" style="margin: 0;padding-top: 16px;">
                                    <li class="metrica-row">
                                        <div class="button-seguir" id="div-seguir-2" style="display: none;">
                                            @if(Auth::user() && $user->isFollowed())
                                            <input type="hidden" class="acao" value="unfollow">
                                            <input type="hidden" class="jogadorId" value="{{$user->id}}">
                                            <button id="btn-follow-responsive" type="button" class="edit-perfil btn-outline-secondary btn-seguir" style="width: 100%; padding: 1px 8px !important; border-radius: 0.25rem;"><i class="fe-user-check"></i></button>
                                            @else
                                            <input type="hidden" class="acao" value="follow">
                                            <input type="hidden" class="jogadorId" value="{{$user->id}}">
                                            <button id="btn-follow-responsive" type="button" class="edit-perfil btn-outline-secondary btn-seguir btn-garantia" style="width: 100%;padding: 1px 8px !important; border-radius: 0.25rem;"><i class="fe-user-x"></i></button>
                                            @endif
                                        </div>
                                    </li>

                                    <li class="metrica-row" style="width: 40% !important;">
                                        <div class="button-seguir" id="div-seguir-2" style="width: 100%; margin-left: 20px; padding-top: 14px; display: none;">
                                            <a title="Escrever Mensagem" href="{{ route('mensagens.compose', $user->id) }}" style="width: 100%;">
                                                <button type="button" class="edit-perfil btn-outline-secondary" style="width: 100%;padding: 1px 8px !important; border-radius: 0.25rem;">
                                                    <i class="fe-message-square"></i>
                                                </button>
                                            </a>
                                        </div>
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12" style="display: flex; flex-wrap: wrap;">
                    <div class="col-12 col-md-4 times-torneios " id="stats-table-desktop" style="padding-left: 0; margin-top: 53px;">
                        <div class="col-12" style="display: flex; padding: 0;">
                            <div class="col-6" style="display: flex; flex-wrap: wrap; padding-right:0; padding-left: 0;">
                                <div class="card-box col-12 card-jog-2 card-jog" style="max-width: 91.3%">
                                    <span class="card-jog-text" style="font-size: 0.9em;padding-bottom: 5px;border-bottom: 1px solid #6c757d;margin-bottom: 5px;width: 100%;"><b>Dados pessoais</b></span>
                                    <span class="card-jog-text" style="margin-top:15px!important">Posição: {{$user->posicao ??  '?'}}</span>
                                    <span class="card-jog-text">Camisa: {{$user->timeJogador->whereIn('status', [1,2,5,6])->first() ? $user->timeJogador->whereIn('status', [1,2,5,6])->first()->numero : '?'}}</span>
                                    <span class="card-jog-text">Idade: {{$user->idade ? $user->idade.' anos' : '?'}}</span>
                                    <span class="card-jog-text">Peso: {{$user->peso ? $user->peso.'kg' : '?'}}</span>
                                    <span class="card-jog-text">Altura: {{ $user->altura ? ($user->altura/100).'m' : '?'}}</span>
                                </div>
                            </div>
                            <div class="col-6" style="display: flex; flex-wrap: wrap; height: fit-content;  padding:0;">
                                <div class="card-box col-12 card-jog">
                                    <span class="card-jog-title" style="font-weight: bold;">{{$user->qtde_jogos}}</span>
                                    <span class="card-jog-text">Jogos</span>
                                </div>
                                <div class="card-box col-12 card-jog">
                                    <span class="card-jog-title" style="font-weight: bold;">{{$gols}}</span>
                                    <span class="card-jog-text">Gols</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12" style="display: flex; flex-wrap: wrap; height: fit-content; justify-content: space-between; padding: 0;">
                            <div class="card-box col-12 col-md-4 card-jog" style="margin-bottom: 4.15%; margin-right: 0 !important; max-width: 31%;">
                                <span class="card-jog-title" style="font-weight: bold;">{{$torneios->count()}}</span>
                                <span class="card-jog-text">Torneios disputados</span>
                            </div>
                            <div class="card-box col-12 col-md-4 card-jog" style="margin-bottom: 4.15%; margin-right: 0 !important; max-width: 31%;">
                                <span class="card-jog-title" style="font-weight: bold;">{{$defesas->count()}}</span>
                                <span class="card-jog-text">Defesas</span>
                            </div>
                            <div class="card-box col-12 col-md-4 card-jog" style="margin-bottom: 4.15%; margin-right: 0 !important; max-width: 31%;">
                                <span class="card-jog-title" style="font-weight: bold;">{{$assists->count()}}</span>
                                <span class="card-jog-text">Assistências</span>
                            </div>
                        </div>
                        <div class="col-12" style="display: flex; flex-wrap: wrap; height: fit-content; justify-content: space-between; padding: 0;">
                            <div class="card-box col-12 col-md-4 card-jog" style="margin-right: 0 !important; max-width: 31%;">
                                <span class="card-jog-title" style="font-weight: bold;">{{$yellows->count()}}</span>
                                <span class="card-jog-text">Cartões amarelos</span>
                            </div>
                            <div class="card-box col-12 col-md-4 card-jog" style="margin-right: 0 !important; max-width: 31%;">
                                <span class="card-jog-title" style="font-weight: bold;">{{$reds->count()}}</span>
                                <span class="card-jog-text">Cartões vermelhos</span>
                            </div>
                            <div class="card-box col-12 col-md-4 card-jog" style="margin-right: 0 !important; max-width: 31%;">
                                @if($timeUser)
                                <a href="{{ route('home', $timeUser->id) }}">
                                    <div>
                                        <img  src="{{asset('storage/user/'.$timeUser->nome_foto)}}" alt="" style=" width: 85%; margin-bottom: 2%;">
                                    </div>
                                </a>
                                <span class="card-jog-text">{{$timeUser->name}}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 times-torneios-dois times-torneios " style="padding-left: 0; display: none; ">
                        <div class="col-12" style="display: flex; flex-wrap: wrap; height: fit-content;">
                            <div class="card-box col-12 card-jog-2 card-jog">
                                <div class="col-12" style="max-height: fit-content;">
                                    <span class="card-jog-text" style="font-size: 0.9em; margin-bottom: 3px;"><b>Dados pessoais</b></span>
                                </div>
                                <div class="col-12" style="max-height: min-content;">
                                    <span class="card-jog-text">Posição: Atacante - </span>
                                    <span class="card-jog-text">Camisa: 10 - </span>
                                    <span class="card-jog-text">Idade: 27 - </span>
                                    <span class="card-jog-text">Peso: 87kg - </span>
                                    <span class="card-jog-text">Altura: 1.8m</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">6</span>
                            <span class="card-jog-text">Jogos</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">24</span>
                            <span class="card-jog-text">Gols</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">1</span>
                            <span class="card-jog-text">Torneios em disputa</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">1</span>
                            <span class="card-jog-text">Torneios disputados</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">1</span>
                            <span class="card-jog-text">Cartões amarelos</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">2</span>
                            <span class="card-jog-text">Cartões vermelhos</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">2</span>
                            <span class="card-jog-text">Defesas</span>
                        </div>
                        <div class="card-box col-6 col-md-5 card-jog">
                            <span class="card-jog-title">1</span>
                            <span class="card-jog-text">Assistências</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-8 feed-principal">
                        @if (count($errors) > 0)
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <strong>Ouve um erro.</strong>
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
                        <style>
                            @media (max-width: 576px) {
                                #div-seguir-2 {
                                    display: flex !important;
                                }

                                #div-seguir-1 {
                                    display: none !important;
                                }

                                .metricas-perfil-div {
                                    display: flex !important;
                                    padding-top: 0px !important;
                                }

                                .nome-perfil-div {
                                    flex-wrap: nowrap;
                                }

                                .metrica-row {
                                    font-size: 14px !important;
                                    text-align: center !important;
                                    width: 40% !important;
                                    margin: 0 !important;
                                }

                                .metrica-row:last-child {
                                    width: 20% !important;
                                }
                            }

                            @media (max-width: 768px) {
                                .times-torneios {
                                    display: flex !important;
                                    display: flex !important;
                                    margin-top: 0px !important;
                                    flex-wrap: wrap;
                                    padding-right: 0;
                                }

                                .times-torneios-dois {
                                    display: none !important;
                                }
                            }

                            .menu-opc-pq {
                                width: 100%;
                                min-width: fit-content;
                            }

                            .menu-opc-pq span {
                                margin: 8px 0 6px 0;
                            }
                        </style>
                        <div class="{{$user != Auth::user() ? 'item-responsivo' : ''}}" style="width: 100%; display: flex; justify-content: center; min-width: 280px; max-width: 630px; margin: auto; margin-bottom: 8px; border-bottom: 1px solid #E1E6EB; overflow-x: auto;">
                            <div class="menu-capa-item menu-opc-pq menu-item-selected" onclick="alteraViewJogos('postagens')" id="postagens-pane"><span>Postagens</span></div>
                            @if($user == Auth::user())
                            <div class="menu-capa-item menu-opc-pq " onclick="alteraViewJogos('jogos')" id="jogos-pane"><span>Jogos</span></div>
                            <div class="menu-capa-item menu-opc-pq" onclick="alteraViewJogos('torneios')" id="torneios-pane"><span>Torneios</span></div>
                            @else
                            <div class="menu-capa-item menu-opc-pq " onclick="alteraViewJogos('fotos')" id="fotos-pane"><span>Fotos</span></div>
                            <div class="menu-capa-item menu-opc-pq" onclick="alteraViewJogos('videos')" id="videos-pane"><span>Videos</span></div>
                            @endif
                        </div>
                        <div class="tab-pane show active card-box" id="postagens">
                            @if($user == Auth::user())
                            <form action="{{ route('posts.store') }}" method="POST" class="comment-area-box mt-2 mb-3 card-box" enctype="multipart/form-data" id="novo-post">
                                {!! csrf_field() !!}
                                <span class="escreva-alguma-coisa">
                                    <div class="miniatura-foto-div">
                                        <div class="miniatura-foto" style="background-image: <?php echo ($stringCapaProfile); ?>"></div>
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
                            </form>
                            <!-- end comment box -->
                            @endif

                            <div class="menu-options-responsive {{$user != Auth::user() ? 'item-responsivo-margin' : ''}}">
                                <div class="menu-capa-item  menu-opc-pq  menu-item-selected" onclick="alteraViewFeed('feed')" id="feed-pane"><span>Feed</span></div>
                                <div class="menu-capa-item  menu-opc-pq" onclick="alteraViewFeed('fotos')" id="fotos-pane-resp"><span>Fotos</span></div>
                                <div class="menu-capa-item menu-opc-pq" onclick="alteraViewFeed('videos')" id="videos-pane-resp"><span>Videos</span></div>
                                <div class="menu-capa-item menu-opc-pq" onclick="alteraViewFeed('stats')" id="stats-pane"><span>Estatísticas</span></div>
                            </div>
                            <div id="posts-feed">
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
                                    @if(get_class($post)== 'App\Post')
                                    <div class="media">
                                        @if(get_class($post)== 'App\Post')
                                        <?php
                                        if ($post->responsavel->tipo == 'time') {
                                            $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->timeFantasma->nome_foto) . ')';
                                        ?>
                                            <div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div>
                                        <?php
                                        } else {
                                            $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->nome_foto) . ')';
                                        ?>
                                            <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>">
                                            </div><?php } ?>
                                        @else
                                        <img  class="mr-2 avatar-sm" src="{{ asset('storage/user/' . $post->time->nome_foto) }}" alt="User image">
                                        @endif
                                        <div class="media-body">
                                            @if($newPost->isShared)
                                            <h5 class="m-0">
                                                {{ $newPost->responsavel->name }} - Compartilhou o post de <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                            </h5>
                                            @else
                                            <h5 class="m-0">
                                                @if(get_class($post)== 'App\Post')
                                                <a href="/jogador/show/{{$post->responsavel->id}}"> {{ $post->responsavel->name }}</a>
                                                @else
                                                <a href="/home/{{ $post->time->id }}"> {{ $post->time->name }} </a>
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
                                        @if(Auth::user() && $post->responsavel->id == Auth::user()->id)
                                        <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="form-excluir-post">
                                            @csrf
                                            {{ method_field('DELETE') }}
                                            <button type="submit" href="#" class="excluir-btn" title="Excluir o post">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                    @endif
                                    @if($post->descricao)
                                    <p>{{ $post->descricao }}</p>
                                    @endif

                                    @if(get_class($post) == 'App\Jogo')
                                    <div class="match-header">
                                        @if($post->torneio)
                                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0">
                                            <div class="nome-torneio">
                                                <a href="/torneios/{{ $post->torneio->id }}">
                                                    <div class="content-torneio">
                                                        <div class="brasao-torneio" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $post->torneio->nome_foto) . ')'); ?>;"></div>
                                                        {{$post->torneio->nome}}
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                            <a class="time-header" href="{{ route('home', $post->time->id) }}">
                                                <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time->nome_foto) . ')'); ?>;"></div>
                                                <div class="nome-time-header">
                                                    <h4>{{$post->time->name}}</h4>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                            <div class="score-horario"><span>{{substr($post->horario, 0, 5)}}</span></div>
                                            <div class="score-main"><span>{{$post->time_gols . '-' . $post->time_desafiado_gols}}</span></div>
                                            <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($post->data))}}</span></div>
                                        </div>
                                        <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                            <a class="time-header" href="{{ route('home', $post->time_desafiado->id) }}">
                                                <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                                <div class="nome-time-header">
                                                    <h4>{{$post->time_desafiado->name}}</h4>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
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
                                            <div class="col link-feed">
                                                <video controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="col img-feed-fluid link-feed video-miniatura" style="object-fit: cover;"></video>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    <div class="post-user-comment-box">
                                        <div class="comments-area-scroll">
                                            @foreach($post->comment as $comment)
                                            <div class="media ml-2 mb-3">
                                                <?php $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')'; ?>
                                                <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                                <div class="media-body">
                                                    <h5 class="mt-0"><a href="/jogador/show/{{ $comment->responsavel->id }}">{{ $comment->responsavel->name }}</a><small class="text-muted">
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
                                        @if(Auth::user())
                                        <form action="{{ route('comments.store') }}" method="POST">
                                            {!! csrf_field() !!}
                                            @if(get_class($post) == 'App\Jogo')
                                            <input type="hidden" name="jogo_id" value="{{ $post->id }}">
                                            @else
                                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                                            @endif
                                            <div class="media mt-2">
                                                <a class="pr-2" href="#">
                                                    <?php $stringFoto = 'url(' . asset('storage/user/' . Illuminate\Support\Facades\Auth::user()->nome_foto) . ')'; ?>
                                                    <div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                                </a>
                                                <div class="media-body">
                                                    <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                            </div>
                                        </form>
                                        @endif
                                    </div>

                                    @if(Auth::user())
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
                                @if($contPost == 3)
                                @if($torneiosRecentes->count() > 0)
                                <div id="times-proximos-mobile" style="display: none;">
                                    <div class="col-12" style="margin-bottom: 12px;">
                                        <th class="titulo-table-jogos">
                                            <div>Torneios próximos</div>
                                        </th>
                                    </div>
                                    <div class="col-12" style="display: flex;width: 100%;overflow-x: auto;">

                                        @foreach($torneiosRecentes as $torneioForeach)
                                        <tr class="line-table-jogo">
                                            <td class="time-table-jogo">
                                                <div class="content-time-table-jogo carrossel-times card-box">
                                                    @if($torneioForeach->nome_foto)
                                                    <div class="foto-time-table-jogo foto-carrossel-time" style="border-radius: 100rem; background-image: <?php echo ('url(' . asset('storage/torneio/' . $torneioForeach->nome_foto) . ')'); ?>"></div>
                                                    @else
                                                    <div class="foto-time-table-jogo foto-carrossel-time" style="border-radius:100rem;background-image: <?php echo ('url(' . asset('storage/user/default-user.png') . ')'); ?>"></div>
                                                    @endif
                                                    <a href="{{route('torneios.show', $torneioForeach->id)}}">
                                                        <span> {{$torneioForeach->nome}}</span>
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
                            </div>
                        </div> <!-- end postagens -->
                        <div class="tab-pane show active card-box" id="table-stats" style="display: none;">
                            <div class="col-12 col-md-4 times-torneios " id="stats-table-mobile" style="padding-left: 0; margin-top: 53px;">
                                <div class="col-12" style="display: flex; padding: 0;">
                                    <div class="col-6" style="display: flex; flex-wrap: wrap; padding-right:0; padding-left: 0;">
                                        <div class="card-box col-12 card-jog-2 card-jog" style="max-width: 91.3%">
                                            <span class="card-jog-text" style="font-size: 0.9em;padding-bottom: 5px;border-bottom: 1px solid #6c757d;margin-bottom: 5px;width: 100%;"><b>Dados pessoais</b></span>
                                            <span class="card-jog-text" style="margin-top:15px!important">Posição: {{$user->posicao ??  '?'}}</span>
                                            <span class="card-jog-text">Camisa: {{$user->timeJogador->whereIn('status', [1,2,5,6])->first() ? $user->timeJogador->whereIn('status', [1,2,5,6])->first()->numero : '?'}}</span>
                                            <span class="card-jog-text">Idade: {{$user->idade ? $user->idade.' anos' : '?'}}</span>
                                            <span class="card-jog-text">Peso: {{$user->peso ? $user->peso.'kg' : '?'}}</span>
                                            <span class="card-jog-text">Altura: {{ $user->altura ? ($user->altura/100).'m' : '?'}}</span>
                                        </div>
                                    </div>
                                    <div class="col-6" style="display: flex; flex-wrap: wrap; height: fit-content;  padding:0;">
                                        <div class="card-box col-12 card-jog">
                                            <span class="card-jog-title" style="font-weight: bold;">{{$user->qtde_jogos}}</span>
                                            <span class="card-jog-text">Jogos</span>
                                        </div>
                                        <div class="card-box col-12 card-jog">
                                            <span class="card-jog-title" style="font-weight: bold;">{{$gols}}</span>
                                            <span class="card-jog-text">Gols</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12" style="display: flex; flex-wrap: wrap; height: fit-content; justify-content: space-between; padding: 0;">
                                    <div class="card-box col-12 col-md-4 card-jog" style="margin-bottom: 4.15%; margin-right: 0 !important; max-width: 31%;">
                                        <span class="card-jog-title" style="font-weight: bold;">{{$torneios->count()}}</span>
                                        <span class="card-jog-text">Torneios disputados</span>
                                    </div>
                                    <div class="card-box col-12 col-md-4 card-jog" style="margin-bottom: 4.15%; margin-right: 0 !important; max-width: 31%;">
                                        <span class="card-jog-title" style="font-weight: bold;">{{$defesas->count()}}</span>
                                        <span class="card-jog-text">Defesas</span>
                                    </div>
                                    <div class="card-box col-12 col-md-4 card-jog" style="margin-bottom: 4.15%; margin-right: 0 !important; max-width: 31%;">
                                        <span class="card-jog-title" style="font-weight: bold;">{{$assists->count()}}</span>
                                        <span class="card-jog-text">Assistências</span>
                                    </div>
                                </div>
                                <div class="col-12" style="display: flex; flex-wrap: wrap; height: fit-content; justify-content: space-between; padding: 0;">
                                    <div class="card-box col-12 col-md-4 card-jog" style="margin-right: 0 !important; max-width: 31%;">
                                        <span class="card-jog-title" style="font-weight: bold;">{{$yellows->count()}}</span>
                                        <span class="card-jog-text">Cartões amarelos</span>
                                    </div>
                                    <div class="card-box col-12 col-md-4 card-jog" style="margin-right: 0 !important; max-width: 31%;">
                                        <span class="card-jog-title" style="font-weight: bold;">{{$reds->count()}}</span>
                                        <span class="card-jog-text">Cartões vermelhos</span>
                                    </div>
                                    <div class="card-box col-12 col-md-4 card-jog" style="margin-right: 0 !important; max-width: 31%;">
                                        @if($timeUser)
                                        <a href="{{ route('home', $timeUser->id) }}">
                                            <div>
                                                <img  src="{{asset('storage/user/'.$timeUser->nome_foto)}}" alt="" style=" width: 85%; margin-bottom: 2%;">
                                            </div>
                                        </a>
                                        <span class="card-jog-text">{{$timeUser->name}}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        @if($user == Auth::user())
                        <div class="tab-pane show active card-box" id="table-jogos" style="display: none;">
                            <!-- Story Box-->
                            @if($postJogos->count() > 0)
                            @foreach($postJogos as $post)
                            @php
                            $newPost = $post;
                            if($post->isShared) {
                            $post = App\Post::find( App\Share::where('post_id', $post->id)->value('old_post_id') ) ;
                            }
                            @endphp
                            <div class="border border-light p-2 mb-3">
                                <div class="media">
                                    <img  class="mr-2 avatar-sm" src="{{ asset('storage/user/' . $post->time->nome_foto) }}" alt="User image">
                                    <div class="media-body">
                                        @if($newPost->isShared)
                                        <h5 class="m-0">
                                            {{ $newPost->responsavel->name }} - Compartilhou o post de <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                        </h5>
                                        @else
                                        <h5 class="m-0">
                                            @if(get_class($post)== 'App\Post')
                                            <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                            @else
                                            <a href="/home/{{ $post->time->id }}"> {{ $post->time->name }} </a>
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
                                </div>
                                @if(get_class($post) == 'App\Jogo')
                                <div class="match-header">
                                    @if($post->torneio)
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0">
                                        <div class="nome-torneio">
                                            <a href="/torneios/{{ $post->torneio->id }}">
                                                <div class="content-torneio">
                                                    <div class="brasao-torneio" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $post->torneio->nome_foto) . ')'); ?>;"></div>
                                                    {{$post->torneio->nome}}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                        <div class="score-horario"><span>{{substr($post->horario, 0, 5)}}</span></div>
                                        <div class="score-main"><span>{{$post->time_gols . '-' . $post->time_desafiado_gols}}</span></div>
                                        <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($post->data))}}</span></div>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time_desafiado->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time_desafiado->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                </div>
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
                                        <div class="col link-feed">
                                            <video data-id="{{ $multimidia->id }}" controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="img-fluid border-0 col-12 img-feed-fluid link-feed"></video>
                                        </div>
                                        <span>{{ $multimidia->view_count }}</span>&nbsp;<span>views</span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')'; ?>
                                            <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            <div class="media-body">
                                                <h5 class="mt-0"><a href="/jogador/show/{{ $comment->responsavel->id }}">{{ $comment->responsavel->name }}</a><small class="text-muted">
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
                                    @if(Auth::user())
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        @endif
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php $stringFoto = 'url(' . asset('storage/user/' . Illuminate\Support\Facades\Auth::user()->nome_foto) . ')'; ?>
                                                <div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                    </form>
                                    @endif
                                </div>

                                @if(Auth::user())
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
                            </div>
                            @endforeach
                            @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <!--<span class="titulo-sem">Não há novas postagens para você...</span>-->
                                    <span class="subtitulo-sem">Selecione uma cidade em seu perfil para que os jogos locais apareçam aqui!</span>
                                </div>
                            </div>
                            @endif
                        </div> <!-- end table-jogos -->
                        <div class="tab-pane show active card-box" id="table-torneios" style="display: none;">
                            <!-- Story Box-->
                            @if($postTorneios->count() > 0)
                            @foreach($postTorneios as $post)
                            @php
                            $newPost = $post;
                            if($post->isShared) {
                            $post = App\Post::find( App\Share::where('post_id', $post->id)->value('old_post_id') ) ;
                            }
                            @endphp
                            <div class="border border-light p-2 mb-3">
                                <div class="media">
                                    <img  class="mr-2 avatar-sm" src="{{ asset('storage/user/' . $post->time->nome_foto) }}" alt="User image">
                                    <div class="media-body">
                                        @if($newPost->isShared)
                                        <h5 class="m-0">
                                            {{ $newPost->responsavel->name }} - Compartilhou o post de <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                        </h5>
                                        @else
                                        <h5 class="m-0">
                                            @if(get_class($post)== 'App\Post')
                                            <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                            @else
                                            <a href="/jogador/show/{{ $post->time->id }}"> {{ $post->time->name }} </a>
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
                                </div>
                                <div class="match-header">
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
                                        <a class="time-header" href="{{ route('home', $post->time->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                        <div class="score-horario"><span>{{substr($post->horario, 0, 5)}}</span></div>
                                        <div class="score-main"><span>{{$post->time_gols . '-' . $post->time_desafiado_gols}}</span></div>
                                        <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($post->data))}}</span></div>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time_desafiado->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time_desafiado->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')'; ?>
                                            <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            <div class="media-body">
                                                <h5 class="mt-0"><a href="/jogador/show/{{ $comment->responsavel->id }}">{{ $comment->responsavel->name }}</a><small class="text-muted">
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
                                    @if(Auth::user())
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        @endif
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php $stringFoto = 'url(' . asset('storage/user/' . Illuminate\Support\Facades\Auth::user()->nome_foto) . ')'; ?>
                                                <div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                    </form>
                                    @endif
                                </div>

                                @if(Auth::user())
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
                            </div>
                            @endforeach
                            @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <!--<span class="titulo-sem">Não há novas postagens para você...</span>-->
                                    <span class="subtitulo-sem">Selecione um estado em seu perfil para que os jogos dos torneios locais apareçam aqui!</span>
                                </div>
                            </div>
                            @endif
                        </div> <!-- end table-torneios -->
                        @endif
                        <div class="tab-pane show active card-box" id="table-fotos" style="display: none;">
                            <?php
                            if ($user == Auth::user()) {
                                $fotos = $minhasFotos;
                            }
                            ?>
                            @if($fotos->count() > 0)
                            @foreach($fotos as $foto)
                            <?php $post = $foto->post; ?>
                            <div class="border border-light p-2 mb-3">
                                @if(get_class($post)== 'App\Post')
                                <div class="media">
                                    @if(get_class($post)== 'App\Post')
                                    <?php
                                    if ($post->responsavel->tipo == 'time') {
                                        $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->timeFantasma->nome_foto) . ')';
                                    ?>
                                        <div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div>
                                    <?php
                                    } else {
                                        $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->nome_foto) . ')';
                                    ?>
                                        <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>">
                                        </div><?php } ?>
                                    @else
                                    <img  class="mr-2 avatar-sm" src="{{ asset('storage/user/' . $post->time->nome_foto) }}" alt="User image">
                                    @endif
                                    <div class="media-body">
                                        @if($newPost->isShared)
                                        <h5 class="m-0">
                                            {{ $newPost->responsavel->name }} - Compartilhou o post de <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                        </h5>
                                        @else
                                        <h5 class="m-0">
                                            @if(get_class($post)== 'App\Post')
                                            <a href="/jogador/show/{{$post->responsavel->id}}"> {{ $post->responsavel->name }}</a>
                                            @else
                                            <a href="/home/{{ $post->time->id }}"> {{ $post->time->name }} </a>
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
                                </div>
                                @endif
                                @if($post->descricao)
                                <p>{{ $post->descricao }}</p>
                                @endif

                                @if(get_class($post) == 'App\Jogo')
                                <div class="match-header">
                                    @if($post->torneio)
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0">
                                        <div class="nome-torneio">
                                            <a href="/torneios/{{ $post->torneio->id }}">
                                                <div class="content-torneio">
                                                    <div class="brasao-torneio" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $post->torneio->nome_foto) . ')'); ?>;"></div>
                                                    {{$post->torneio->nome}}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                        <div class="score-horario"><span>{{substr($post->horario, 0, 5)}}</span></div>
                                        <div class="score-main"><span>{{$post->time_gols . '-' . $post->time_desafiado_gols}}</span></div>
                                        <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($post->data))}}</span></div>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time_desafiado->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time_desafiado->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                </div>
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
                                        <div class="col link-feed">
                                            <video controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="img-fluid border-0 col img-feed-fluid link-feed"></video>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')'; ?>
                                            <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            <div class="media-body">
                                                <h5 class="mt-0"><a href="/jogador/show/{{ $comment->responsavel->id }}">{{ $comment->responsavel->name }}</a><small class="text-muted">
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
                                    @if(Auth::user())
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        @endif
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php $stringFoto = 'url(' . asset('storage/user/' . Illuminate\Support\Facades\Auth::user()->nome_foto) . ')'; ?>
                                                <div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                    </form>
                                    @endif
                                </div>

                                @if(Auth::user())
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
                            </div>
                            @endforeach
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
                            @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <!--<span class="titulo-sem">Não há fotos nesse perfil...</span>-->
                                </div>
                            </div>
                            @endif
                        </div> <!-- end table fotos -->
                        <div class="tab-pane show active card-box" id="table-videos" style="display: none;">
                            <?php
                            if ($user == Auth::user()) {
                                $videos = $meusVideos;
                            }
                            ?>
                            @if($videos->count() > 0)
                            @foreach($videos as $foto)
                            <?php $post = $foto->post; ?>
                            <div class="border border-light p-2 mb-3">
                                @if(get_class($post)== 'App\Post')
                                <div class="media">
                                    @if(get_class($post)== 'App\Post')
                                    <?php
                                    if ($post->responsavel->tipo == 'time') {
                                        $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->timeFantasma->nome_foto) . ')';
                                    ?>
                                        <div class="miniatura-foto-36" style="border-radius:0; background-image: <?php echo ($stringFoto); ?>"></div>
                                    <?php
                                    } else {
                                        $stringFoto = 'url(' . asset('storage/user/' . $post->responsavel->nome_foto) . ')';
                                    ?>
                                        <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>">
                                        </div><?php } ?>
                                    @else
                                    <img  class="mr-2 avatar-sm" src="{{ asset('storage/user/' . $post->time->nome_foto) }}" alt="User image">
                                    @endif
                                    <div class="media-body">
                                        @if($newPost->isShared)
                                        <h5 class="m-0">
                                            {{ $newPost->responsavel->name }} - Compartilhou o post de <a href="/jogador/show/{{ $post->responsavel->id }}"> {{ $post->responsavel->name }} </a>
                                        </h5>
                                        @else
                                        <h5 class="m-0">
                                            @if(get_class($post)== 'App\Post')
                                            <a href="/jogador/show/{{$post->responsavel->id}}"> {{ $post->responsavel->name }}</a>
                                            @else
                                            <a href="/home/{{ $post->time->id }}"> {{ $post->time->name }} </a>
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

                                </div>
                                @endif
                                @if($post->descricao)
                                <p>{{ $post->descricao }}</p>
                                @endif

                                @if(get_class($post) == 'App\Jogo')
                                <div class="match-header">
                                    @if($post->torneio)
                                    <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0">
                                        <div class="nome-torneio">
                                            <a href="/torneios/{{ $post->torneio->id }}">
                                                <div class="content-torneio">
                                                    <div class="brasao-torneio" style="background-image: <?php echo ('url(' . asset('storage/torneio/' . $post->torneio->nome_foto) . ')'); ?>;"></div>
                                                    {{$post->torneio->nome}}
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                        <div class="score-horario"><span>{{substr($post->horario, 0, 5)}}</span></div>
                                        <div class="score-main"><span>{{$post->time_gols . '-' . $post->time_desafiado_gols}}</span></div>
                                        <div class="score-data"><span>{{strftime ( '%A, %d de %B', strtotime($post->data))}}</span></div>
                                    </div>
                                    <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                        <a class="time-header" href="{{ route('home', $post->time_desafiado->id) }}">
                                            <div class="foto-time-header" style="background-image: <?php echo ('url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'); ?>;"></div>
                                            <div class="nome-time-header">
                                                <h4>{{$post->time_desafiado->name}}</h4>
                                            </div>
                                        </a>
                                    </div>
                                </div>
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
                                        <div class="col link-feed">
                                            <video controls src="{{ asset('storage/multimidia/'.$multimidia->nome_arquivo) }}" height='300' class="img-fluid border-0 col img-feed-fluid link-feed"></video>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <div class="post-user-comment-box">
                                    <div class="comments-area-scroll">
                                        @foreach($post->comment as $comment)
                                        <div class="media ml-2 mb-3">
                                            <?php $stringFoto = 'url(' . asset('storage/user/' . $comment->responsavel->nome_foto) . ')'; ?>
                                            <div class="miniatura-foto-36" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            <div class="media-body">
                                                <h5 class="mt-0"><a href="/jogador/show/{{ $comment->responsavel->id }}">{{ $comment->responsavel->name }}</a><small class="text-muted">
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

                                    @if(Auth::user())
                                    <form action="{{ route('comments.store') }}" method="POST">
                                        {!! csrf_field() !!}
                                        @if(get_class($post) == 'App\Jogo')
                                        <input type="hidden" name="jogo_id" value="{{ $post->id }}">
                                        @else
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        @endif
                                        <div class="media mt-2">
                                            <a class="pr-2" href="#">
                                                <?php $stringFoto = 'url(' . asset('storage/user/' . Illuminate\Support\Facades\Auth::user()->nome_foto) . ')'; ?>
                                                <div class="miniatura-foto-32" style="background-image: <?php echo ($stringFoto); ?>"></div>
                                            </a>
                                            <div class="media-body">
                                                <input type="text" name="descricao" class="form-control border-0 form-control-sm" placeholder="Adicionar comentário">
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-link text-muted"><i class="mdi mdi-reply"></i> Responder</a>
                                        </div>
                                    </form>
                                    @endif
                                </div>

                                @if(Auth::user())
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
                            </div>
                            @endforeach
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
                            @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <!--<span class="titulo-sem">Não há vídeos nesse perfil...</span>-->
                                </div>
                            </div>
                            @endif
                        </div> <!-- end table videos -->
                        <?php /*
                          <div class="tab-pane show active card-box col-12" id="table-seguidores" style="display: none; padding: 0; display:flex; flex-wrap: wrap; ">
                          @if($followingList->count() > 0)
                          @foreach($followingList as $jogador)
                          @php $jogador = $jogador->seguidor @endphp
                          <div class="col-12 col-md-6 col-lg-4 card-jogador">
                          <div class="content-jogador" style="overflow: hidden">
                          <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>;"></div>
                          <div class="infos-jogador-card">
                          <a href="/jogador/show/{{ $jogador->user_id }}">{{$jogador->name}}</a>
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
                          <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                          <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
                          @else
                          <input type="hidden" class="acao" value="follow">
                          <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                          <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia"><i class="fe-user-x"></i></button>
                          @endif
                          </div>
                          </div>
                          </div>
                          </div>
                          @endforeach
                          @else
                          <div class="sem-posts">
                          <div class="barra-sem"></div>
                          <div class="text-sem">
                          <!--<span class="titulo-sem">Não há seguidores...</span>-->
                          <span class="subtitulo-sem">Seja o primeiro a seguir essa conta!</span>
                          </div>
                          </div>
                          @endif
                          </div>
                          <div class="tab-pane show active card-box col-12" id="table-seguindo" style="display: none; padding: 0; display:flex; flex-wrap: wrap; ">
                          @if($followList->count() > 0)
                          @foreach($followList as $jogador)
                          @php $jogador = $jogador->seguido @endphp
                          <div class="col-12 col-md-6 col-lg-4 card-jogador">
                          <div class="content-jogador" style="overflow: hidden">
                          <div class="foto-jogador-card" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogador->nome_foto) . ')'); ?>;"></div>
                          <div class="infos-jogador-card">
                          <a href="/jogador/show/{{ $jogador->user_id }}">{{$jogador->name}}</a>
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
                          <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                          <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
                          @else
                          <input type="hidden" class="acao" value="follow">
                          <input type="hidden" class="jogadorId" value="{{$jogador->id}}">
                          <button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia">Seguir</button>
                          @endif
                          </div>
                          </div>
                          </div>
                          </div>
                          @endforeach
                          @else
                          <div class="sem-posts">
                          <div class="barra-sem"></div>
                          <div class="text-sem">
                          <!--<span class="titulo-sem">Não há seguidores...</span>-->
                          <span class="subtitulo-sem">Seja o primeiro a seguir essa conta!</span>
                          </div>
                          </div>
                          @endif
                          </div>
                         */ ?>
                    </div> <!-- end card-box-->
                    <script src="jquery-3.4.1.min.js"></script>
                    <script type="text/javascript" src="{{asset('assets/js/simple-sticky-sidebar.js')}}"></script>
                    <script src="{{asset('assets/js/css-element-queries-1.2.1/src/ResizeSensor.js')}}"></script>
                    <script src="{{asset('assets/js/css-element-queries-1.2.1/src/ElementQueries.js')}}"></script>
                    <style>
                        #times-torneios,
                        #times-torneios-2 {
                            will-change: min-height;
                        }

                        #times-torneios-inner,
                        #times-torneios-inner-2 {
                            transform: translate(0, 0);
                            /* For browsers don't support translate3d. */
                            transform: translate3d(0, 0, 0);
                            will-change: position, transform;
                        }

                        #novo-post {
                            background-color: white;
                            border-radius: .25rem;
                            margin-top: 0 !important;
                            z-index: 5;
                            -webkit-box-shadow: 0 1px 4px 0 rgba(0, 0, 0, .1);
                            box-shadow: 0 1px 4px 0 rgba(0, 0, 0, .1);
                            position: absolute;
                            width: 100%;
                        }

                        #postagens {
                            padding: 0 !important;
                        }

                        #posts-feed,
                        #table-fotos,
                        #table-videos {
                            padding: 0.5rem;
                        }

                        @media (max-width: 576px) {
                            .nome-perfil-div span {
                                letter-spacing: 0 !important;
                                font-size: 28px !important;
                            }

                            .button-seguir {
                                margin-left: 0 !important;
                                padding-top: 0px !important;
                            }

                            .header-feed {
                                margin-bottom: 12px !important;
                            }

                            /*#postagens {
                                padding-top: 3.5rem !important;
                                position: relative !important;
                            }

                            .menu-options-responsive {
                                position: absolute !important;
                                top: 15px !important;
                            }

                            #posts-feed,
                            #table-seguindo,
                            #table-seguidores,
                            #table-alta,
                            #table-fotos,
                            #table-videos {
                                padding-top: 151px !important;
                            }*/
                        }
                    </style>
                    <script>
                        document.addEventListener("DOMContentLoaded", function(event) {

                            <?php /* var widthContentPage = (document.getElementById('times-torneios-2').offsetWidth) + "px";
  var widthPostagens = (document.getElementById('postagens').offsetWidth) + "px";
  simpleStickySidebar('#times-torneios-inner', {
  container: '#times-torneios',
  topSpace: 170,
  bottomSpace: 20
  }, false, "right", widthContentPage);
  simpleStickySidebar('#times-torneios-inner-2', {
  container: '#times-torneios-2',
  topSpace: 170,
  bottomSpace: 20
  }, false, "left", widthContentPage);
  <?php if ($user->id == Auth::user()->id) { ?>
  $('#novo-post').width(document.getElementById('postagens').offsetWidth)
  simpleStickySidebar('#novo-post', {
  container: '#postagens',
  topSpace: 170,
  bottomSpace: 20
  }, false, "left", widthPostagens, true);
  <?php } ?>

  new ResizeSensor(jQuery('body'), function() {

  var widthContentPage = (document.getElementById('times-torneios-2').offsetWidth) + "px";
  var widthPostagens = (document.getElementById('postagens').offsetWidth) + "px";
  simpleStickySidebar('#times-torneios-inner', {
  container: '#times-torneios',
  topSpace: 170,
  bottomSpace: 20
  }, true, "right", widthContentPage);
  simpleStickySidebar('#times-torneios-inner-2', {
  container: '#times-torneios-2',
  topSpace: 170,
  bottomSpace: 20
  }, true, "left", widthContentPage)
  <?php if ($user->id == Auth::user()->id) { ?>
  $('#novo-post').width(document.getElementById('postagens').offsetWidth)
  simpleStickySidebar('#novo-post', {
  container: '#postagens',
  topSpace: 170,
  bottomSpace: 20
  }, true, "left", widthPostagens, true);
  <?php } ?>
  });
  new ResizeSensor(jQuery('#left-side-menu'), function() {
  var widthContentPage = (document.getElementById('times-torneios-2').offsetWidth) + "px";
  var widthPostagens = (document.getElementById('postagens').offsetWidth) + "px";
  simpleStickySidebar('#times-torneios-inner', {
  container: '#times-torneios',
  topSpace: 90,
  bottomSpace: 20
  }, true, "right", widthContentPage);
  simpleStickySidebar('#times-torneios-inner-2', {
  container: '#times-torneios-2',
  topSpace: 90,
  bottomSpace: 20
  }, true, "left", widthContentPage)
  <?php if ($user->id == Auth::user()->id) { ?>
  $('#novo-post').width(document.getElementById('postagens').offsetWidth)
  simpleStickySidebar('#novo-post', {
  container: '#postagens',
  topSpace: 90,
  bottomSpace: 20
  }, true, "left", widthPostagens, true);
  <?php } ?>
  }); */ ?>
                        })
                    </script>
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

    .score-div {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    #postagens,
    #table-alta,
    #table-torneios,
    #table-fotos,
    #table-videos {
        max-width: 630px;
        margin: auto;
    }

    #table-jogos {
        max-width: 630px;
        margin: auto;
    }
</style>
@endsection
<!-- FIM CONTENT TORNEIO -->