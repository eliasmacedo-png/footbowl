<?php

namespace App\Entity;
use App\Db\Database;
use \PDO;

class Times{
    public $id;
    public $name;
	public $rua_numero;
	public $nome_foto;
	public $nome_capa;
	public $historia;
	public $tatica;
	public $pontos;
	public $bairro;
	public $ano_fundacao;	
	public $state_id;
	public $cidade_id;
	public $user_id;
	public $categoria_id;
	public $modalidade_id;	
	public $created_at;
	public $updated_at;	

    public function cdTime()
    {
        $obDatabase = new Database('times');
        $this->id = $obDatabase->c([
            'name' => $this->name,
            'rua_numero' => $this->rua_numero,
            'nome_foto' => $this->nome_foto,
            'nome_capa' => $this->nome_capa,
            'historia' => $this->historia,
            'tatica' => $this->tatica,
            'pontos' => $this->pontos,
            'bairro' => $this->bairro,
            'ano_fundacao' => $this->ano_fundacao,
            'state_id' => $this->state_id,
            'cidade_id' => $this->cidade_id,
            'user_id' => $this->user_id,
            'categoria_id' => $this->categoria_id,
            'modalidade_id' => $this->modalidade_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
        return true;
    }
    public static function gtTimes($w = null, $o = null, $l = null)
    {
        return (new Database('times'))->r($w, $o, $l)
            ->fetchAll(PDO::FETCH_CLASS, self::class);
    }
    public static function gtTime($id)
    {
        return (new Database('times'))->r('id=' . $id)
            ->fetchObject(self::class);
    }
    public function upTime()
    {
        return (new Database("times"))->u('id = ' . $this->id, [
            'name' => $this->name,
            'rua_numero' => $this->rua_numero,
            'nome_foto' => $this->nome_foto,
            'nome_capa' => $this->nome_capa,
            'historia' => $this->historia,
            'tatica' => $this->tatica,
            'pontos' => $this->pontos,
            'bairro' => $this->bairro,
            'ano_fundacao' => $this->ano_fundacao,
            'state_id' => $this->state_id,
            'cidade_id' => $this->cidade_id,
            'user_id' => $this->user_id,
            'categoria_id' => $this->categoria_id,
            'modalidade_id' => $this->modalidade_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }
    public function dlTime()
    {
    }	
	
}