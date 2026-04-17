<?php

namespace App\Entity;
use App\Db\Database;
use \PDO;

class TorneioTimes{
    public $id;
    public $status;
    public $pontos;
    public $gol_feitos;
    public $gol_sofridos;
    public $grupo;
    public $torneio_id;	
    public $time_id;
    public $created_at;
    public $updated_at;
    public function cdTorneioTimes()
    {
        $obDatabase = new Database('torneio_times');
        $this->id = $obDatabase->c([
            'status' => $this->status,
            'pontos' => $this->pontos,
            'gol_feitos' => $this->gol_feitos,
            'gol_sofridos' => $this->gol_sofridos,
            'grupo' => $this->grupo,
            'torneio_id' => $this->torneio_id,
            'time_id' => $this->time_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
        return true;
    }
    public static function gtTorneioTimes($w = null, $o = null, $l = null)
    {
        return (new Database('torneio_times'))->r($w, $o, $l)
            ->fetchAll(PDO::FETCH_CLASS, self::class);
    }
    public static function gtTorneioTime($id)
    {
        return (new Database('torneio_times'))->r('id=' . $id)
            ->fetchObject(self::class);
    }
    public function upTorneioTimes()
    {
        return (new Database("torneio_times"))->u('id = ' . $this->id, [
            'status' => $this->status,
            'pontos' => $this->pontos,
            'gol_feitos' => $this->gol_feitos,
            'gol_sofridos' => $this->gol_sofridos,
            'grupo' => $this->grupo,
            'torneio_id' => $this->torneio_id,
            'time_id' => $this->time_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ]);
    }
    public function dlTorneioTimes()
    {
    }	
}