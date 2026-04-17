<h1>Rédaction d'une nouvelle newsletter</h1>
<div class="formulaire_div">
<form method="post" action="<?=hlien("newsleter","redac")?>">
	<div class='form-group'>
		<label for='new_subject'>Sujet de la newsletter</label>
		<input id='new_subject' name='new_subject' type='text' class='form-control' />
	</div>
	<div class='form-group'>
		<label for="new_contain">Corps du mail</label>
		<textarea class='form-control form-control-contact' name="new_contain" id="new_contain"></textarea>
	</div>
	<div class='formulaire_bouton'>
		<input class="button slide button_main button_newsleter" type="submit" name="btsubmit" value="Enregistrer" />
	</div>
</form>
</div>              