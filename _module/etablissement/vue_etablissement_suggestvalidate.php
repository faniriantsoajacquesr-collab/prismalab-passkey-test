<h1>validation d'une suggestion d'établissement</h1>
Veuillez vérifier ci après les informations factuels de l'établissement telque: adresse postale, numéro de téléphone, pays,  description...<br>
Les informations suivantes ont été suggérées par un utilisateur de handyscop, et doivent être relue avant d'être valider pour générer un nouvel établissement.<br>
Tout les champs sont requis.
<hr>
<h2>donnée géographiques :</h2>
<form method="post" action="<?=hlien("etablissement","addnew")?>">
	<div class='form-group'>
		<label for='eta_nom'>nom/appellation de l'établissement</label>
		<input id='eta_nom' name='eta_nom' type='text' value="<?=mhe($data["sug_nom"])?>" required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_telephone'>Telephone</label>
		<input id='eta_telephone' name='eta_telephone' type='tel' value="<?=mhe($data["sug_telephone"])?>" required size=10 class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_fax'>Fax</label>
		<input id='eta_fax' name='eta_fax' type='tel' size=10 value="<?=mhe($data["sug_fax"])?>" required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_adresse'>Adresse postale de l'établissement</label>
		<input id='eta_adresse' name='eta_adresse' type='text' value="<?=mhe($data["sug_adresse"])?>" required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_pays'>Choisissez le pays ou se trouve l'établissement</label>
		<select id='eta_pays' name='eta_pays'>
			<?php foreach($pays as $row){
				if($row["pay_id"]==$data["sug_pays"]){
					$selected="selected";
				}else{
					$selected="";
				} ?>
				<option value="<?=$row['pay_id']?>" <?=$selected?>><?=$row['pay_nom']?></option>
			<?php } ?>
		</select>
	</div>
	<h3>Choisissez les langues parlées par les équipes encadrantes : </h3>
	Listes des langues entré par l'utilisateur :<br>
	<?=mhe($data["sug_langages"])?><br>
	Faites correspondre la liste de langues avec celles entré par l'utilisateur :<br>
	<div class='form-group'>
		<select name="langages[]" id="langages" multiple size="<?=$num_rows->langage?>">
		<?php
		foreach($langage as $row){ ?>
			<option value="<?=$row['lan_id']?>"><?=$row['lan_nom']?></option>
			<?php } ?>
		</select>
	</div>
	<h2>Activitée de l'établissement :</h2>
	Quel publiques sont acueillis dans l'établissement?<br>
	<div class='form-group'>
		<?php
		$cpt=0;
		foreach($publique as $row){
			if($row["hand_id"]==$data["sug_handicape"]){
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
		<textarea id='eta_description' name='eta_description'required class='form-control'>
			<?=mhe($data["sug_description"])?>
		</textarea>
	</div>
	<input class="btn btn-success" type="submit" name="submit" value="Enregistrer" />
</form>              