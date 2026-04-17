@extends('layouts.master')

@include('components.notifications')

@section('content')
    <div class="content-page" id="content-page">
        <div class="content">
            <div class="container-fluid">
                <div class="spacement"></div>
                <!-- start Conteúdo -->
                @if (isset($msg))
                    <div class="row">
                        <div class="col-12 mb-5">
                            <div class="alert alert-{{ $type }}">{{ $msg }}</div>
                        </div>
                    </div>
                @endif
                <form method="post" action="{{ route('mensagens.create', $user->id) }}">
                    @csrf
                    @method('POST')
                    <div class="row">
                        <div class="header-conversa">
                            <div class="spacement"></div>
                            <div class="topo-conversa">
                                <div class="infos-msg">
                                    <a href="javascript:history.back()"><i class="mdi mdi-chevron-left"></i></a>
                                    <?php
                                    $stringCapaProfile = asset('storage/user/' . $user->nome_foto);
                                    
                                    ?>
                                    <div class="div-foto">
                                        <img  src="<?= $stringCapaProfile ?>" class="foto-perfil-feed">
                                    </div>
                                    <div class="div-nome">
                                        @if ($user)
                                            <h4>{{ $user->name }}</h4>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="div-message">
                            <div class="form-message">
                                <input id="text" class="textarea" name="text"
                                    placeholder="Digite aqui a sua mensagem..."></textarea>


                                <input type="hidden" class="userId" name="userId" value="{{ $user->id }}">
                                <input type="hidden" class="chatId" name="chatId" value="{{ $chat }}">

                                <div class="div-bt">
                                    <button type="submit" class="submit-button-2 w-button">Enviar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <style>
        .text-mobile {
            transform: translateY(20%);
        }

        .foto-perfil-feed {
            padding-top: 0 !important;
        }

        .col-text {
            display: -webkit-inline-box;
            margin: auto;
        }

        .text-mobile {
            margin: inherit;
        }

        .foto-mobile {
            width: 100%;
            float: right;
        }

        .just-mobile {
            display: block;
        }

        .header-conversa {
            position: fixed;
            top: 70px;
            background: white;
            z-index: 10;
            width: 100%;
            padding: 0 16px;
            left: 0;
        }

        .topo-conversa {
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding-bottom: 5px;
        }

        .topo-conversa a {
            align-items: center;
            font-size: 32px;
        }

        .div-foto {
            width: 42px;
            height: 42px;
            margin-right: 16px;
            border-radius: 100%;
            background-image: url('../images/warren-wong-VVEwJJRRHgk-unsplash.jpg');
            background-position: 50% 50%;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .h3 {
            margin-bottom: 0px;
            font-size: 14px;
            line-height: 20px;
        }

        .infos-msg {
            display: flex;
            align-items: center;
            width: 100%;
        }

        .infos-msg .div-nome {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex: 1;
        }

        .infos-msg .div-nome h4 {
            margin: 0;
        }

        .textarea {
            border-radius: 10px;
            height: 38px;

            width: 100%;
            padding: 8px 12px;
            font-size: 14px;
            line-height: 1.428571429;
            color: #333333;
            vertical-align: middle;
            background-color: #ffffff;

            border: 1px solid #8a959e43;
        }

        .submit-button-2 {
            display: inline-block;
            padding-right: 20px;
            padding-left: 20px;
            float: right;
            border-radius: 5px;
            background-color: #5ace2f;
            font-size: 16px;
            font-weight: 300;
            text-align: center;
            border: none;
            color: white;
            height: 38px;
            border-radius: 5px;
            font-weight: 400;
        }

        .div-message {
            margin-top: 24px;
            position: fixed;
            bottom: 60px;
            display: flex;
            width: 100%;
            left: 0;
            padding: 20px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            background: white;
        }

        .form-block {
            margin-bottom: 0px;
        }

        .link-conversa {
            display: block;
            width: 95%;
            color: #333;
        }

        .textarea {
            border-radius: 10px;
            height: 38px;

            width: 100%;
            padding: 8px 12px;
            font-size: 14px;
            line-height: 1.428571429;
            color: #333333;
            vertical-align: middle;
            background-color: #ffffff;

            border: 1px solid #8a959e43;
        }

        .form-message {
            display: flex;
            width: 100%;
            align-items: center;
            gap: 8px;
        }

        .textarea-2 {
            height: 131px;
        }

        @media(max-width: 1200px) {
            .ajusta-col-foto {
                flex: 0 0 16.66667%;
                max-width: 16.66667%;
            }

            .text-mobile {
                transform: translateY(30%);
            }
        }

        @media(max-width: 767px) {

            .mb-0,
            .my-0 {
                margin-bottom: 10px !important;
            }

            .col-text {
                padding-bottom: 0;
            }
        }

        .foto-send {
            width: 10%;
            float: right;
        }

        @media(max-width: 767px) {
            .foto-send {
                width: 20% !important;
            }
        }

        @media(max-width: 606px) {
            .col-mob {
                flex: 0 0 16.66667%;
                max-width: 16.66667%;
            }

            .h4-text {
                padding-top: 14px;
            }
        }

        @media(max-width: 679px) {
            .text-mobile {
                transform: translateY(22%);
            }
        }

        @media(max-width: 606px) {
            .text-mobile {
                transform: translateY(8%);
            }

            .ajusta-col-foto {
                flex: 0 0 20%;
                max-width: 20%;
            }
        }

        @media(max-width: 550px) {
            .text-mobile {
                transform: translateY(8%);
            }

            .ajusta-col-foto {
                flex: 0 0 25%;
                max-width: 25%;
            }
        }

        @media(max-width: 450px) {
            .text-mobile {
                transform: translateY(8%);
            }

            .ajusta-col-foto {
                flex: 0 0 30%;
                max-width: 30%;
            }
        }

        @media(max-width: 380px) {
            .ajusta-col-foto {
                flex: 0 0 30%;
                max-width: 30%;
            }

            .text-mobile {
                transform: translateY(2%);
            }
        }
    </style>
@endsection
