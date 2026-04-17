<h1>édition des informations de <?=$etab['eta_nom']?></h1>
Entrez dans le formulair ci après les informations factuels de l'établissement telque: adresse postale, numéro de téléphone, pays, une courte description explicative...<br>
Tout les champs sont requis.
<h2>donnée géographiques :</h2>
<form method="post" action="<?=hlien("etablissement","edit&id=$id")?>">
	<div class='form-group'>
		<label for='eta_nom'>nom/appellation de l'établissement</label>
		<input id='eta_nom' name='eta_nom' type='text' required class='form-control' value="<?=$etab['eta_nom']?>" />
	</div>
	<div class='form-group'>
		<label for='eta_telephone'>Telephone</label>
		<input id='eta_telephone' name='eta_telephone' type='tel' required size=10 class='form-control' value="<?=$etab['eta_telephone']?>" />
	</div>
	<div class='form-group'>
		<label for='eta_fax'>Fax</label>
		<input id='eta_fax' name='eta_fax' type='tel' required size=10 class='form-control' value="<?=$etab['eta_fax']?>" />
	</div>
	<div class='form-group'>
		<label for='eta_adresse'>Adresse postale de l'établissement</label>
		<input id='eta_adresse' name='eta_adresse' type='text' required class='form-control' value="<?=$etab['eta_adresse']?>" />
	</div>
	<div class='form-group'>
		<label for='eta_pays'>Choisissez le pays ou se trouve l'établissement</label>
		<select id='eta_pays' name='eta_pays'>
			<?php foreach($pays as $row){
				if($row["pay_id"]==$etab["eta_pays"]){
					$selected="selected";
				}else{
					$selected="";
				} ?>
				<option value="<?=$row['pay_id']?>" <?=$selected?>><?=$row['pay_nom']?></option>
			<?php } ?>
		</select>
	</div>
	<h3>Choisissez les langues parlées par les équipes encadrantes : </h3>
	plusieurs choix possibles :<br>
	<div class='form-group'>
	<?php
	$cpt=1;
	
	foreach($comparlangage as $ric){
		echo("dans compare on a<br>");
		var_dump($ric);echo("<br>");
	}
	
	foreach($all_langage as $row){
		if(in_array($row['lan_nom'],mysqli_fetch_array($comparlangage))){
			echo($row['lan_nom']);
			$checked="checked";
		}else{
			echo($ro['lan_nom']." ça y est pas.<br>");
			var_dump($row);echo("<br>");
			$checked="";
		} ?>
		<input type="checkbox" name="langages[]" id="lng<?=$cpt?>" value="<?=$row['lan_id']?>" <?=$checked?>/><br>
		<label for="lng<?=$cpt?>"><?=$row['lan_nom']?></label>
		<?=$checked?>
		<?php $cpt++;
	} ?>
	</div>
	<h2>Activitée de l'établissement :</h2>
	Quel publiques sont acueillis dans l'établissement?<br>
	<div class='form-group'>
		<?php
		$cpt=0;
		foreach($publique as $row){
			if($row["hand_id"]==$etab["eta_handicape"]){
				$checked="checked";
			}else{
				$checked="";
			} ?>
		<p><input type="radio" name="eta_handicape" id="eta_handicape<?=$cpt?>" value="<?=$row['hand_id']?>" <?=$checked?>/></p>
			<label for="eta_handicape<?=$cpt?>"><?=$row['hand_nom']?></label>
			<?php $cpt++;
		}
		?>
	</div>
	<h2>Description résumée de l'établissement :</h2>
	<div class='form-group'>
		<label for='eta_description'>Décrivez l'établissement. Quel sont les publiques accueillis plus précisément,son historique, les aprentissages mis en avant...</label>
		<textarea id='eta_description' name='eta_description'required class='form-control'><?=$etab['eta_description']?></textarea>
	</div>
	<input class="btn btn-success" type="submit" name="submit" value="Enregistrer" />
</form>              