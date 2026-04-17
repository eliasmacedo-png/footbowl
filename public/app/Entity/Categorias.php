<?php

namespace App\Entity;
use App\Db\Database;
use \PDO;

class Categorias{
    public $id;
    public $name;
    public $descricao;
    public $created_at;
    public $updated_at;

    public function cdCategoria()
    {
        $obDatabase = new Database('categorias');
        $this->id = $obDatabase->c([
            'name' => $this->name,
            'descricao' => $this->descricao,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
        return true;
    }
    public static function gtCategorias($w = null, $o = null, $l = null)
    {
        return (new Database('categorias'))->r($w, $o, $l)
            ->fetchAll(PDO::FETCH_CLASS, self::class);
    }
    public static function gtCategoria($id)
    {
        return (new Database('categorias'))->r('id=' . $id)
            ->fetchObject(self::class);
    }
    public function upCategoria()
    {
        return (new Database("categorias"))->u('id = ' . $this->id, [
            'name' => $this->name,
            'descricao' => $this->descricao,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }
    public function dlCategoria()
    {
    }	
}