@extends('layouts.master')

<!-- MODAIS -->
@section('modal')
    <!-- MODAIS CONVITE E JOGOS A LANCAR -->
    @include('components.modal')
@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

<!-- CONTEUDO -->
@section('content')
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) {

            $('#isjogador').on("change", function() {
                if (this.checked) {
                    $('#posicao').prop("disabled", false);
                    $('#altura').prop("disabled", false);
                    $('#idade').prop("disabled", false);
                    $('#peso').prop("disabled", false);
                    $('#altura').prop("readonly", false);
                    $('#idade').prop("readonly", false);
                    $('#peso').prop("readonly", false);
                } else {
                    $('#posicao').prop("disabled", true);
                    $('#altura').prop("disabled", true);
                    $('#idade').prop("disabled", true);
                    $('#peso').prop("disabled", true);
                    $('#altura').prop("readonly", true);
                    $('#idade').prop("readonly", true);
                    $('#peso').prop("readonly", true);
                }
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

                        let user_cidade = <?php echo $user->cidade_id ? $user->cidade_id : 0; ?>;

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

            $('#form-excluir-user').on("submit", function(e) {
                e.preventDefault();
                let currentForm = this;
                bootbox.confirm({
                    title: "Excluir sua conta?",
                    message: "Tem certeza que deseja excluir sua conta? Essa ação NÃO pode ser desfeita.",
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

            $('#estado').trigger('change');

            $('#isjogador').trigger('change');
        });
    </script>
    <style>
        input:read-only {
            background-color: #e9ecef !important;
        }

        input:-moz-read-only {
            background-color: #e9ecef !important;
        }

        @media(min-width: 991px) {
            .editar-foto-conta {
                margin-bottom: 5px;
                margin-right: 10px;
            }
        }
    </style>

    <!-- MODAL EDITAR FOTO -->
    @if ($user == Auth::user())
        <div id="modal-trocar-foto" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true" style="display: none;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Alterar foto</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <form id="form-editable-image" action="{{ route('user.alteraFoto') }}" method="post"
                        enctype="multipart/form-data" class="dropzone" style="border: none; margin: 0; border-radius: 0;">
                        @csrf
                        <input type="hidden" value="{{ $user->id }}" name="id">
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

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="spacement"></div>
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
                <div class="row">
                    <div class="col-12 col-md-8 header-feed" style="margin: auto; margin-bottom: 24px;">
                        <div class="foto-perfil-div col-3">
                            <div class="foto-perfil-feed-div">
                                <div class="foto-perfil-feed" style="background-image: <?php echo 'url(' . asset('storage/user/' . $user->nome_foto) . ')'; ?>">
                                    @if ($user == Auth::user())
                                        <div class="editar-foto-btn editar-foto-conta" data-toggle="modal"
                                            data-target="#modal-trocar-foto">
                                            <i class="mdi mdi-camera"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="infos-perfil-div col-9">
                            <div class="col-12 nome-perfil-div editar-perfil">
                                <span class="nome-perfil">{{ $user->name }}</span>
                                @if ($user != Auth::user())
                                    <div class="button-seguir" style="width: fit-content; margin-left: 20px;">
                                        @if ($user->isFollowed())
                                            <input type="hidden" class="acao" value="unfollow">
                                            <input type="hidden" class="jogadorId" value="{{ $user->id }}">
                                            <button id="btn-follow-responsive" type="button"
                                                class="edit-perfil btn-outline-secondary btn-seguir"><i
                                                    class="fe-user-check"></i></button>
                                        @else
                                            <input type="hidden" class="acao" value="follow">
                                            <input type="hidden" class="jogadorId" value="{{ $user->id }}">
                                            <button id="btn-follow-responsive" type="button"
                                                class="edit-perfil btn-seguir btn-outline-secondary btn-garantia">Seguir</button>
                                        @endif
                                    </div>
                                @else
                                    <!--<a href="/conta">
                                        <button class="edit-perfil">Editar Perfil</button>
                                    </a>-->
                                @endif
                            </div>
                            <ul class="col-12 metricas-perfil-div"
                                style="margin-bottom: 0; align-items: center; padding-top: 0;">
                                @php
                                    $gols = $user->gol->count();
                                    $varGols = $gols == 1 ? ' gols' : ' gols';
                                    $seg = $user->follow->count();
                                    $varSegs = $seg == 1 ? ' seguidores' : ' seguidores';
                                    $jogos = $user->qtde_jogos;
                                    $varJogos = $jogos == 1 ? ' jogos' : ' jogos';
                                @endphp
                                <li class="metrica-row">
                                    <span class="num-metricas">{{ $jogos }}</span> {{ $varJogos }}
                                </li>
                                <li class="metrica-row">
                                    <span class="num-metricas">{{ $gols }}</span> {{ $varGols }}
                                </li>
                                <li class="metrica-row">
                                    <span class="num-metricas">{{ $seg }}</span> {{ $varSegs }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Nome</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                            </div>
                        </div>
                        <div class="col">
                            <label>Nome de usuário</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <div class="input-group-text">@</div>
                                </div>
                                <input type="text" name="username" class="form-control"
                                    value="{{ $user->username }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" name="email" class="form-control" value="{{ $user->email }}">
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Telefone</label>
                                <input type="phone" name="phone" class="form-control" value="{{ $user->phone }}">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-2">
                            <div class="form-group">
                                <label>UF</label>
                                <select class="custom-select" id="estado" name="estado">
                                    <option value="0">Selecione um estado</option>
                                    @foreach ($estados as $estado)
                                        <option value="{{ $estado->id }}"
                                            {{ $user->state_id == $estado->id ? 'selected' : '' }}>
                                            {{ $estado->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Cidade</label>
                                <select class="custom-select" id="cidade" name="cidade">
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>Modalidade</label>
                                <select id="modalidade" name="modalidade" class="custom-select">
                                    @foreach ($modalidades as $modalidade)
                                        <option value="{{ $modalidade->id }}"
                                            {{ $user->modalidade_id == $modalidade->id ? 'selected' : '' }}>
                                            {{ $modalidade->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Idade</label>
                                <input type="number" name="idade" id="idade" class="form-control" min="1"
                                    max="100" value="{{ $user->idade }}">
                            </div>
                        </div>
                        <div class="col">
                            <label>Altura</label>
                            <div class="input-group">
                                <input type="text" id="altura" name="altura" data-toggle="input-mask"
                                    data-mask-format="0,00" class="form-control" value="{{ $user->altura }}">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2">m</span>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <label>Peso</label>
                            <div class="input-group">
                                <input type="text" name="peso" id="peso" data-toggle="input-mask"
                                    data-mask-format="00,00" class="form-control" value="{{ $user->peso }}">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2">kg</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center align-items-center">
                        <div class="col-12 col-md-2">
                            <div class="form-check form-check-inline">
                                <input type="checkbox" id="isjogador" name="isjogador" class="form-ckeck-input"
                                    {{ $user->isjogador ? 'checked' : '' }}>
                                <label class="form-check-label" style="margin-left: 6px;">Jogador</label>
                            </div>
                        </div>
                        <div class="col-7">
                            <div class="form-group">
                                <label>Posição</label>
                                <select id="posicao" class="custom-select" name="posicao">
                                    <option {{ $user->posicao == 'Tecnico' ? 'selected' : '' }} value="Tecnico">Técnico
                                    </option>
                                    <option {{ $user->posicao == 'Goleiro' ? 'selected' : '' }} value="Goleiro">Goleiro
                                    </option>
                                    <option {{ $user->posicao == 'Zagueiro' ? 'selected' : '' }} value="Zagueiro">Zagueiro
                                    </option>
                                    <option {{ $user->posicao == 'Lateral direito' ? 'selected' : '' }}
                                        value="Lateral direito">Lateral direito</option>
                                    <option {{ $user->posicao == 'Lateral esquerdo' ? 'selected' : '' }}
                                        value="Lateral esquerdo">Lateral esquerdo</option>
                                    <option {{ $user->posicao == 'Volante' ? 'selected' : '' }} value="Volante">Volante
                                    </option>
                                    <option {{ $user->posicao == 'Meia' ? 'selected' : '' }} value="Meia">Meia</option>
                                    <option {{ $user->posicao == 'Atacante' ? 'selected' : '' }} value="Atacante">Atacante
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-block btn-success">Atualizar dados</button>
                            </div>
                        </div>
                    </div>
                </form>
                @if (Auth::user())
                    <form id="form-excluir-user" method="POST" action="{{ route('users.destroy', $user->id) }}">
                        @csrf
                        {{ method_field('DELETE') }}
                        <div class="row">
                            <div class="col text-right">
                                <button type="submit" class="btn btn-danger">Excluir conta</button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection
