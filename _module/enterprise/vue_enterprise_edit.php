<h2>Modifier l'entreprise <?=mhe($ent_name)?></h2>
<div class="formulaire_div">
<form method="post" action="<?=hlien("enterprise","edit&id=$enterprise_id")?>">
	<?=token_pop()?>
	<div class='form-group'>
		<label for='ent_name'>Entrez le nom de l'entreprise</label>
		<input id='ent_name' name='ent_name' type='text' value='<?=mhe($ent_name);?>'  class='form-control' />
	</div>
	<div class='form-group'>
		<label for='ent_mail'>Entrez l'adresse mail de l'entreprise.</label>
		<input id='ent_mail' name='ent_mail' type='text' value='<?=mhe($ent_mail);?>'  class='form-control' />
	</div>
	<div class='form-group'>
		<label for='ent_adress'>à des fins de vérification, veuillez entrer l'adresse postale de cette entreprise</label>
		<input id='ent_adress' name='ent_adress' type='text' value='<?=mhe($ent_adress)?>'   class='form-control' />
		</div>
		
		<div class='form-group'>
		<label for='ent_siren'>Veuillez communiquer le numéro de siren de l'entreprise à des fins de vérifications.</label>
		<input id='ent_siren' name='ent_siren' type='text' value='<?=mhe($ent_siren)?>'   class='form-control' />
	</div>
	<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="btsubmit" value="valider" />
	</div>
	</form>              