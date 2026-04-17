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

<script>
    document.addEventListener("DOMContentLoaded", function(event) {

        $('#file-input-foto').on("change", function() {
            const fileInput = document.getElementById("file-input-foto");
            const divPrevias = document.getElementById("div-previas-foto");

            const _validFileExtensions = [".jpg", ".jpeg", ".gif", ".png", ".mp4"];

            var $preview = $('#div-previas-foto').empty();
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

        $('#file-input-capa').on("change", function() {
            const fileInput = document.getElementById("file-input-capa");
            const divPrevias = document.getElementById("div-previas-capa");

            const _validFileExtensions = [".jpg", ".jpeg", ".gif", ".png", ".mp4"];

            var $preview = $('#div-previas-capa').empty();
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
            })
        });

        $('#estado').trigger('change');
    });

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
</script>

<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="spacement"></div>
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
            <div class="sem-posts" id="header-cadastro-times">
                <div class="barra-sem"></div>
                <div class="text-sem">
                    <span class="titulo-sem">Cadastro de time</span>
                    <span class="subtitulo-sem">Preencha os campos abaixo para criar um novo time!</span> <!-- Só exibir no seu feed -->
                </div>
            </div>

            <form action="{{ route('times.store') }}" method="POST" enctype="multipart/form-data">
                {!! csrf_field() !!}
                <input name="user_id" type="hidden" value="{{$user ? $user->id : 0}}">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-1" class="control-label">Nome *</label>
                                <input name="nome" type="text" class="form-control" id="field-1" placeholder="Footbowl" value="{{ old('nome') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- <div class="col-md-4">
                                <div class="form-group">
                                    <label for="field-5" class="control-label">Estado</label>
                                    <input type="text" class="form-control" id="field-5" placeholder="Minas Gerais">
                                </div>
                            </div> -->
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
                                <input name="bairro" type="text" class="form-control" id="field-6" placeholder="Savassi" value="{{ old('bairro') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="control-label">Rua/Av *</label>
                                <input type="text" name="rua" class="form-control" placeholder="Av. Getúlio Vargas" value="{{ old('rua') }}" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label">Nº</label>
                                <input type="number" name="numero" class="form-control" placeholder="1993" value="{{ old('numero') }}" min=1 required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="control-label">Ano de fundação</label>
                                <input type="number" name="fundacao" class="form-control" placeholder="1985" value="{{ old('fundacao') }}" min=1800 max="{{ date('Y') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="field-2" class="control-label">Modalidade *</label>
                                <!-- <input type="text" class="form-control" id="field-2" placeholder="Doe">-->
                                <!-- <div class="dropdown">
                                        <button class="form-control btn dropdown-toggle" type="button" data-toggle="dropdown" id="select-modal-cad" aria-haspopup="true" aria-expanded="false">
                                            Modalidade<i class="mdi mdi-chevron-down"></i>
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="#">Futebol de campo</a>
                                            <a class="dropdown-item" href="#">Futsal</a>
                                            <a class="dropdown-item" href="#">Futebol de areia</a>
                                            <a class="dropdown-item" href="#">Futebol society</a>
                                        </div>
                                    </div> -->
                                <select id="modalidade" name="modalidade" class="custom-select" onchange="alteraTatica()">
                                    @foreach($modalidades as $modalidade)
                                    <option value="{{ $modalidade->id }}" {{ old('modalidade') == $modalidade->id ? 'selected' : '' }}>{{ $modalidade->descricao }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Categoria *</label>
                                <select name="categoria" class="custom-select">
                                    @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ old('categoria') == $categoria->id ? 'selected' : '' }}>{{ $categoria->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="control-label">Tática *</label>
                                <select name="tatica" id="select-tatica" class="custom-select" required>
                                    <optgroup label="Futebol de campo" id="optgroup1">
                                        <option {{ old('tatica') == '4-3-3' ? 'selected' : '' }} value="4-3-3">4-3-3</option>
                                        <option {{ old('tatica') == '4-2-2' ? 'selected' : '' }} value="4-2-2">4-2-2</option>
                                        <option {{ old('tatica') == '4-3-2-1' ? 'selected' : '' }} value="4-3-2-1">4-3-2-1</option>
                                        <option {{ old('tatica') == '4-2-2-2' ? 'selected' : '' }} value="4-2-2-2">4-2-2-2</option>
                                        <option {{ old('tatica') == '4-2-1-3' ? 'selected' : '' }} value="4-2-1-3">4-2-1-3</option>
                                        <option {{ old('tatica') == '4-1-4-1' ? 'selected' : '' }} value="4-1-4-1">4-1-4-1</option>
                                    </optgroup>
                                    <optgroup label="Futebol de areia" id="optgroup3" disabled style="display: none;">
                                        <!--<option {{ old('tatica') == '4-0' ? 'selected' : '' }} value="4-0">4-0</option>-->
                                        <option {{ old('tatica') == '1-2-1' ? 'selected' : '' }} value="1-2-1">1-2-1</option>
                                        <option {{ old('tatica') == '3-1' ? 'selected' : '' }} value="3-1">3-1 (Diamante)</option>
                                        <option {{ old('tatica') == '2-2' ? 'selected' : '' }} value="2-2">2-2 (Quadrado)</option>
                                        <option {{ old('tatica') == '3-2' ? 'selected' : '' }} value="3-2">3-2 (Golerio linha)</option>
                                    </optgroup>
                                    <optgroup label="Futebol de salão" id="optgroup2" disabled style="display: none;">
                                        <!--<option {{ old('tatica') == '4-0' ? 'selected' : '' }} value="4-0">4-0</option>-->
                                        <option {{ old('tatica') == '1-2-1' ? 'selected' : '' }} value="1-2-1">1-2-1</option>
                                        <option {{ old('tatica') == '3-1' ? 'selected' : '' }} value="3-1">3-1 (Diamante)</option>
                                        <option {{ old('tatica') == '2-2' ? 'selected' : '' }} value="2-2">2-2 (Quadrado)</option>
                                        <option {{ old('tatica') == '3-2' ? 'selected' : '' }} value="3-2">3-2 (Golerio linha)</option>
                                    </optgroup>
                                    <optgroup label="Futebol society" id="optgroup4" disabled style="display: none;">
                                        <option {{ old('tatica') == '3-3' ? 'selected' : '' }} value="3-3">3-3</option>
                                        <option {{ old('tatica') == '3-1-2' ? 'selected' : '' }} value="3-1-2">3-1-2</option>
                                        <option {{ old('tatica') == '3-2-1' ? 'selected' : '' }} value="3-2-1">3-2-1</option>
                                        <option {{ old('tatica') == '4-2' ? 'selected' : '' }} value="4-2">4-2</option>
                                        <option {{ old('tatica') == '2-3-1' ? 'selected' : '' }} value="2-3-1">2-3-1</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="field-7" class="control-label">História</label>
                                <textarea name="historia" class="form-control" id="field-7" placeholder="Escreva a história do seu time">{{ old('historia') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <!--
					 <div class="row">
						 <div class="col-md-6">
							 <div style="display: flex; align-items: center;">
								 <span>Brasão do time</span>
								 <a href="javascript:void(0)" class="btn btn-sm btn-light text-black-50 shadow-none">
									 <label style="margin: 0; cursor: pointer;" for="file-input-foto">
										 <i class="fa fa-camera"></i>
									 </label>
									 <input id="file-input-foto" style="display: none;" name="foto" type="file">
								 </a>
								 <div id="div-previas-foto" style="display: flex;">
								 </div>
							 </div>
						 </div>
						 <div class="col-md-6">
							 <div style="display: flex; align-items: center;">
								 <span>Capa do time</span>
								 <a href="javascript:void(0)" class="btn btn-sm btn-light text-black-50 shadow-none">
									 <label style="margin: 0; cursor: pointer;" for="file-input-capa">
										 <i class="fa fa-camera"></i>
									 </label>
									 <input id="file-input-capa" style="display: none;" name="capa" type="file">
								 </a>
								 <div id="div-previas-capa" style="display: flex;">
								 </div>
							 </div>
						 </div>
					 </div>
					  -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Criar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection