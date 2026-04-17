@extends('layouts.master')
@section('modal')

<!-- MODAIS CONVITE E JOGOS A LANCAR -->
@include('components.modal')

@endsection

<!-- NOTIFICACOES DE CONVITE E JOGOS PENDENTES -->
@include('components.notifications')

@section('content')
<script type="text/javascript">
	function seguirUsuario() {
		let baseurl = window.location.protocol + '//' + window.location.host + '/';

		let seguido_id = document.getElementById('jogador_id').value;

		let acao = document.getElementById('acao').value;

		let type = acao == 'follow' ? 'POST' : 'DELETE';

		$(function() {
			$.ajax({
				type: type,
				url: baseurl + 'follow/' + acao,
				data: {
					'seguido_id': seguido_id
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
						document.getElementById('btn-follow-responsive').innerHTML = '<i class="fe-user-check"></i>';
					} else {
						document.getElementById('acao').value = 'follow';
						document.getElementById('btn-follow').innerHTML = 'Seguir';
						document.getElementById('btn-follow-responsive').innerHTML = 'Seguir';
					}
				}
			})
		});
	}

	document.addEventListener("DOMContentLoaded", function(event) {

	});
</script>

<div class="content-page">
	<div class="content">
		<div class="container-fluid">
			<div class="spacement"></div>
			<!-- start Conteúdo -->
			<div class="row">
				<div class="col-lg-4 col-xl-4">

					<div class="card-box text-center">
						<?php $stringCapaProfile = 'url(' . asset('storage/user/' . $user->nome_foto) . ')' ?>
						<div class="foto-perfil-do-jogador">
							<div class="capaProfile" style="
                        background-image: <?php echo ($stringCapaProfile); ?>;
						width: 100%;
						height: 100%;
						border-radius: 50%;
						background-position: center;
						background-size: cover;
                        "></div>
						</div>
						<input type="hidden" id="user_id" value="{{ $user->id }}">
					</div>
					<div class="infos-perfil-div col-9">
						<div class="col-12 nome-perfil-div">
							<span class="nome-perfil" title="{{$user->name}}" style="max-width: 100%;">{{$user->name}}</span>
							<div class="button-seguir" style="width: fit-content; margin-left: 20px;">
								@if($user->isFollowed())
								<input type="hidden" class="acao" value="unfollow">
								<input type="hidden" class="jogadorId" value="{{$user->id}}">
								<button id="btn-follow-responsive" type="button" class="edit-perfil btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>
								@else
								<input type="hidden" class="acao" value="follow">
								<input type="hidden" class="jogadorId" value="{{$user->id}}">
								<button id="btn-follow-responsive" type="button" class="edit-perfil btn-outline-secondary btn-seguir btn-garantia">Seguir</button>
								@endif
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
						<ul class="col-12 metricas-perfil-div" style="margin: 0;">
							<li class="metrica-row" onclick="alteraViewFeed('seguidores')" style="cursor:pointer;">
								<span class="num-metricas">{{$seg}}</span> {{$varSegs}}
							</li>
							<li class="metrica-row" onclick="alteraViewFeed('seguindo')" style="cursor:pointer;">
								<span class="num-metricas">{{$seguindo}}</span> seguindo
							</li>
						</ul>
					</div>

					<style>
						@media (max-width: 576px) {
							.metricas-perfil-div {
								display: flex !important;
							}
						}

						.infos-perfil {
							margin-bottom: 24px;
						}

						.info-link {
							padding: 0.5rem 0;
							justify-content: center;
							align-items: center;
							display: flex;
							font-weight: 500;
							font-size: 12px;
						}

						.infos-jogador-perfil {
							margin-top: 0rem;
							display: flex;
							flex-direction: column;
							justify-content: center;
						}

						.nome-jogador {
							display: flex;
							justify-content: space-between;
							align-items: center;
						}

						.btn-info {
							background-color: #5ace2f;
							border-color: #5ace2f;
						}
					</style>
					<div class="row filterable-content" id="scroll-dados-jogador">
						<div class="col-lg-6">
							<div class="card card-body card-grande" style="overflow-y: auto;">
								<h4 class="card-title title-grande">Dados pessoais</h4>
								<p class="card-text">
									Posição: {{ $user->posicao }}<br>
									Camisa: 10<br>
									Idade: {{ $user->idade }} anos<br>
									Peso: {{ $user->peso }} kg<br>
									Altura: {{ $user->altura }} m
								</p>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="card card-body card-pequeno">
								<h2 class="card-title title-pequeno">{{ $torneios->count() }}</h2>
								<p class="card-text card-text-pequeno">Torneios disputados</p>
							</div>
							<div class="card card-body card-pequeno">
								<h2 class="card-title title-pequeno">26</h2>
								<p class="card-text card-text-pequeno">Torneios disputados</p>
							</div>
						</div>
						<div class="col-lg-5 coluna-infos-jogador">
							<div class="card card-body card-pequeno-2">
								<h2 class="card-title title-pequeno">{{ $jogos->count() }}</h2>
								<p class="card-text card-text-pequeno">Jogos disputados</p>
							</div>
							<div class="card card-body card-pequeno-2">
								<h2 class="card-title title-pequeno">{{ $gols->count() }}</h2>
								<p class="card-text card-text-pequeno">Gols marcados</p>
							</div>
						</div>
						<div class="col-lg-5 coluna-infos-jogador">
							<div class="card card-body card-pequeno-2">
								<h2 class="card-title title-pequeno">{{ $assistencias->count() }}</h2>
								<p class="card-text card-text-pequeno">Assistências</p>
							</div>
							<div class="card card-body card-pequeno-2">
								<h2 class="card-title title-pequeno">{{ $cartoes->where('tipo', 'Amarelo')->count() }}</h2>
								<p class="card-text card-text-pequeno">Cartões amarelos</p>
							</div>
						</div>
						<div class="col-lg-5">
							<div class="card card-body card-pequeno-2">
								<h2 class="card-title title-pequeno">{{ $cartoes->where('tipo', 'Vermelho')->count() }}</h2>
								<p class="card-text card-text-pequeno">Cartões vermelhos</p>
							</div>
							<div class="card card-body card-pequeno-2">
								<h2 class="card-title title-pequeno">{{ $defesas->count() }}</h2>
								<p class="card-text card-text-pequeno">Defesas</p>
							</div>
						</div>
					</div>
					<style>
						.card-body {
							padding: 1.5rem 1rem;
						}

						.card-pequeno {
							height: 90px;
							justify-content: center;
							text-align: center;
						}

						.card-text-pequeno {
							font-size: 12px;
						}

						.title-pequeno {
							margin-bottom: 0;
						}

						.title-grande {
							font-size: 1.2em;
							border-bottom: 1px solid #343a40;
							padding-bottom: 10px;
						}

						.card-grande {
							height: 207px;
						}

						.card {
							margin-bottom: 24px;
							background: #efefef;
							-webkit-box-shadow: inherit;
							box-shadow: inherit;
						}

						.card-pequeno-2 {
							height: 90px;
							justify-content: center;
							text-align: center;
							margin-bottom: 12px;
						}

						.col-lg-5 {
							padding: 6px;
						}

						@media (min-width: 992px) {
							.col-lg-5 {
								-webkit-box-flex: 0;
								-ms-flex: 0 0 41.66667%;
								flex: 0 0 41.66667%;
								max-width: 33.3%;
							}
						}
					</style>
				</div>
				<div class="col-lg-8 col-xl-8">
					<div class="infos-jogador-perfil" id="infos-jogador-fullscreen">
						<div class="nome-jogador">
							<h1 style="font-size: 3em;">{{ $user->name }}</h1>
							@if($user->isFollowed())
							<button id="btn-follow" style="height: fit-content;" type="button" class="btn btn-outline-secondary btn-info waves-effect waves-light" onclick="seguirUsuario()"><i class="fe-user-check"></i></button>
							@else
							<button id="btn-follow" style="height: fit-content;" type="button" class="btn btn-info waves-effect waves-light" onclick="seguirUsuario()">Seguir</button>
							@endif
							<!-- <button type="button" style="height: fit-content;" class="btn btn-outline-secondary btn-info waves-effect waves-light btn-garantia">Seguir</button> -->
						</div>
						<div class="infos-perfil">
							<ul class="nav nav-pills navtab-bg nav-justified">
								@if($times)
								@foreach($times as $time)
								<li class="nav-item">
									<a class="nav-link info-link">
										{{ $time->name }}
									</a>
								</li>
								@endforeach
								@else
								@endif
								<li class="nav-item">
									<a class="nav-link info-link">
										{{ $seguidores->count() }} seguidores
									</a>
								</li>
							</ul>
						</div>
					</div>

					<style>
						.infos-perfil {
							margin-bottom: 24px;
						}

						.info-link {
							padding: 0.5rem 0;
							justify-content: center;
							align-items: center;
							display: flex;
							font-weight: 500;
							font-size: 12px;
						}

						.infos-jogador-perfil {
							margin-top: 0rem;
							display: flex;
							flex-direction: column;
							justify-content: center;
						}

						.nome-jogador {
							display: flex;
							justify-content: space-between;
							align-items: center;
						}

						.btn-info {
							background-color: #5ace2f;
							border-color: #5ace2f;
						}
					</style>
					<div></div><!-- end card-box-->

				</div>
			</div>
			<!-- end Conteúdo -->
		</div>
	</div>
</div>
@endsection