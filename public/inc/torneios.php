<?php
use \App\Entity\Torneios;
use \App\Entity\Times;
use \App\Entity\Jogos;
use \App\Entity\Categorias;
use \App\Entity\Follows;

if(isset($_POST["categoria"]) and $_POST["categoria"]!="*")  {
    $filtro = ' AND categoria_id='.$_POST["categoria"];
} else {
    $filtro="";
}

$campos = Torneios::gtTorneios('modalidade_id=1'.$filtro);
$areias = Torneios::gtTorneios('modalidade_id=2'.$filtro);
$saloes = Torneios::gtTorneios('modalidade_id=3'.$filtro);
$societies = Torneios::gtTorneios('modalidade_id=4'.$filtro);
//$statusprep = count(Torneios::gtTorneios('status="preparacao"'));
//$statusanda = count(Torneios::gtTorneios('status="andamento"'));
//$statusfina = count(Torneios::gtTorneios('status="finalizado"'));

$categorias = Categorias::gtCategorias('','name ASC');

$resultcat="";
foreach($categorias as $categoria){
    $resultcat .='<option value='.$categoria->id.'>'.$categoria->name.'</option>';
}

$painelCampo="";
if(count($campos)> 0){
    foreach($campos as $campo){
        $painelCampo .= '<div class="paimel__items"><a href="torneiodet.php?id='.$campo->id.'"><img src="../assets/imgs/torneios/'.$campo->nome_foto.'" class="painel_img"></a><div class="painel_vert"><span class="tit_box">'.$campo->nome.'</span><p class="small-box">'.$campo->qtd_times.' times '.$campo->qtd_times.' jogos '.$campo->qtd_times.' seguindo</p><p><button class="btn">Seguir</button></p></div></div>';
    }    
} else {
    $painelCampo = '<div class="tit_box">Ainda não tem times para esse Torneio.</div>';
}

$painelAreia="";
if(count($areias)> 0){
    foreach($areias as $areia){
        $painelAreia .= '<div class="paimel__items"><a href="torneiodet.php?id='.$areia->id.'"><img src="../assets/imgs/torneios/'.$areia->nome_foto.'" class="painel_img"></a><div class="painel_vert"><span class="tit_box">'.$areia->nome.'</span><p class="small-box">'.$areia->qtd_times.' times '.$areia->qtd_times.' jogos '.$areia->qtd_times.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }
} else {
    $painelAreia = '<div class="tit_box">Ainda não tem times para esse Torneio.</div>';
}    

$painelSalao="";
if(count($saloes)> 0){
    foreach($saloes as $salao){
        $painelSalao .= '<div class="paimel__items"><a href="torneiodet.php?id='.$salao->id.'"><img src="../assets/imgs/torneios/'.$salao->nome_foto.'" class="painel_img"></a><div class="painel_vert"><span class="tit_box">'.$salao->nome.'</span><p class="small-box">'.$salao->qtd_times.' times '.$salao->qtd_times.' jogos '.$salao->qtd_times.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }
} else {
    $painelSalao = '<div class="tit_box">Ainda não tem times para esse Torneio.</div>';
}

$painelSociety="";
if(count($societies)> 0){
    foreach($societies as $society){
        $painelSociety .= '<div class="paimel__items"><a href="torneiodet.php?id='.$society->id.'"><img src="../assets/imgs/torneios/'.$society->nome_foto.'" class="painel_img"></a><div class="painel_vert"><span class="tit_box">'.$society->nome.'</span><p class="small-box">'.$society->qtd_times.' times '.$society->qtd_times.' jogos '.$society->qtd_times.' seguindo</p><button class="btn">Seguir</button></div></div>';
    }
} else {
    $painelSociety = '<div class="tit_box">Ainda não tem times para esse Torneio.</div>';
}
?>

<div class="container">
    <div class="topo-container">
        <h1>Torneios</h1>
    </div>
    <div class="subtopo-container">
        <form name="torneios" method="post" class="filtro"><select class="select" name="categoria"><option value="*">Categoria</option><option value="*">Todas</option><?=$resultcat?></select><button class="btn-rnd" type="submit">Filtrar</button></form>
        <button class="btn-cad"><span class="plus">+</span> Cadastrar Torneio</button>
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