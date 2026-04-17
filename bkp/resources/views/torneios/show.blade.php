<!-- MODAL DE CADASTRO DE TORNEIOS -->
<?php

use App\Jogo;
use App\TorneioTime;

setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_ALL, 'pt_BR.utf-8');

?>
@extends('layouts.master') @section('modal')
    @if (Auth::user() && $torneio->user_id == Auth::user()->id)
        <div id="modal-trocar-foto" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Alterar foto</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <form id="form-editable-image" action="{{ route('torneios.alteraFoto', $torneio->id) }}" method="post"
                        enctype="multipart/form-data" class="dropzone" style="border: none; margin: 0; border-radius: 0;">
                        @csrf
                        <input type="hidden" value="{{ Auth::user()->id }}" name="idUser">
                        <input type="hidden" value="{{ $torneio->name }}" name="torneio">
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
                            <button type="button" class="btn btn-secondary waves-effect"
                                data-dismiss="modal">Cancelar</button>
                            <button type="button" id="submit-form-button-2"
                                class="btn btn-info waves-effect waves-light hide">Salvar</button>
                            <button type="button" id="submit-form-button-3"
                                class="btn btn-info waves-effect waves-light">Próximo</button>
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
                            if ((value.cidade.id != response.times[indice].cidade.id) || (
                                    index == 0)) {

                                let option = document.createElement('option');
                                option.value = value.id;
                                option.innerHTML = value.name;

                                optgroup.appendChild(option);

                                document.getElementById("select-times-convite").appendChild(
                                    optgroup);
                            } else {
                                let option = document.createElement('option');
                                option.value = value.id;
                                option.innerHTML = value.name;

                                $("#select-times-convite").find('optgroup').last().append(
                                    option);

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
                    if (document.getElementById("proximos"))
                        document.getElementById('proximos').style.display = 'none'
                    if (document.getElementById("jogos-pane"))
                        document.getElementById('jogos-pane').classList.add("menu-item-selected");
                    if (document.getElementById("chaveamento-pane"))
                        document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("corridos-pane"))
                        document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("grupos-pane"))
                        document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("prox-pane"))
                        document.getElementById('prox-pane').classList.remove("menu-item-selected");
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
                    if (document.getElementById("proximos"))
                        document.getElementById('proximos').style.display = 'none'
                    if (document.getElementById("chaveamento-pane"))
                        document.getElementById('chaveamento-pane').classList.add("menu-item-selected");
                    if (document.getElementById("jogos-pane"))
                        document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("grupos-pane"))
                        document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("corridos-pane"))
                        document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("prox-pane"))
                        document.getElementById('prox-pane').classList.remove("menu-item-selected");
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
                    if (document.getElementById("proximos"))
                        document.getElementById('proximos').style.display = 'none'
                    if (document.getElementById("corridos-pane"))
                        document.getElementById('corridos-pane').classList.add("menu-item-selected");
                    if (document.getElementById("jogos-pane"))
                        document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("chaveamento-pane"))
                        document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("grupos-pane"))
                        document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("prox-pane"))
                        document.getElementById('prox-pane').classList.remove("menu-item-selected");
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
                    if (document.getElementById("proximos"))
                        document.getElementById('proximos').style.display = 'none'
                    if (document.getElementById("grupos-pane"))
                        document.getElementById('grupos-pane').classList.add("menu-item-selected");
                    if (document.getElementById("chaveamento-pane"))
                        document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("corridos-pane"))
                        document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("jogos-pane"))
                        document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("prox-pane"))
                        document.getElementById('prox-pane').classList.remove("menu-item-selected");
                    break;
                case 'proximos':
                    if (document.getElementById("grupos"))
                        document.getElementById('grupos').style.display = 'none'
                    if (document.getElementById("chaveamento"))
                        document.getElementById('chaveamento').style.display = 'none'
                    if (document.getElementById("table-jogos"))
                        document.getElementById('table-jogos').style.display = 'none'
                    if (document.getElementById("corridos"))
                        document.getElementById('corridos').style.display = 'none'
                    if (document.getElementById("proximos"))
                        document.getElementById('proximos').style.display = 'flex'
                    if (document.getElementById("grupos-pane"))
                        document.getElementById('grupos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("chaveamento-pane"))
                        document.getElementById('chaveamento-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("corridos-pane"))
                        document.getElementById('corridos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("jogos-pane"))
                        document.getElementById('jogos-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("prox-pane"))
                        document.getElementById('prox-pane').classList.add("menu-item-selected");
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
                    if (document.getElementById("jogos-and-pane"))
                        document.getElementById('jogos-and-pane').classList.add("menu-item-selected");
                    if (document.getElementById("times-and-pane"))
                        document.getElementById('times-and-pane').classList.remove("menu-item-selected");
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
                    if (document.getElementById("jogos-and-pane"))
                        document.getElementById('jogos-and-pane').classList.remove("menu-item-selected");
                    if (document.getElementById("times-and-pane"))
                        document.getElementById('times-and-pane').classList.add("menu-item-selected");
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
                        500: function(data) {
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

        function seguirUsuarioAdm(acaoClass, torneioId, element) {
            let baseurl = window.location.protocol + '//' + window.location.host + '/';

            let seguido_id = torneioId;

            let seguidoTipo = element.data('type');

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
                        500: function(data) {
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

            $(".btn-seguir").on('click', function(e) {
                var acao = $(this).closest('div').find('.acao')
                var id = $(this).closest('div').find('.jogadorId').val()
                var element = $(this)
                seguirUsuario(acao, id, element)
            })
            $('.btn-seguir-adm').on('click', function(e) {
                var acao = $(this).closest('div').find('.acao')
                var id = $(this).closest('div').find('.torneioId').val()
                var element = $(this)
                seguirUsuarioAdm(acao, id, element)
            });

            moment.locale('pt-BR');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.fn.combodate.defaults.minYear = <?php echo date('Y'); ?>;
            $.fn.combodate.defaults.maxYear = <?php echo date('Y', strtotime('+1 year')); ?>;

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
                                if (sFileName.substr(sFileName.length - sCurExtension.length, sCurExtension
                                        .length).toLowerCase() == sCurExtension.toLowerCase()) {
                                    blnValid = true;
                                    break;
                                }
                            }

                            if (!blnValid) {
                                alert("Desculpe, " + sFileName +
                                    " é inválido, as extensões permitidas são: " + _validFileExtensions
                                    .join(", "));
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
                        $preview.append($('<div class="img-previa" style="background-image:url(' +
                            this.result + ')">'));
                    });

                    reader.readAsDataURL(file);

                }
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

                        let old_cidade = <?php echo old('cidade') ? old('cidade') : 0; ?>;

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

            $('#estado').trigger('change');
        });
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
                @if (Session::has('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ Session::get('success') }}
                        <button type="button" class="close" data-dismiss='alert' arial-label="Close">
                            <span aria-hidden="true"> &times; </span>
                        </button>
                    </div>
                @endif
                <?php /*
                            @if((Auth::user())->id == 2 && $torneio->id)
                            <div id="godMode" style="display: flex; justify-content: flex-end;">
                                <form action="{{ route('godmode.aceitar', $torneio->id) }}" method="POST" style="margin-right: 15px; margin-bottom: 15px;">
                                    {{ method_field('PUT') }}
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm btn-block">Aceitar todos os convites</button>
                                </form>
                                <form action="{{ route('godmode.abrir', $torneio->id) }}" method="POST" style="margin-right: 15px;">
                                    {{ method_field('PUT') }}
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm btn-block">Deixar todos os convites em aberto</button>
                                </form>
                                <form action="{{ route('godmode.results', $torneio->id) }}" method="POST" style="margin-right: 15px;">
                                    {{ method_field('PUT') }}
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm btn-block">Gerar resultados aleatórios</button>
                                </form>
                            </div>
                            @endif
                            */
                ?>

                <div class="col-12 header-feed" style="justify-content: flex-start; margin-bottom: 24px;">
                    <?php
                    
                    use Illuminate\Support\Facades\Auth;
                    
                    $stringCapaProfile = 'url(' . asset('storage/torneio/' . $torneio->nome_foto) . ')';
                    
                    ?>
                    <style>
                        @media (max-width: 576px) {
                            .nome-perfil-div span {
                                max-width: 100%;
                            }

                            #header-responsive {
                                align-items: center !important;
                                justify-content: center !important;
                                flex-wrap: nowrap !important;
                            }

                            #header-responsive .nome-perfil-div {
                                display: flex;
                                align-items: flex-start;
                                flex-direction: column;
                                padding-left: 12px;
                            }

                            #header-responsive .button-seguir {
                                padding-top: 0px !important;
                            }

                            #nome-perfil-parent {
                                width: 85%;
                            }

                            #header-responsive .foto-perfil-div {
                                margin-right: 0 !important;
                                margin-bottom: 12px !important;
                            }
                        }
                    </style>
                    <div class="col-12" id="header-responsive"
                        style="display: flex; justify-content: flex-start; align-items: center; padding: 12px 12px 24px 0px; flex-wrap: wrap;">
                        <div class="foto-perfil-div"
                            style="height: 80px;width: 80px;margin-right: 24px; position: relative;">
                            <div class="foto-perfil-feed-div">
                                <div class="foto-perfil-feed" style="background-image: <?php echo $stringCapaProfile; ?>">
                                    @if (Auth::user() && $torneio->user_id == Auth::user()->id)
                                        <div class="editar-foto-btn" data-toggle="modal" data-target="#modal-trocar-foto">
                                            <i class="mdi mdi-camera"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div id="nome-perfil-parent" style="padding: 0;">
                            <div class="col-12 nome-perfil-div">
                                <span class="nome-perfil" title="{{ $torneio->nome }}"
                                    style="margin-top: 8px; font-weight: 500;color: #141e28;font-size: 2.5rem;max-width: 100%;">{{ $torneio->nome }}</span>
                                <div class="button-seguir"
                                    style="width: fit-content; margin-left: 20px; padding-top: 14px;">
                                    @if (Auth::user() && $torneio->userFantasma->isFollowed())
                                        <input type="hidden" class="acao" value="unfollow">
                                        <input type="hidden" class="jogadorId" value="{{ $torneio->userFantasma->id }}">
                                        <button id="btn-follow-responsive" type="button"
                                            class="edit-perfil btn-outline-secondary btn-seguir"><i
                                                class="fe-user-check"></i></button>
                                    @else
                                        <input type="hidden" class="acao" value="follow">
                                        <input type="hidden" class="jogadorId" value="{{ $torneio->userFantasma->id }}">
                                        <button id="btn-follow-responsive" type="button"
                                            class="edit-perfil btn-outline-secondary btn-seguir btn-garantia">Seguir</button>
                                    @endif
                                </div>
                            </div>
                            @php
                                $seg = $torneio->userFantasma->follow->count();
                                $varSegs = $seg == 1 ? ' seguidor' : ' seguidores';
                                $seguindo = $torneio->userFantasma->following->count();
                            @endphp
                            <ul class="col-12 metricas-perfil-div" style="margin: 0;">
                                <?php /*
                                                                <li class="metrica-row">
                                                                    <span class="num-metricas">{{$jogos}}</span> {{$varJogos}}
                                                                </li>
                                                                <li class="metrica-row">
                                                                    <span class="num-metricas">{{$gols}}</span> {{$varGols}}
                                                                </li>
                                                                */
                                ?>
                                <li class="metrica-row"
                                    style="    font-size: 1.2em;    font-weight: 300;    margin-right: 40px;">
                                    <span class="num-metricas">{{ $seg }}</span> {{ $varSegs }}
                                </li>
                                <li class="metrica-row" style="font-size: 1.2em;font-weight: 300;margin-right: 40px;">
                                    <span class="num-metricas">{{ $seguindo }}</span> seguindo
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                @if ($torneio->count() > 0)
                    <div class="row top-menu-jogo" style="min-width: inherit;padding: 0;">
                        <style>
                            .menu-opc-peq {
                                width: 100%;
                                min-width: fit-content;
                            }

                            .menu-opc-peq span {
                                margin-bottom: 7px;
                            }

                            .foto-perfil-torneio {
                                max-width: 130px !important;
                            }

                            @media (max-width: 576px) {
                                .nome-perfil-div {
                                    flex-direction: column;
                                    align-items: flex-start;
                                }

                                .nome-perfil-div span {
                                    font-size: 28px !important;
                                }

                                .button-seguir {
                                    margin-left: 0 !important;
                                }

                                .times-torneios {
                                    padding-right: 0 !important;
                                }

                                .time-column {
                                    min-width: 170px !important;
                                }

                                .foto-perfil-torneio {
                                    max-width: inherit !important;
                                    justify-content: center;
                                }

                                .infos-perfil-div {
                                    padding: 0 !important;
                                    padding-top: 10px !important;
                                }

                                .nome-perfil-div span {
                                    max-width: 100%;
                                }
                            }

                            @media (min-width: 768px) {
                                .menu-opc-peq {
                                    width: fit-content;
                                    min-width: inherit;
                                }
                            }
                        </style>
                        <div style="display: flex; border-bottom: 1px solid #E1E6EB; width: 100%; overflow-y: auto;">
                            <div class="menu-capa-item menu-opc-peq  menu-item-selected"
                                onclick="alteraViewJogos('proximos')" id="prox-pane"><span>Notícias</span></div>
                            <div class="menu-capa-item menu-opc-peq" onclick="alteraViewJogos('jogos')" id="jogos-pane">
                                <span>Jogos</span></div>
                            @if ($torneio->formato == 'misto')
                                <div class="menu-capa-item menu-opc-peq" onclick="alteraViewJogos('grupos')"
                                    id="grupos-pane"><span>Grupos</span></div>
                            @endif
                            @if ($torneio->formato == 'matamata' || $torneio->formato == 'misto')
                                <div class="menu-capa-item menu-opc-peq" onclick="alteraViewJogos('chaveamento')"
                                    id="chaveamento-pane"><span>Chaveamento</span></div>
                            @endif
                            @if ($torneio->formato == 'pontoscorridos')
                                <div class="menu-capa-item menu-opc-peq" onclick="alteraViewJogos('corridos')"
                                    id="corridos-pane"><span>Tabela</span></div>
                            @endif
                        </div>
                    </div>

                    <div id="table-jogos" style="flex-direction: column;display: none;">
                        <?php
                        
                        $arrayJogosId = [];
                        if (count($jogos)) {
                            foreach ($jogos as $jogo) {
                                array_push($arrayJogosId, $jogo->id);
                            }
                        }
                        $golsEmJogos = App\Gol::whereIn('jogo_id', $arrayJogosId)->get();
                        
                        $timesTorneioCount = $timesTorneio->count();
                        ?>
                        @if ($jogos->count())
                            @foreach ($jogos as $jogo)
                                <div class="row-jogo">
                                    <div class="data-jogo">
                                        <div class="data-jogo-content">
                                            {{ strftime('%A, %d de %B', strtotime($jogo->data)) }} /
                                            {{ substr($jogo->horario, 0, 5) }}</div>
                                        <div class="linha-jogo"></div>
                                    </div>
                                    <a class="jogo-prev" href="{{ route('jogos.show', $jogo->id) }}">
                                        <div class="time-col esq">
                                            <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                            </div>
                                            <div class="nome-time-col">
                                                <span>{{ $jogo->time->name }}</span>
                                            </div>
                                        </div>
                                        <div class="placar-col">
                                            <div class="placar-content">
                                                {{ $jogo->time_gols . '-' . $jogo->time_desafiado_gols }}
                                            </div>
                                        </div>
                                        <div class="time-col dir">
                                            <div class="foto-time-col" style="background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'; ?>">
                                            </div>
                                            <div class="nome-time-col">
                                                <span>{{ $jogo->time_desafiado->name }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <div class="sem-posts">
                                <div class="barra-sem"></div>
                                <div class="text-sem">
                                    <!--<span class="titulo-sem">Não há jogos com resultados até o momento...</span>-->
                                    <span class="subtitulo-sem">Quando algum resultado de jogo for lançado, ele aparecerá
                                        aqui!</span> <!-- Só exibir no seu feed -->
                                </div>
                            </div>
                        @endif
                    </div>
                    <!-- end table-jogos-->

                    <div id="proximos" style="flex-direction: row; display: flex; flex-wrap: wrap;">
                        <?php
                        
                        $arrayJogosId2 = [];
                        if (count($jogosProx)) {
                            foreach ($jogosProx as $jogo) {
                                array_push($arrayJogosId2, $jogo->id);
                            }
                        }
                        $golsEmJogos = App\Gol::whereIn('jogo_id', $arrayJogosId2)->get();
                        
                        $timesTorneioCount = $timesTorneio->count();
                        ?>
                        <div class="col-12 col-md-4 times-torneios" style="padding-left: 0;">
                            <div id="times-torneios-2" style="position: relative; height: 100%;width: 100%!important;">
                                <div id="times-torneios-inner-2" style=" width: 100%;">
                                    <div id="table-todos" class="card-box" style="padding: 1rem;">
                                        @if ($timesTorneio->count() > 0)
                                            <table style="width: 100%;">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 100%; padding-top: 2px;"></td>
                                                    </tr>

                                                    <tr>
                                                        <th class="titulo-table-jogos">
                                                            <div>Times participantes</div>
                                                        </th>
                                                    </tr>
                                                    @foreach ($timesTorneio as $timeForeach)
                                                        <tr class="line-table-jogo">
                                                            <td class="time-table-jogo">
                                                                <div class="content-time-table-jogo">
                                                                    <div class="foto-time-table-jogo"
                                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $timeForeach->time->nome_foto) . ')'; ?>">
                                                                    </div>
                                                                    <a href="{{ route('home', $timeForeach->time->id) }}">
                                                                        <span> {{ $timeForeach->time->name }}</span>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="sem-posts">
                                                <div class="barra-sem"></div>
                                                <div class="text-sem">
                                                    <!--<span class="titulo-sem" style="font-size: 18px;">Não há times em sua cidade...</span>-->
                                                    <span class="subtitulo-sem">Convide seus amigos para o Footbowl!</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 card-box"
                                    style="margin: auto; display: flex; flex-wrap: wrap; padding: 1rem 1.5rem; margin-bottom: 1rem; font-size: 0.9em;">
                                    <h6 class="col-12" style="padding: 0;">Descrição</h6>
                                    <p style="margin-bottom: 0;">{{ $torneio->descricao }}</p>
                                </div>
                                @if ($torneio->campo_padrao)
                                    <div class="col-12 card-box"
                                        style="margin: auto; display: flex; flex-wrap: wrap; padding: 1rem 1.5rem; margin-bottom: 1rem; font-size: 0.9em;">
                                        <h6 class="col-12" style="padding: 0;">Campo</h6>
                                        <p style="margin-bottom: 0;">{{ $torneio->campo_padrao }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        @if ($timesTorneio->count() > 0)
                            <div id="times-proximos-mobile" style="display: none;">
                                <div class="col-12" style="margin-bottom: 12px;">
                                    <th class="titulo-table-jogos">
                                        <div>Times participantes</div>
                                    </th>
                                </div>
                                <div class="col-12" style="display: flex;width: 100%;overflow-x: auto;">
                                    @foreach ($timesTorneio as $timeForeach)
                                        <tr class="line-table-jogo">
                                            <td class="time-table-jogo">
                                                <div class="content-time-table-jogo carrossel-times card-box">
                                                    <div class="foto-time-table-jogo foto-carrossel-time"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $timeForeach->time->nome_foto) . ')'; ?>"></div>
                                                    <a href="{{ route('home', $timeForeach->time->id) }}">
                                                        <span> {{ $timeForeach->time->name }}</span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </div>
                                <div class="col-12 card-box"
                                    style="margin: auto; display: flex; flex-wrap: wrap; padding: 1rem 1.5rem; margin-bottom: 1rem; font-size: 0.9em;">
                                    <h6 class="col-12" style="padding: 0;">Descrição</h6>
                                    <p style="margin-bottom: 0;">{{ $torneio->descricao }}</p>
                                </div>
                                <div class="col-12" style="margin-bottom: 12px;">
                                    <th class="titulo-table-jogos">
                                        <div>Administrador</div>
                                    </th>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4 card-jogador">
                                    <div class="content-jogador">
                                        <div class="foto-jogador-card" style="background-image: <?php echo 'url(' . asset('storage/user/' . $torneio->user->nome_foto) . ')'; ?>;">
                                            @if ($torneio->user->status == 5 || $torneio->user->status == 6)
                                                <div class="icon-tecnico" title="Técnico">T</div>
                                            @endif
                                            @if ($torneio->user->isjogador)
                                                <div class="verified" title="Perfil oficial do jogador"><i
                                                        class="fas fa-check"></i></div>
                                            @endif
                                        </div>
                                        <div class="infos-jogador-card">
                                            <a
                                                href="/jogador/show/{{ $torneio->user->id }}">{{ $torneio->user->name }}</a>
                                            @php
                                                $gols1 = $torneio->user->gol->count();
                                                $varGols = $gols1 == 0 ? $gols1 . ' gols' : ($gols1 == 1 ? $gols1 . ' gol' : $gols1 . ' gols');
                                                $seg1 = $torneio->user->follow->count();
                                                $varSegs = $seg == 0 ? $seg1 . ' seguidores' : ($seg1 == 1 ? $seg1 . ' seguidor' : $seg1 . ' seguidores');
                                                $jogos1 = $torneio->user->qtde_jogos;
                                                $varJogos = $jogos1 == 0 ? $jogos1 . ' jogos' : ($jogos1 == 1 ? $jogos1 . ' jogo' : $jogos1 . ' jogos');
                                            @endphp
                                            <span>{{ $varJogos . ' ' . $varGols . ' ' . $varSegs }}</span>
                                            <div class="button-seguir">
                                                @if (Auth::user() && $torneio->user && $torneio->user->isFollowed())
                                                    <input type="hidden" class="acao" value="unfollow">
                                                    <input type="hidden" class="torneioId"
                                                        value="{{ $torneio->user->id }}">
                                                    <button id="btn-follow-responsive" type="button"
                                                        class="btn btn-outline-secondary btn-seguir-adm"
                                                        data-type="user"><i class="fe-user-check"></i></button>
                                                @elseif(Auth::user() && $torneio->user && $torneio->user->id != Auth::user()->id)
                                                    <input type="hidden" class="acao" value="follow">
                                                    <input type="hidden" class="torneioId"
                                                        value="{{ $torneio->user->id }}">
                                                    <button id="btn-follow-responsive" type="button"
                                                        class="btn btn-outline-secondary btn-garantia btn-seguir-adm"
                                                        data-type="user">Seguir</button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <style>
                            @media (max-width: 576px) {
                                .postagens-noticias {
                                    padding: 0;
                                }

                                #times-torneios-2 {
                                    display: none !important;
                                }
                            }

                            @media (max-width: 768px) {
                                .times-torneios {
                                    display: flex !important;
                                }
                            }
                        </style>
                        <div class="col-12 col-md-8 postagens-noticias">
                            @if ($jogosProx->count())
                                @foreach ($jogosProx as $post)
                                    <div class="col-12 card-box"
                                        style="max-width: 630px; margin: auto; display: flex; flex-wrap: wrap; padding: 1rem 1.5rem; margin-bottom: 1rem;">
                                        <div class="match-header">
                                            @if ($post->torneio)
                                                <div class="col-12 col-sm-12 col-md-12 col-lg-12 padding0"
                                                    style="display: flex; align-items: center;">
                                                    <div class="nome-torneio" style="margin-right: 12px;">
                                                        <a href="/torneios/{{ $post->torneio->id }}">
                                                            <div class="content-torneio">
                                                                <div class="brasao-torneio"
                                                                    style="background-image: <?php echo 'url(' . asset('storage/torneio/' . $post->torneio->nome_foto) . ')'; ?>;"></div>
                                                                {{ $post->torneio->nome }}
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                                <a class="time-header" href="{{ route('home', $post->time->id) }}">
                                                    <div class="foto-time-header"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $post->time->nome_foto) . ')'; ?>;"></div>
                                                    <div class="nome-time-header">
                                                        <h4>{{ $post->time->name }}</h4>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-4 col-sm-4 col-md-4 col-lg-4 score-div">
                                                <div class="score-horario"><span>{{ substr($post->horario, 0, 5) }}</span>
                                                </div>
                                                <div class="score-main">
                                                    <span>{{ $post->time_gols . '-' . $post->time_desafiado_gols }}</span>
                                                </div>
                                                <div class="score-data">
                                                    <span>{{ strftime('%A, %d de %B', strtotime($post->data)) }}</span>
                                                </div>
                                            </div>
                                            <div class="col-4 col-sm-4 col-md-4 col-lg-4">
                                                <a class="time-header"
                                                    href="{{ route('home', $post->time_desafiado->id) }}">
                                                    <div class="foto-time-header"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $post->time_desafiado->nome_foto) . ')'; ?>;"></div>
                                                    <div class="nome-time-header">
                                                        <h4>{{ $post->time_desafiado->name }}</h4>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="sem-posts">
                                </div>
                            @endif
                        </div>
                    </div>
            </div>
            <!-- end table-prox-->

            @if ($torneio['formato'] == 'matamata' || $torneio['formato'] == 'misto')
                <div id="chaveamento" style="display: none;">
                    @if (($torneio['formato'] == 'matamata' && count($timesTorneio) >= 16) ||
                        ($torneio['formato'] == 'misto' && count($timesTorneio) >= 32))
                        <div class="oitavas">
                            @if (count($jogos->where('grupo', 'oitavas')) > 0)
                                @foreach ($jogos->where('grupo', 'oitavas') as $jogo)
                                    <div class="bloco-jogo">
                                        @for ($i = 0; $i < 2; $i++)
                                            <?php
                                            if ($i == 0) {
                                                $time = $jogo->time;
                                            } else {
                                                $time = $jogo->time_desafiado;
                                            }
                                            ?>
                                            <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $time->nome_foto) . ')'; ?>"></div>
                                                    <span>{{ $time->name }}</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endforeach
                            @endif

                            <!-- Verifica se ainda não rolaram as oitavas -->
                            @if (count($jogos->where('grupo', 'oitavas')) == 0 &&
                                count($jogos->where('grupo', 'quartas')) +
                                    count($jogos->where('grupo', 'semi')) +
                                    count($jogos->where('grupo', 'final')) ==
                                    0)
                                @for ($i = 0; $i < 8; $i++)
                                    <div class="bloco-jogo">
                                        @for ($j = 0; $j < 2; $j++)
                                            <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('assets/images/undefined_team.png') . ')'; ?>"></div>
                                                    <span>Indefinido</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endfor
                            @endif
                        </div>
                        <!-- Verifica rolaram as oitavas ou existem jogos das quartas pra frente-->
                        @if (count($jogos->where('grupo', 'oitavas')) > 0 ||
                            count($jogos->where('grupo', 'quartas')) +
                                count($jogos->where('grupo', 'semi')) +
                                count($jogos->where('grupo', 'final')) ==
                                0)
                            <div class="oitavas-chaves">
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="chave-div">
                                        <div class="chave-vert"></div>
                                        <div class="chave-hori"></div>
                                    </div>
                                @endfor
                            </div>
                        @endif
                    @endif

                    @if (($torneio['formato'] == 'matamata' && count($timesTorneio) >= 8) ||
                        ($torneio['formato'] == 'misto' && count($timesTorneio) >= 16))
                        <div
                            class="{{ ($torneio['formato'] == 'matamata' && count($timesTorneio) == 8) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 16) ? 'oitavas' : 'quartas' }}">
                            @if (count($jogos->where('grupo', 'quartas')) > 0)
                                @foreach ($jogos->where('grupo', 'quartas') as $jogo)
                                    <div class="bloco-jogo">
                                        @for ($i = 0; $i < 2; $i++)
                                            <?php
                                            if ($i == 0) {
                                                $time = $jogo->time;
                                            } else {
                                                $time = $jogo->time_desafiado;
                                            }
                                            ?> <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $time->nome_foto) . ')'; ?>"></div>
                                                    <span>{{ $time->name }}</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endforeach
                            @endif

                            <!-- Verifica rolaram as quartas ou existem jogos das semi pra frente-->
                            @if (count($jogos->where('grupo', 'quartas')) == 0 &&
                                count($jogos->where('grupo', 'semi')) + count($jogos->where('grupo', 'final')) == 0)
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="bloco-jogo">
                                        @for ($j = 0; $j < 2; $j++)
                                            <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('assets/images/undefined_team.png') . ')'; ?>"></div>
                                                    <span>Indefinido</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endfor
                            @endif
                        </div>
                        @if (count($jogos->where('grupo', 'quartas')) > 0 ||
                            count($jogos->where('grupo', 'semi')) + count($jogos->where('grupo', 'final')) == 0)
                            <div
                                class="{{ ($torneio['formato'] == 'matamata' && count($timesTorneio) == 8) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 16) ? 'oitavas-chave' : 'quartas-chaves' }}">
                                @for ($i = 0; $i < 2; $i++)
                                    <div class="chave-div">
                                        <div class="chave-vert"></div>
                                        <div class="chave-hori"></div>
                                    </div>
                                @endfor
                            </div>
                        @endif
                    @endif
                    @if (($torneio['formato'] == 'matamata' && count($timesTorneio) >= 4) ||
                        ($torneio['formato'] == 'misto' && count($timesTorneio) >= 8))
                        <div
                            class="{{ ($torneio['formato'] == 'matamata' && count($timesTorneio) == 8) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 16) ? 'quartas' : (($torneio['formato'] == 'matamata' && count($timesTorneio) == 4) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 8) ? 'quartas' : 'semi') }}">
                            @if (count($jogos->where('grupo', 'semi')) > 0)
                                @foreach ($jogos->where('grupo', 'semi') as $jogo)
                                    <div class="bloco-jogo">
                                        @for ($i = 0; $i < 2; $i++)
                                            <?php
                                            if ($i == 0) {
                                                $time = $jogo->time;
                                            } else {
                                                $time = $jogo->time_desafiado;
                                            }
                                            ?> <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $time->nome_foto) . ')'; ?>"></div>
                                                    <span>{{ $time->name }}</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endforeach
                            @endif

                            <!-- Verifica rolaram as semi ou existem jogos das finais-->
                            @if (count($jogos->where('grupo', 'semi')) == 0 && count($jogos->where('grupo', 'final')) == 0)
                                @for ($i = 0; $i < 2; $i++)
                                    <div class="bloco-jogo">
                                        @for ($j = 0; $j < 2; $j++)
                                            <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('assets/images/undefined_team.png') . ')'; ?>"></div>
                                                    <span>Indefinido</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endfor
                            @endif

                        </div>
                        @if (count($jogos->where('grupo', 'semi')) > 0 || count($jogos->where('grupo', 'final')) == 0)
                            <div
                                class="{{ ($torneio['formato'] == 'matamata' && count($timesTorneio) == 8) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 16) ? 'quartas-chaves' : (($torneio['formato'] == 'matamata' && count($timesTorneio) == 4) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 8) ? 'quartas-chaves' : 'semi-chaves') }}">
                                <div class="chave-div">
                                    <div class="chave-vert"></div>
                                    <div class="chave-hori"></div>
                                </div>
                            </div>
                        @endif
                    @endif
                    @if (($torneio['formato'] == 'matamata' && count($timesTorneio) >= 2) ||
                        ($torneio['formato'] == 'misto' && count($timesTorneio) >= 4))
                        <div
                            class="{{ ($torneio['formato'] == 'matamata' && count($timesTorneio) == 8) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 16) ? 'semi' : (($torneio['formato'] == 'matamata' && count($timesTorneio) == 4) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 8) ? 'semi' : ($torneio['formato'] == 'misto' && count($timesTorneio) == 4 ? 'oitavas padding-50' : 'finais')) }}">
                            @if (count($jogos->where('grupo', 'final')) > 0)
                                @foreach ($jogos->where('grupo', 'final') as $jogo)
                                    <div class="bloco-jogo">
                                        @for ($i = 0; $i < 2; $i++)
                                            <?php
                                            if ($i == 0) {
                                                $time = $jogo->time;
                                            } else {
                                                $time = $jogo->time_desafiado;
                                            }
                                            ?> <div class="time-chaveamento-div">
                                                <div class="content-time-chav">
                                                    <div class="foto-time-table-jogo"
                                                        style="background-image: <?php echo 'url(' . asset('storage/user/' . $time->nome_foto) . ')'; ?>"></div>
                                                    <span>{{ $time->name }}</span>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                @endforeach
                            @endif

                            <!-- Verifica rolou a final -->
                            @if (count($jogos->where('grupo', 'final')) == 0)
                                <div class="bloco-jogo">
                                    @for ($j = 0; $j < 2; $j++)
                                        <div class="time-chaveamento-div">
                                            <div class="content-time-chav">
                                                <div class="foto-time-table-jogo"
                                                    style="background-image: <?php echo 'url(' . asset('assets/images/undefined_team.png') . ')'; ?>"></div>
                                                <span>Indefinido</span>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            @endif

                        </div>
                        @if (count($jogos->where('grupo', 'final')) > 0 || count($jogos->where('grupo', 'final')) == 0)
                            <div
                                class="oitavas-chaves {{ ($torneio['formato'] == 'matamata' && count($timesTorneio) == 8) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 16) ? 'chave-164' : (($torneio['formato'] == 'matamata' && count($timesTorneio) == 4) || ($torneio['formato'] == 'misto' && count($timesTorneio) == 8) ? 'chave-164' : ($torneio['formato'] == 'misto' && count($timesTorneio) == 4 ? 'chave-29' : 'chave-419')) }}">
                                <div class="chave-div">
                                    <div class="chave-vert" style="height: 58px;"></div>
                                    <div class="chave-hori" style="height: 29px;"></div>
                                </div>
                            </div>
                        @endif
                    @endif

                    <script>
                        function subirCrown() {
                            document.getElementById("Camada_1").classList.add('subir-crown')
                            document.getElementById("foto-time-table-jogo").classList.add('subir-crown-foto')
                            document.getElementById("name-time-card").classList.add('subir-crown-card')
                        }

                        function randomInt(min, max) {
                            return Math.floor(Math.random() * (max - min + 1) + min);
                        }

                        function plusOrMinus() {
                            return Math.random() < 0.5 ? -1 : 1;
                        }

                        function generateClones(button, cloneObj) {
                            // 1. Generate clones and iterate over the set number
                            let clones = randomInt(6, 10);
                            for (let it = 1; it <= clones; it++) {
                                // 2. Get the SVG tag clone in a variable and generate a random size
                                let clone = cloneObj.querySelector("svg").cloneNode(true),
                                    size = randomInt(20, 40);
                                // 3. Add our clone to the button and change its' width/height/position
                                let colorOption = randomInt(1, 2)
                                let color = "#f6dd00";
                                if (colorOption == 1) {
                                    color = "#599000"
                                }
                                button.appendChild(clone);
                                clone.setAttribute("width", size);
                                clone.setAttribute("height", size);
                                clone.style.display = "block";
                                clone.style.fill = color;
                                clone.style.animation = "1s opacity_in ease-in-out";
                                // 4. Add some flashy transitions
                                clone.style.transition =
                                    "transform 0.5s ease, opacity 1s ease-out";
                                // 5. Animate our icon outwards with a setTimeout function so that CSS complies.
                                let animTimeout = setTimeout(function() {
                                    clone.style.transform =
                                        "translate3d(" +
                                        plusOrMinus() * randomInt(50, 75) +
                                        "px," +
                                        plusOrMinus() * randomInt(50, 75) +
                                        "px,0)";
                                    clone.style.opacity = 0;
                                    clearTimeout(animTimeout);
                                }, 1);
                                // 6. Removing the clones after 0.9 seconds
                                let removeNodeTimeout = setTimeout(function() {
                                    clone.parentNode.removeChild(clone);
                                    clearTimeout(removeNodeTimeout);
                                }, 900);
                            }
                        }
                    </script>
                    <div id="vencedor">
                        @if (count($jogos->where('grupo', 'final')->where('resultado', '!=', null)) > 0)
                            @foreach ($jogos->where('grupo', 'final')->where('resultado', '!=', null) as $jogo)
                                <div class="vencedor-card">
                                    <a href="#" id="Capa_22">
                                        <svg version="1.1" id="Capa_2" xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                            width="20px" height="20px" viewBox="0 0 952.1 952.1"
                                            style="enable-background:new 0 0 952.1 952.1; display: none;"
                                            xml:space="preserve">
                                            <g>
                                                <g>
                                                    <circle cx="200" cy="200" r="110" />
                                                </g>
                                            </g>
                                            <g>
                                        </svg>
                                    </a>
                                    <svg version="1.1" id="Camada_1" xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 2000 2000"
                                        style="enable-background:new 0 0 2000 2000; margin-bottom: -110px; width: 110px; opacity: 0;"
                                        xml:space="preserve">
                                        <style type="text/css">
                                            .st0 {
                                                display: none;
                                            }

                                            .st1 {
                                                fill: #F6DD00;
                                            }
                                        </style>
                                        <g>
                                            <g>
                                                <g id="top-crown">
                                                    <rect x="901.69" y="844.89" class="st1" width="187.68"
                                                        height="674.77"></rect>
                                                    <rect x="901.69" y="746.58" class="st1" width="187.68"
                                                        height="773.08"></rect>
                                                    <g>
                                                        <path class="st1"
                                                            d="M1791.98,1652.34c-0.04,0.18-0.09,0.4-0.13,0.58c-0.04,0.22-0.09,0.49-0.18,0.76
				c-5.32,22.21-27.44,36.15-49.78,31.24c-59.34-12.96-118.78-24.4-178.35-34.27c-59.03-9.83-118.15-18.1-177.32-24.89
				c-88.66-10.14-177.45-16.89-266.29-20.24c-64.04-2.46-128.16-3.08-192.24-1.97c-89.87,1.56-179.69,6.66-269.42,15.19
				c-56.57,5.41-113.1,12.16-169.59,20.33c-78.69,11.35-157.25,25.38-235.68,42.14c-5.76,1.21-11.48,2.46-17.25,3.71
				c-22.34,4.92-44.46-9.03-49.78-31.24c-0.09-0.27-0.13-0.54-0.18-0.76c-5.54-22.97,8.94-45.94,32-50.99
				c17.52-3.84,35.03-7.55,52.6-11.08c82.72-16.85,165.7-30.74,248.77-41.74c29.54-3.93,59.08-7.46,88.66-10.64
				c84.68-9.07,169.5-15.1,254.36-18.1c13.14-0.49,26.32-0.89,39.5-1.21c62.56-1.52,125.12-1.43,187.68,0.36
				c31.82,0.89,63.63,2.23,95.45,3.98c84.15,4.6,168.2,12.2,252.12,22.83c32.53,4.07,65.02,8.62,97.51,13.63
				c75.3,11.57,150.42,25.56,225.4,41.96c10.95,2.41,19.93,8.8,25.74,17.34C1792.03,1628.57,1794.67,1640.45,1791.98,1652.34z">
                                                        </path>
                                                    </g>
                                                    <g>
                                                        <path class="st1"
                                                            d="M1048.66,761.86c-14.66-5.63-29.18-10.72-43.52-15.28c-166.06-52.73-311.47-34.23-412.91,53.62
				c-110.2,95.45-146.84,253.95-103.14,446.29c21.67,95.45,62.34,194.79,118.73,291.98c15.6,26.95,32.44,53.76,50.45,80.26
				c89.73-8.53,179.55-13.63,269.42-15.19c-23.24-26.99-45.13-54.83-65.51-83.16c-76.86-106.94-131.96-220.89-155.24-323.35
				c-24.18-106.53-12.69-189.61,31.55-227.9c21.9-18.95,53.4-28.42,92.01-28.42c21.67,0,45.54,2.99,71.19,8.94
				c21.14,4.87,43.52,11.84,66.85,20.78c39.55,15.19,80.21,35.75,120.83,60.91V778.76C1075.79,772.68,1062.2,767.05,1048.66,761.86z
				">
                                                        </path>
                                                    </g>
                                                    <g>
                                                        <path class="st1"
                                                            d="M598.55,892.12c-12.61-4.83-25.1-9.2-37.44-13.11C418.28,833.8,293.21,849.66,205.96,925
				c-94.78,81.85-126.3,217.77-88.71,382.7c18.64,81.85,53.62,167.04,102.13,250.38c13.41,23.11,27.9,46.1,43.4,68.82
				c77.18-7.32,154.44-11.69,231.73-13.03c-19.99-23.15-38.82-47.02-56.35-71.31c-66.11-91.7-113.5-189.42-133.53-277.28
				c-20.79-91.36-10.92-162.59,27.14-195.43c18.83-16.25,45.93-24.37,79.14-24.37c18.64,0,39.17,2.57,61.23,7.66
				c18.18,4.18,37.44,10.15,57.5,17.82c34.02,13.03,68.99,30.66,103.93,52.23V906.61C621.88,901.4,610.2,896.57,598.55,892.12z">
                                                        </path>
                                                    </g>
                                                    <g>
                                                        <path class="st1"
                                                            d="M1366.43,906.61v216.59c34.94-21.57,69.92-39.2,103.93-52.23c20.06-7.66,39.32-13.64,57.5-17.82
				c22.06-5.1,42.59-7.66,61.23-7.66c33.21,0,60.31,8.12,79.14,24.37c38.05,32.84,47.93,104.08,27.14,195.43
				c-20.03,87.87-67.42,185.58-133.53,277.28c-17.53,24.3-36.36,48.17-56.35,71.31c77.3,1.34,154.55,5.71,231.73,13.03
				c15.49-22.72,29.98-45.72,43.4-68.82c48.51-83.35,83.48-168.53,102.13-250.38c37.59-164.93,6.07-300.85-88.71-382.7
				c-87.25-75.34-212.32-91.2-355.15-45.98c-12.34,3.91-24.83,8.28-37.44,13.11C1389.8,896.57,1378.12,901.4,1366.43,906.61z">
                                                        </path>
                                                    </g>
                                                    <g>
                                                        <path class="st1"
                                                            d="M1457.1,800.21c-101.44-87.85-246.81-106.4-412.91-53.62c-14.34,4.56-28.91,9.65-43.57,15.28
				c-32.93,12.65-65.96,27.8-98.94,45.31v263.25c59.7-43.35,120.61-77.53,179.06-100.01c2.9-1.12,5.76-2.19,8.62-3.22
				c48.17-17.65,92.14-26.5,129.41-26.5c38.61,0,70.16,9.47,92.01,28.42c44.24,38.3,55.72,121.37,31.55,227.9
				c-23.51,103.49-79.5,218.65-157.52,326.48c-20.2,27.93-41.92,55.37-64.88,82c88.84,3.35,177.63,10.1,266.29,20.24
				c18.05-26.19,34.99-52.73,50.72-79.41c58.72-99.7,101.04-201.85,123.29-299.85C1603.94,1054.16,1567.3,895.66,1457.1,800.21z">
                                                        </path>
                                                    </g>
                                                </g>
                                                <g id="bar-mid">
                                                    <path class="st1"
                                                        d="M1637.71,1807.16c-430.55-105.4-867.21-105.39-1297.76,0c-25.39,6.21-51.2-8.54-56.19-32.22
				c-0.05-0.25-0.1-0.5-0.16-0.74c-4.51-21.41,9.78-42.39,32.72-48.08c445.84-110.49,899.17-110.5,1345.01,0
				c22.94,5.68,37.23,26.67,32.72,48.08c-0.05,0.25-0.1,0.5-0.16,0.74C1688.9,1798.62,1663.09,1813.38,1637.71,1807.16z">
                                                    </path>
                                                </g>
                                                <g id="bar-bottom">
                                                    <path class="st1"
                                                        d="M1584.48,1932.29c-395.23-105.4-796.07-105.39-1191.31,0c-23.31,6.21-47-8.54-51.58-32.22
				c-0.05-0.25-0.1-0.5-0.14-0.74c-4.14-21.41,8.98-42.39,30.03-48.08c409.27-110.49,825.42-110.5,1234.69,0
				c21.06,5.68,34.17,26.67,30.03,48.08c-0.05,0.25-0.1,0.5-0.14,0.74C1631.48,1923.75,1607.79,1938.5,1584.48,1932.29z">
                                                    </path>
                                                </g>
                                            </g>
                                            <g>
                                                <path class="st1"
                                                    d="M887.47,709.85c21.17-23.67,29.84-51.11,30.78-81.95c-18.35-0.2-33.5,7.9-49.01,16.8
			c0.12-13.63,4.9-24.39,14.89-32.69c9.73-8.08,21.28-11.27,33.95-11.67c0.06-7.25-1.11-14.01-3.51-20.5
			c-9.25-25-27.52-40.74-51.97-49.88c-16.98-6.35-34.61-6.78-52.41-5.11c-12.25,1.14-24.23,3.49-35.72,7.98
			c-28.9,11.31-45.94,32.97-54.13,62.29c-4.16,14.9-5.83,30.14-6.05,45.56c-0.02,1.53,0,3.06,0,5.27c-1.98-1.2-3.49-2.03-4.91-2.99
			c-22.26-15.03-38.84-35.23-52.29-58.15c-14.53-24.77-23.6-51.38-27.47-79.94c-7.24-53.4,22.35-109.08,70.19-130.95
			c13.56-6.2,27.77-9.36,42.71-9.37c21.12-0.01,42.03,1.7,62.6,6.79c26.6,6.58,50.21,18.86,70.14,37.63
			c23.4,22.04,44.02,46.4,58.02,75.66c11.07,23.16,17.7,47.76,21.65,73.03c2.18,13.94,3.39,28.02,5.09,42.41c5.14,0,10.96,0,16.77,0
			c0-5.28,0.33-10.59-0.05-15.86c-2.36-32.85-11.35-64.1-23.28-94.6c-11.04-28.24-25.08-55.05-38.82-82.02
			c-6.7-13.16-12.67-26.74-18.19-40.44c-10.04-24.92-9.86-50.33-2.56-75.98c7.02-24.68,17.98-47.62,30.14-70.06
			c25.56-47.17,50.24-94.77,71.46-144.09c1.49-3.46,2.95-6.94,4.56-10.74c0.45,0.73,0.77,1.12,0.96,1.58
			c21.91,52.43,47.98,102.82,75.04,152.72c11.9,21.94,22.51,44.41,29.86,68.39c9.38,30.61,7.16,60.31-6.24,89.13
			c-8.3,17.85-17.19,35.43-26.06,53c-15.93,31.53-30.43,63.63-39.99,97.76c-6.15,21.95-10.21,44.24-10.54,67.11
			c-0.02,1.11,0,2.23,0.03,3.34c0.01,0.2,0.15,0.4,0.33,0.83c5.74,0,11.57,0,17.42,0c0.59-7.78,0.93-15.44,1.8-23.04
			c4.06-35.29,11.47-69.84,28.91-101.11c17.46-31.32,40.32-58.48,69.4-79.88c22-16.19,47.1-25.01,73.97-28.57
			c12.77-1.69,25.72-2.38,38.61-2.87c31.28-1.18,57.88,10.2,79.73,32.09c28.08,28.14,41.18,62.46,37.68,102.15
			c-4.62,52.32-26.96,96.37-65.08,132.35c-5.77,5.44-12.5,9.87-19.5,15.31c-0.38-7.47-0.57-13.75-1.05-20
			c-1.27-16.53-4.43-32.63-11.26-47.85c-10.04-22.38-26.45-38.17-49.59-46.3c-26.19-9.21-53.11-11.86-80.14-4.46
			c-26.25,7.18-46.09,22.75-57.21,48.2c-3.28,7.51-4.84,15.46-4.94,24.05c17.04,0.91,31.98,6.1,42.07,20.73
			c4.74,6.87,6.85,14.62,6.77,23.17c-7.96-3.83-15.59-7.81-23.47-11.22c-7.9-3.42-16.28-5.1-25.45-5.06
			c0.78,30.84,9.58,58.27,30.66,81.95c1.02-3.88,1.58-7.18,2.76-10.23c2.27-5.89,4.29-12.02,7.5-17.39
			c7.66-12.84,20.22-16.68,34.03-10.79c13.78,5.89,22.28,16.78,27.04,30.6c4.98,14.46,3.83,28.82-2.64,42.58
			c-7.98,16.97-25.27,25.71-44.16,23.05c-19.53-2.75-34.83-13-47.92-26.97c-19.11-20.42-30.83-44.89-37.23-71.82
			c-3-12.61-4.18-25.66-6.29-38.49c-0.15-0.93-1.1-2.46-1.72-2.47c-6.88-0.18-13.77-0.11-20.63-0.11c0,7.73-0.19,15.15,0.04,22.55
			c0.62,19.91,5.16,38.95,12.54,57.43c2.12,5.32,3.24,11.09,4.47,16.72c1.91,8.73-0.64,17.02-3.13,25.23
			c-9.8,32.32-23.13,63.29-36.59,94.19c-0.13,0.3-0.37,0.55-0.69,1.01c-0.41-0.74-0.82-1.35-1.1-2.01
			c-13.04-29.88-25.79-59.87-35.54-91.03c-0.86-2.76-1.53-5.58-2.4-8.34c-3.64-11.54-1.34-22.62,2.24-33.71
			c3.72-11.52,7.81-22.98,10.5-34.75c3.41-14.92,3.43-30.28,3.45-45.56c0-0.43-0.14-0.86-0.26-1.53c-7.42,0-14.81,0-22.09,0
			c-1.11,8.57-1.85,16.99-3.33,25.29c-5.79,32.49-17.64,62.28-40.29,86.94c-11.9,12.96-25.85,22.82-43.46,26.56
			c-27.52,5.85-49.95-9.87-53.84-37.83c-2.89-20.79,3.25-38.36,19.61-51.77c3.69-3.02,8.3-5.29,12.86-6.81
			c12.14-4.05,22.48-0.3,29.81,10.17c5.6,8,8.28,17.18,10.48,26.53C886.92,707.68,887.08,708.3,887.47,709.85z">
                                                </path>
                                            </g>
                                        </g>
                                    </svg>
                                    <div class="foto-time-table-jogo" id="foto-time-table-jogo"
                                        style="display: flex; justify-content: center; align-items: center;z-index: 2; background-image: <?php echo 'url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'; ?>">
                                    </div>
                                    <div class="name-time-card" id="name-time-card">
                                        <span>{{ $jogo->time->name }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                        @if (count($jogos->where('grupo', 'final')->where('resultado', '!=', null)) == 0)
                            <div class="vencedor-card">
                                <div class="foto-time-table-jogo" style="background-image: <?php echo 'url(' . asset('assets/images/undefined_team.png') . ')'; ?>"></div>
                                <div class="name-time-card">
                                    <span>Indefinido</span>
                                </div>
                            </div>
                        @endif
                    </div>


                </div>
            @endif
            @if ($torneio['formato'] == 'misto')
                <div id="grupos" style="display: none;">
                    <div id="table-grupos" style="width: 100%; margin-top: 45px;">
                        <?php
                        $grupos = [];
                        foreach ($jogos as $jogo) {
                            if ($jogo['grupo'] != 'oitavas' && $jogo['grupo'] != 'quartas' && $jogo['grupo'] != 'semi' && $jogo['grupo'] != 'final') {
                                if (!in_array($jogo['grupo'], $grupos)) {
                                    array_push($grupos, $jogo['grupo']);
                                }
                            }
                        }
                        for ($i = 0; $i < count($grupos); $i++) {
                        ?>
                        <div style="overflow-x: auto;overflow-y: hidden; width: 100%;">
                            <table style="width: 100%; margin-bottom: 50px;">
                                <tbody>
                                    <tr>
                                        <td style="width: 4%; min-width: 24px; padding-top: 2px;"></td>
                                        <td style="width: 45.5%; min-width: 387px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                        <td style="width: 10%; min-width: 85px; padding-top: 2px;"></td>
                                    </tr>

                                    <tr>
                                        <th class="titulo-table-jogos">
                                            <div class="time-passa"></div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>Clube</div>
                                            <span
                                                style="
                        position: absolute; margin-top: -45px; font-size: 16px;
                        line-height: 24px;
                        font-weight: bold;
                        color: rgba(0,0,0,.87);
                        font-family:arial, sans-serif;
                        ">Grupo
                                                {{ $grupos[$i] }}</span>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>Pts</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>PJ</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>VIT</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>E</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>DER</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>GP</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>GC</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>SG</div>
                                        </th>
                                        <th class="titulo-table-jogos">
                                            <div>Partidas</div>
                                        </th>
                                    </tr>

                                    <?php $resultado = 'Empate'; ?>
                                    @if (count($timesTorneio))
                                        @foreach ($timesTorneio->sortByDesc(function ($item) {
                return $item->gol_feitos . '-' . $item->gol_sofridos;
            })->sortByDesc('pontos') as $time)
                                            @if ($time->grupo()[0]['grupo'] == $grupos[$i])
                                                <?php
                                                $jogosInner = $jogos
                                                    ->where('grupo', '!=', 'oitavas')
                                                    ->where('grupo', '!=', 'quartas')
                                                    ->where('grupo', '!=', 'semi')
                                                    ->where('grupo', '!=', 'final');
                                                $jogosTime = $jogosInner->where('time_id', $time->time->id);
                                                $jogosTime2 = $jogosInner->where('time_desafiado_id', $time->time->id);
                                                $jogosTime = $jogosTime->merge($jogosTime2);
                                                $jogosTime = $jogosTime->sortByDesc('data');
                                                ?>
                                                <tr class="line-table-jogo">
                                                    <td class="time-table-jogo">
                                                    </td>
                                                    <td class="time-table-jogo">
                                                        <div class="content-time-table-jogo">
                                                            <div class="foto-time-table-jogo"
                                                                style="background-image: <?php echo 'url(' . asset('storage/user/' . $time->time->nome_foto) . ')'; ?>"></div>
                                                            <span>{{ $time->time->name }}</span>
                                                        </div>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $time->pontos }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $jogosInner->where('time_id', $time->time->id)->where('resultado', '!=', null)->count() +$jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', '!=', null)->count() }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $jogosInner->where('time_id', $time->time->id)->where('resultado', 'Vitoria')->count() +$jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', 'Derrota')->count() }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $jogosInner->where('time_id', $time->time->id)->where('resultado', 'Empate')->count() +$jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', 'Empate')->count() }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $jogosInner->where('time_id', $time->time->id)->where('resultado', 'Derrota')->count() +$jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', 'Vitoria')->count() }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $time->gol_feitos ? $time->gol_feitos : 0 }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $time->gol_sofridos ? $time->gol_sofridos : 0 }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <span>{{ $time->gol_feitos - $time->gol_sofridos ? $time->gol_feitos - $time->gol_sofridos : 0 }}</span>
                                                    </td>

                                                    <td class="time-table-jogo">
                                                        <div class="partidas-table-circles">
                                                            @foreach ($jogosTime as $jogo)
                                                                <?php
                                                    $resultado = $jogo['resultado'];
                                                    $result = $resultado;
                                                    if ($jogo->time_desafiado->id == $time->time->id) {
                                                        if ($resultado == 'Vitoria') {
                                                            $result = 'Derrota';
                                                        }
                                                        if ($resultado == 'Derrota') {
                                                            $result = 'Vitoria';
                                                        }
                                                    }
                                                    switch ($result) {

                                                        case ('Vitoria')
                                                    ?>
                                                                <div class="partida-vitoria-circle">
                                                                    <i class="fas fa-check"></i>
                                                                </div>
                                                                <?php
                                                            break;
                                                        case ('Derrota')
                                                    ?>
                                                                <div class="partida-derrota-circle">
                                                                    <i class="fas fa-times"></i>
                                                                </div>
                                                                <?php
                                                            break;
                                                        case ('Empate')
                                                ?>
                                                                <div class="partida-empate-circle">
                                                                    <i class="fas fa-minus"></i>
                                                                </div>
                                                                <?php
                                                            break;
                                                        default
                                            ?>
                                                                <div class="circle-partida"></div>
                                                                <?php break;
                                                    } ?>
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            @endif
            @if ($torneio['formato'] == 'pontoscorridos')
                <div id="corridos" style="display: none;">
                    <div id="table-pontos-corridos" style="width: 100%;">
                        <table style="width: 100%;">
                            <tbody>
                                <tr>
                                    <td style="width: 3px; padding-top: 2px;"></td>
                                    <td style="width: 2%; min-width: 28px; padding-top: 2px;"></td>
                                    <td class="time-column" style="width: 60%; min-width: 462px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                    <td style="width: 20%; min-width: 165px; padding-top: 2px;"></td>
                                </tr>

                                <tr>
                                    <th class="titulo-table-jogos">
                                        <div class="time-passa"></div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div class="time-passa"></div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>Clube</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>Pts</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>PJ</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>VIT</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>E</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>DER</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>GP</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>GC</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>SG</div>
                                    </th>
                                    <th class="titulo-table-jogos">
                                        <div>Últimas 5</div>
                                    </th>
                                </tr>
                                <?php $contPosic = 1; ?>
                                @if ($timesTorneioCount > 0)
                                    @foreach ($timesTorneio->sortBy(function ($item) {
                return $item->gol_feitos . '-' . $item->gol_sofridos;
            })->sortByDesc('pontos') as $time)
                                        <tr class="line-table-jogo">
                                            <td class="time-table-jogo">
                                            </td>
                                            <td class="time-table-jogo" style="text-align: center;">
                                                <span>{{ $contPosic }}</span>
                                                <?php $contPosic++; ?>
                                            </td>
                                            <td class="time-table-jogo">
                                                <a href="/home/{{ $time->time->id }}">
                                                    <div class="content-time-table-jogo">
                                                        <div class="foto-time-table-jogo"
                                                            style="background-image: <?php echo 'url(' . asset('storage/user/' . $time->time->nome_foto) . ')'; ?>"></div>
                                                        <span>{{ $time->time->name }}</span>
                                                    </div>
                                                </a>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $time->pontos ? $time->pontos : 0 }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $jogos->where('time_id', $time->time->id)->where('resultado', '!=', null)->count() +$jogos->where('time_desafiado_id', $time->time->id)->where('resultado', '!=', null)->count() }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $jogos->where('time_id', $time->time->id)->where('resultado', 'Vitoria')->count() +$jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Derrota')->count() }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $jogos->where('time_id', $time->time->id)->where('resultado', 'Empate')->count() +$jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Empate')->count() }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $jogos->where('time_id', $time->time->id)->where('resultado', 'Derrota')->count() +$jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Vitoria')->count() }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $time->gol_feitos ? $time->gol_feitos : 0 }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $time->gol_sofridos ? $time->gol_sofridos : 0 }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <span>{{ $time->gol_feitos - $time->gol_sofridos ? $time->gol_feitos - $time->gol_sofridos : 0 }}</span>
                                            </td>

                                            <td class="time-table-jogo">
                                                <div class="partidas-table-circles">
                                                    <?php
                                                    $jogosTime = $jogos
                                                        ->where('time_id', $time->time->id)
                                                        ->where('resultado', '!=', null)
                                                        ->merge($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', '!=', null))
                                                        ->sortByDesc('data')
                                                        ->take(5);
                                                    $contJogos = 0;
                                                    ?>
                                                    @foreach ($jogosTime as $jogo)
                                                        <?php
                                                        
                                                        $resultado = $jogo['resultado'];
                                                        $result = $resultado;
                                                        if ($jogo->time_desafiado->id == $time->time->id) {
                                                            if ($resultado == 'Vitoria') {
                                                                $result = 'Derrota';
                                                            }
                                                            if ($resultado == 'Derrota') {
                                                                $result = 'Vitoria';
                                                            }
                                                        } ?>
                                                        @switch ($result)
                                                            @case ('Vitoria')
                                                                <div class="partida-vitoria-circle">
                                                                    <i class="fas fa-check"></i>
                                                                </div>
                                                                <?php $contJogos++; ?>
                                                            @break;
                                                            @case ('Derrota')
                                                                <div class="partida-derrota-circle">
                                                                    <i class="fas fa-times"></i>
                                                                </div>
                                                                <?php $contJogos++; ?>
                                                            @break;
                                                            @case ('Empate')
                                                                <div class="partida-empate-circle">
                                                                    <i class="fas fa-minus"></i>
                                                                </div>
                                                                <?php $contJogos++; ?>
                                                            @break;
                                                        @endswitch
                                                    @endforeach
                                                    @for ($i = 0; $i < 5 - $contJogos; $i++)
                                                        <div class="circle-partida">
                                                        </div>
                                                    @endfor
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
            @endif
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
        #table-torneios {
            max-width: 630px;
            margin: auto;
        }

        #table-jogos {
            max-width: 630px;
            margin: auto;
        }
    </style>
@endsection
