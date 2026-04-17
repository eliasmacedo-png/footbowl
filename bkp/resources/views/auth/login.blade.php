<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <title>Footbowl - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.4.1.min.js"></script>

    <!-- App css -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" />

    <script>
        $(document).ready(function() {
            $('.input-group.date').datepicker({
                format: 'dd/mm/yyyy',
                language: 'pt-BR',
                todayHighlight: true
            });
        });
    </script>
</head>

<body style="background-color: #FAFAFA !important;">

    <div class="account-pages mt-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="card bg-pattern" style="background-blend-mode: luminosity;">

                        <div class="card-body p-4">

                            <div class="text-center mb-3">
                                <a href="index.html">
                                    <span><img  src="assets/images/logoFootbowl2.svg" alt=""
                                            height="42" style="max-width: 100%;"></span>
                                </a>
                            </div>

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="p-sm-3">
                                        <!-- title-->
                                        <h4 class="mt-0">Entrar</h4>
                                        <p class="text-muted mb-4">Coloque seu e-mail e senha abaixo e faça login.</p>
                                        <form id="login-form" method="POST" action="{{ route('login') }}">
                                            @csrf
                                            <div class="form-group mb-3">
                                                <label for="emailaddress">E-mail ou telefone </label>
                                                <input id="login" type="text"
                                                    class="form-control {{ $errors->has('phone') || $errors->has('email') ? ' is-invalid' : '' }}"
                                                    name="login" value="{{ old('phone') ?: old('email') }}" required
                                                    autocomplete="email" autofocus
                                                    placeholder="contato@footbowl.com.br">

                                                @if ($errors->has('phone') || $errors->has('email'))
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('username') ?: $errors->first('email') }}</strong>
                                                    </span>
                                                @endif
                                            </div>

                                            <div class="form-group mb-3">
                                                <a href="/password/reset"
                                                    class="text-muted font-13 float-right">Esqueceu sua senha?</a>
                                                <label for="password">Senha</label>
                                                <input id="password" type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    name="password" required autocomplete="current-password"
                                                    placeholder="**********">

                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>

                                            <div class="form-group mb-3"
                                                style="display: flex;justify-content: space-between;">
                                                <div class="custom-control custom-checkbox pt-1">

                                                    <input type="checkbox" class="custom-control-input"
                                                        id="checkbox-signin" name="remember"
                                                        {{ old('remember') ? 'checked' : '' }}>
                                                    <label class="custom-control-label"
                                                        for="checkbox-signin">{{ __('Remember Me') }}</label>
                                                </div>
                                                <button class="btn btn-primary btn-sm float-sm-right" type="submit">
                                                    Entrar </button>
                                            </div>

                                        </form>
                                    </div>
                                </div> <!-- end col -->

                                <div class="col-lg-6">
                                    <div class="p-sm-3">
                                        <h4 class="mt-3 mt-lg-0">Cadastro grátis</h4>
                                        <p class="text-muted mb-4">Não tem uma conta? Cadastre-se gratuitamente a baixo.
                                        </p>

                                        <form id="register-form" method="POST" action="{{ route('register') }}">
                                            @csrf
                                            <div class="form-group mb-3">
                                                <label for="fullname">Nome</label>
                                                <input id="name" type="text"
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    name="name" value="{{ old('name') }}" required
                                                    autocomplete="name" autofocus placeholder="Seu nome">

                                                @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-3">
                                                <label for="username">Nome de usuário</label>
                                                <input id="username" type="text"
                                                    class="form-control @error('username') is-invalid @enderror"
                                                    name="username" value="{{ old('username') }}" required
                                                    autocomplete="username" autofocus placeholder="Nome de usuário">

                                                @error('username')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-3">
                                                <label for="emailaddress2">E-mail</label>
                                                <input id="email" type="email"
                                                    class="form-control @error('email2') is-invalid @enderror"
                                                    name="email2" value="{{ old('email2') }}" required
                                                    autocomplete="email" placeholder="Seu email">

                                                @error('email2')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-3">
                                                <label for="phone2">Telefone</label>
                                                <input id="phone2" type="text"
                                                    class="form-control @error('phone2') is-invalid @enderror"
                                                    name="phone2" value="{{ old('phone2') }}" autocomplete="phone"
                                                    placeholder="Seu telefone">

                                                @error('phone2')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <!-- <div class="form-group mb-3">
                                                <label for="telefone">Telefone</label>
                                                <input class="form-control" type="text" id="telefone" placeholder="(XX) 9 9999-9999" required>
                                            </div> -->
                                            <!-- <div class="form-group mb-3">
                                                <label for="birthday">Data de nascimento</label>
                                                <div class="input-group ">
                                                    <input type="text" class="form-control teste-calendar" data-provide="datepicker">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text"><i class="mdi mdi-calendar-text"></i></span>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <div class="form-group mb-3">
                                                <label for="password2">Senha</label>
                                                <input id="password" type="password"
                                                    class="form-control @error('password2') is-invalid @enderror"
                                                    name="password2" required autocomplete="new-password"
                                                    placeholder="********" value="{{ old('password2') }}">

                                                @error('password2')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group mb-3">
                                                <label for="password-confirm">Confirme a senha</label>
                                                <input id="password-confirm" type="password" class="form-control"
                                                    name="password2_confirmation" required autocomplete="new-password"
                                                    placeholder="*******">
                                            </div>
                                            <div class="form-group mb-0"
                                                style="display: flex;justify-content: space-between;">
                                                <div class="custom-control custom-checkbox pt-1">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="checkbox-signup" required>
                                                    <label class="custom-control-label" for="checkbox-signup">Eu
                                                        aceito os <a href="javascript: void(0);"
                                                            class="text-dark">Termos e condições</a></label>
                                                </div>
                                                <style>
                                                    .btn-primary.focus,
                                                    .btn-primary:focus {
                                                        -webkit-box-shadow: 0 0 0 0.15rem rgba(40, 167, 69, .5) !important;
                                                        box-shadow: 0 0 0 0.15rem rgba(40, 167, 69, .5) !important;
                                                    }
                                                </style>
                                                <button class="btn btn-primary btn-sm float-sm-right pointer"
                                                    type="submit"> Cadastrar</button>
                                            </div>
                                        </form>
                                    </div>

                                </div> <!-- end col -->
                            </div>
                            <!-- end row-->

                        </div> <!-- end card-body -->
                    </div>
                    <!-- end card -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <footer class="footer footer-alt text-white">
        2020 &copy; <a href="" class="text-white">Footbowl</a>
    </footer>

    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="assets/js/app.min.js"></script>

    <link href="assets/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/select2/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />


    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>

    <!-- Plugins js-->
    <script src="assets/libs/flatpickr/flatpickr.min.js"></script>
    <script src="assets/libs/jquery-knob/jquery.knob.min.js"></script>
    <script src="assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>
    <script src="assets/libs/flot-charts/jquery.flot.js"></script>
    <script src="assets/libs/flot-charts/jquery.flot.time.js"></script>
    <script src="assets/libs/flot-charts/jquery.flot.tooltip.min.js"></script>
    <script src="assets/libs/flot-charts/jquery.flot.selection.js"></script>
    <script src="assets/libs/flot-charts/jquery.flot.crosshair.js"></script>
    <script src="assets/libs/multiselect/jquery.multi-select.js"></script>
    <script src="assets/libs/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

    <!-- Magnific Popup-->
    <script src="assets/libs/magnific-popup/jquery.magnific-popup.min.js"></script>

    <!-- Select2-->
    <script src="assets/libs/select2/select2.min.js"></script>

    <!-- Dashboar 1 init js-->
    <script src="assets/js/pages/dashboard-1.init.js"></script>

    <!-- App js-->
    <script src="assets/js/app.min.js"></script>


    <!-- Gallery Init-->
    <script src="assets/js/pages/gallery.init.js"></script>
    <!-- Init js-->
    <script src="assets/js/pages/form-advanced.init.js"></script>


</body>

</html>
