<h2>Inscription</h2>
<div class="formulaire_div">
<p><?=$titlemsg;?></p>
<form method="post" action="<?=hlien("user","register")?>">
	<?=token_pop()?>
	<div class='form-group'>
		<label for='use_name'>Entrez un pseudo, sobre ou plus fun, à vous de voir !</label>
		<input id='use_name' name='use_name' type='text' required  class='form-control' />
	</div>
	<div class='form-group'>
		<label for='use_mail'>Entrez votre adresse mail. Nous jurons solennellement sur la Force de n'envoyer aucun spam. Nous nous contenterons d'utiliser cette adresse à des fins pratiques... pour vous ! Vous souhaitez participer à l'un de nos événements, vous avez perdu votre mot de passe ? On vous contacte !</label>
		<input id='use_mail' name='use_mail' type='text' required  class='form-control' />
	</div>
	<div class='form-group'>
		<label for='use_password'>Un mot de passe ? Prismalab décline toute responsabilité quand à vos choix personnels en matière de sécurité.</label>
		<input id='use_password' name='use_password' type='password' required   class='form-control' />
		<label for='passverify'>Juste pour être sûr, retappez votre mot de passe.</label>
		<input id='passverify' name='passverify' type='password' required   class='form-control' />
	</div>
	<?php captchat_pop(); ?>
	<div class='form-group-check'>
		<input type="checkbox" name="newsletter" id="newsletter" checked class='form-check'/>
		<label for="newsletter">Je souhaite recevoir une fois par mois la newsletter de qualité supérieure de Prismalab pour ne jamais rien manquer de l'actu E-sport.</label>
	</div>
	<div class='form-group-check'>
		<input type="checkbox" name="CGU" id="CGU" required class='form-check'/>
		<label for="CGU">J'ai pris connaissance des conditions générales d'utilisation de Prismalab ainsi que du règlement de modération des commentaires et y souscris sans réserve.</label>
	</div>
	<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="btsubmit" value="valider" />
	</div>
	</form>              