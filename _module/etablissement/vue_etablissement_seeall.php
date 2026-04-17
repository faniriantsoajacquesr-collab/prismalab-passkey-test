<td><h1><?=mhe($detail['eta_nom'])?></h1></td>
<td> - adresse postale : <?=mhe($detail['eta_adresse'])?></td><br>
<?=mhe($detail["pay_nom"])?><br>
 - langues parlées par les personnels du centre :<br>
<?php if((is_null($langage)) or ($num_rows->langage===0)){ ?>
	Non précisé.<br>
<?php }else{ ?>
	<ul>
	<?php foreach($langage as $speak){ ?>
		<li><?=mhe($speak["lan_nom"])?></li>
	<?php } ?>
	</ul></td>
<?php } ?>

<td> - téléphone : <?=mhe($detail['eta_telephone'])?></td><br>
<td> - fax : <?=mhe($detail['eta_fax'])?></td><br>
<td> - publiques accueillis : <?=mhe($detail['hand_nom'])?></td><br>
<td> - description de l'établissement:<br>
<?=mhe($detail["eta_description"])?></td><br>
<td> - nombre de vote reçus pour l'instant : <?=mhe($detail['eta_nbvote'])?></td><br>
<td> - note moyennne : <?=mhe($detail['eta_moyenne'])?> étoiles sur 5</td><br>
<h1>commentairs reçus : </h1>
<?php
if(isset($_SESSION["votmsg"])){
	print($_SESSION["votmsg"]);
	$_SESSION["votmsg"]=null;
}
if(intval($detail["eta_nbvote"])>0){
	foreach($coms as $row){ ?>
		<td><h2><?=mhe($row['use_name'])?></h2></td>
		<td><?=mhe($row['vot_stare'])?>étoiles sur 5</td><br>
		
		<?php
		$convert=new dateTime($row["vot_dtm"]);
		$row["vot_dtm"]=$convert->format("d-m-y h:i:s");
		if(($connected==true) and ($_SESSION["name"]==$row["use_name"]) and ($_SESSION["id"]==$row["use_id"])){
			$oldstr=$row["vot_critique"];
		$oldstare=$row["vot_stare"];
		}
		?>
		
		<td>posté le : <?=mhe($row['vot_dtm'])?></td><br>
		<td><?=mhe($row['vot_critique'])?></td><br>
		
		<?php if(($_SESSION["name"]==$row["use_name"]) or (isadmin()==true)){ ?>
			<td><a href="index.php?m=vote&a=del&id=<?=mhe($row["vot_id"]);?>&back=<?=mhe($id);?>">supprimer se vote.</a></td><br>
<?php } } }else{
	echo("aucun vote reçus pour le moment.<br>");
} ?>

<h1>laisser un commentair.</h1>
<?php
if($connected==false){
	echo("<a href=\"index.php?m=mambre&a=connect\">connectez vous</a> pour laisser un avie à ".mhe($detail['eta_nom']).".<br>");
}else{ ?>
	Veuillez renseigner les champs si après.
	<form method="post" action="<?=hlien("etablissement","seeall&id=$id")?>">

		<div class='form-group'>
			<label for='vot_stare'>combiens d'étoiles donneriez vous à <?=mhe($detail["eta_nom"])?></label>
			<select id='vot_stare' name='vot_stare'>
				<?php
				$optstr="";
				$selstr="";
				for($i=1; $i<=5; $i++){
					if($i===intval($oldstare)){
						$selstr="selected";
					}else{
						$selstr="";
					} ?>
					<option value="<?=$i?>" <?=$selstr?>><?=$i?></option>
				<?php } ?>
				</select>
		</div>
		
		<div class='form-group'>
			<label for='vot_critique'>Tappez votre comentair.</label>
			<textarea id='vot_critique' name='vot_critique'><?=$oldstr;?></textarea>
		</div>
		<input class=   "btn btn-success" type="submit" name="btsubmit" value="poster le commentair"/>
		</form>
	
<?php } ?>
<hr>
<a href="index.php?m=etablissement&a=index">Afficher tout les établissements</a>