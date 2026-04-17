<?php

namespace App\Http\Controllers;

use App\Categoria;
use App\Estado;
use App\Cidade;
use App\Modalidade;
use App\Time;
use App\TimeJogador;
use App\TorneioTime;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\File\File;

class UserController extends Controller
{
	public function __construct()
	{
		$this->middleware('auth')->except(['index', 'artilharia', 'buscar']);
	}
	/**
	 * Display a listing of the resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function index(Request $request)
	{
		$categoria = $request->categoria;
		$user = Auth::user();
		$modalidades = Modalidade::all();

		$query = User::with('timeJogador', 'timeJogador.time')
			->when($user, function ($query) use ($user) {
				return $query->where('users.id', '!=', $user);
			})
			->when($categoria, function ($query) use ($categoria) {
				return $query->where('times.categoria_id', $categoria);
			})
			->select('users.*', 'users.id as id')
			->withCount(['gol'])
			->orderBy('gol_count', 'desc')
			->orderBy('users.id', 'desc')
			->distinct();
		// dd($query->get()->take(1)[0]->timeJogador->time);

		// $jogadoresCampo = (clone $query)->whereRelation('timeJogador.time','modalidade_id', 1)->paginate(10, ['timeJogador.user_id']);
		$jogadoresCampo = (clone $query)->whereRelation('timeJogador.time', 'modalidade_id', 1)->paginate(200);
		$jogadoresAreia = (clone $query)->whereRelation('timeJogador.time', 'modalidade_id', 2)->paginate(200);
		$jogadoresSociety = (clone $query)->whereRelation('timeJogador.time', 'modalidade_id', 3)->paginate(200);
		$jogadoresSalao = (clone $query)->whereRelation('timeJogador.time', 'modalidade_id', 4)->paginate(200);
		// dd($jogadoresCampo->count() + $jogadoresAreia->count() + $jogadoresSociety->count() + $jogadoresSalao->count());

		$categorias = Categoria::all()->sortByDesc('id');


		return view('jogador.rank', compact('user', 'jogadoresCampo', 'jogadoresAreia', 'jogadoresSociety', 'jogadoresSalao', 'modalidades', 'categorias'));
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return \Illuminate\Http\Response
	 */
	public function create()
	{
		return view('user.create');
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function store(Request $request)
	{
		$regras = [
			'name'      =>  'required',
			'email'     =>  'email|unique:users',
			'password'  =>  'required|min:6',
			'funcao'    =>  'required'
		];
		$mensagens = [
			'nome.required' => 'Nome é obrigatório',
			'email.required' => 'Email é obrigatório',
			'email.email' => 'Insira um email válido',
			'email.unique' => 'Este email já está sendo utilizado',
			'password.required' => 'Senha é obrigatória',
			'password.min' => 'A senha deve conter pelo menos 6 caracteres'
		];
		$request->validate($regras, $mensagens);

		// Cria uma string com o nome para a FOTO do usuario e faz upload dentro do sistema
		$nomeFoto = "";
		if ($request->foto != null) {
			$nomeFoto = date("Y_m_d-H_i_s-") . 'id-' . $request->input('id') . '-' . Str::kebab($request->input('name')) . '-foto.' . $request->foto->extension();
			$upload = $request->foto->storeAs('users', $nomeFoto);

			if (!$upload) {
				return redirect()
					->back()
					->with('error', 'Falha ao fazer upload')
					->withInput();
			}
		} else {
			$nomeFoto = 'default-user.png';
		}

		// Cria uma string com o nome para a CAPA do usuario e faz upload dentro do sistema
		$nomeCapa = "";
		if ($request->capa != null) {
			$nomeCapa = date("Y_m_d-H_i_s-") . 'id-' . $request->input('id') . '-' . Str::kebab($request->input('name')) . '-capa.' . $request->capa->extension();
			$upload = $request->foto->storeAs('users', $nomeCapa);

			if (!$upload) {
				return redirect()
					->back()
					->with('error', 'Falha ao fazer upload')
					->withInput();
			}
		} else {
			$nomeCapa = 'default-capa.png';
		}

		// Cria o usuario e salva dentro do DB
		$user = new User();
		$user->name = $request->name;
		$user->email = $request->email;
		$user->password = Hash::make($request->password);
		$user->funcao = $request->funcao;
		$user->nome_foto = $nomeFoto;
		$user->nome_capa = $nomeCapa;
		$user->save();

		// ROTA A DEFINIR
		// return redirect()->route('\home');
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function show()
	{

		$user = Auth::user();

		$time = Time::where('user_id', $user->id)->first();
		$modalidades = Modalidade::all();

		/*
		$times = TimeJogador::where('time_jogador.user_id', $user->id)
			->leftJoin('times', 'time_jogador.time_id', 'times.id')
			->get();

		$torneios = TorneioTime::whereIn('time_id', $times->pluck('id'))->get();

		$jogos = Jogo::whereIn('time_id', $times->pluck('id'))->get();

		$gols = Gol::where('user_id', $user->id)->get();

		$assistencias = Assistencia::where('user_id', $user->id)->get();

		$cartoes = Cartao::where('user_id', $user->id)->get();

		$defesas = Defesa::where('user_id', $user->id)->get();

		$seguidores = Follow::where('seguido_id', $user->id)->get();
		*/
		$estados = Estado::all();

		return view('jogador.conta', compact('user', 'time', 'estados', 'modalidades'));

		// return view('jogador.conta', compact('user', 'time', 'times', 'torneios', 'jogos', 'gols', 'assistencias', 'cartoes', 'defesas', 'seguidores'));
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function edit($id)
	{
		$user = User::findOrFail($id);
		return view('user.edit', compact('user'));
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function update(Request $request, $id)
	{
		// Encontra o usuario
		$user = User::findOrFail($id);

		$regras = [
			'name'      =>  'required',
			'username'  =>  'required|unique:users,username,' . $user->id,
			'email'     =>  'required|email|unique:users,email,' . $user->id,
			'cidade'    =>  'numeric|min:0|not_in:0,' . $request->estado,
			'estado'    =>  'numeric|min:0|not_in:0,' . $request->cidade,
			'phone' 	=> 	'string|min:10|unique:users,phone,' . $user->id
		];
		$mensagens = [
			'nome.required' 	 => 	'Nome é obrigatório',
			'email.required' 	 => 	'Email é obrigatório',
			'email.email' 		 => 	'Insira um email válido',
			'email.unique' 		 => 	'Este email já está sendo utilizado',
			'username.required'  => 	'Nome de usuário é obrigatório',
			'username.unique' 	 => 	'Este username já está sendo utilizado',
			'estado.required'    => 	'Estado é obrigatório',
			'estado.not_in'   	 => 	'Estado é obrigatório',
			'cidade.required'    => 	'Cidade é obrigatório',
			'phone.unique'      =>     'Esse telefone já está sendo utilizado',
			'phone.string'      =>     'Telefone inválido',
			'phone.min'         =>     'Telefone inválido',
		];
		$request->validate($regras, $mensagens);

		$timeJogador = TimeJogador::where('user_id', $user->id)->whereIn('status', [1, 2, 5, 6])->count();
		if ($timeJogador > 0 && !$request->isjogador) {
			return redirect()->back()
				->withErrors('Você não pode desmarcar a opção jogador estando ativo em um time')
				->withInput();
		}

		$isjogador = $request->isjogador ? true : false;

		// Altera os dados do usuario dentro do DB
		$user->name = $request->name;
		$user->phone = $request->phone;
		$user->username = $request->username;
		$user->email = $request->email;
		$user->state_id = $request->estado == 0 ? null : $request->estado;
		$user->cidade_id = $request->cidade;
		$user->idade = $request->idade;
		$user->peso =  $request->peso == null ? null : str_replace(",", ".", $request->peso);
		$user->altura =  $request->altura == null ? null : (int) str_replace(",", "", $request->altura);
		$user->isJogador = $isjogador;
		$user->posicao = $request->posicao;
		$user->modalidade_id = $request->modalidade;
		$user->update();

		return redirect()->route('minhaconta')
			->withSuccess('Dados atualizados!');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return \Illuminate\Http\Response
	 */
	public function destroy(Request $request, $id)
	{
		$user = User::findOrFail($id);
		Auth::logout();
		$user->delete();
		return \Illuminate\Support\Facades\Redirect::route('logout');
	}
	/**
	 *  ==========================================
	 * Funções para alterar foto de pefil e foto de capa
	 */

	/**
	 * Altera a foto do usuario
	 */
	public function alteraFoto(Request $request)
	{
		$user = Auth::user();
		$id = $user->id;


		$base64File = $request->foto_cortada;
		$fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64File));
		$tmpFilePath = sys_get_temp_dir() . '/' . Str::uuid()->toString();
		file_put_contents($tmpFilePath, $fileData);
		$tmpFile = new File($tmpFilePath);


		$file = new UploadedFile(
			$tmpFile->getPathname(),
			$tmpFile->getFilename(),
			$tmpFile->getMimeType(),
			0,
			true // Mark it as test, since the file isn't from real HTTP POST.
		);

		$request->merge(['foto' => $file]);

		$regras = [
			'foto'    =>  'image|mimes:jpeg,png,jpg|max:4096'
		];
		$mensagens = [
			'foto.image'  => 'Escolha um arquivo válido para a foto',
			'foto.mimes'  => 'A imagem da foto é inválida',
			'foto.max'  => 'A imagem da foto é muito grande',
		];

		$request->validate($regras, $mensagens);

		$fotoName = null;


		if ($request->foto != null) {
			$fotoName = 'foto-user-' . $request->input('nome') . '-user-' . $request->input('user_id') . '-' . date("Y_m_d-H_i_s") . '.' . $request->foto->extension();
			$upload = $request->foto->storeAs('public/user', $fotoName);

			if (!$upload) {
				return redirect()
					->back()
					->with('error', 'Falha ao fazer upload')
					->withInput();
			}
		} else {
			$fotoName = 'default-foto.png';
		}

		$user->nome_foto = $fotoName;
		$user->update();

		/*$descricaoPost = $user->name . ' alterou a foto de perfil';
		$id = DB::table('postcs')->insertGetId(
			['descricao' => $descricaoPost, 'published_at' => DB::raw('now()'), 'responsavel_id' => $user->id]
		); */

		/*
		* Criar multimidia?
		
		DB::table('multimidias')->insert(
			['nome_arquivo' => $fotoName, 'tipo' => 'foto', 'post_id' => $id]
		);
		*/

		return redirect()->back();
	}

	/**
	 * Remove a foto do usuario, deixa a padrao
	 */
	public function removeFoto($id)
	{
		$user = Auth::user();

		if ($user->nome_foto != 'default-user.png') {
			Storage::delete('public/user/' . $user->nome_foto);
		}

		$user->nome_foto = 'default-user.png';
		$user->update();
		return redirect()->route('user.perfil', compact('user'));
	}

	/**
	 * Altera a capa do usuario
	 */

	public function mudaCapa(Request $request)
	{
		$regras = [
			'capa'              => 'required|image|mimes:jpeg,png,jpg|max:4096'
		];
		$mensagens = [
			'capa.required'     => 'A foto é obrigatória',
			'capa.image'        => 'A foto deve ser uma imagem (jpeg,png,jpg)',
			'capa.mimes'        => 'A foto deve ser uma imagem (jpeg,png,jpg)',
			'capa.max'          => 'A foto excedeu o tamanho máximo aceitável'
		];
		$request->validate($regras, $mensagens);

		$user = Auth::user();

		if ($user->nome_capa != 'default-capa.png') {
			Storage::delete('public/user/' . $user->nome_capa);
		}

		//tratamento dos dados da imagem
		$nomeCapa = date("Y_m_d-H_i_s-") . 'id-' . $request->input('id') . '-' . Str::kebab($request->input('name')) . '-capa.' . $request->capa->extension();
		$upload = $request->capa->storeAs('users', $nomeCapa);

		if (!$upload) {
			return redirect()
				->back()
				->with('error', 'Falha ao fazer upload')
				->withInput();
		}

		$user = User::findOrFail(Auth::user()->id);
		$user->nome_capa = $nomeCapa;
		$user->update();
		return redirect()->route('user.perfil', compact('user'));
	}

	/**
	 * Remove a capa do usuario, deixa a padrao
	 */
	public function removeCapa($id)
	{
		$user = Auth::user();

		if ($user->nome_capa != 'default-capa.png') {
			Storage::delete('public/user/' . $user->nome_capa);
		}

		$user->nome_capa = 'default-capa.png';
		$user->update();
		return redirect()->route('user.perfil', compact('user'));
	}

	public function atualizaFeed()
	{
		$user = Auth::user();

		$user->last_login = DB::raw('now()');

		$user->update();
		return response()->json(['Success' => $user->id]);
	}

	public function novoJogador(Request $request)
	{
		// Cria uma string com o nome para a FOTO do usuario e faz upload dentro do sistema
		$nomeFoto = null;
		if ($request->foto != null) {
			$nomeFoto = date("Y_m_d-H_i_s-") . '-jogador-' . Str::kebab($request->input('nomeJog')) . '-foto.' . $request->foto->extension();
			$upload = $request->foto->storeAs('public/user', $nomeFoto);

			if (!$upload) {
				return redirect()
					->back()
					->with('error', 'Falha ao fazer upload')
					->withInput();
			}
		} else {
			$nomeFoto = 'default-user.png';
		}

		$posicao = $request->posicaoJog;
		$num = $request->numeroJog;
		$status = 2;
		if ($posicao == 'Tecnico') {
			$num = 1000;
			$status = 6;
		}

		$userId = DB::table('users')->latest('id')->first();
		$userId = $userId->id;

		// $apelido = (($request->apelidoJog == null) ? $request->nomeJog : $request->apelidoJog);

		$user = new User();
		$user->name = $request->nomeJog;
		$user->email = Str::kebab($request->nomeJog) . '-' . date("Y_m_d-H_i_s-") .  '@jogador.com';
		$user->password = Hash::make('123456789');
		$user->tipo = 'user';
		$user->nome_foto = $nomeFoto;
		$user->last_login = date('Y-m-d');

		// $user->apelido = $apelido;
		$user->posicao = $request->posicaoJog;
		$user->idade =  Str::replaceFirst(',', '.', $request->idadeJog);
		$user->altura =  Str::replaceFirst(',', '.', $request->alturaJog);
		$user->peso =  Str::replaceFirst(',', '.', $request->pesoJog);

		$user->save();

		$timeJogador = new TimeJogador();
		$timeJogador->funcao = $request->posicaoJog;
		$timeJogador->numero = $num;
		$timeJogador->nome_foto = $nomeFoto;
		$timeJogador->status = $status;
		$timeJogador->time_id = $request->time_id;
		$timeJogador->user_id = $user->id;

		$timeJogador->save();

		return response()->json(['request' => $request->nomeJog]);
	}

	public function buscarJogador(Request $request)
	{
		$string = $request->nomeJog;
		$posicao = $request->posicaoJog;
		$timeId = $request->time_id;

		$jogadoresFiltro = TimeJogador::where('time_id', $timeId)->whereIn('status', [1, 2, 5, 6, 10])->pluck('user_id');

		$jogadores = new Collection();
		if ($posicao == 'Geral') {
			$jogadores = User::withCount('follow')->with('cidade', 'timeJogador')
				->where('isjogador', true)
				->whereNotIn('id', $jogadoresFiltro)
				->whereRaw("name like concat('%', '$string', '%')
            order by 
            name like concat('$string', '%') desc,
                ifnull(nullif(instr(name, concat(' ', '$string')), 0), 99999),
                ifnull(nullif(instr(name, '$string'), 0), 99999), name;")
				->get();
		} else {
			$jogadores = User::withCount('follow')->with('cidade', 'timeJogador')
				->where([['isjogador', true], ['posicao', $posicao]])
				->whereNotIn('id', $jogadoresFiltro)
				->whereRaw("name like concat('%', '$string', '%')
            order by 
            name like concat('$string', '%') desc,
                ifnull(nullif(instr(name, concat(' ', '$string')), 0), 99999),
                ifnull(nullif(instr(name, '$string'), 0), 99999), name;")
				->get();
		}

		$htmlJogadores = '';
		foreach ($jogadores as $jogador) {

			// Define variaveis
			$stringFoto = $jogador->nome_foto;
			$nome = $jogador->name;
			$idade = $jogador->idade;
			$altura = $jogador->altura != NULL ? $jogador->altura . ' m' : '';
			$time = $jogador->timeJogador->whereIn('status', [1, 2, 5, 6])->count() > 0 ? 'Sim' : 'Não';
			$cidade = $jogador->cidade_id != NULL ? $jogador->cidade->name : '';

			$botao = '<button type="button" class="btn btn-info btn-block waves-effect waves-light btn-convidar" data-id="' . $jogador->id . '">Convidar</button>';

			$htmlJogadores .= '<tr>'
				. '<td colspan="1"><div class="foto-jogador-card" style="background-image: url(' . asset('storage/user/' . $stringFoto) . '); min-width: 35px; min-height: 35px; width: 35px; height: 35px;"></div></td>'
				. '<td colspan="3"><a style="color: #000000cc;" href="/jogador/show/' . $jogador->id  . '">' . $nome . '</a></td>'
				. '<td colspan="2">' . $idade . '</td>'
				. '<td colspan="2">' . $altura . '</td>'
				. '<td colspan="2">' . $cidade . '</td>'
				. '<td colspan="1">' . $time . '</td>'
				. '<td colspan="2">' . $botao . '</td>'
				. '</tr>';
		}

		return response()->json(['jogadores' => $htmlJogadores]);
	}

	public function convidarJogador(Request $request)
	{
		$json = $request->all();

		$timeId = $json['time_id'];
		$jogadorId = $json['jogador_id'];

		$jogador = User::findOrFail($jogadorId);

		$validator = TimeJogador::where('user_id', $jogador->id)->get();
		if ($validator->where('status', 10)->where('time_id', $timeId)->count() > 0) {
			return response()->json(['error' => 'Esse jogador já foi convidado']);
		}
		if ($validator->whereIn('status', [3, 4])->where('time_id', $timeId)->count() > 0) {
			$jogadorAtual = TimeJogador::where('user_id', $jogador->id)->where('time_id', $timeId)->update(['status' => 10]);
			return response()->json(['success' => 'Convidado']);
		}

		$convite = new TimeJogador();
		$convite->time_id = $timeId;
		$convite->user_id = $jogador->id;
		$convite->status = $validator->whereIn('status', [1, 2, 5, 6])->count() > 0 ? 11 : 10;
		$convite->funcao = $jogador->posicao;
		$convite->nome_foto = $jogador->nome_foto;
		// A decidir
		$convite->numero = 0;
		$convite->adicionadoem = $json['adicionadoem'];

		$convite->save();

		return response()->json(['success' => $convite->id]);
	}

	public function minhaConta($id = null)
	{
		$user = Auth::user();

		$time = Time::where('user_id', $user->id)->first();

		return view('jogador.conta', compact('user', 'time'));
	}

	public function artilharia()
	{
		$user = Auth::user();

		$time = $user ? Time::where('user_id', $user->id)->first() : null;

		//$jogadores = User::withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->paginate(20);
		// $jogadores = User::withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->where('isjogador', '1')->paginate(20);



/*		$jogadoresCampo = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 1);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->paginate(20);

		$jogadoresAreia = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 2);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->paginate(20);
		$jogadoresSociety = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 3);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->paginate(20);
		$jogadoresSalao = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 4);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->paginate(20);

		$jogadoresCampo = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 1);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->paginate(20);*/

		$jogadoresCampo = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 1);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->get();
		$jogadoresAreia = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 2);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->get();
		$jogadoresSalao = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 3);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->get();
		$jogadoresSociety = User::whereHas("timeJogador", function ($q) {
			$q->whereIn('status', [1, 2])->whereRelation("time", 'modalidade_id', 4);
		})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id desc')->get();


		$estados = Estado::all();

		$modalidades = Modalidade::all();

		$categorias = Categoria::all()->sortByDesc('id');

		return view('jogador.artilharia', compact('user', 'time', 'jogadoresCampo', 'jogadoresAreia', 'jogadoresSociety', 'jogadoresSalao', 'estados', 'modalidades', 'categorias'));
	}

	public function buscar(Request $request)
	{

		echo "<pre>"; print_r($request);echo "</pre>"; exit;
		$estado = $request->estado;
		$cidade = $request->cidade;
		$categoria = $request->categoria;
		$modalidade = $request->modalidade;

		$filtro = '';
		if ($estado != 0 || $cidade != 0 || $modalidade != 0 || $categoria != 0) {
			if ($modalidade) {
				$filtro .= ' ' . Modalidade::find($modalidade)->descricao;
			}

			if ($estado && !$cidade) {
				$filtro .= ' no estado ' . Estado::find($estado)->name;
			}
			if ($cidade) {
				$filtro .= ' em ' . Cidade::find($cidade)->name . ', ' . Estado::find($estado)->abbreviation;
			}
			/*if ($modalidade) {
				$filtro .= ' na modalidade ' . Modalidade::find($modalidade)->descricao;
			}
			if ($categoria) {
				$filtro .= ' na categoria ' . Categoria::find($categoria)->name;
			}*/
		} else {
			$filtro = ' geral';
		}

		/**
		 * Define qual pesquisa usar, dependendo de quantas funcoes o usuario utilizou
		 *
		 * Primeiro if -> A pesquisa utiliza o estado
		 * Segundo if == 2 -> A pesquisa utiliza a cidade
		 */
		$arr = [
			'estado'     => ['users.state_id', false],
			'cidade'     => ['users.cidade_id', false]
		];
		$arr2 = [
			'categoria'     => ['times.categoria_id', false],
			'modalidade'     => ['times.modalidade_id', false]
		];

		if ($estado != 0)
			$arr['estado'][1] = $estado;

		if ($cidade != 0)
			$arr['cidade'][1] = $cidade;

		if ($categoria != 0)
			$arr2['categoria'][1] = $categoria;

		if ($modalidade != 0)
			$arr2['modalidade'][1] = $modalidade;

		// Monta as clausulas where
		$where = '';
		$previousItem = false;
		$arrayValues = [];
		foreach ($arr as $item) {

			if ($item[1]) {
				array_push($arrayValues, $item[1]);

				if ($previousItem)
					$where .= ' and ' . $item[0] . ' = ?';

				else {
					$where .= $item[0] . ' = ?';
					$previousItem = true;
				}
			}
		}

		// Monta as clausulas where 2
		$where2 = '';
		$previousItem = false;
		$arrayValues2 = [];
		foreach ($arr2 as $item) {

			if ($item[1]) {
				array_push($arrayValues2, $item[1]);

				if ($previousItem)
					$where2 .= ' and ' . $item[0] . ' = ?';

				else {
					$where2 .= $item[0] . ' = ?';
					$previousItem = true;
				}
			}
		}

		$take = 20;

		if ($modalidade != 0) {
			$take = 30;
		}

		// Faz a pesquisa
		$jogadores = new Collection();
		if (!empty($where) && !empty($where2)) {

			$jogadores = User::whereHas("timeJogador", function ($q) {
				$q->whereIn('status', [1, 2]);
			})->withCount('gol')->leftJoin('time_jogador', 'users.id', '=', 'time_jogador.user_id')->leftJoin('times', 'time_jogador.time_id', '=', 'times.id')->whereRaw('tipo = ?', ['user'])->whereRaw($where, $arrayValues)->whereRaw($where2, $arrayValues2)->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->take($take)->get();
		} elseif (!empty($where)) {

			$jogadores = User::whereHas("timeJogador", function ($q) {
				$q->whereIn('status', [1, 2]);
			})->withCount('gol')->whereRaw('tipo = ?', ['user'])->whereRaw($where, $arrayValues)->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->take($take)->get();
		} elseif (!empty($where2)) {

			$jogadores = User::whereHas("timeJogador", function ($q) {
				$q->whereIn('status', [1, 2]);
			})->withCount('gol')->leftJoin('time_jogador', 'users.id', '=', 'time_jogador.user_id')->leftJoin('times', 'time_jogador.time_id', '=', 'times.id')->whereRaw('tipo = ?', ['user'])->whereRaw($where2, $arrayValues2)->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->take($take)->get();
		} else {

			$jogadores = User::whereHas("timeJogador", function ($q) {
				$q->whereIn('status', [1, 2]);
			})->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->take($take)->get();
		}
		// Monta o html que será exibido na tela
		$htmljogadores = $this->montarjogadores($jogadores, $filtro);

		return response()->json(['jogadores' => $htmljogadores]);
	}

	private function montarjogadores($jogadores, $filtro)
	{
		// Monta o header
		$html = '<div class="header-torneios">';
		$html .= '<h4 class="text-muted" style="font-weight:bold">Classificação' . $filtro . '</h4>';
		$html .= '</div>';
		$html .= '<div id="table-todos">';
		$html .= '<table style="width: 100%;">';
		$html .= '<tbody id="tbody-jogadores">';
		$html .= '<tr>'
			. '<td style="width: 51%; padding-top: 2px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '<td style="width: 7%; padding-top: 2px; min-width: 70px;"></td>'
			. '</tr>';
		$html .= '<tr>'
			. '<th class="titulo-table-jogos"><div>Jogador</div></th>'
			. '<th class="titulo-table-jogos"><div>Clube</div></th>'
			. '<th class="titulo-table-jogos"><div>Gols</div></th>'
			. '<th class="titulo-table-jogos"><div>Jogos</div></th>'
			. '<th class="titulo-table-jogos"><div title="Gols em casa">Gols Casa</div></th>'
			. '<th class="titulo-table-jogos"><div title="Gols fora de casa">Gols Fora</div></th>'
			. '<th class="titulo-table-jogos"><div title="Jogos por gols">%</div></th>'
			. '<th class="titulo-table-jogos"><div>Seguidores</div></th>'
			. '</tr>';

		$cont = 0;
		foreach ($jogadores as $jogador) {

			// Variaveis com os dados do jogador
			$cont++;
			$time = $jogador->timeJogador->whereIn('status', [1, 2])->first() ? $jogador->timeJogador->whereIn('status', [1, 2])->first()->time : null;
			$golsCasa = 0;
			$golsFora = 0;
			foreach ($jogador->gol as $gol) {
				if ($gol->time->id == $gol->jogo->time_id) {
					$golsCasa++;
				} else {
					$golsFora++;
				}
			}
			$aproveitamento = $jogador->qtde_jogos != 0 ? round((($jogador->gol_count / $jogador->qtde_jogos) * 100)) : 0;
			$aproveitamento = $aproveitamento > 100 ? '100' : $aproveitamento;

			// HTML da div do torneio
			// Td Jogador
			$html .= '<tr class="line-table-jogo">'
				. '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<div class="content-time-table-jogo" style="width: 32px;">'
				. '<span>' . $cont . '</span></div>'
				. '<div class="foto-time-table-jogo foto-sombra" style="border-radius:100rem; background-image: url(' . asset('storage/user/' . $jogador->nome_foto) . ')"></div>'
				. '<a href="' . route('jogadorShow', $jogador->id) . '">'
				. '<span>' . $jogador->name . '</span></a></div>'
				. '</td>';

			// Td Clube
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">';
			if ($time != null)
				$html .= '<span><div title="' . $time->name . '" class="foto-time-table-jogo" style="background-image: url(' . asset('storage/user/' . $time->nome_foto) . ')"></div></span></div></td>';
			else
				$html .= '<span>Sem clube</span></div></td>';

			// Td Gols
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<span>' . $jogador->gol_count . '</span>'
				. '</div></td>';

			// Td Jogos
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<span>' . $jogador->qtde_jogos . '</span>'
				. '</div></td>';

			// Td Gols casa
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<span>' . $golsCasa . '</span>'
				. '</div></td>';

			// Td Gols fora
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<span>' . $golsFora . '</span>'
				. '</div></td>';

			// Td Aproveitamento
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<span>' . $aproveitamento . '</span>'
				. '</div></td>';

			// Td Seguidores
			$html .= '<td class="time-table-jogo">'
				. '<div class="content-time-table-jogo">'
				. '<span>' . $jogador->follow->count() . '</span>'
				. '</div></td></tr>';
		}
		$html .= '</tbody></table></div>';
		return $html;
	}
}
