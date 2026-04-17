<h1>Contactez-nous</h1>
<div class="formulaire_div">
<?=$msg?>
<form method="post" action="<?= hlien('_default', "contact&mod=$mod&target=$targeted")?>">
<?=token_pop()?>
<?php if($mod==1){ ?>
	<div class="form-group">
		<label for='target'>Quel est l'objet de votre demande ?</label>
		<select class="form-control" id="target" name="target" required>
			<option value="0" selected disabled>Veuillez choisir...</option>
			<option value="1">contacter l'administrateur de Prismalab consernant le site Prismalab.tech"</option>
			<option value="2">Demander à rejoindre le collectif d'entrepreneuse et entrepreneurs de Prismalab</option>
			<option value="3">Poser une question technique au réseau de spécialistes de Prismalab</option>
			<option value="4">Je souhaite organiser une formation accessibilité pour des équipe web/webmobile</option>
			<option value="5">Je souhaite organiser une formation accessibilité pour des équipes soft/logiciel</option>
			<option value="6">Je souhaite organiser une formation accessibilité pour une équipe dev IOS/Android/mobile</option>
			<option value="7">Je souhaite organiser une formation accessibilité pour des équipes designers/consepteurs de produits</option>
			<option value="8">Je souhaite travailler à l'accessibilité d'espace/bâtiments/événements recevants du publique</option>
		</select>
	</div>
<?php }
if($mod==2){ ?>
	
	<div class='form-group'>
		<label for='sender'><strong>Entrez votre adresse mail.</strong> Nous jurons solennellement sur le code Jedi de n'envoyer aucun spam. Nous l'utiliserons simplement pour pouvoir vous répondre.</label>
		<input id='sender' name='sender' type='text' value="<?=$_SESSION['mail']?>" required class='form-control'>
	</div>
	<div class='form-group'>
	<label for='subject'>Entrez plus précisément le sujet de votre mail.</label>
		<input id='subject' name='subject' type='text' required class='form-control'/>
	</div>
	<div class='form-group'>
	<label for='mail'>Entrez votre message.</label>
		<textarea class="form-control form-control-contact" name="mail" id="mail" required></textarea>
	</div>
<?php captchat_pop(); } ?>
	<div class="formulaire_bouton">
		<input class="button slide bouton_form" type="submit" name="btsubmit" value="<?=$label?>">
	</div>
</form>
</div>