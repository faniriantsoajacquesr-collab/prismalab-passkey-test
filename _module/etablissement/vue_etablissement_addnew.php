<h1>ajout d'un établissement</h1>
Entrez dans le formulair ci après les informations factuels de l'établissement telque: adresse postale, numéro de téléphone, pays, une courte description explicative...<br>
Tout les champs sont requis.
<h2>donnée géographiques :</h2>
<form method="post" action="<?=hlien("etablissement","addnew")?>">
	<div class='form-group'>
		<label for='eta_nom'>nom/appellation de l'établissement</label>
		<input id='eta_nom' name='eta_nom' type='text' required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_telephone'>Telephone</label>
		<input id='eta_telephone' name='eta_telephone' type='tel' required size=10 class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_fax'>Fax</label>
		<input id='eta_fax' name='eta_fax' type='tel' required size=10 class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_adresse'>Adresse postale de l'établissement</label>
		<input id='eta_adresse' name='eta_adresse' type='text' required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='eta_pays'>Choisissez le pays ou se trouve l'établissement</label>
		<select id='eta_pays' name='eta_pays'>
			<?php foreach($pays as $row){ ?>
				<option value="<?=$row['pay_id']?>"><?=$row['pay_nom']?></option>
			<?php } ?>
		</select>
	</div>
	<h3>Choisissez les langues parlées par les équipes encadrantes : </h3>
	plusieurs choix possibles :<br>
	<div class='form-group'>
		<select name="langages[]" id="langages" multiple size="<?=$num_rows->langage?>">
		<?php
		foreach($langage as $row){ ?>
			<option value="<?=$row['lan_id']?>"><?=$row['lan_nom']?></option>
			<?php } ?>
	</div>
	<h2>Activitée de l'établissement :</h2>
	Quel publiques sont acueillis dans l'établissement?<br>
	<div class='form-group'>
		<?php
		$cpt=0;
		foreach($publique as $row){ ?>
		<p><input type="radio" name="eta_handicape" id="eta_handicape<?=$cpt?>" value="<?=$row['hand_id']?>"></p>
			<label for="eta_handicape<?=$cpt?>"><?=$row['hand_nom']?></label>
			<?php $cpt++;
		}
		?>
	</div>
	<h2>Description résumée de l'établissement :</h2>
	<div class='form-group'>
		<label for='eta_description'>Décrivez l'établissement. Quel sont les publiques accueillis plus précisément,son historique, les aprentissages mis en avant...</label>
		<textarea id='eta_description' name='eta_description'required class='form-control'></textarea>
	</div>
	<input class="btn btn-success" type="submit" name="submit" value="Enregistrer" />
</form>              