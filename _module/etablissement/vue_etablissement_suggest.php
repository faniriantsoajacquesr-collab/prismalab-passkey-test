<form method="post" action="<?=hlien("etablissement","suggest")?>">
<h1>suggèrer un établissement</h1>
Entrez dans le formulair ci après les informations factuels de l'établissement telque: adresse postale, numéro de téléphone, pays, une courte description explicative...<br>
Tout les champs sont requis.
<h2>donnée géographiques :</h2>
	<div class='form-group'>
		<label for='sug_nom'>nom/appellation de l'établissement</label>
		<input id='sug_nom' name='sug_nom' type='text' required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='sug_telephone'>Telephone</label>
		<input id='sug_telephone' name='sug_telephone' type='tel' required size=10 class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='sug_fax'>Fax</label>
		<input id='sug_fax' name='sug_fax' type='tel' required size=10 class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='sug_adresse'>Adresse postale de l'établissement</label>
		<input id='sug_adresse' name='sug_adresse' type='text' required class='form-control'/>
	</div>
	<div class='form-group'>
		<label for='sug_pays'>Choisissez le pays ou se trouve l'établissement</label>
		<select id='sug_pays' name='sug_pays' required>
			<?php foreach($pays as $row){ ?>
				<option value="<?=$row['pay_id']?>"><?=$row['pay_nom']?></option>
			<?php } ?>
		</select>
	</div>
	<h3>Choisissez les langues parlées par les équipes encadrantes : </h3>
	Entrez dans le champs si après une liste des langues parlées par les équipes encadrantes du centre.
	<br>
	Si il y en a plusieurs, séparé les simplement par un espace.<br>
	<div class='form-group'>
		<label for='sug_langages'>Liste des langues parlées par les équipes encadrantes</label>
		<input id='sug_langages' name='sug_langages' type='text' required class='form-control'/>
	</div>
	<br>
	<h2>Activitée de l'établissement :</h2>
	Quel publiques sont acueillis dans l'établissement?<br>
	<div class='form-group'>
		<?php
		$cpt=0;
		foreach($publique as $row){ ?>
		<p><input type="radio" name="sug_handicape" id="sug_handicape<?=$cpt?>" value="<?=$row['hand_id']?>"></p>
			<label for="sug_handicape<?=$cpt?>"><?=$row['hand_nom']?></label>
			<?php $cpt++;
		}
		?>
	</div>
	<h2>Description résumée de l'établissement :</h2>
	Renseignez une descriptions de l'établissement. Vous pouvez par exemple montrer le texte du site vitrine de l'établissement, à condition d'en siter la source.<br>
	Voici des idées d'élément a mettre dans la description:<br>
	Quel sont les publiques accueillis plus précisément,son historique, les aprentissages mis en avant.<br>
	Notez que cette description doit rester objective et neutre, simplement mettre en évidanse les qualittées mises en avant par le centre et qu'elle n'est pas le lieu pour émettre un avie personnel sur la structure.<br>
	<div class='form-group'>
		<label for='sug_description'>Décrivez l'établissement. ..</label>
		<textarea id='sug_description' name='sug_description'required class='form-control'></textarea>
	</div>
	<input class="btn btn-success" type="submit" name="btsubmit" value="Valider." />
</form>              