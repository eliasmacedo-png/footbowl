@section('notificacoes')

<?php

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use App\TorneioTime;
use App\Jogo;
use App\Time;
use App\TimeJogador;
use App\Torneio;
use Illuminate\Support\Facades\Auth;
use App\Message;
use App\User;

setlocale(LC_ALL, 'pt_BR.utf-8');

$user = Auth::user();
if (!$user) {
    $user = new User();
    $user->id = 0;
}

$time = Time::where('user_id', $user->id)->first(); 

$convites = new Collection();
$jogosLancar = new Collection();
$jogosFuturos = new Collection();
$timeJogador = new Collection();
$jogosAmistosos = new Collection();


$messages = new Collection();
$messages = Message::where('user_id', $user->id)
    ->where('isreaded', 0)
    ->orderBy('messages.sended_at', 'DESC')
    ->get();
$qtd = $messages->count();

// ==========================================================================================
$jogosLancar = Jogo::where([['user_id', $user->id], [DB::raw('CONCAT(data, " ", horario)'), '<', DB::raw('now()')], ['resultado', null], ['grupo', "!=", "Desafiado"]])->get();


// ==========================================================================================
$torneiosAceitos = Torneio::whereDoesntHave('times', function ($query) {
    $query->where('status', 'aberto');
})->where('user_id', $user->id)->where('status', 'pretorneio')->get();


// ==========================================================================================
$timeJogador = TimeJogador::where([['user_id', $user->id], ['status', 10]])->get();


if ($time) {

    $jogosAmistosos = Jogo::where('time_desafiado_id', $time->id)
        ->where('resultado', NULL)
        ->where('grupo', 'Desafiado')
        ->where('data', '>=', date('Y-m-d', strtotime('now')))
        ->select('jogos.*', DB::raw('CONCAT ( jogos.data, " ",jogos.horario ) as published_at'))
        ->get();

    // ==========================================================================================
    $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();

    // ==========================================================================================
    $jogosFuturos = Jogo::where(function ($query) use ($time) {
        return $query
            ->where('time_id', $time->id)
            ->orWhere('time_desafiado_id', $time->id);
    })
        ->where('resultado', NULL)
        ->where('grupo', '!=', 'Desafiado')
        ->where('data', '<=', date('Y-m-d', strtotime('+2 weeks')))
        ->where('data', '>=', date('Y-m-d', strtotime('now')))
        ->select('jogos.*', DB::raw('CONCAT ( jogos.data, " ",jogos.horario ) as published_at'))
        ->get();
}

$campoCadastrar = ($user->time && !$user->time->campo) ? 1 : 0;


?>
<style>
    .fotoNotification {
        height: 22px;
        width: 22px;
        background-position: center;
        background-size: cover;
        margin: 0 !important;
    }

    .justifyContentCenter {
        display: flex;
        justify-content: center;
    }

    @media (max-width: 767.98px) {

        .col-time-nome {
            display: none;
        }

        .user-msg {
            margin-left: 0 !important;
        }
    }
</style>
<!-- NOTIFICACOES -->
@if($user->time && !$user->time->campo)
<a href="{{ route('home') }}" class="dropdown-item notify-item active mb-1">
    <p class="mb-0 user-msg">
        <span class="text-center"><strong>Clique aqui para cadastrar o campo do seu time!</strong></span>
    </p>
</a>
@endif

@if($jogosLancar)
@foreach($jogosLancar as $jogoLancar)
<a href="javascript:void(0);" class="dropdown-item notify-item active mb-1" data-toggle="modal" data-target="#lancarJogo{{$jogoLancar->id}}">

    <div class="notify-details m-0 mb-1 row justify-content-around">

        <div class="col justifyContentCenter">
            <div class="foto-time-header m-auto fotoNotification" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogoLancar->time->nome_foto) . ')'); ?>">
            </div>
        </div>
        &times;
        <div class="col justifyContentCenter">
            <div class="foto-time-header m-auto fotoNotification" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogoLancar->time_desafiado->nome_foto) . ')'); ?>">
            </div>
        </div>
    </div>
    <p class="mb-0 user-msg">
        <span class="text-center"><strong>Você precisa lançar o resultado desse jogo!</strong></span>
    </p>
