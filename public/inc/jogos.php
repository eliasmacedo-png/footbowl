<?php
use \App\Entity\Jogos;
use \App\Entity\Times;

$campos = Jogos::gtJogos('modalidade_id=1');
$areias = Jogos::gtJogos('modalidade_id=2');
$saloes = Jogos::gtJogos('modalidade_id=3');
$societies = Jogos::gtJogos('modalidade_id=4');

 setlocale(LC_ALL, "pt_BR", "pt_BR.iso-8859-1", "pt_BR.utf-8", "portuguese");
  date_default_timezone_set('America/Sao_Paulo');


$painelCampo="<table class='tbjogos'>";
foreach($campos as $campo){
    $timeCampoDes = Times::gtTime($campo->time_desafiado_id);
    $timeCampo = Times::gtTime($campo->time_id);
    $painelCampo .= '<tr><td>'.strftime('%a, %d de %B',strtotime($campo->data)).' / '.substr($campo->horario,0,5).'h</td><td class="tdright">'.$timeCampoDes->name.'</td><td>'.$campo->time_gols.'-'.$campo->time_desafiado_gols.'</td><td>'.$timeCampo->name.'</td></tr>';
}
$painelCampo .= '</table>';

$painelAreia="<table class='tbjogos'>";
foreach($areias as $areia){
    $timeAreiaDes = Times::gtTime($areia->time_desafiado_id);
    $timeAreia = Times::gtTime($areia->time_id);
    $painelAreia .= '<tr><td>'.strftime('%a, %d de %B',strtotime($areia->data)).' / '.substr($areia->horario,0, 5).'h</td><td class="tdright">'.$timeAreiaDes->name.'</td><td>'.$areia->time_gols.'-'.$areia->time_desafiado_gols.'</td><td>'.$timeAreia->name.'</td></tr>';
}
$painelAreia .= '</table>';

$painelSalao="<table class='tbjogos'>";
foreach($saloes as $salao){
    $timeSalaoDes = Times::gtTime($salao->time_desafiado_id);
    $timeSalao = Times::gtTime($salao->time_id);
    $painelSalao .= '<tr><td>'.strftime('%a, %d de %B',strtotime($salao->data)).' / '.substr($salao->horario,0,5).'h</td><td class="tdright">'.$timeSalaoDes->name.'</td><td>'.$salao->time_gols.'-'.$salao->time_desafiado_gols.'</td><td>'.$timeSalao->name.'</td></tr>';
}
$painelSalao .= '</table>';

$painelSociety="<table class='tbjogos'>";
foreach($societies as $society){
    $timeSocietyDes = Times::gtTime($society->time_desafiado_id);
    $timeSociety = Times::gtTime($society->time_id);    
    $painelSociety .= '<tr><td>'.strftime('%a, %d de %B',strtotime($society->data)).' / '.substr($society->horario,0,5).'h</td><td class="tdright">'.$timeSocietyDes->name.'</td><td>'.$society->time_gols.'-'.$society->time_desafiado_gols.'</td><td>'.$timeSociety->name.'</td></tr>';
}
$painelSociety .= '</table>';
?>
<div class="container">
    <div class="topo-container">
        <h1>Jogos</h1>
        <div><select class="select"><option>Categoria</option><?=$resultcat?></select><button class="btn-rnd">Filtrar</button></div>
    </div>
    <div class="tab_box">
        <button class="tab_btn active">Campo</button>
        <button class="tab_btn">Areia</button>
        <button class="tab_btn">Salão</button>
        <button class="tab_btn">Society</button>
        <div class="line"></div>
    </div>
    <div class="content_box">
        <div class="content active"><h2>Campo</h2><div class="items"><?=$painelCampo;?></div></div>
        <div class="content"><h2>Areia</h2><div class="items"><?=$painelAreia;?></div></div>
        <div class="content"><h2>Salão</h2><div class="items"><?=$painelSalao;?></div></div>
        <div class="content"><h2>Society</h2><div class="items"><?=$painelSociety;?></div></div>
    </div>
</div>