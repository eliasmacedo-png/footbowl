<?php
use \App\Entity\Follows;
use \App\Entity\Jogos;
use \App\Entity\Times;
use \App\Entity\Torneios;
use \App\Entity\TorneioTimes;


$id = $_GET["id"];

$torneio = Torneios::gtTorneio($id);
$torneiotimes = TorneioTimes::gtTorneioTimes("torneio_id=".$id);
$jogos = Jogos::gtJogos("torneio_id=".$id, 'data DESC');

setlocale(LC_ALL, "pt_BR", "pt_BR.iso-8859-1", "pt_BR.iso-8859-1", "portuguese");
date_default_timezone_set('America/Sao_Paulo');

$paineltimes="";
$paineljogos="";
foreach( $torneiotimes as $time ) {
    $timetorneio = Times::gtTime($time->time_id);
    $paineltimes .= '<div><a href="timedet.php?id='.$timetorneio->id.'"><img src="../assets/imgs/times/'.$timetorneio->nome_foto.'" title="'.$timetorneio->name.'" class="painel_img"></a></div>';
}

$paineljogos="<table class='tbjogos'>";
foreach( $jogos as $jogo ) {
    $timetorneiodes = Times::gtTime($jogo->time_desafiado_id);
    $timetorneio = Times::gtTime($jogo->time_id);
    $paineljogos .= '<tr><td colspan="5" class="tit_box tab_data">'.utf8_encode(strftime('%A, %d de %B',strtotime($jogo->data))).' / '.substr($jogo->horario,0,5).'h</td></tr>';
    $paineljogos .= '<tr>
                        <td class="tdright tit_box tab_jogo">'.$timetorneio->name.'</td>
                        <td><img src="assets/imgs/times/'.$timetorneio->nome_foto.'"></td>
                        <td class="res-jogo"><span>'.$jogo->time_gols.'-'.$jogo->time_desafiado_gols.'</span></td>
                        <td><img src="assets/imgs/times/'.$timetorneiodes->nome_foto.'"></td>
                        <td class="tit_box">'.$timetorneiodes->name.'</td>
                    </tr>';
}
$paineljogos .= '</table>';
?>

<div class="container">
    <div class="torneiodet-cabecalho">
        <img class="torneiodet_img" src="assets/imgs/torneios/<?=$torneio->nome_foto;?>">
        <h2 class="torneiodet"><?=$torneio->nome;?> (<?=$torneio->qtd_times;?> Times)</h2>
        <button>Seguir</button>        
    </div>
    <div class="tab_box">
        <button class="tab_btn active">Times</button>
        <button class="tab_btn">Jogos</button>
        <button class="tab_btn">Grupos</button>
        <button class="tab_btn">Chaveamento</button>
        <button class="tab_btn">Tabela</button>
        <div class="line"></div>
    </div>
    <div class="content_box">
        <div class="content active"><h2>Times</h2><div class="torneio_times"><?=$paineltimes;?></div><h2>Descrição</h2><div class="tit_box"><?=$torneio->descricao?></div></div>
        <div class="content"><h2>Jogos</h2><div class="items"><?=$paineljogos;?></div></div>
        <div class="content"><h2>Grupos</h2><div class="items"><?//=$painelgrupos;?></div></div>
        <div class="content"><h2>Chaveamento</h2><div class="items"><?//=$painelchaveamento;?></div></div>
        <div class="content"><h2>Tabela</h2><div class="items"><?//=$painelchaveamento;?></div></div>
    </div>
</div>