</a>
@endforeach
@endif

@if($jogosAmistosos)
@foreach($jogosAmistosos as $amistoso)
<a href="javascript:void(0);" class="dropdown-item notify-item active mb-1" data-toggle="modal" data-target="#amistoso{{$amistoso->id}}">

    <div class="text-center">Amistoso</div>
    <div class="notify-details m-0 mb-1 row justify-content-around">
        <div class="col justifyContentCenter">
            <div class="foto-time-header m-auto fotoNotification" style="background-image: <?php echo ('url(' . asset('storage/user/' . $amistoso->time->nome_foto) . ')'); ?>">
            </div>
            <?php /* <div class="nome-time-col  col-time-nome">
              <span class="m-auto">{{$amistoso->time->name}}</span>
              </div> */ ?>
        </div>
        &times;
        <div class="col justifyContentCenter">
            <div class="foto-time-header m-auto fotoNotification" style="background-image: <?php echo ('url(' . asset('storage/user/' . $amistoso->time_desafiado->nome_foto) . ')'); ?>">
            </div>
            <?php /*
              <div class="nome-time-col  col-time-nome">
              <span class="m-auto">{{$amistoso->time_desafiado->name}}</span>
              </div> */ ?>
        </div>
    </div>
    <p class="mb-0 user-msg">
        <span class="text-center"><strong>Deseja aceitar o desafio de {{$amistoso->time->name}}?</strong></span>
        <div class="pt-2">
            <form action="{{ route('desafio.aceitar', $amistoso->id) }}" method="POST">
                {{ method_field('PUT') }}
                @csrf
                <button type="submit" class="btn btn-success btn-sm btn-block">Aceitar</button>
            </form>
            <form action="{{ route('desafio.negar', $amistoso->id) }}" method="POST">
                {{ method_field('DELETE') }}
                @csrf
                <button type="submit" class="btn btn-danger btn-sm btn-block">Rejeitar</button>
            </form>
        </div>
    </p>
</a>
@endforeach
@endif

@if($torneiosAceitos)
@foreach($torneiosAceitos as $torneio)
<a href="{{ route('torneios.show', $torneio->id) }}" class="dropdown-item notify-item active mb-1">
    <div class="notify-icon">
        <img  src="{{ asset('storage/user/' . $torneio->user->nome_foto ) }}" class="img-fluid rounded-circle" alt="" style="height: 100%; object-fit: cover;" />
    </div>
    <p class="notify-details">{{ $torneio->user->name }}</p>
    <p class="mb-0 user-msg">
        <span>Todos os times aceitaram seu convite para o torneio {{ $torneio->nome }}</span>
        <div class="pt-2">
            <form action="{{ route('torneios.update', $torneio->id) }}" method="POST">
                {{ method_field('PUT') }}
                @csrf
                <button type="submit" class="btn btn-success btn-sm btn-block">Iniciar torneio</button>
            </form>
        </div>
    </p>
</a>
@endforeach
@endif

@if($timeJogador)
@foreach($timeJogador as $cv)
<a href="javascript:void(0);" class="dropdown-item notify-item active mb-1">
    <div class="notify-icon">
        <img  src="{{ asset('storage/user/' . $cv->time->nome_foto ) }}" class="img-fluid rounded-circle" alt="" style="height: 100%; object-fit: cover;" />
    </div>
    <p class="notify-details" style="white-space: normal;">Você foi convidado para jogar no time <strong>{{ $cv->time->name }}</strong></p>
    <p class="mb-0 user-msg">
        <div class="pt-2">
            <form action="{{ route('timejogador.aceitar', $cv->id) }}" method="POST">
                {{ method_field('PUT') }}
                @csrf
                <button type="submit" class="btn btn-success btn-sm btn-block">Aceitar</button>
            </form>
            <form action="{{ route('timejogador.negar', $cv->id) }}" method="POST">
                {{ method_field('DELETE') }}
                @csrf
                <button type="submit" class="btn btn-danger btn-sm btn-block">Rejeitar</button>
            </form>
        </div>
    </p>
