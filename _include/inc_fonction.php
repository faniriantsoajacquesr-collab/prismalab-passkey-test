<?php

//fabrique un lien en passant les parametres un par un
function hlien() {
	$args = func_get_args();
	$nb=count($args)/2;
	if (!is_int($nb)) {
		echo "ERREUR NOMBRE D'ARGUMENTS !!";
		exit;
	}
	$m=$args[0];
	$a=$args[1];
	
	if (!isset($args[2]))
        return "index.php?m=$m&a=$a";
    else {		
		$para=array();
		for( $i=1;$i<$nb;$i++)
			$para[]=$args[2*$i] . "=" . $args[2*$i+1];
		$s=implode("&",$para);
        return "index.php?m=$m&a=$a&$s";
	}
}

//Autoload
function monAutoLoad($classname) {	
	require "phpmaper.php";
	if($classname!="PHPMailer\PHPMailer\PHPMailer"){
		$module_required="../_module/".substr($classname,4)."/".$classname.".class.php";
		if(substr($classname,4)!="_default"){
			$class_required="../_classe/".ucfirst(substr($classname,4)).".class.php";
		}else{
			$class_required="../_classe/Article.class.php";
		}
		
		if((in_array(substr($classname,4),$modules)) and (in_array($_GET["a"],$actions))){
			require_once $class_required;
			require_once $module_required;
		}else if((!in_array(substr($classname,4),$modules)) and (in_array($_GET["a"],$actions))){
			htmlredirect("index.php?m=_default&a=driverror");
		}else if((in_array(substr($classname,4),$modules)) and (!in_array($_GET["a"],$actions))){
			htmlredirect("index.php?m=_default&a=driverror");
		}
	}
}

function afficheTableHTML($data) {
	$fin=false;
	echo "<table>";
	foreach($data as $cleLigne => $ligne) {
		//affiche des entete de colonnes
		if (!$fin) {
			echo "<tr>";
			echo "<th></th>";
			foreach($ligne as $cle=>$valeur) {
				echo "<th>$cle</th>";
			}
			echo "</tr>";	
			$fin=true;
		}
		
		//affichage du tableau
		echo "<tr>";
		echo "<th>$cleLigne</th>";
		foreach($ligne as $cle=>$valeur) {
			echo "<td>$valeur</td>";
		}
		echo "</tr>";
	}
	echo "</table>";
}

//test si le visiteur est connecté.
function isauth($eject){
	if(!isset($_SESSION["id"])){
		$isconn=false;
		if($eject==true){
			htmlredirect("index.php");
		}
	}else{
		$isconn=true;
	}
	
	return $isconn;
}

//retourne une chaine dont les caractères ont été
//échapé pour prévenir une injection sql
function mres($s) {
	return mysqli_real_escape_string(Entity::$link,$s);
}

/**
Traitement des chaines avant affichage dans une page HTML.
*/
function mhe($x) {
	return htmlentities($x, ENT_QUOTES, "utf-8");
}


/*
cette fonction remplace header:location pour éviter un blocage si il restait du contenu exécutable après la redirection
*/
function htmlredirect($destination){
	echo"<meta http-equiv=\"refresh\" content=\"0; url=".$destination."\"/>";
}


//fonction qui renvoi un boolean si l'utilisateur est admin ou non
//et uniquement dans le cas d'un admnistrateur.
function isadmin(){
	$isadmin=false;
	if((isset($_SESSION["profil"])) and ($_SESSION["profil"]==7)){
		$isadmin=true;
	}
	return $isadmin;
}

//fonction reprise de isadmin mais pour tester si l'utilisateur est modérateur
function ismodo(){
	$isadmin=false;
	if((isset($_SESSION["profil"])) and ($_SESSION["profil"]==6)){
		$isadmin=true;
	}
	return $isadmin;
}

//fonction inspirée de isadmin, onlyadmin
//cette fonction fait presque la même chose, sauf q'au lieu de dire si oui ou non l'utilisateur est admin,
//si l'utilisateur n'est pas admin il est ejecté de la page.
function onlyadmin(){
	if((!isset($_SESSION["profil"])) or ($_SESSION["profil"]!=7)){
			htmlredirect("index.php");
		}
	}


//vérifie que l'utilisateur est connecté possède des droits spécifique
//admin ou modérateur
function rightcheck(){
	if(!isset($_SESSION["profil"])){
		htmlredirect("index.php");
		return false;
	}
	
	if(($_SESSION["profil"]==6) or ($_SESSION["profil"]==7)){
		return true;
	}else{
		htmlredirect("index.php");
		return false;
	}
}

function date_converter($old_date){
	$old_date=new dateTime($old_date);
	$new_date=$old_date->format("d/m/Y");
	return $new_date;
}

function captchat_pop(){
	$botlist1=["bot en touche","bot de paille","bot en caoutchouc","bot de pluie"];
	$botlist2=["un bot beau spameur","bot publicitair","bot skamer","bot pirate","bot voleur","bot d'infiltration"];
	$bot1=array_rand($botlist1,1);
	$bot2=array_rand($botlist2,1);
	$temp_proba=rand(1,2);
	
	if($temp_proba==1){
		$opt1=$botlist1[$bot1];
		$opt2=$botlist2[$bot2];
	}else{
		$opt1=$botlist2[$bot2];
		$opt2=$botlist1[$bot1];
	}
	
	echo("
	<div class='form-group'>
		<label for='botverify'>Pour prouver qu'un robot vous n'êtes pas, Prismalab vous écrirez En majuscule, s'il vous plais</label>
		<input id='botverify' name='botverify' type='text' required class='form-control' />
		<label for='captbot'>Pour vous, qui est le moins dangereux des deux?</label>
		<select name='randomtest' required>
		<option value='0' selected disabled>Veuillez choisir...</option>
		<option value='".mhe($opt1)."'>".mhe($opt1)."</option>
		<option value='".mhe($opt2)."'>".mhe($opt2)."</option>
		</select>
		</div>
	");
}

function captchat_verify($data){
	$botlist1=["bot en touche","bot de paille","bot en caoutchouc","bot de pluie"];
	
	$is_not_a_bot=false;
	
	if(($data["botverify"]==strtoupper("PRISMALAB")) and (in_array($data["randomtest"],$botlist1))){
		$is_not_a_bot=true;
	}
	
	return $is_not_a_bot;
}
function token_pop(){
	echo("<input type='hidden' name='token' value='".$_SESSION["CXRF_Token"]."'/>");
}

function antiCxrf($data){
	
	$confirmed=false;
	
	if($data["token"]==$_SESSION["CXRF_Token"]){
		$confirmed=true;
		return $confirmed;
	}else{
		htmlredirect("index.php?m=_default&a=security");
	}
	
}

function is_connected(){
	if((isset($_SESSION["name"])) and (isset($_SESSION["id"]))){
		$connected=true;
	}else{
		$connected=false;
	}
	return $connected;
}

function is_auth(){
	if((!isset($_SESSION["name"])) and (!isset($_SESSION["id"]))){
		htmlredirect("index.php");
	}
}


?>