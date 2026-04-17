<?php

namespace App\Entity;
use App\Db\Database;
use \PDO;

class Jogos{
    public $id;
    public $data;
    public $horario;
    public $resultado;
    public $time_gols;
    public $time_penaltys;
    public $time_desafiado_gols;
    public $time_desafiado_penaltys;
    public $grupo;
    public $time_desafiado_id;
    public $modalidade_id;
    public $time_id;
    public $campo_id;
    public $torneio_id;	
    public $user_id;	
    public $created_at;
    public $updated_at;
    public function cdJogos()
    {
        $obDatabase = new Database('jogos');
        $this->id = $obDatabase->c([
            'data' => $this->data,
            'horario' => $this->horario,
            'resultado' => $this->resultado,
            'time_gols' => $this->time_gols,
            'time_penaltys' => $this->time_penaltys,
            'time_desafiado_gols' => $this->time_desafiado_gols,
            'time_desafiado_penaltys' => $this->time_desafiado_penaltys,
            'grupo' => $this->grupo,
            'time_desafiado_id' => $this->time_desafiado_id,
			'modalidade_id' => $this->modalidade_id,
            'time_id' => $this->time_id,
            'cidade_id' => $this->cidade_id,
            'campo_id' => $this->campo_id,
            'torneio_id' => $this->torneio_id,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
        return true;
    }
    public static function gtJogos($w = null, $o = null, $l = null, $f="*")
    {
        return (new Database('jogos'))->r($w, $o, $l, $f)
            ->fetchAll(PDO::FETCH_CLASS, self::class);
    }
    public static function gtJogo($id)
    {
        return (new Database('','jogos'))->r('id=' . $id)
            ->fetchObject(self::class);
    }
    public function upJogo()
    {
        return (new Database("jogos"))->u('id = ' . $this->id, [
            'data' => $this->data,
            'horario' => $this->horario,
            'resultado' => $this->resultado,
            'time_gols' => $this->time_gols,
            'time_penaltys' => $this->time_penaltys,
            'time_desafiado_gols' => $this->time_desafiado_gols,
            'time_desafiado_penaltys' => $this->time_desafiado_penaltys,
            'grupo' => $this->grupo,
            'time_desafiado_id' => $this->time_desafiado_id,
			'modalidade_id' => $this->modalidade_id,			
            'time_id' => $this->time_id,
            'cidade_id' => $this->cidade_id,
            'campo_id' => $this->campo_id,
            'torneio_id' => $this->torneio_id,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }
    public function dlJogo()
    {
    }
}