<h2>Récupération de compte</h2>
<p><?=$error?></p>
<div class="formulaire_div">
<form method="post" action="<?=hlien("user","forget&id=$id&key=$key&mod=$mod")?>">
<?=token_pop()?>
<?php if($mod==1){ ?>
	<div class='form-group'>
		<label for='mailverify'>Entrez votre adresse mail</label>
		<input id='mailverify' name='mailverify' type='text' required class='form-control' />
	</div>
<?php }else if(($mod==7) or ($mod==6)){ ?>
	<div class='form-group'>
		<label for='newpass'>Entrez un nouveau mot de passe</label>
		<input id='newpass' name='newpass' type='password' required    class='form-control' />
	</div>
	<div class='form-group'>
		<label for="confirm_pass">Tapez le mot de passe de nouveau</label>
		<input type="password" name="confirm_pass" id="confirm_pass" required  class="form-control"/>
	</div>
<?php } ?>
	<div class='formulaire_bouton'>
		<input class="button slide bouton_form button_profil" type="submit" name="btsubmit" value="<?=$label?>" />
	</div>
</form>
</div>