<?php

namespace App\Entity;
use App\Db\Database;
use \PDO;

class Follows{
    public $id;
    public $tipo;
    public $seguidor_id;
    public $seguido_id;
    public $created_at;
    public $updated_at;	

    public function cdFollows()
    {
        $obDatabase = new Database('follows');
        $this->id = $obDatabase->c([
            'tipo' => $this->tipo,
            'seguidor_id' => $this->seguidor_id,
            'seguido_id' => $this->seguido_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
        return true;
    }
    public static function gtFollows($w = null, $o = null, $l = null)
    {
        return (new Database('follows'))->r($w, $o, $l)
            ->fetchAll(PDO::FETCH_CLASS, self::class);
    }
    public static function gtFollow($id)
    {
        return (new Database('follows'))->r('id=' . $id)
            ->fetchObject(self::class);
    }
    public function upFollow()
    {
        return (new Database("follows"))->u('id = ' . $this->id, [
            'tipo' => $this->tipo,
            'seguidor_id' => $this->seguidor_id,
            'seguido_id' => $this->seguido_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }
    public function dlFollow()
    {
    }
}