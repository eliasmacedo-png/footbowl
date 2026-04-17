<?php

namespace App\Entity;
use App\Db\Database;
use \PDO;

class Torneios{
    public $id;
    public $nome;
    public $formato;
    public $descricao;
    public $campo_padrao;
    public $qtd_times;
    public $status;	
    public $fase;
    public $nome_foto;	
    public $bairro;	
    public $state_id;
    public $cidade_id;
    public $modalidade_id;	
    public $categoria_id;
    public $user_id;
    public $created_at;
    public $updated_at;
    public function cdTorneio()
    {
        $obDatabase = new Database('torneios');
        $this->id = $obDatabase->c([
            'nome' => $this->nome,
            'formato' => $this->formato,
            'descricao' => $this->descricao,
            'campo_padrao' => $this->campo_padrao,
            'qtd_times' => $this->qtd_times,
            'status' => $this->status,
            'fase' => $this->fase,
            'nome_foto' => $this->nome_foto,
            'bairro' => $this->bairro,
            'state_id' => $this->state_id,
            'cidade_id' => $this->cidade_id,
            'modalidade_id' => $this->modalidade_id,
            'categoria_id' => $this->categoria_id,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
        return true;
    }
    public static function gtTorneios($w = null, $o = null, $l = null)
    {
        return (new Database('torneios'))->r($w, $o, $l)
            ->fetchAll(PDO::FETCH_CLASS, self::class);
    }
    public static function gtTorneio($id)
    {
        return (new Database('torneios'))->r('id=' . $id)
            ->fetchObject(self::class);
    }
    public function upTorneio()
    {
        return (new Database("torneios"))->u('id = ' . $this->id, [
            'nome' => $this->nome,
            'formato' => $this->formato,
            'descricao' => $this->descricao,
            'campo_padrao' => $this->campo_padrao,
            'qtd_times' => $this->qtd_times,
            'status' => $this->status,
            'fase' => $this->fase,
            'nome_foto' => $this->nome_foto,
            'bairro' => $this->bairro,
            'state_id' => $this->state_id,
            'cidade_id' => $this->cidade_id,
            'modalidade_id' => $this->modalidade_id,
            'categoria_id' => $this->categoria_id,
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }
    public function dlTorneio()
    {
    }	
}