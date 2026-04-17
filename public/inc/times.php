<?php
use \App\Entity\Times;
use \App\Entity\Jogos;
use \App\Entity\Categorias;
use \App\Entity\Follows;

if(isset($_POST["categoria"]) and $_POST["categoria"]!="*")  {
    $filtro = ' AND categoria_id='.$_POST["categoria"];
} else {
    $filtro="";
}
$campos = Times::gtTimes('modalidade_id=1'.$filtro);
$areias = Times::gtTimes('modalidade_id=2'.$filtro);
$saloes = Times::gtTimes('modalidade_id=3'.$filtro);
$societies = Times::gtTimes('modalidade_id=4'.$filtro);
$categorias = Categorias::gtCategorias('','name ASC');

$resultcat="";
foreach($categorias as $categoria){
    $resultcat .='<option value='.$categoria->id.'>'.$categoria->name.'</option>';
}

$painelCampo="";
if(count($campos)> 0){
    foreach($campos as $campo){
        $painelCampo .= '<div class="paimel__items"><div class="imgs"><a href="timedet.php?id='.$campo->id.'"><img src="../assets/imgs/times/'.$campo->nome_foto.'" class="painel_img"></a></div><div class="painel_vert"><a href="timedet.php?id='.$campo->id.'"><span class="tit_box">'.$campo->name.'</span></a><p class="small-box">'.$campo->pontos.' pontos '.$campo->pontos.' jogos '.$campo->pontos.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }    
} else {
    $painelCampo = '<div class="tit_box">Ainda não tem times para essa Modalidade.</div>';
}

$painelAreia="";
if(count($areias)> 0){
    foreach($areias as $areia){
        $painelAreia .= '<div class="paimel__items"><div class="imgs"><a href="timedet.php?id='.$areia->id.'"><img src="../assets/imgs/times/'.$areia->nome_foto.'" class="painel_img"></a></div><div class="painel_vert"><a href="timedet.php?id='.$areia->id.'"><span class="tit_box">'.$areia->name.'</span></a><p class="small-box">'.$areia->pontos.' pontos '.$areia->pontos.' jogos '.$areia->pontos.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }
} else {
    $painelAreia = '<div class="tit_box">Ainda não tem times para essa Modalidade.</div>';
}   

$painelSalao="";
if(count($saloes)> 0){
    foreach($saloes as $salao){
        $painelSalao .= '<div class="paimel__items"><div class="imgs"><a href="timedet.php?id='.$salao->id.'"><img src="../assets/imgs/times/'.$salao->nome_foto.'" class="painel_img"></a></div><div class="painel_vert"><a href="timedet.php?id='.$salao->id.'"><span class="tit_box">'.$salao->name.'</span></a><p class="small-box">'.$salao->pontos.' pontos '.$salao->pontos.' jogos '.$salao->pontos.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }
} else {
    $painelSalao = '<div class="tit_box">Ainda não tem times para essa Modalidade.</div>';
}
    
$painelSociety="";
if(count($societies)> 0){
    foreach($societies as $society){
        $painelSociety .= '<div class="paimel__items"><div class="imgs"><a href="timedet.php?id='.$society->id.'"><img src="../assets/imgs/times/'.$society->nome_foto.'" class="painel_img"></a></div><div class="painel_vert"><a href="timedet.php?id='.$society->id.'"><span class="tit_box">'.$society->name.'</span></a><p class="small-box">'.$society->pontos.' pontos '.$society->pontos.' jogos '.$society->pontos.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }
} else {
    $painelSociety = '<div class="tit_box">Ainda não tem times para essa Modalidade.</div>';
}    
?>

<div class="container">
    <div class="topo-container">
        <h1>Times</h1>
    </div>
    <div class="subtopo-container">        
        <form name="times" method="post" class="filtro"><select class="select" name="categoria"><option value="*">Categoria</option><option value="*">Todas</option><?=$resultcat?></select><button class="btn-rnd" type="submit">Filtrar</button></form>
        <button class="btn-cad"><span class="plus">+</span> Cadastrar Time</button>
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