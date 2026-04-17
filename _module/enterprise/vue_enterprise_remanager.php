<h2>Supprimer le manager</h2>
<p>
ATTENTION!
<br>
Voulez vous vraiment supprimer les droits d'accès de manager de <?=mhe($use_name)?><br>
<br>
</p>
<hr>
<div class="formulaire_div">
<form method="post" action="<?=hlien("enterprise","remanager&id=$adel&eid=$eadel&uid=$uadel")?>">
	<?=token_pop()?>
	<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="no" value="NON" />
	</div>
	
		<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="yes" value="OUI" />
	</div>
	</form>              