@extends('layouts.master')

@include('components.notifications')

@section('content')
    <div class="content-page" id="content-page">
        <div class="content">
            <div class="container-fluid">
                <!-- start Conteúdo -->
                <div class="spacement"></div>
                <div class="row">
                    <div class="card-box" style="width: 100%; box-shadow: none;">
                        <div class="header-pag-torneios" id="mensagens-content" style="flex-wrap: nowrap; overflow-x: auto;">
                            <h1 style="min-width: 170px;">Conversas</h1>
                        </div>
                        <div class="spacement"></div>
                        <div class="div-torneios" id="mensagens-container">
                            <div class="row">
                                <div class="col-12">
                                    <div id="gallery-recebidas" class="row">
                                        @if (count($messages) > 0)
                                            @foreach ($messages as $message)
                                                <?php
                                                
                                                $lastMessage = App\Message::where('chat_id', $message->chat_id)
                                                    ->orderBy('sended_at', 'DESC')
                                                    ->limit(1)
                                                    ->get();
                                                
                                                foreach ($lastMessage as $last) {
                                                    $people = 'Você';
                                                    if ($last->sender_id != $user->id) {
                                                        $people = $last->from->name;
                                                    }
                                                    $class = '';
                                                
                                                    if ($last->isreaded == 0 && $people != 'Você') {
                                                        $class = 'unread';
                                                    }
                                                
                                                    $txt = strlen($last->text) > 25 ? substr($last->text, 0, 25) . '[...]' : $last->text;
                                                    $now = new DateTime();
                                                    $yesterday = date_sub(clone $now, date_interval_create_from_date_string('24 hours'));
                                                    $beforeYesterday = date_sub(clone $now, date_interval_create_from_date_string('48 hours'));
                                                    $lastWeek = date_sub(clone $now, date_interval_create_from_date_string('168 hours'));
                                                    $date = date_create($last->sended_at);
                                                    if($date < $yesterday){
                                                      if($date > $beforeYesterday){
                                                        $time = 'Ontem';
                                                      } else {
                                                        if($date > $lastWeek) {
                                                          $time = date_format($date, 'l');
                                                        } else {
                                                          $time = date_format($date, 'd/m/Y');
                                                        }
                                                      }
                                                    } else {
                                                      $time = date_format($date, 'H:i');
                                                    }
                                                    // if(strtotime($last->sended_at) )
                                                    // $time = strftime('%d/%m/%Y - %R', strtotime($last->sended_at));
                                                    
                                                }
                                                
                                                if ($user->id == $message->sender_id) {
                                                    $from = $message->to;
                                                } elseif ($user->id != $message->sender_id) {
                                                    $from = $message->from;
                                                }
                                                $stringCapaProfile = 'url(' . asset('storage/user/' . $from->nome_foto) . ')';
                                                ?>
                                                <a href="/mensagens/details/{{ $message->id }}"
                                                    class="link-conversa w-inline-block">
                                                    <div class="conversa-resumo">
                                                        <div class="row">
                                                                <div class="div-foto _1"
                                                                    style="background-image: <?= $stringCapaProfile ?>">
                                                                </div>
                                                            <div class="col" style="padding-left: 16px; justify-content: center; display: flex; flex-direction: column;">
                                                                    <div class="row" style="justify-content: space-between;">
                                                                        <h3 class="h3" style="font-weight: bold;"> {{ $from->name }}</h3>
                                                                        <div class="data-hora">{{ $time }}</div>
                                                                    </div>
                                                                    <p class="m-0">
                                                                        {{ $txt }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endforeach
                                        @else
                                            <div class="alert alert-warning">Nenhuma mensagem localizada.</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>

        .unread {

            font-weight: bold;
            color: #343a40 !important;
        }

        @font-face {
            font-family: 'webflow-icons';
            src: url("data:application/x-font-ttf;charset=utf-8;base64,AAEAAAALAIAAAwAwT1MvMg8SBiUAAAC8AAAAYGNtYXDpP+a4AAABHAAAAFxnYXNwAAAAEAAAAXgAAAAIZ2x5ZmhS2XEAAAGAAAADHGhlYWQTFw3HAAAEnAAAADZoaGVhCXYFgQAABNQAAAAkaG10eCe4A1oAAAT4AAAAMGxvY2EDtALGAAAFKAAAABptYXhwABAAPgAABUQAAAAgbmFtZSoCsMsAAAVkAAABznBvc3QAAwAAAAAHNAAAACAAAwP4AZAABQAAApkCzAAAAI8CmQLMAAAB6wAzAQkAAAAAAAAAAAAAAAAAAAABEAAAAAAAAAAAAAAAAAAAAABAAADpAwPA/8AAQAPAAEAAAAABAAAAAAAAAAAAAAAgAAAAAAADAAAAAwAAABwAAQADAAAAHAADAAEAAAAcAAQAQAAAAAwACAACAAQAAQAg5gPpA//9//8AAAAAACDmAOkA//3//wAB/+MaBBcIAAMAAQAAAAAAAAAAAAAAAAABAAH//wAPAAEAAAAAAAAAAAACAAA3OQEAAAAAAQAAAAAAAAAAAAIAADc5AQAAAAABAAAAAAAAAAAAAgAANzkBAAAAAAEBIAAAAyADgAAFAAAJAQcJARcDIP5AQAGA/oBAAcABwED+gP6AQAABAOAAAALgA4AABQAAEwEXCQEH4AHAQP6AAYBAAcABwED+gP6AQAAAAwDAAOADQALAAA8AHwAvAAABISIGHQEUFjMhMjY9ATQmByEiBh0BFBYzITI2PQE0JgchIgYdARQWMyEyNj0BNCYDIP3ADRMTDQJADRMTDf3ADRMTDQJADRMTDf3ADRMTDQJADRMTAsATDSANExMNIA0TwBMNIA0TEw0gDRPAEw0gDRMTDSANEwAAAAABAJ0AtAOBApUABQAACQIHCQEDJP7r/upcAXEBcgKU/usBFVz+fAGEAAAAAAL//f+9BAMDwwAEAAkAABcBJwEXAwE3AQdpA5ps/GZsbAOabPxmbEMDmmz8ZmwDmvxmbAOabAAAAgAA/8AEAAPAAB0AOwAABSInLgEnJjU0Nz4BNzYzMTIXHgEXFhUUBw4BBwYjNTI3PgE3NjU0Jy4BJyYjMSIHDgEHBhUUFx4BFxYzAgBqXV6LKCgoKIteXWpqXV6LKCgoKIteXWpVSktvICEhIG9LSlVVSktvICEhIG9LSlVAKCiLXl1qal1eiygoKCiLXl1qal1eiygoZiEgb0tKVVVKS28gISEgb0tKVVVKS28gIQABAAABwAIAA8AAEgAAEzQ3PgE3NjMxFSIHDgEHBhUxIwAoKIteXWpVSktvICFmAcBqXV6LKChmISBvS0pVAAAAAgAA/8AFtgPAADIAOgAAARYXHgEXFhUUBw4BBwYHIxUhIicuAScmNTQ3PgE3NjMxOAExNDc+ATc2MzIXHgEXFhcVATMJATMVMzUEjD83NlAXFxYXTjU1PQL8kz01Nk8XFxcXTzY1PSIjd1BQWlJJSXInJw3+mdv+2/7c25MCUQYcHFg5OUA/ODlXHBwIAhcXTzY1PTw1Nk8XF1tQUHcjIhwcYUNDTgL+3QFt/pOTkwABAAAAAQAAmM7nP18PPPUACwQAAAAAANciZKUAAAAA1yJkpf/9/70FtgPDAAAACAACAAAAAAAAAAEAAAPA/8AAAAW3//3//QW2AAEAAAAAAAAAAAAAAAAAAAAMBAAAAAAAAAAAAAAAAgAAAAQAASAEAADgBAAAwAQAAJ0EAP/9BAAAAAQAAAAFtwAAAAAAAAAKABQAHgAyAEYAjACiAL4BFgE2AY4AAAABAAAADAA8AAMAAAAAAAIAAAAAAAAAAAAAAAAAAAAAAAAADgCuAAEAAAAAAAEADQAAAAEAAAAAAAIABwCWAAEAAAAAAAMADQBIAAEAAAAAAAQADQCrAAEAAAAAAAUACwAnAAEAAAAAAAYADQBvAAEAAAAAAAoAGgDSAAMAAQQJAAEAGgANAAMAAQQJAAIADgCdAAMAAQQJAAMAGgBVAAMAAQQJAAQAGgC4AAMAAQQJAAUAFgAyAAMAAQQJAAYAGgB8AAMAAQQJAAoANADsd2ViZmxvdy1pY29ucwB3AGUAYgBmAGwAbwB3AC0AaQBjAG8AbgBzVmVyc2lvbiAxLjAAVgBlAHIAcwBpAG8AbgAgADEALgAwd2ViZmxvdy1pY29ucwB3AGUAYgBmAGwAbwB3AC0AaQBjAG8AbgBzd2ViZmxvdy1pY29ucwB3AGUAYgBmAGwAbwB3AC0AaQBjAG8AbgBzUmVndWxhcgBSAGUAZwB1AGwAYQByd2ViZmxvdy1pY29ucwB3AGUAYgBmAGwAbwB3AC0AaQBjAG8AbgBzRm9udCBnZW5lcmF0ZWQgYnkgSWNvTW9vbi4ARgBvAG4AdAAgAGcAZQBuAGUAcgBhAHQAZQBkACAAYgB5ACAASQBjAG8ATQBvAG8AbgAuAAAAAwAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA==") format('truetype');
            font-weight: normal;
            font-style: normal;
        }

        [class^="w-icon-"],
        [class*=" w-icon-"] {
            /* use !important to prevent issues with browser extensions that change fonts */
            font-family: 'webflow-icons' !important;
            speak: none;
            font-style: normal;
            font-weight: normal;
            font-variant: normal;
            text-transform: none;
            line-height: 1;
            /* Better Font Rendering =========== */
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .w-icon-slider-right:before {
            content: "\e600";
        }

        .w-icon-slider-left:before {
            content: "\e601";
        }

        .w-icon-nav-menu:before {
            content: "\e602";
        }

        .w-icon-arrow-down:before,
        .w-icon-dropdown-toggle:before {
            content: "\e603";
        }

        .w-icon-file-upload-remove:before {
            content: "\e900";
        }

        .w-icon-file-upload-icon:before {
            content: "\e903";
        }

        * {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
        }

        html {
            height: 100%;
        }

        body {
            margin: 0;
            min-height: 100%;
            background-color: #fff;
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 20px;
            color: #333;
        }

        img {
            vertical-align: middle;
            display: inline-block;
        }

        html.w-mod-touch * {
            background-attachment: scroll !important;
        }

        .w-block {
            display: block;
        }

        .w-inline-block {
            max-width: 100%;
            display: inline-block;
        }

        .w-clearfix:before,
        .w-clearfix:after {
            content: " ";
            display: table;
            grid-column-start: 1;
            grid-row-start: 1;
            grid-column-end: 2;
            grid-row-end: 2;
        }

        .w-clearfix:after {
            clear: both;
        }

        .w-hidden {
            display: none;
        }

        .w-button {
            display: inline-block;
            padding: 9px 15px;
            background-color: #3898EC;
            color: white;
            border: 0;
            line-height: inherit;
            text-decoration: none;
            cursor: pointer;
            border-radius: 0;
        }

        input.w-button {
            -webkit-appearance: button;
        }

        html[data-w-dynpage] [data-w-cloak] {
            color: transparent !important;
        }

        .w-webflow-badge,
        .w-webflow-badge * {
            position: static;
            left: auto;
            top: auto;
            right: auto;
            bottom: auto;
            z-index: auto;
            display: block;
            visibility: visible;
            overflow: visible;
            overflow-x: visible;
            overflow-y: visible;
            box-sizing: border-box;
            width: auto;
            height: auto;
            max-height: none;
            max-width: none;
            min-height: 0;
            min-width: 0;
            margin: 0;
            padding: 0;
            float: none;
            clear: none;
            border: 0 none transparent;
            border-radius: 0;
            background: none;
            background-image: none;
            background-position: 0% 0%;
            background-size: auto auto;
            background-repeat: repeat;
            background-origin: padding-box;
            background-clip: border-box;
            background-attachment: scroll;
            background-color: transparent;
            box-shadow: none;
            opacity: 1.0;
            transform: none;
            transition: none;
            direction: ltr;
            font-family: inherit;
            font-weight: inherit;
            color: inherit;
            font-size: inherit;
            line-height: inherit;
            font-style: inherit;
            font-variant: inherit;
            text-align: inherit;
            letter-spacing: inherit;
            text-decoration: inherit;
            text-indent: 0;
            text-transform: inherit;
            list-style-type: disc;
            text-shadow: none;
            font-smoothing: auto;
            vertical-align: baseline;
            cursor: inherit;
            white-space: inherit;
            word-break: normal;
            word-spacing: normal;
            word-wrap: normal;
        }

        .w-webflow-badge {
            position: fixed !important;
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            z-index: 2147483647 !important;
            top: auto !important;
            right: 12px !important;
            bottom: 12px !important;
            left: auto !important;
            color: #AAADB0 !important;
            background-color: #fff !important;
            border-radius: 3px !important;
            padding: 6px 8px 6px 6px !important;
            font-size: 12px !important;
            opacity: 1.0 !important;
            line-height: 14px !important;
            text-decoration: none !important;
            transform: none !important;
            margin: 0 !important;
            width: auto !important;
            height: auto !important;
            overflow: visible !important;
            white-space: nowrap;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1), 0px 1px 3px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }

        .w-webflow-badge>img {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            vertical-align: middle !important;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 38px;
            line-height: 44px;
            margin-top: 20px;
        }

        h2 {
            font-size: 32px;
            line-height: 36px;
            margin-top: 20px;
        }

        h3 {
            font-size: 24px;
            line-height: 30px;
            margin-top: 20px;
        }

        h4 {
            font-size: 18px;
            line-height: 24px;
            margin-top: 10px;
        }

        h5 {
            font-size: 14px;
            line-height: 20px;
            margin-top: 10px;
        }

        h6 {
            font-size: 12px;
            line-height: 18px;
            margin-top: 10px;
        }

        p {
            margin-top: 0;
            margin-bottom: 10px;
        }

        blockquote {
            margin: 0 0 10px 0;
            padding: 10px 20px;
            border-left: 5px solid #E2E2E2;
            font-size: 18px;
            line-height: 22px;
        }

        figure {
            margin: 0;
            margin-bottom: 10px;
        }

        figcaption {
            margin-top: 5px;
            text-align: center;
        }

        ul,
        ol {
            margin-top: 0px;
            margin-bottom: 10px;
            padding-left: 40px;
        }

        .w-list-unstyled {
            padding-left: 0;
            list-style: none;
        }

        .w-embed:before,
        .w-embed:after {
            content: " ";
            display: table;
            grid-column-start: 1;
            grid-row-start: 1;
            grid-column-end: 2;
            grid-row-end: 2;
        }

        .w-embed:after {
            clear: both;
        }

        .w-video {
            width: 100%;
            position: relative;
            padding: 0;
        }

        .w-video iframe,
        .w-video object,
        .w-video embed {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        fieldset {
            padding: 0;
            margin: 0;
            border: 0;
        }

        button,
        html input[type="button"],
        input[type="reset"] {
            border: 0;
            cursor: pointer;
            -webkit-appearance: button;
        }

        .w-form {
            margin: 0 0 15px;
        }

        .w-form-done {
            display: none;
            padding: 20px;
            text-align: center;
            background-color: #dddddd;
        }

        .w-form-fail {
            display: none;
            margin-top: 10px;
            padding: 10px;
            background-color: #ffdede;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .w-input,
        .w-select {
            display: block;
            width: 100%;
            height: 38px;
            padding: 8px 12px;
            margin-bottom: 10px;
            font-size: 14px;
            line-height: 1.428571429;
            color: #333333;
            vertical-align: middle;
            background-color: #ffffff;
            border: 1px solid #cccccc;
        }

        .w-input:-moz-placeholder,
        .w-select:-moz-placeholder {
            color: #999;
        }

        .w-input::-moz-placeholder,
        .w-select::-moz-placeholder {
            color: #999;
            opacity: 1;
        }

        .w-input:-ms-input-placeholder,
        .w-select:-ms-input-placeholder {
            color: #999;
        }

        .w-input::-webkit-input-placeholder,
        .w-select::-webkit-input-placeholder {
            color: #999;
        }

        .w-input:focus,
        .w-select:focus {
            border-color: #3898EC;
            outline: 0;
        }

        .w-input[disabled],
        .w-select[disabled],
        .w-input[readonly],
        .w-select[readonly],
        fieldset[disabled] .w-input,
        fieldset[disabled] .w-select {
            cursor: not-allowed;
            background-color: #eeeeee;
        }

        textarea.w-input,
        textarea.w-select {
            height: auto;
        }

        .w-select {
            background-color: #f3f3f3;
        }

        .w-select[multiple] {
            height: auto;
        }

        .w-form-label {
            display: inline-block;
            cursor: pointer;
            font-weight: normal;
            margin-bottom: 0px;
        }

        .w-radio {
            display: block;
            margin-bottom: 5px;
            padding-left: 20px;
        }

        .w-radio:before,
        .w-radio:after {
            content: " ";
            display: table;
            grid-column-start: 1;
            grid-row-start: 1;
            grid-column-end: 2;
            grid-row-end: 2;
        }

        .w-radio:after {
            clear: both;
        }

        .w-radio-input {
            margin: 4px 0 0;
            margin-top: 1px \9;
            line-height: normal;
            float: left;
            margin-left: -20px;
        }

        .w-radio-input {
            margin-top: 3px;
        }

        .w-file-upload {
            display: block;
            margin-bottom: 10px;
        }

        .w-file-upload-input {
            width: 0.1px;
            height: 0.1px;
            opacity: 0;
            overflow: hidden;
            position: absolute;
            z-index: -100;
        }

        .w-file-upload-default,
        .w-file-upload-uploading,
        .w-file-upload-success {
            display: inline-block;
            color: #333333;
        }

        .w-file-upload-error {
            display: block;
            margin-top: 10px;
        }

        .w-file-upload-default.w-hidden,
        .w-file-upload-uploading.w-hidden,
        .w-file-upload-error.w-hidden,
        .w-file-upload-success.w-hidden {
            display: none;
        }

        .w-file-upload-uploading-btn {
            display: flex;
            font-size: 14px;
            font-weight: normal;
            cursor: pointer;
            margin: 0;
            padding: 8px 12px;
            border: 1px solid #cccccc;
            background-color: #fafafa;
        }

        .w-file-upload-file {
            display: flex;
            flex-grow: 1;
            justify-content: space-between;
            margin: 0;
            padding: 8px 9px 8px 11px;
            border: 1px solid #cccccc;
            background-color: #fafafa;
        }

        .w-file-upload-file-name {
            font-size: 14px;
            font-weight: normal;
            display: block;
        }

        .w-file-remove-link {
            margin-top: 3px;
            margin-left: 10px;
            width: auto;
            height: auto;
            padding: 3px;
            display: block;
            cursor: pointer;
        }

        .w-icon-file-upload-remove {
            margin: auto;
            font-size: 10px;
        }

        .w-file-upload-error-msg {
            display: inline-block;
            color: #ea384c;
            padding: 2px 0;
        }

        .w-file-upload-info {
            display: inline-block;
            line-height: 38px;
            padding: 0 12px;
        }

        .w-file-upload-label {
            display: inline-block;
            font-size: 14px;
            font-weight: normal;
            cursor: pointer;
            margin: 0;
            padding: 8px 12px;
            border: 1px solid #cccccc;
            background-color: #fafafa;
        }

        .w-icon-file-upload-icon,
        .w-icon-file-upload-uploading {
            display: inline-block;
            margin-right: 8px;
            width: 20px;
        }

        .w-icon-file-upload-uploading {
            height: 20px;
        }

        .w-container {
            margin-left: auto;
            margin-right: auto;
            max-width: 940px;
        }

        .w-container:before,
        .w-container:after {
            content: " ";
            display: table;
            grid-column-start: 1;
            grid-row-start: 1;
            grid-column-end: 2;
            grid-row-end: 2;
        }

        .w-container:after {
            clear: both;
        }

        .w-container .w-row {
            margin-left: -10px;
            margin-right: -10px;
        }

        .w-row:before,
        .w-row:after {
            content: " ";
            display: table;
            grid-column-start: 1;
            grid-row-start: 1;
            grid-column-end: 2;
            grid-row-end: 2;
        }

        .w-row:after {
            clear: both;
        }

        .w-row .w-row {
            margin-left: 0;
            margin-right: 0;
        }

        .w-col {
            position: relative;
            float: left;
            width: 100%;
            min-height: 1px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .w-col .w-col {
            padding-left: 0;
            padding-right: 0;
        }

        .w-col-1 {
            width: 8.33333333%;
        }

        .w-col-2 {
            width: 16.66666667%;
        }

        .w-col-3 {
            width: 25%;
        }

        .w-col-4 {
            width: 33.33333333%;
        }

        .w-col-5 {
            width: 41.66666667%;
        }

        .w-col-6 {
            width: 50%;
        }

        .w-col-7 {
            width: 58.33333333%;
        }

        .w-col-8 {
            width: 66.66666667%;
        }

        .w-col-9 {
            width: 75%;
        }

        .w-col-10 {
            width: 83.33333333%;
        }

        .w-col-11 {
            width: 91.66666667%;
        }

        .w-col-12 {
            width: 100%;
        }

        .w-hidden-main {
            display: none !important;
        }

        @media screen and (max-width: 991px) {
            .w-container {
                max-width: 728px;
            }

            .w-hidden-main {
                display: inherit !important;
            }

            .w-hidden-medium {
                display: none !important;
            }

            .w-col-medium-1 {
                width: 8.33333333%;
            }

            .w-col-medium-2 {
                width: 16.66666667%;
            }

            .w-col-medium-3 {
                width: 25%;
            }

            .w-col-medium-4 {
                width: 33.33333333%;
            }

            .w-col-medium-5 {
                width: 41.66666667%;
            }

            .w-col-medium-6 {
                width: 50%;
            }

            .w-col-medium-7 {
                width: 58.33333333%;
            }

            .w-col-medium-8 {
                width: 66.66666667%;
            }

            .w-col-medium-9 {
                width: 75%;
            }

            .w-col-medium-10 {
                width: 83.33333333%;
            }

            .w-col-medium-11 {
                width: 91.66666667%;
            }

            .w-col-medium-12 {
                width: 100%;
            }

            .w-col-stack {
                width: 100%;
                left: auto;
                right: auto;
            }
        }

        @media screen and (max-width: 767px) {
            .w-hidden-main {
                display: inherit !important;
            }

            .w-hidden-medium {
                display: inherit !important;
            }

            .w-hidden-small {
                display: none !important;
            }

            .w-row,
            .w-container .w-row {
                margin-left: 0;
                margin-right: 0;
            }

            .w-col {
                width: 100%;
                left: auto;
                right: auto;
            }

            .w-col-small-1 {
                width: 8.33333333%;
            }

            .w-col-small-2 {
                width: 16.66666667%;
            }

            .w-col-small-3 {
                width: 25%;
            }

            .w-col-small-4 {
                width: 33.33333333%;
            }

            .w-col-small-5 {
                width: 41.66666667%;
            }

            .w-col-small-6 {
                width: 50%;
            }

            .w-col-small-7 {
                width: 58.33333333%;
            }

            .w-col-small-8 {
                width: 66.66666667%;
            }

            .w-col-small-9 {
                width: 75%;
            }

            .w-col-small-10 {
                width: 83.33333333%;
            }

            .w-col-small-11 {
                width: 91.66666667%;
            }

            .w-col-small-12 {
                width: 100%;
            }
        }

        .w-widget {
            position: relative;
        }

        .w-widget-map {
            width: 100%;
            height: 400px;
        }

        .w-widget-map label {
            width: auto;
            display: inline;
        }

        .w-widget-map img {
            max-width: inherit;
        }

        .w-widget-map .gm-style-iw {
            text-align: center;
        }

        .w-widget-map .gm-style-iw>button {
            display: none !important;
        }

        .w-widget-twitter {
            overflow: hidden;
        }

        .w-widget-twitter-count-shim {
            display: inline-block;
            vertical-align: top;
            position: relative;
            width: 28px;
            height: 20px;
            text-align: center;
            background: white;
            border: #758696 solid 1px;
            border-radius: 3px;
        }

        .w-widget-twitter-count-shim * {
            pointer-events: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .w-widget-twitter-count-shim .w-widget-twitter-count-inner {
            position: relative;
            font-size: 15px;
            line-height: 12px;
            text-align: center;
            color: #999;
            font-family: serif;
        }

        .w-widget-twitter-count-shim .w-widget-twitter-count-clear {
            position: relative;
            display: block;
        }

        .w-widget-twitter-count-shim.w--large {
            width: 36px;
            height: 28px;
        }

        .w-widget-twitter-count-shim.w--large .w-widget-twitter-count-inner {
            font-size: 18px;
            line-height: 18px;
        }

        .w-widget-twitter-count-shim:not(.w--vertical) {
            margin-left: 5px;
            margin-right: 8px;
        }

        .w-widget-twitter-count-shim:not(.w--vertical).w--large {
            margin-left: 6px;
        }

        .w-widget-twitter-count-shim:not(.w--vertical):before,
        .w-widget-twitter-count-shim:not(.w--vertical):after {
            top: 50%;
            left: 0;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
        }

        .w-widget-twitter-count-shim:not(.w--vertical):before {
            border-color: rgba(117, 134, 150, 0);
            border-right-color: #5d6c7b;
            border-width: 4px;
            margin-left: -9px;
            margin-top: -4px;
        }

        .w-widget-twitter-count-shim:not(.w--vertical).w--large:before {
            border-width: 5px;
            margin-left: -10px;
            margin-top: -5px;
        }

        .w-widget-twitter-count-shim:not(.w--vertical):after {
            border-color: rgba(255, 255, 255, 0);
            border-right-color: white;
            border-width: 4px;
            margin-left: -8px;
            margin-top: -4px;
        }

        .w-widget-twitter-count-shim:not(.w--vertical).w--large:after {
            border-width: 5px;
            margin-left: -9px;
            margin-top: -5px;
        }

        .w-widget-twitter-count-shim.w--vertical {
            width: 61px;
            height: 33px;
            margin-bottom: 8px;
        }

        .w-widget-twitter-count-shim.w--vertical:before,
        .w-widget-twitter-count-shim.w--vertical:after {
            top: 100%;
            left: 50%;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
        }

        .w-widget-twitter-count-shim.w--vertical:before {
            border-color: rgba(117, 134, 150, 0);
            border-top-color: #5d6c7b;
            border-width: 5px;
            margin-left: -5px;
        }

        .w-widget-twitter-count-shim.w--vertical:after {
            border-color: rgba(255, 255, 255, 0);
            border-top-color: white;
            border-width: 4px;
            margin-left: -4px;
        }

        .w-widget-twitter-count-shim.w--vertical .w-widget-twitter-count-inner {
            font-size: 18px;
            line-height: 22px;
        }

        .w-widget-twitter-count-shim.w--vertical.w--large {
            width: 76px;
        }

        .w-widget-gplus {
            overflow: hidden;
        }

        .w-background-video {
            position: relative;
            overflow: hidden;
            height: 500px;
            color: white;
        }

        .w-background-video>video {
            background-size: cover;
            background-position: 50% 50%;
            position: absolute;
            margin: auto;
            width: 100%;
            height: 100%;
            right: -100%;
            bottom: -100%;
            top: -100%;
            left: -100%;
            object-fit: cover;
            z-index: -100;
        }

        .w-background-video>video::-webkit-media-controls-start-playback-button {
            display: none !important;
            -webkit-appearance: none;
        }

        .w-slider {
            position: relative;
            height: 300px;
            text-align: center;
            background: #dddddd;
            clear: both;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
            tap-highlight-color: rgba(0, 0, 0, 0);
        }

        .w-slider-mask {
            position: relative;
            display: block;
            overflow: hidden;
            z-index: 1;
            left: 0;
            right: 0;
            height: 100%;
            white-space: nowrap;
        }

        .w-slide {
            position: relative;
            display: inline-block;
            vertical-align: top;
            width: 100%;
            height: 100%;
            white-space: normal;
            text-align: left;
        }

        .w-slider-nav {
            position: absolute;
            z-index: 2;
            top: auto;
            right: 0;
            bottom: 0;
            left: 0;
            margin: auto;
            padding-top: 10px;
            height: 40px;
            text-align: center;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
            tap-highlight-color: rgba(0, 0, 0, 0);
        }

        .w-slider-nav.w-round>div {
            border-radius: 100%;
        }

        .w-slider-nav.w-num>div {
            width: auto;
            height: auto;
            padding: 0.2em 0.5em;
            font-size: inherit;
            line-height: inherit;
        }

        .w-slider-nav.w-shadow>div {
            box-shadow: 0 0 3px rgba(51, 51, 51, 0.4);
        }

        .w-slider-nav-invert {
            color: #fff;
        }

        .w-slider-nav-invert>div {
            background-color: rgba(34, 34, 34, 0.4);
        }

        .w-slider-nav-invert>div.w-active {
            background-color: #222;
        }

        .w-slider-dot {
            position: relative;
            display: inline-block;
            width: 1em;
            height: 1em;
            background-color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            margin: 0 3px 0.5em;
            transition: background-color 100ms, color 100ms;
        }

        .w-slider-dot.w-active {
            background-color: #fff;
        }

        .w-slider-dot:focus {
            outline: none;
            box-shadow: 0px 0px 0px 2px #fff;
        }

        .w-slider-dot:focus.w-active {
            box-shadow: none;
        }

        .w-slider-arrow-left,
        .w-slider-arrow-right {
            position: absolute;
            width: 80px;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            margin: auto;
            cursor: pointer;
            overflow: hidden;
            color: white;
            font-size: 40px;
            -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
            tap-highlight-color: rgba(0, 0, 0, 0);
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        .w-slider-arrow-left [class^="w-icon-"],
        .w-slider-arrow-right [class^="w-icon-"],
        .w-slider-arrow-left [class*=" w-icon-"],
        .w-slider-arrow-right [class*=" w-icon-"] {
            position: absolute;
        }

        .w-slider-arrow-left:focus,
        .w-slider-arrow-right:focus {
            outline: 0;
        }

        .w-slider-arrow-left {
            z-index: 3;
            right: auto;
        }

        .w-slider-arrow-right {
            z-index: 4;
            left: auto;
        }

        .w-icon-slider-left,
        .w-icon-slider-right {
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            margin: auto;
            width: 1em;
            height: 1em;
        }

        .w-slider-aria-label {
            border: 0;
            clip: rect(0 0 0 0);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
        }

        .w-dropdown {
            display: inline-block;
            position: relative;
            text-align: left;
            margin-left: auto;
            margin-right: auto;
            z-index: 900;
        }

        .w-dropdown-btn,
        .w-dropdown-toggle,
        .w-dropdown-link {
            position: relative;
            vertical-align: top;
            text-decoration: none;
            color: #222222;
            padding: 20px;
            text-align: left;
            margin-left: auto;
            margin-right: auto;
            white-space: nowrap;
        }

        .w-dropdown-toggle {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            display: inline-block;
            cursor: pointer;
            padding-right: 40px;
        }

        .w-dropdown-toggle:focus {
            outline: 0;
        }

        .w-icon-dropdown-toggle {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            margin-right: 20px;
            width: 1em;
            height: 1em;
        }

        .w-dropdown-list {
            position: absolute;
            background: #dddddd;
            display: none;
            min-width: 100%;
        }

        .w-dropdown-list.w--open {
            display: block;
        }

        .w-dropdown-link {
            padding: 10px 20px;
            display: block;
            color: #222222;
        }

        .w-dropdown-link.w--current {
            color: #0082f3;
        }

        .w-dropdown-link:focus {
            outline: 0;
        }

        @media screen and (max-width: 767px) {
            .w-nav-brand {
                padding-left: 10px;
            }
        }

        /**
     * ## Note
     * Safari (on both iOS and OS X) does not handle viewport units (vh, vw) well.
     * For example percentage units do not work on descendants of elements that
     * have any dimensions expressed in viewport units. It also doesn’t handle them at
     * all in `calc()`.
     */
        /**
     * Wrapper around all lightbox elements
     *
     * 1. Since the lightbox can receive focus, IE also gives it an outline.
     * 2. Fixes flickering on Chrome when a transition is in progress
     *    underneath the lightbox.
     */
        .w-lightbox-backdrop {
            color: #000;
            cursor: auto;
            font-family: serif;
            font-size: medium;
            font-style: normal;
            font-variant: normal;
            font-weight: normal;
            letter-spacing: normal;
            line-height: normal;
            list-style: disc;
            text-align: start;
            text-indent: 0;
            text-shadow: none;
            text-transform: none;
            visibility: visible;
            white-space: normal;
            word-break: normal;
            word-spacing: normal;
            word-wrap: normal;
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            color: #fff;
            font-family: "Helvetica Neue", Helvetica, Ubuntu, "Segoe UI", Verdana, sans-serif;
            font-size: 17px;
            line-height: 1.2;
            font-weight: 300;
            text-align: center;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            outline: 0;
            /* 1 */
            opacity: 0;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            -webkit-tap-highlight-color: transparent;
            -webkit-transform: translate(0, 0);
            /* 2 */
        }

        /**
     * Neat trick to bind the rubberband effect to our canvas instead of the whole
     * document on iOS. It also prevents a bug that causes the document underneath to scroll.
     */
        .w-lightbox-backdrop,
        .w-lightbox-container {
            height: 100%;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
        }

        .w-lightbox-content {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        .w-lightbox-view {
            position: absolute;
            width: 100vw;
            height: 100vh;
            opacity: 0;
        }

        .w-lightbox-view:before {
            content: "";
            height: 100vh;
        }

        /* .w-lightbox-content */
        .w-lightbox-group,
        .w-lightbox-group .w-lightbox-view,
        .w-lightbox-group .w-lightbox-view:before {
            height: 86vh;
        }

        .w-lightbox-frame,
        .w-lightbox-view:before {
            display: inline-block;
            vertical-align: middle;
        }

        /*
     * 1. Remove default margin set by user-agent on the <figure> element.
     */
        .w-lightbox-figure {
            position: relative;
            margin: 0;
            /* 1 */
        }

        .w-lightbox-group .w-lightbox-figure {
            cursor: pointer;
        }

        /**
     * IE adds image dimensions as width and height attributes on the IMG tag,
     * but we need both width and height to be set to auto to enable scaling.
     */
        .w-lightbox-img {
            width: auto;
            height: auto;
            max-width: none;
        }

        /**
     * 1. Reset if style is set by user on "All Images"
     */
        .w-lightbox-image {
            display: block;
            float: none;
            /* 1 */
            max-width: 100vw;
            max-height: 100vh;
        }

        .w-lightbox-group .w-lightbox-image {
            max-height: 86vh;
        }

        .w-lightbox-caption {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            padding: .5em 1em;
            background: rgba(0, 0, 0, 0.4);
            text-align: left;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }

        .w-lightbox-embed {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .w-lightbox-control {
            position: absolute;
            top: 0;
            width: 4em;
            background-size: 24px;
            background-repeat: no-repeat;
            background-position: center;
            cursor: pointer;
            -webkit-transition: all .3s;
            transition: all .3s;
        }

        .w-lightbox-left {
            display: none;
            bottom: 0;
            left: 0;
            /* <svg xmlns="http://www.w3.org/2000/svg" viewBox="-20 0 24 40" width="24" height="40"><g transform="rotate(45)"><path d="m0 0h5v23h23v5h-28z" opacity=".4"/><path d="m1 1h3v23h23v3h-26z" fill="#fff"/></g></svg> */
            background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9Ii0yMCAwIDI0IDQwIiB3aWR0aD0iMjQiIGhlaWdodD0iNDAiPjxnIHRyYW5zZm9ybT0icm90YXRlKDQ1KSI+PHBhdGggZD0ibTAgMGg1djIzaDIzdjVoLTI4eiIgb3BhY2l0eT0iLjQiLz48cGF0aCBkPSJtMSAxaDN2MjNoMjN2M2gtMjZ6IiBmaWxsPSIjZmZmIi8+PC9nPjwvc3ZnPg==");
        }

        .w-lightbox-right {
            display: none;
            right: 0;
            bottom: 0;
            /* <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 0 24 40" width="24" height="40"><g transform="rotate(45)"><path d="m0-0h28v28h-5v-23h-23z" opacity=".4"/><path d="m1 1h26v26h-3v-23h-23z" fill="#fff"/></g></svg> */
            background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9Ii00IDAgMjQgNDAiIHdpZHRoPSIyNCIgaGVpZ2h0PSI0MCI+PGcgdHJhbnNmb3JtPSJyb3RhdGUoNDUpIj48cGF0aCBkPSJtMC0waDI4djI4aC01di0yM2gtMjN6IiBvcGFjaXR5PSIuNCIvPjxwYXRoIGQ9Im0xIDFoMjZ2MjZoLTN2LTIzaC0yM3oiIGZpbGw9IiNmZmYiLz48L2c+PC9zdmc+");
        }

        /*
     * Without specifying the with and height inside the SVG, all versions of IE render the icon too small.
     * The bug does not seem to manifest itself if the elements are tall enough such as the above arrows.
     * (http://stackoverflow.com/questions/16092114/background-size-differs-in-internet-explorer)
     */
        .w-lightbox-close {
            right: 0;
            height: 2.6em;
            /* <svg xmlns="http://www.w3.org/2000/svg" viewBox="-4 0 18 17" width="18" height="17"><g transform="rotate(45)"><path d="m0 0h7v-7h5v7h7v5h-7v7h-5v-7h-7z" opacity=".4"/><path d="m1 1h7v-7h3v7h7v3h-7v7h-3v-7h-7z" fill="#fff"/></g></svg> */
            background-image: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9Ii00IDAgMTggMTciIHdpZHRoPSIxOCIgaGVpZ2h0PSIxNyI+PGcgdHJhbnNmb3JtPSJyb3RhdGUoNDUpIj48cGF0aCBkPSJtMCAwaDd2LTdoNXY3aDd2NWgtN3Y3aC01di03aC03eiIgb3BhY2l0eT0iLjQiLz48cGF0aCBkPSJtMSAxaDd2LTdoM3Y3aDd2M2gtN3Y3aC0zdi03aC03eiIgZmlsbD0iI2ZmZiIvPjwvZz48L3N2Zz4=");
    background-size: 18px;
  }

  /**
 * 1. All IE versions add extra space at the bottom without this.
 */
  .w-lightbox-strip {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 0 1vh;
    line-height: 0;
    /* 1 */
    white-space: nowrap;
    overflow-x: auto;
    overflow-y: hidden;
  }

  /*
 * 1. We use content-box to avoid having to do `width: calc(10vh + 2vw)`
 *    which doesn’t work in Safari anyway.
 * 2. Chrome renders images pixelated when switching to GPU. Making sure
 *    the parent is also rendered on the GPU (by setting translate3d for
 *    example) fixes this behavior.
 */
  .w-lightbox-item {
    display: inline-block;
    width: 10vh;
    padding: 2vh 1vh;
    box-sizing: content-box;
    /* 1 */
    cursor: pointer;
    -webkit-transform: translate3d(0, 0, 0);
    /* 2 */
  }

  .w-lightbox-active {
    opacity: .3;
  }

  .w-lightbox-thumbnail {
    position: relative;
    height: 10vh;
    background: #222;
    overflow: hidden;
  }

  .w-lightbox-thumbnail-image {
    position: absolute;
    top: 0;
    left: 0;
  }

  .w-lightbox-thumbnail .w-lightbox-tall {
    top: 50%;
    width: 100%;
    -webkit-transform: translate(0, -50%);
    -ms-transform: translate(0, -50%);
    transform: translate(0, -50%);
  }

  .w-lightbox-thumbnail .w-lightbox-wide {
    left: 50%;
    height: 100%;
    -webkit-transform: translate(-50%, 0);
    -ms-transform: translate(-50%, 0);
    transform: translate(-50%, 0);
  }

  /*
 * Spinner
 *
 * Absolute pixel values are used to avoid rounding errors that would cause
 * the white spinning element to be misaligned with the track.
 */
  .w-lightbox-spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    box-sizing: border-box;
    width: 40px;
    height: 40px;
    margin-top: -20px;
    margin-left: -20px;
    border: 5px solid rgba(0, 0, 0, 0.4);
    border-radius: 50%;
    -webkit-animation: spin .8s infinite linear;
    animation: spin .8s infinite linear;
  }

  .w-lightbox-spinner:after {
    content: "";
                    position: absolute;
                    top: -4px;
                    right: -4px;
                    bottom: -4px;
                    left: -4px;
                    border: 3px solid transparent;
                    border-bottom-color: #fff;
                    border-radius: 50%;
            }

            /*
     * Utility classes
     */
            .w-lightbox-hide {
                display: none;
            }

            .w-lightbox-noscroll {
                overflow: hidden;
            }

            @media (min-width: 768px) {
                .w-lightbox-content {
                    height: 96vh;
                    margin-top: 2vh;
                }

                .w-lightbox-view,
                .w-lightbox-view:before {
                    height: 96vh;
                }

                /* .w-lightbox-content */
                .w-lightbox-group,
                .w-lightbox-group .w-lightbox-view,
                .w-lightbox-group .w-lightbox-view:before {
                    height: 84vh;
                }

                .w-lightbox-image {
                    max-width: 96vw;
                    max-height: 96vh;
                }

                .w-lightbox-group .w-lightbox-image {
                    max-width: 82.3vw;
                    max-height: 84vh;
                }

                .w-lightbox-left,
                .w-lightbox-right {
                    display: block;
                    opacity: .5;
                }

                .w-lightbox-close {
                    opacity: .8;
                }

                .w-lightbox-control:hover {
                    opacity: 1;
                }
            }

            .w-lightbox-inactive,
            .w-lightbox-inactive:hover {
                opacity: 0;
            }

            .w-richtext:before,
            .w-richtext:after {
                content: " ";
                display: table;
                grid-column-start: 1;
                grid-row-start: 1;
                grid-column-end: 2;
                grid-row-end: 2;
            }

            .w-richtext:after {
                clear: both;
            }

            .w-richtext[contenteditable="true"]:before,
            .w-richtext[contenteditable="true"]:after {
                white-space: initial;
            }

            .w-richtext ol,
            .w-richtext ul {
                overflow: hidden;
            }

            .w-richtext .w-richtext-figure-selected.w-richtext-figure-type-video div:after,
            .w-richtext .w-richtext-figure-selected[data-rt-type="video"] div:after {
                outline: 2px solid #2895f7;
            }

            .w-richtext .w-richtext-figure-selected.w-richtext-figure-type-image div,
            .w-richtext .w-richtext-figure-selected[data-rt-type="image"] div {
                outline: 2px solid #2895f7;
            }

            .w-richtext figure.w-richtext-figure-type-video>div:after,
            .w-richtext figure[data-rt-type="video"]>div:after {
                content: '';
                position: absolute;
                display: none;
                left: 0;
                top: 0;
                right: 0;
                bottom: 0;
            }

            .w-richtext figure {
                position: relative;
                max-width: 60%;
            }

            .w-richtext figure>div:before {
                cursor: default !important;
            }

            .w-richtext figure img {
                width: 100%;
            }

            .w-richtext figure figcaption.w-richtext-figcaption-placeholder {
                opacity: 0.6;
            }

            .w-richtext figure div {
                /* fix incorrectly sized selection border in the data manager */
                font-size: 0px;
                color: transparent;
            }

            .w-richtext figure.w-richtext-figure-type-image,
            .w-richtext figure[data-rt-type="image"] {
                display: table;
            }

            .w-richtext figure.w-richtext-figure-type-image>div,
            .w-richtext figure[data-rt-type="image"]>div {
                display: inline-block;
            }

            .w-richtext figure.w-richtext-figure-type-image>figcaption,
            .w-richtext figure[data-rt-type="image"]>figcaption {
                display: table-caption;
                caption-side: bottom;
            }

            .w-richtext figure.w-richtext-figure-type-video,
            .w-richtext figure[data-rt-type="video"] {
                width: 60%;
                height: 0;
            }

            .w-richtext figure.w-richtext-figure-type-video iframe,
            .w-richtext figure[data-rt-type="video"] iframe {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
            }

            .w-richtext figure.w-richtext-figure-type-video>div,
            .w-richtext figure[data-rt-type="video"]>div {
                width: 100%;
            }

            .w-richtext figure.w-richtext-align-center {
                margin-right: auto;
                margin-left: auto;
                clear: both;
            }

            .w-richtext figure.w-richtext-align-center.w-richtext-figure-type-image>div,
            .w-richtext figure.w-richtext-align-center[data-rt-type="image"]>div {
                max-width: 100%;
            }

            .w-richtext figure.w-richtext-align-normal {
                clear: both;
            }

            .w-richtext figure.w-richtext-align-fullwidth {
                width: 100%;
                max-width: 100%;
                text-align: center;
                clear: both;
                display: block;
                margin-right: auto;
                margin-left: auto;
            }

            .w-richtext figure.w-richtext-align-fullwidth>div {
                display: inline-block;
                /* padding-bottom is used for aspect ratios in video figures
          we want the div to inherit that so hover/selection borders in the designer-canvas
          fit right*/
                padding-bottom: inherit;
            }

            .w-richtext figure.w-richtext-align-fullwidth>figcaption {
                display: block;
            }

            .w-richtext figure.w-richtext-align-floatleft {
                float: left;
                margin-right: 15px;
                clear: none;
            }

            .w-richtext figure.w-richtext-align-floatright {
                float: right;
                margin-left: 15px;
                clear: none;
            }

            .w-nav {
                position: relative;
                background: #dddddd;
                z-index: 1000;
            }

            .w-nav:before,
            .w-nav:after {
                content: " ";
                display: table;
                grid-column-start: 1;
                grid-row-start: 1;
                grid-column-end: 2;
                grid-row-end: 2;
            }

            .w-nav:after {
                clear: both;
            }

            .w-nav-brand {
                position: relative;
                float: left;
                text-decoration: none;
                color: #333333;
            }

            .w-nav-link {
                position: relative;
                display: inline-block;
                vertical-align: top;
                text-decoration: none;
                color: #222222;
                padding: 20px;
                text-align: left;
                margin-left: auto;
                margin-right: auto;
            }

            .w-nav-link.w--current {
                color: #0082f3;
            }

            .w-nav-menu {
                position: relative;
                float: right;
            }

            [data-nav-menu-open] {
                display: block !important;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: #C8C8C8;
                text-align: center;
                overflow: visible;
                min-width: 200px;
            }

            .w--nav-link-open {
                display: block;
                position: relative;
            }

            .w-nav-overlay {
                position: absolute;
                overflow: hidden;
                display: none;
                top: 100%;
                left: 0;
                right: 0;
                width: 100%;
            }

            .w-nav-overlay [data-nav-menu-open] {
                top: 0;
            }

            .w-nav[data-animation="over-left"] .w-nav-overlay {
                width: auto;
            }

            .w-nav[data-animation="over-left"] .w-nav-overlay,
            .w-nav[data-animation="over-left"] [data-nav-menu-open] {
                right: auto;
                z-index: 1;
                top: 0;
            }

            .w-nav[data-animation="over-right"] .w-nav-overlay {
                width: auto;
            }

            .w-nav[data-animation="over-right"] .w-nav-overlay,
            .w-nav[data-animation="over-right"] [data-nav-menu-open] {
                left: auto;
                z-index: 1;
                top: 0;
            }

            .w-nav-button {
                position: relative;
                float: right;
                padding: 18px;
                font-size: 24px;
                display: none;
                cursor: pointer;
                -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                tap-highlight-color: rgba(0, 0, 0, 0);
                -webkit-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
            }

            .w-nav-button:focus {
                outline: 0;
            }

            .w-nav-button.w--open {
                background-color: #C8C8C8;
                color: white;
            }

            .w-nav[data-collapse="all"] .w-nav-menu {
                display: none;
            }

            .w-nav[data-collapse="all"] .w-nav-button {
                display: block;
            }

            .w--nav-dropdown-open {
                display: block;
            }

            .w--nav-dropdown-toggle-open {
                display: block;
            }

            .w--nav-dropdown-list-open {
                position: static;
            }

            @media screen and (max-width: 991px) {
                .w-nav[data-collapse="medium"] .w-nav-menu {
                    display: none;
                }

                .w-nav[data-collapse="medium"] .w-nav-button {
                    display: block;
                }
            }

            @media screen and (max-width: 767px) {
                .w-nav[data-collapse="small"] .w-nav-menu {
                    display: none;
                }

                .w-nav[data-collapse="small"] .w-nav-button {
                    display: block;
                }

                .w-nav-brand {
                    padding-left: 10px;
                }
            }

            .w-tabs {
                position: relative;
            }

            .w-tabs:before,
            .w-tabs:after {
                content: " ";
                display: table;
                grid-column-start: 1;
                grid-row-start: 1;
                grid-column-end: 2;
                grid-row-end: 2;
            }

            .w-tabs:after {
                clear: both;
            }

            .w-tab-menu {
                position: relative;
            }

            .w-tab-link {
                position: relative;
                display: inline-block;
                vertical-align: top;
                text-decoration: none;
                padding: 9px 30px;
                text-align: left;
                cursor: pointer;
                color: #222222;
                background-color: #dddddd;
            }

            .w-tab-link.w--current {
                background-color: #C8C8C8;
            }

            .w-tab-link:focus {
                outline: 0;
            }

            .w-tab-content {
                position: relative;
                display: block;
                overflow: hidden;
            }

            .w-tab-pane {
                position: relative;
                display: none;
            }

            .w--tab-active {
                display: block;
            }

            .w-ix-emptyfix:after {
                content: "";
            }

            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }

            .w-dyn-empty {
                padding: 10px;
                background-color: #dddddd;
            }

            .w-dyn-hide {
                display: none !important;
            }

            .w-dyn-bind-empty {
                display: none !important;
            }

            .w-condition-invisible {
                display: none !important;
            }

            body {
                font-family: Arial, 'Helvetica Neue', Helvetica, sans-serif;
                color: #333;
                font-size: 14px;
                line-height: 20px;
            }

            .orientacoes-tag {
                margin-top: 50px;
                margin-bottom: 20px;
                padding: 10px 10px 10px 0px;
                border-top: 3px solid rgba(51, 51, 51, 0.26);
                background-color: transparent;
                font-family: 'Open Sans', sans-serif;
                color: rgba(189, 26, 26, 0.98);
                font-weight: 400;
            }

            .btn-simples {
                width: 100%;
                margin-top: 5px;
                padding-top: 20px;
                padding-bottom: 20px;
                background-color: #ffad00;
                color: #fff;
                font-size: 17px;
                text-align: center;
                text-decoration: none;
                text-transform: uppercase;
            }

            .btn-simples:hover {
                background-color: #e8b70c;
            }

            .btn-simples.btn-simples-ativo {
                background-color: #e88a0c;
                font-size: 17px;
            }

            .paginacao-link {
                margin-right: 5px;
                padding: 10px 15px;
                background-color: #ffad00;
                color: #fff;
                font-weight: 700;
                text-align: center;
                text-decoration: none;
            }

            .paginacao-link:hover {
                background-color: #e8b70c;
            }

            .paginacao-link.paginacao-link-ativo {
                background-color: #e88a0c;
            }

            .paginacao-itens {
                display: inline-block;
            }

            .orientacoes-img {
                padding-left: 8px;
            }

            .orientacoes-txt {
                padding-top: 11px;
                padding-bottom: 9px;
            }

            .paginacao-box {
                text-align: center;
            }

            .orientacoes-container {
                padding-bottom: 30px;
            }

            .msg-padrao {
                margin-top: 14px;
                margin-bottom: 14px;
                padding: 14px;
                border-style: solid;
                border-width: 1px;
                border-color: rgba(0, 0, 0, 0.27);
                border-radius: 3px;
                color: #5a5555;
            }

            .msg-padrao.msg-sucesso {
                border-color: rgba(26, 124, 7, 0.27);
                background-color: #eefdf2;
                color: #0e832f;
            }

            .msg-padrao.msg-erro {
                border-color: rgba(121, 20, 20, 0.27);
                background-color: #ffe9e9;
                color: #af2222;
            }

            .msg-padrao-link {
                color: #1b1717;
            }

            .msg-padrao-link:hover {
                color: #636363;
            }

            .msg-padrao-link:active {
                color: #615c5c;
            }

            .msg-padrao-link:focus {
                color: #636363;
            }

            .msg-sucesso-link {
                color: #01b434;
            }

            .msg-sucesso-link:hover {
                color: #09ad38;
            }

            .msg-sucesso-link:focus {
                color: #09ad38;
            }

            .msg-erro-link {
                color: #af2222;
            }

            .msg-erro-link:hover {
                color: #d86c6c;
            }

            .msg-erro-link:focus {
                color: #d86c6c;
            }

            .icone-padrao {
                display: inline-block;
                font-family: Fontawesome, sans-serif;
                font-weight: 400;
            }

            .icone-padrao.msg-icone {
                padding-right: 3px;
                float: left;
                clear: left;
            }

            .icone-padrao.icone-servico {
                position: relative;
                bottom: 44px;
            }

            .icone-padrao.seta-migalha {
                margin-right: 10px;
                margin-left: 10px;
                color: #666;
            }

            .tsdsdfs {
                display: inline-block;
                padding-left: 5px;
            }

            .inline-block {
                display: inline-block;
            }

            .orientacoes-icone-agrupa {
                display: inline-block;
                width: 50%;
                padding: 6px;
                font-size: 18px;
            }

            .galeria-01 {
                position: relative;
                overflow: hidden;
                width: 100%;
            }

            .galeria-imagem-01 {
                position: static;
            }

            .mask-cover {
                position: absolute;
                left: 0px;
                top: 0px;
                right: 0px;
                bottom: 0px;
                display: none;
                padding-top: 85px;
                padding-bottom: 85px;
                -webkit-box-orient: vertical;
                -webkit-box-direction: normal;
                -webkit-flex-direction: column;
                -ms-flex-direction: column;
                flex-direction: column;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                background-color: rgba(0, 0, 0, 0.67);
                opacity: 1;
                -webkit-transform: translate(0px, 220px);
                -ms-transform: translate(0px, 220px);
                transform: translate(0px, 220px);
                font-family: 'Open Sans', sans-serif;
                color: #fff;
                font-weight: 600;
                text-align: center;
                text-transform: uppercase;
            }

            .ico-plus {
                width: 100%;
            }

            .legenda-foto {
                width: 100%;
            }

            .div-menu-lateral-esquerdo {
                width: 22%;
                margin-right: 10px;
                float: left;
            }

            .link-menu-lateral {
                width: 100%;
                margin-bottom: 5px;
                padding: 10px;
                background-color: #f90;
                -webkit-transition: all 200ms ease-in-out;
                transition: all 200ms ease-in-out;
                font-family: 'Open Sans', sans-serif;
                color: #fff;
                font-size: 12px;
                font-weight: 600;
            }

            .link-menu-lateral:hover {
                letter-spacing: 2px;
            }

            .link-menu-lateral.ativo {
                background-color: #b16e09;
            }

            .nav-menu-lateral-esquerdo {
                float: none;
            }

            .menu-lateral-esquerdo {
                padding: 10px;
                background-color: rgba(0, 0, 0, 0.07);
            }

            .menu-lateral-esquerdo-v2 {
                background-color: transparent;
            }

            .link-menu-lateral-v2 {
                width: 100%;
                margin-bottom: 5px;
                padding-top: 10px;
                padding-bottom: 10px;
                padding-left: 20px;
                background-color: #f90;
                font-family: 'Open Sans', sans-serif;
                color: #fff;
                font-size: 12px;
                font-weight: 600;
            }

            .link-menu-lateral-v2:hover {
                background-color: #e28802;
            }

            .link-menu-lateral-v2.ativo {
                background-color: #b86e00;
            }

            .nav-menu-lateral-esquerdo-v2 {
                float: none;
            }

            .light-galeria-02 {
                position: relative;
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                width: 100%;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                -webkit-transition: all 500ms ease-in-out;
                transition: all 500ms ease-in-out;
                font-family: 'Open Sans', sans-serif;
                color: #fff;
                line-height: 35px;
            }

            .light-galeria-02:hover {
                line-height: 20px;
            }

            .galeria-foto-v02 {
                width: 100%;
            }

            .legenda--v2 {
                position: absolute;
                left: 0px;
                top: 0px;
                right: 0px;
                display: block;
                width: 90%;
                margin: 134px auto;
                padding: 16px 11px;
                text-align: center;
                text-shadow: 1px 1px 2px #000;
            }

            .arrow-galeria-v2 {
                font-family: Fontawesome, sans-serif;
                font-size: 28px;
            }

            .legenda-v2-01 {
                font-family: 'Open Sans', sans-serif;
                color: #fff;
                font-size: 18px;
            }

            .legenda-v2-03 {
                margin-top: 10px;
                font-size: 22px;
                font-weight: 600;
                text-transform: uppercase;
            }

            .div-arrow {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                width: 30px;
                height: 30px;
                margin-top: 10px;
                margin-right: auto;
                margin-left: auto;
                padding-top: 0px;
                padding-bottom: 0px;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                background-color: #f90;
                text-shadow: none;
            }

            .produto-nome {
                display: inline;
                width: 100%;
                font-size: 22px;
                font-weight: 700;
            }

            .mask-cover-v2 {
                position: absolute;
                display: block;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.6);
                opacity: 0;
            }

            .img-teste {
                -webkit-filter: contrast(200%);
                filter: contrast(200%);
            }

            .img-teste:hover {
                -webkit-filter: none;
                filter: none;
            }

            .limite-site {
                display: block;
                max-width: 1170px;
                margin-right: auto;
                margin-left: auto;
            }

            .card-wp {
                position: relative;
                -webkit-transition: -webkit-transform 1000ms ease;
                transition: -webkit-transform 1000ms ease;
                transition: transform 1000ms ease;
                transition: transform 1000ms ease, -webkit-transform 1000ms ease;
                -webkit-transform-style: preserve-3d;
                transform-style: preserve-3d;
            }

            .card-wp:hover {
                -webkit-transform: rotateX(0deg) rotateY(180deg) rotateZ(0deg);
                transform: rotateX(0deg) rotateY(180deg) rotateZ(0deg);
            }

            .card01 {
                position: absolute;
                left: 0px;
                top: 0px;
                right: 0px;
                display: block;
                width: 300px;
                height: 400px;
                margin-right: auto;
                margin-left: auto;
                background-image: url('../images/COSTURA_OK.jpg');
                background-position: 15% 50%;
                background-size: cover;
                -webkit-backface-visibility: hidden;
                backface-visibility: hidden;
            }

            .card02 {
                position: absolute;
                left: 0px;
                top: 0px;
                right: 0px;
                display: block;
                width: 300px;
                height: 400px;
                margin-right: auto;
                margin-left: auto;
                padding: 15px;
                background-color: #333;
                -webkit-backface-visibility: hidden;
                backface-visibility: hidden;
                -webkit-transform: rotateX(0deg) rotateY(180deg) rotateZ(0deg);
                transform: rotateX(0deg) rotateY(180deg) rotateZ(0deg);
                color: #fff;
                -webkit-transform-style: preserve-3d;
                transform-style: preserve-3d;
            }

            .texto-produto-card {
                font-size: 16px;
                line-height: 27px;
                font-weight: 300;
                text-align: center;
            }

            .h3-produto {
                text-align: center;
            }

            .img-produto {
                height: 220px;
                border-bottom: 14px solid rgba(0, 0, 0, 0.58);
                background-image: url('../images/220.png');
                background-position: 0px 0px;
                background-size: cover;
            }

            .h2-produto {
                margin-top: 0px;
                margin-bottom: 5px;
                font-size: 17px;
                line-height: 25px;
            }

            .produto-des {
                padding: 10px 15px;
                background-color: #333;
                font-family: 'Open Sans', sans-serif;
                color: #fff;
                font-size: 12px;
                text-align: center;
            }

            .link-veja-mais {
                display: block;
                width: 75px;
                margin-top: 5px;
                margin-right: auto;
                margin-left: auto;
                padding-right: 6px;
                padding-left: 6px;
                color: hsla(0, 0%, 100%, 0.43);
                font-size: 12px;
                text-align: center;
                text-decoration: none;
            }

            .link-veja-mais:hover {
                color: #fff;
            }

            .linha {
                margin-top: 49px;
            }

            .img-produto-2 {
                position: relative;
                left: 0px;
                top: 0px;
                right: 0px;
                bottom: 0px;
                width: 100%;
                height: 100%;
            }

            .mask-produto-2 {
                position: absolute;
                left: 0px;
                top: 0px;
                right: 0px;
                bottom: 0px;
                padding: 20px;
                background-image: -webkit-gradient(linear, left top, left bottom, from(rgba(0, 0, 0, 0.67)), to(rgba(0, 0, 0, 0.67)));
                background-image: linear-gradient(180deg, rgba(0, 0, 0, 0.67), rgba(0, 0, 0, 0.67));
            }

            .produto2 {
                position: relative;
            }

            .titulo-produto-2 {
                margin-top: 0px;
                margin-bottom: 15px;
                color: #fff;
                font-size: 20px;
                text-align: center;
            }

            .txt-produto-2 {
                color: #e9e4e4;
                line-height: 15px;
                text-align: justify;
            }

            .link-produtos-2 {
                position: absolute;
                right: -139px;
                bottom: 10px;
                width: 100%;
                float: right;
                -webkit-transition: all 210ms ease-in-out;
                transition: all 210ms ease-in-out;
                color: #fff;
                text-decoration: none;
            }

            .link-produtos-2:hover {
                color: hsla(0, 0%, 100%, 0.6);
            }

            .clientes-1 {
                height: auto;
            }

            .seta {
                position: relative;
                left: 0px;
                top: 0px;
                right: 0px;
                bottom: 0px;
                display: block;
                margin-right: 0px;
                margin-left: 0px;
                color: #14662f;
            }

            .seta.seta-direita {
                margin-left: 40px;
            }

            .clientes-1-slide {
                height: 180px;
                background-color: hsla(0, 0%, 86.7%, 0);
            }

            .mascara-cliente-padrao {
                display: block;
                width: 900px;
                margin-right: auto;
                margin-left: auto;
            }

            .arrow {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                -webkit-box-orient: horizontal;
                -webkit-box-direction: normal;
                -webkit-flex-direction: row;
                -ms-flex-direction: row;
                flex-direction: row;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
            }

            .logo-cliente-1 {
                -webkit-filter: grayscale(100%);
                filter: grayscale(100%);
                -webkit-transition: all 200ms ease;
                transition: all 200ms ease;
            }

            .logo-cliente-1:hover {
                -webkit-filter: grayscale(0%);
                filter: grayscale(0%);
            }

            .circulo-servico-1 {
                position: relative;
                width: 150px;
                height: 150px;
                border: 2px solid #000;
                border-radius: 150px;
                background-color: #fff;
            }

            .circulo-servico-1.center {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                font-size: 40px;
            }

            .quadrado-servico-1 {
                position: absolute;
                top: 58px;
                width: 200px;
                height: 200px;
                padding: 10px;
                border: 2px solid #000;
                background-color: #fff;
            }

            .servicos-1 {
                position: relative;
                left: 0px;
                top: 0px;
                right: 0px;
                bottom: 0px;
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                margin-bottom: 183px;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
            }

            .h2-servico-1 {
                margin-top: 0px;
                font-size: 25px;
                text-align: center;
            }

            .p-servico-1 {
                text-align: justify;
            }

            .link-servico-1 {
                position: absolute;
                right: 10px;
                bottom: 5px;
                -webkit-transition: all 833ms ease;
                transition: all 833ms ease;
                color: #000;
                text-decoration: none;
            }

            .link-servico-1:hover {
                color: rgba(0, 0, 0, 0.6);
            }

            .botao-submit {
                height: 50px;
                padding-right: 18px;
                padding-left: 18px;
                border-style: none none solid solid;
                border-width: 1px;
                border-color: #f90;
                background-color: #fff;
                -webkit-transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                color: #555;
            }

            .botao-submit:hover {
                border-color: #d58104;
                border-top-style: solid;
                border-right-style: solid;
                background-color: #f90;
                color: #fff;
            }

            .campo-form-estlo-01 {
                height: 50px;
                border-style: none none solid solid;
                border-width: 1px;
                border-color: #000 rgba(0, 0, 0, 0.34) rgba(0, 0, 0, 0.16) rgba(0, 0, 0, 0.16);
                font-weight: 400;
            }

            .campo-form-estlo-01:hover {
                border-bottom-color: rgba(0, 0, 0, 0.22);
                border-left-color: rgba(0, 0, 0, 0.22);
            }

            .campo-form-estlo-01:focus {
                border-bottom-color: #f90;
                border-left-color: #f90;
            }

            .campo-form-estlo-01.erro {
                margin-bottom: 5px;
                border-bottom-color: #f90;
                border-left-color: #f90;
            }

            .texto-label {
                color: #555;
                font-weight: 600;
            }

            .texto-label.texto-erro {
                margin-bottom: 5px;
                color: #f90;
                font-size: 13px;
                font-weight: 400;
            }

            .texto-label.texto-erro-02 {
                color: rgba(216, 33, 33, 0.98);
                font-size: 13px;
                font-weight: 400;
            }

            .campo-mensagem-estilo-01 {
                min-height: 120px;
                border-style: none none solid solid;
                border-color: #000 #000 rgba(0, 0, 0, 0.16) rgba(0, 0, 0, 0.16);
                border-top-width: 1px;
                border-right-width: 1px;
                font-weight: 400;
            }

            .campo-mensagem-estilo-01:hover {
                border-bottom-color: rgba(0, 0, 0, 0.22);
                border-left-color: rgba(0, 0, 0, 0.22);
            }

            .campo-mensagem-estilo-01:focus {
                border-bottom-color: #f90;
                border-left-color: #f90;
            }

            .formulario-estilo-01 {
                width: 45%;
                margin-top: 34px;
                float: left;
            }

            .formulario-estilo-02 {
                width: 45%;
                margin-top: 34px;
                margin-left: 10%;
                float: left;
            }

            .campo-form-estilo-02 {
                height: 50px;
                border-style: solid;
                border-width: 2px;
                border-color: rgba(0, 0, 0, 0.26);
                border-radius: 3px;
                -webkit-transition: border 400ms cubic-bezier(.55, .085, .68, .53);
                transition: border 400ms cubic-bezier(.55, .085, .68, .53);
                font-weight: 300;
            }

            .campo-form-estilo-02:hover {
                border-color: rgba(0, 0, 0, 0.99);
            }

            .campo-form-estilo-02:focus {
                border-color: rgba(216, 33, 33, 0.98);
            }

            .campo-form-estilo-02.erro-estilo-02 {
                margin-bottom: 5px;
                border-color: rgba(216, 33, 33, 0.98);
            }

            .campo-mensagem-estilo-02 {
                min-height: 120px;
                border-style: solid;
                border-width: 2px;
                border-color: rgba(0, 0, 0, 0.26);
                border-radius: 3px;
                -webkit-transition: border 400ms cubic-bezier(.55, .085, .68, .53);
                transition: border 400ms cubic-bezier(.55, .085, .68, .53);
                font-weight: 300;
            }

            .campo-mensagem-estilo-02:hover {
                border-color: #000;
            }

            .campo-mensagem-estilo-02:focus {
                border-color: rgba(216, 33, 33, 0.98);
            }

            .botao-submit-02 {
                padding-right: 25px;
                padding-left: 25px;
                border-radius: 3px;
                background-color: #097216;
                -webkit-transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                color: #fff;
            }

            .botao-submit-02:hover {
                border-style: none;
                border-color: rgba(189, 26, 26, 0.98);
                background-color: rgba(25, 109, 9, 0.98);
            }

            .botao-submit-02:focus {
                background-color: rgba(25, 109, 9, 0.98);
            }

            .div-form-estilo {
                display: inline-block;
                width: 100%;
            }

            .formulario-padrao {
                width: 45%;
                margin-top: 34px;
                float: left;
            }

            .campo-form-padrao {
                height: 50px;
                font-weight: 400;
            }

            .campo-form-padrao:focus {
                border: 1px solid #f90;
            }

            .campo-form-padrao.erro-padrao {
                margin-bottom: 5px;
                border: 1px solid #f90;
            }

            .campo-mensagem-padrao {
                min-height: 120px;
                font-weight: 400;
            }

            .campo-mensagem-padrao:focus {
                border: 1px solid #f90;
            }

            .botao-submit-padrao {
                height: 50px;
                padding-right: 18px;
                padding-left: 18px;
                background-color: #f90;
                color: #fff;
            }

            .div-form-padrao {
                display: block;
                width: 100%;
                font-weight: 400;
            }

            .formulario-padrao-02 {
                width: 45%;
            }

            .campo-form-padrao-02 {
                border-radius: 3px;
                font-weight: 400;
            }

            .campo-form-padrao-02:focus {
                border-style: solid;
                border-width: 1px;
                border-color: rgba(216, 33, 33, 0.98);
            }

            .campo-form-padrao-02.inputerror {
                margin-bottom: 5px;
                border-style: solid;
                border-width: 1px;
                border-color: rgba(216, 33, 33, 0.98);
            }

            .campo-form-padrao-02.input-file-text-falso {
                width: 100%;
                padding-right: 8px;
                padding-left: 8px;
                border-left: 0px solid #000;
                border-top-left-radius: 0px;
                border-bottom-left-radius: 0px;
                font-size: 12px;
            }

            .campo-mensagem-padrao-02 {
                min-height: 120px;
                border-radius: 3px;
                font-weight: 400;
            }

            .campo-mensagem-padrao-02:focus {
                border-style: solid;
                border-width: 1px;
                border-color: rgba(216, 33, 33, 0.98);
            }

            .news-padrao {
                width: 80%;
                height: 60px;
                margin-bottom: 0px;
                padding-left: 40px;
                float: left;
                font-size: 13px;
                text-transform: uppercase;
            }

            .news-submit {
                width: 20%;
                height: 60px;
                float: left;
                font-size: 13px;
                text-transform: uppercase;
            }

            .newsletter-02 {
                margin-bottom: 15px;
                padding: 20px;
                background-color: #3a3937;
            }

            .news-padrao-02 {
                width: 80%;
                height: 50px;
                margin-bottom: 0px;
                padding-left: 40px;
                float: left;
                border-style: solid none solid solid;
                border-width: 2px;
                border-color: #fff;
                border-top-left-radius: 3px;
                border-bottom-left-radius: 3px;
            }

            .news-submit-02 {
                width: 20%;
                height: 50px;
                float: left;
                border-style: solid solid solid none;
                border-width: 2px;
                border-color: #fff;
                border-top-right-radius: 3px;
                border-bottom-right-radius: 3px;
                background-color: #f90;
                color: #fff;
                font-size: 13px;
                text-transform: uppercase;
            }

            .newsletter-03 {
                padding: 20px;
                background-color: #40637a;
                background-image: radial-gradient(circle farthest-side at 50% 50%, #112f4a, #08121b 83%);
            }

            .news-padrao-03 {
                width: 35%;
                height: 60px;
                margin-right: 2%;
                margin-bottom: 0px;
                padding-left: 18px;
                float: left;
                border: 3px solid #fff;
                border-radius: 5px;
                -webkit-transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                font-size: 12px;
                text-transform: uppercase;
            }

            .news-padrao-03:hover {
                border-style: solid;
                border-width: 3px;
                border-color: rgba(19, 50, 77, 0.59);
            }

            .news-padrao-03:focus {
                border: 3px solid #164166;
            }

            .news-submit-03 {
                width: 20%;
                height: 60px;
                float: left;
                border-radius: 5px;
                background-color: #164166;
                -webkit-transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                transition: all 400ms cubic-bezier(.55, .085, .68, .53);
                font-size: 12px;
                text-transform: uppercase;
            }

            .news-submit-03:hover {
                background-color: #0f2941;
            }

            .logo-cliente {
                display: block;
                width: 80%;
                height: 140px;
                margin-top: 20px;
                margin-right: auto;
                margin-left: auto;
                background-image: url('../images/logo-1.png');
                background-position: 50% 50%;
                background-size: contain;
                background-repeat: no-repeat;
                -webkit-filter: grayscale(100%);
                filter: grayscale(100%);
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
            }

            .logo-cliente:hover {
                -webkit-filter: none;
                filter: none;
            }

            .logo-cliente.logo-cliente-2 {
                background-image: url('../images/logo2.png');
            }

            .slide-cliente-padrao {
                width: 19%;
                height: 180px;
                margin-right: 1%;
            }

            .rodape-construsite {
                padding-top: 7px;
                padding-bottom: 7px;
                border-top: 1px solid rgba(0, 0, 0, 0.2);
                background-color: #eee;
                color: #777;
                text-align: center;
            }

            .rodape-construsite.rodape-2 {
                border-top-style: none;
                background-color: rgba(0, 0, 0, 0.1);
                color: #333;
            }

            .logo-construsite {
                margin-right: 10px;
                opacity: 0.3;
                -webkit-filter: brightness(200%) grayscale(100%) invert(100%);
                filter: brightness(200%) grayscale(100%) invert(100%);
            }

            .text-block {
                display: inline-block;
            }

            .link-rodape-construsite {
                color: #777;
                font-size: 15px;
                font-weight: 400;
                text-decoration: none;
            }

            .link-rodape-construsite:hover {
                color: #504f4f;
            }

            .navbar {
                width: 100%;
                height: 100px;
                background-color: #fff;
                box-shadow: 1px 1px 3px 0 rgba(0, 0, 0, 0.2);
            }

            .brand {
                width: 200px;
                height: 100px;
                background-image: url('../images/logo-1.png');
                background-position: 50% 50%;
                background-size: contain;
                background-repeat: no-repeat;
            }

            .nav-menu {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                height: 100px;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
            }

            .contato-topo {
                padding-top: 10px;
                padding-bottom: 10px;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                background-color: #8cc63f;
                text-align: right;
            }

            .agrupador-contato-topo {
                display: inline-block;
                margin-left: 10px;
                float: none;
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
                color: #333;
                text-decoration: none;
            }

            .agrupador-contato-topo:hover {
                color: #fff;
            }

            .agrupador-contato-topo.contato-rodape {
                display: block;
                margin-left: 0px;
                padding-top: 5px;
                padding-bottom: 5px;
                padding-left: 10px;
            }

            .agrupador-contato-topo.contato-pagina-interna {
                display: block;
                padding-top: 5px;
                padding-bottom: 5px;
            }

            .agrupador-contato-topo.contato-pagina-interna:hover {
                color: #0098ff;
            }

            .txt-contato-topo {
                display: inline;
                margin-left: 5px;
            }

            .link-menu-navegacao {
                border: 1px solid transparent;
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
            }

            .link-menu-navegacao:hover {
                border-color: #000;
            }

            .slide-padrao {
                padding-top: 80px;
                padding-bottom: 80px;
                background-image: url('../images/bg.jpg');
                background-position: 50% 50%;
                background-size: cover;
            }

            .slide {
                height: 400px;
            }

            .titulo-slide {
                font-family: 'Great Vibes', cursive;
                color: #fff;
                font-size: 90px;
                line-height: 90px;
            }

            .txt-slide {
                width: 50%;
                margin-top: 30px;
                font-family: Lato, sans-serif;
                color: #fff;
                font-size: 20px;
                line-height: 25px;
                font-weight: 300;
            }

            .btn-slide {
                display: inline-block;
                margin-top: 30px;
                padding: 15px 50px;
                border: 1px solid #f90;
                border-radius: 100px;
                background-color: #f90;
                -webkit-transition: all 200ms ease;
                transition: all 200ms ease;
                color: #fff;
                text-decoration: none;
            }

            .btn-slide:hover {
                background-color: rgba(255, 153, 0, 0);
                color: #f90;
            }

            .footer {
                padding-top: 20px;
                padding-bottom: 20px;
                border-top: 4px solid rgba(0, 0, 0, 0.2);
                background-color: #8cc63f;
            }

            .text-block-2 {
                font-weight: 700;
            }

            .link {
                display: block;
                padding-top: 5px;
                padding-bottom: 5px;
                padding-left: 10px;
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
                color: #333;
                text-decoration: none;
            }

            .link:hover {
                color: #fff;
            }

            .link-block {
                width: 100%;
            }

            .sociais {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                width: 40px;
                height: 40px;
                margin-top: 5px;
                margin-right: 10px;
                float: left;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                background-color: #333;
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
                color: #fff;
                font-size: 16px;
                line-height: 16px;
                text-decoration: none;
            }

            .sociais:hover {
                background-color: #fff;
                color: #333;
            }

            .agrupador-sociais {
                margin-bottom: 30px;
                padding-left: 10px;
            }

            .div-block-2 {
                background-color: #88bf45;
            }

            .migalha {
                margin-bottom: 10px;
            }

            .link-migalha {
                display: inline;
                border-bottom: 1px solid hsla(0, 0%, 40%, 0);
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
                color: #666;
                text-decoration: none;
            }

            .link-migalha:hover {
                border-bottom-color: #666;
            }

            .link-migalha.migalha-ativa {
                border-bottom-color: #333;
                color: #333;
            }

            .seta-migalha {
                display: inline;
                margin-right: 10px;
                margin-left: 10px;
            }

            .text-block-3 {
                display: inline;
            }

            .text-block-4 {
                display: inline;
            }

            .div-block-3 {
                border: 1px none #ccc;
            }

            .agrupador-contato {
                padding-top: 8px;
            }

            .h2-contato {
                margin-top: 10px;
                margin-bottom: 10px;
                padding-bottom: 5px;
                border-bottom: 1px solid #ccc;
                font-family: Oswald, sans-serif;
                color: #0098ff;
                font-size: 18px;
                line-height: 30px;
            }

            .div-block-5 {
                background-color: #0098ff;
            }

            .text-block-5 {
                display: inline-block;
            }

            .localizacao {
                display: inline;
                width: 20%;
                padding-right: 0px;
                padding-left: 0px;
                float: left;
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
            }

            .localizacao:hover {
                background-color: #333;
            }

            .text-field {
                display: inline;
                width: 80%;
                float: right;
            }

            .agrupador-compartilhamento {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
            }

            .btn-compartilhamento {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                width: 30px;
                height: 30px;
                margin-right: 10px;
                -webkit-box-pack: center;
                -webkit-justify-content: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -webkit-align-items: center;
                -ms-flex-align: center;
                align-items: center;
                border-radius: 50px;
                background-color: #3b5998;
                -webkit-transition: all 200ms ease-in;
                transition: all 200ms ease-in;
                color: #fff;
                font-weight: 300;
                text-decoration: none;
            }

            .btn-compartilhamento:hover {
                background-color: #333;
            }

            .btn-compartilhamento.twitter {
                background-color: #4099ff;
            }

            .btn-compartilhamento.twitter:hover {
                background-color: #333;
            }

            .btn-compartilhamento.google-plus {
                background-color: #db4a39;
            }

            .btn-compartilhamento.google-plus:hover {
                background-color: #333;
            }

            .btn-compartilhamento.youtube {
                background-color: #e52d27;
            }

            .btn-compartilhamento.youtube:hover {
                background-color: #333;
            }

            .btn-compartilhamento.whatsapp {
                background-color: #34af23;
            }

            .btn-compartilhamento.whatsapp:hover {
                background-color: #333;
            }

            .file-arquivo-falso {
                width: 100%;
                border-top-left-radius: 3px;
                border-bottom-left-radius: 3px;
                background-color: #164166;
                text-align: left;
            }

            .col-reset-ambos {
                padding-right: 0px;
                padding-left: 0px;
            }

            .col-reset-left {
                padding-left: 0px;
            }

            .col-reset-right {
                padding-right: 0px;
            }

            .cada-campo-form-div {
                padding-bottom: 3px;
            }

            .labelerror {
                color: rgba(189, 26, 26, 0.98);
                font-size: 12px;
                font-weight: 400;
            }

            .text-block-6 {
                margin-bottom: 15px;
            }

            .redes-sociais-buttons {
                width: 30px;
                height: 30px;
                margin-right: 10px;
                padding-top: 5px;
                border-radius: 100%;
                background-color: #164166;
                color: #fff;
                text-align: center;
            }

            .telefone-link {
                margin-right: 10px;
                text-decoration: none;
            }

            .logo-topo-site {
                background-image: url('../images/logo-rodape_1logo-rodape.png');
                background-position: 50% 50%;
                background-size: contain;
                background-repeat: no-repeat;
            }

            .div-topo {
                padding: 0px 15px;
                background-color: #5ace2f;
                box-shadow: 1px 1px 12px -4px #000;
            }

            .link-menu {
                width: 50px;
                height: 50px;
                margin-top: 8px;
                margin-right: 5px;
                color: #fff;
                font-size: 20px;
                line-height: 50px;
                text-align: center;
            }

            .div-menu {
                width: 16%;
                margin-top: 10px;
                float: left;
            }

            .col-reset {
                padding-right: 0px;
                padding-left: 0px;
            }

            .div-block-6 {
                display: inline-block;
                float: right;
            }

            .div-conteudo {
                width: 84%;
                margin-top: 50px;
                padding-right: 20px;
                padding-left: 20px;
                float: right;
            }

            .h2 {
                margin-bottom: 40px;
                font-weight: 500;
            }

            .body {
                font-family: Roboto, sans-serif;
            }

            .conversa-resumo {
                padding: 8px;
                border-style: none none solid;
                border-width: 1px;
                border-color: rgba(0, 0, 0, 0.15) rgba(0, 0, 0, 0.15) rgba(0, 0, 0, 0.05);
            }

            .h3 {
                display: inline-block;
                margin-top: 0px;
                margin-bottom: 0px;
                font-size: 16px;
                line-height: 22px;
            }

            .h3._00 {
                font-size: 20px;
            }

            .resumo-msg {
                display: block;
                margin-bottom: 0px;
                float: left;
                color: #6e6e6e;
            }

            .resumo-msg._00 {
                display: inline-block;
                float: left;
            }

            .quem-enviou {
                display: inline-block;
                margin-right: 5px;
                float: left;
                font-weight: 500;
            }

            .div-foto {
                width: 60px;
                height: 60px;
                margin-right: auto;
                margin-left: auto;
                border-radius: 100%;
                background-position: 50% 50%;
                background-size: cover;
                background-repeat: no-repeat;
            }

            .div-foto._1 {
                margin-right: auto;
                margin-left: auto;
                float: left;
                background-position: 50% 0%;
                background-size: cover;
            }

            .div-foto._1._00 {
                width: 50px;
                height: 50px;
            }

            .div-foto._1._00._02 {
                width: 30px;
                height: 30px;
            }

            .div-nome {
                padding-top: 19px;
                padding-bottom: 19px;
            }

            .div-nome._00 {
                margin-left: 10px;
                padding-top: 16px;
                padding-bottom: 16px;
                float: left;
            }

            .div-nome._01 {
                display: inline-block;
                margin-left: 10px;
                padding-top: 7px;
                padding-bottom: 0px;
            }

            .div-nome._02 {
                padding-top: 2px;
                padding-bottom: 2px;
            }

            .data-hora {
                display: block;
                margin-left: 0px;
                color: #6e6e6e;
                font-size: 13px;
                line-height: 18px;
            }

            .bt-envia {
                width: 30px;
                height: 30px;
                margin-right: 2px;
                margin-left: 2px;
                padding: 1px 0px 0px;
                border-radius: 2px;
                background-color: #5ace2f;
                -webkit-transition: all 400ms ease-in;
                transition: all 400ms ease-in;
                font-family: Fontawesome, sans-serif;
                line-height: 30px;
                font-weight: 400;
                text-align: center;
            }

            .bt-envia:hover {
                background-color: #41b45b;
            }

            .div-bts {
                display: inline-block;
                padding-top: 15px;
                padding-bottom: 15px;
                text-align: center;
            }

            .div-bts._00 {
                float: right;
            }

            .conversa-aberta {
                width: 75%;
                margin-top: 20px;
                padding: 15px 0px 15px 20px;
            }

            .topo-conversa {
                margin-bottom: 20px;
                padding: 5px 10px;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            }

            .box-mensagem {
                margin-top: 10px;
                padding: 10px 20px;
                border-radius: 10px;
                box-shadow: 1px 1px 10px -4px #000;
            }

            .box-mensagem.recebida {
                position: relative;
                width: 85%;
                margin-top: 15px;
            }

            .box-mensagem.enviada {
                position: relative;
                width: 85%;
                margin-top: 15px;
                margin-left: 150px;
            }

            .msg {
                color: #6e6e6e;
                word-break: break-all;
            }

            .div-msg {
                margin-top: 5px;
            }

            .conversa-seta {
                position: absolute;
                left: 0%;
                top: 0%;
                right: auto;
                bottom: auto;
                width: 20px;
                height: 20px;
            }

            .seta-msg {
                position: absolute;
                left: -10px;
                top: 40%;
                right: auto;
                bottom: 0%;
                width: 20px;
                height: 20px;
                border-bottom: 1px solid rgba(0, 0, 0, 0.2);
                border-left: 1px solid rgba(0, 0, 0, 0.2);
                background-color: #fff;
                -webkit-transform: rotate(45deg);
                -ms-transform: rotate(45deg);
                transform: rotate(45deg);
            }

            .seta-msg.contrario {
                left: auto;
                top: 40%;
                right: -10px;
                bottom: 0%;
                border-style: solid solid none none;
                border-top-width: 1px;
                border-top-color: rgba(0, 0, 0, 0.2);
                border-right-width: 1px;
                border-right-color: rgba(0, 0, 0, 0.2);
            }

            .input {
                border-radius: 10px;
            }

            .div-bt {
                margin-top: 0px;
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
            }

            .div-message {
                margin-top: 40px;
                padding: 20px 10px 10px;
                border-top: 1px solid rgba(0, 0, 0, 0.05);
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
                min-height: 140px;
                padding-top: 15px;
                padding-bottom: 15px;
                border-radius: 10px;
            }

            .textarea-2 {
                height: 131px;
            }

            html.w-mod-js *[data-ix="aparencia-inicial-oculta"] {
                display: none;
                -webkit-transform: scale(0.01, 0.01);
                -ms-transform: scale(0.01, 0.01);
                transform: scale(0.01, 0.01);
            }

            html.w-mod-js *[data-ix="pop-up-servico"] {
                opacity: 0;
                -webkit-transform: scale(0.8, 0.8);
                -ms-transform: scale(0.8, 0.8);
                transform: scale(0.8, 0.8);
            }

            html.w-mod-js *[data-ix="pop-up-servico-2"] {
                opacity: 0;
                -webkit-transform: scale(0.8, 0.8);
                -ms-transform: scale(0.8, 0.8);
                transform: scale(0.8, 0.8);
            }

            html.w-mod-js *[data-ix="pop-up-servico-3"] {
                opacity: 0;
                -webkit-transform: scale(0.8, 0.8);
                -ms-transform: scale(0.8, 0.8);
                transform: scale(0.8, 0.8);
            }

            @media screen and (max-width: 991px) {
                .paginacao-link {
                    padding: 6px 12px;
                    font-size: 12px;
                }

                .clientes-1-slide {
                    height: 150px;
                }

                .mascara-cliente-padrao {
                    width: 720px;
                }

                .logo-cliente {
                    margin-top: 5px;
                }

                .slide-cliente-padrao {
                    height: 150px;
                }

                .rodape-construsite {
                    font-size: 12px;
                }

                .link-rodape-construsite {
                    font-size: 13px;
                }

                .div-menu.oculto-mob {
                    display: none;
                }

                .div-conteudo {
                    width: 100%;
                }

                .conversa-resumo {
                    width: 95%;
                }

                .conversa-aberta {
                    width: 95%;
                    margin-right: auto;
                    margin-left: auto;
                }

                .link-conversa {
                    width: 100%;
                }

                .div-conversa-resumo {
                    padding-left: 30px;
                }
            }

            @media screen and (max-width: 767px) {
                .paginacao-link {
                    padding: 5px 10px;
                    font-size: 11px;
                }

                .paginacao-box {
                    margin-bottom: 12px;
                }

                .galeria-01 {
                    margin-bottom: 15px;
                }

                .mascara-cliente-padrao {
                    display: block;
                    width: 480px;
                }

                .logo-cliente {
                    height: 120px;
                    margin-top: 15px;
                }

                .slide-cliente-padrao {
                    width: 32%;
                }

                .rodape-construsite {
                    font-size: 11px;
                }

                .link-rodape-construsite {
                    font-size: 12px;
                }

                .div-topo {
                    padding-bottom: 10px;
                }

                .div-block-6.oculto-mob {
                    display: none;
                }

                .h2 {
                    margin-bottom: 20px;
                }

                .conversa-resumo {
                    width: 100%;
                }

                .div-nome._00 {
                    padding-top: 35px;
                    padding-bottom: 0px;
                }

                .div-bts {
                    padding-top: 30px;
                    padding-bottom: 30px;
                }

                .topo-conversa {
                    padding-top: 0px;
                    padding-bottom: 5px;
                }

                .div-bt {
                    margin-top: 0px;
                }

                .submit-button-2 {
                    width: 96%;
                    margin-right: auto;
                    margin-left: auto;
                }

                .div-conversa-resumo {
                    padding-left: 35px;
                }
            }
    </style>

@endsection