</a>
@endforeach
@endif

@if($convites)
@foreach($convites as $convite)
<a href="javascript:void(0);" class="dropdown-item notify-item active mb-1" data-toggle="modal" data-target="#convite{{$convite->id}}">
    <div class="notify-icon">
        <img  src="{{ asset('storage/user/' . $convite->torneio->user->nome_foto ) }}" class="img-fluid rounded-circle" alt="" style="height: 100%; object-fit: cover;" />
    </div>
    <p class="notify-details">{{ $convite->torneio->user->name }}</p>
    <p class="mb-0 user-msg">
        <span>Convidou seu time para um torneio</span>
        <div class="pt-2">
            <form action="{{ route('convite.aceitar', $convite->id) }}" method="POST">
                {{ method_field('PUT') }}
                @csrf
                <button type="submit" class="btn btn-success btn-sm btn-block">Aceitar</button>
            </form>
            <form action="{{ route('convite.negar', $convite->id) }}" method="POST">
                {{ method_field('PUT') }}
                @csrf
                <button type="submit" class="btn btn-danger btn-sm btn-block">Rejeitar</button>
            </form>
        </div>
    </p>
</a>

@endforeach
@endif

@if($jogosFuturos)
@foreach($jogosFuturos as $jogo)
<a href="{{ route('jogos.show', $jogo->id) }}" class="dropdown-item notify-item active mb-1">

    <div class="notify-details m-0 mb-1 row justify-content-around">

        <div class="col justifyContentCenter">
            <div class="foto-time-header m-auto fotoNotification " style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time->nome_foto) . ')'); ?>">
            </div>
            <?php /*
              <div class="nome-time-col col-time-nome">
              <span class="m-auto">{{$jogo->time->name}}</span>
              </div> */ ?>
        </div>
        &times;
        <div class="col justifyContentCenter">
            <div class="foto-time-header m-auto fotoNotification" style="background-image: <?php echo ('url(' . asset('storage/user/' . $jogo->time_desafiado->nome_foto) . ')'); ?>">
            </div>
            <?php /*
              <div class="nome-time-col col-time-nome">
              <span class="m-auto">{{$jogo->time_desafiado->name}}</span>
              </div> */ ?>
        </div>
    </div>
    <p class="mb-0 user-msg">
        <span class="text-center">Você tem um jogo em
            <strong>
                @php

                $interval = ceil( abs(strtotime($jogo->data) - strtotime('now')) / (60*60*24) );

                if($interval == 1)
                echo ( $interval . ' dia');

                else
                echo ( $interval . ' dias');

                @endphp
            </strong>
        </span>
    </p>
</a>
@endforeach
@endif

@if($messages)
@foreach($messages as $message)
<a href="/mensagens/details/{{ $message->chat_id }}" class="dropdown-item notify-item active mb-1">
    <div class="notify-details m-0 mb-1 row justify-content-around">
        <div class="miniatura-foto-div">
            <div class="miniatura-foto" style="background-image: <?php echo ('url(' . asset('storage/user/' . $message->from->nome_foto) . ')'); ?>"></div>
        </div>
        <div class="col col-9 col-md-9">
            <p class="mb-0">
                Nova mensagem de <br>
                <strong><?php echo $message->from->name ?></strong>
                <span>{{strftime ('%d/%m/%Y - %R', strtotime($message->sended_at))}}</span>
            </p>
        </div>
    </div>

</a>
@endforeach
@endif

@endsection

@section('notifications_count')
@if($campoCadastrar + $jogosLancar->count() + $convites->count() + $jogosFuturos->count() + $torneiosAceitos->count() + $timeJogador->count() + $jogosAmistosos->count() + $qtd > 0)
<span class="badge badge-danger rounded-circle noti-icon-badge">
    {{ $campoCadastrar + $jogosLancar->count() + $convites->count() + $jogosFuturos->count() + $torneiosAceitos->count() + $timeJogador->count() + $jogosAmistosos->count() + $qtd }}
</span>
@endif
@endsection