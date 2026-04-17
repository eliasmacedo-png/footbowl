<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'username', 'phone', 'expo_id', 'notifications', 'name', 'email', 'password', 'tipo', 'nome_foto', 'last_login', 'apelido', 'posicao', 'idade', 'peso', 'altura'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    // RELACIONAMENTOS DE USUARIO 

    public function estado()
    {
        return $this->belongsTo('App\Estado', 'state_id');
    }

    public function cidade()
    {
        return $this->belongsTo('App\Cidade');
    }

    public function time()
    {
        return $this->hasOne('App\Time');
    }

    public function torneio()
    {
        return $this->hasMany('App\Torneio');
    }

    // RELACIONAMENTO DE JOGADOR

    public function timeJogador()
    {
        return $this->hasMany('App\TimeJogador');
    }

    public function gol()
    {
        return $this->hasMany('App\Gol');
    }

    public function assistencia()
    {
        return $this->hasMany('App\Assistencia');
    }

    public function cartao()
    {
        return $this->hasMany('App\Cartao');
    }

    public function defesa()
    {
        return $this->hasMany('App\Defesa');
    }

    public function follow()
    {
        return $this->hasMany('App\Follow', 'seguido_id');
    }

    public function following()
    {
        return $this->hasMany('App\Follow', 'seguidor_id');
    }

    // RELACIONAMENTOS AUXILIARES

    public function timeFantasma()
    {
        return $this->belongsTo('App\Time', 'time_id');
    }

    public function torneioFantasma()
    {
        return $this->belongsTo('App\Torneio', 'torneio_id');
    }

    // FUNCOES DE USUARIO

    public function isFollowed()
    {
        if (Follow::where([['seguido_id', $this->id], ['seguidor_id', Auth::user()->id]])->exists())
            return true;

        return false;
    }

    public function countPost()
    {
        $follow = Follow::where('seguidor_id', $this->id)->get();

        // Obtem os posts que aconteceram desde o ultimo login do usuario
        $arrayIds = $follow->pluck('seguido_id')->all();
        array_push($arrayIds, $this->id);

        $posts = Post::where('published_at', '>', $this->last_login)
            ->whereIn('posts.responsavel_id', $arrayIds)
            ->count();

        // Obtem os jogos que aconteceram desde o ultimo login do usuario
        $arr = [];
        foreach (User::with('timeFantasma')->whereIn('id', $follow->where('tipo', 'time')->pluck('seguido_id'))->get()  as $value) {
            if ($value->timeFantasma) {
                array_push($arr, $value->timeFantasma->id);
            }
        }

        if (!in_array($this->id, $arr)) {
            array_push($arr, $this->id);
        }

        $jogos = Jogo::where(function ($query) use ($arr) {
            return $query
                ->whereIn('time_id', $arr)
                ->orWhereIn('time_desafiado_id', $arr);
        })->where('resultado', '!=', NULL)->whereRaw('CONCAT(`data`, " ",`horario` ) > ?', [$this->last_login])->count();

        return ($posts + $jogos);
    }

    // FUNCOES DE JOGADOR

    public function rank()
    {
        $jogadores = User::whereHas("timeJogador", function ($q) {
            $q->whereIn('status', [1, 2]);
        })->withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->get();

        // $jogadores = User::withCount('gol')->whereRaw('tipo = ?', ['user'])->orderByRaw('`gol_count` desc, qtde_jogos / gol_count desc, id asc')->get();

        $position = 1;
        foreach ($jogadores as $jogador) {
            if ($jogador->id == $this->id)
                return $position;

            $position++;
        }
    }
}
