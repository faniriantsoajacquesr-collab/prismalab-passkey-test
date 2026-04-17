<h2>Gestion de votre profil</h2>
<p><?=$error;?></p>
<hr>

<?php if(isset($_SESSION["welcome"]) && $_SESSION["welcome"] == 1) { ?>
<!-- PASSKEY ONBOARDING MODAL -->
<div style="background-color: #f0f7ff; border: 2px solid #4CAF50; border-radius: 8px; padding: 20px; margin-bottom: 30px; text-align: center;">
	<h2 style="color: #333; margin-top: 0;">Bienvenue sur Prismalab! 🎉</h2>
	<p style="color: #666; font-size: 16px; margin: 15px 0;">
		Vous venez de confirmer votre adresse mail. Pour sécuriser votre compte et vous permettre de vous connecter plus rapidement, 
		nous vous proposons de configurer une connexion par <strong>Passkey</strong>.
	</p>
	<p style="color: #666; font-size: 14px; margin: 10px 0;">
		Les Passkeys offrent une authentification biométrique sécurisée (empreinte digitale, reconnaissance faciale, etc.).
	</p>
	<div style="margin: 20px 0;">
		<button id="setupPasskeyBtn" class="button slide button_main" style="padding: 12px 30px; font-size: 16px; margin-right: 10px;">
			Configurer un Passkey
		</button>
		<button id="skipPasskeyBtn" class="button" style="padding: 12px 30px; font-size: 16px; background-color: #ccc;">
			Pas maintenant
		</button>
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
	const setupBtn = document.getElementById('setupPasskeyBtn');
	
	if (setupBtn) {
		setupBtn.addEventListener('click', () => {
			window.location.href = 'index.php?m=passkey&a=activate';
		});
	}
	
	
});
</script>
<?php 
	unset($_SESSION["welcome"]); // Remove welcome after first display
} ?>

<?php if($_SESSION["profil"]==1){ ?>
<h2>En attente de la validation de votre Email</h2>
<p>Veuillez cliquer sur le lien envoyé à :
<?=mhe($_SESSION["mail"])?></p><br>
<p>Pour valider votre adresse mail et débloquer toutes les fonctions du site.
Pensez a vérifier vos spams si vous ne trouvez pas l'Email.</p>
<br>
<p>Si le lien n'est plus valide ou suite a un problème de réception, cliquez :</p>
<br>
<a class="button slide button_main button_profil" href="index.php?m=user&a=index&resend=send">Renvoyer l'Email</a>
<?php }else if(($_SESSION["profil"]>1) and ($_SESSION["profil"]<3)){ ?>
<h2>Fallait pas faire de bêtise... tu vois</h2>
<p>Vous avez été banni.</p>
<br>
<p>Tant que ce bannissement aura cours, vous ne pourrez plus utiliser les incroyables services proposés par Astrolab, et on est vraiment triste pour vous.<br>
Ceci étant dit, vous n'aviez qu'à pas être banni... donc bon...<br>
Si vous estimez que ce bannissement était injuste, vous pouvez envoyer un mail de contact avec le formulaire ci-après.</p>
<?php }else{ ?>
<?php
if($nlstatus["use_newsletter"]==0){
				$status="Comment ? Vous n'êtes pas inscrit à notre newsletter stratosphériquement géniale ?";
				$corplink="Oups, remédions à ça !";
			}else{
				$status="Vous êtes le bon-sens même, vous êtes inscrit à notre newsletter stratosphériquement géniale.";
				$corplink="Oui mais... non, je me désinscris.";
			} ?>
		<p><?=$status;?></p>
		<a class="button slide button_main button_profil" href="index.php?m=user&a=chgsub&useid=<?=mhe($id)?>"><?=$corplink;?></a>
		<hr>
		Vous êtes niveau <?=$_SESSION["level"]?>!
		<br>
		Vous avez: <?=$_SESSION["my_xp"]?> point d'expérience!
<h2>Édition de votre profil</h2>
Vous pouvez modifier les informations de votre profil.
<br>
Chaque information peut être modifier séparément, seul le mot de passe doit être confirmé (si il est changé) pour des raison de sécurité.
<div class="formulaire_div">
<form method="post" action="<?= hlien("user", "index") ?>">
	<?=token_pop()?>
	<input type="hidden" name="use_id" id="use_id" value="<?= $id ?>" />
	<input name='use_profil' id='use_profil' type='hidden' value='$profil' class='form-control'/>
	
	<div class='form-group'>
		<label for='use_name'>Changer votre pseudo</label>
		<input id='use_name' name='use_name' type='text' value='<?= mhe($name) ?>'  class='form-control' />
	</div>
	<div class='form-group'>
		<label for='use_mail'>Modifier votre adresse mail</label>
		<input id='use_mail' name='use_mail' type='text' value='<?=mhe($mail)?>'  class='form-control' />
	</div>
	<div class='form-group'>
		<label for='use_password'>Entrer un nouveau mot de passe</label>
		<input id='use_password' name='use_pasword' type='password'   class='form-control' />
	</div>
	<div class='form-group'>
		<label for="confirm_pass">Tapez le mot de passe de nouveau</label>
		<input typ="password" name="confirm_pass" id="confirm_pass" class='form-control'/>
	</div>
	<div class="formulaire_bouton">
		<input class="button slide bouton_form" type="submit" name="btsubmit" value="Enregistrer les modifications" />
	</div>
</form>           
</div>
<?php
if (isset($optlink)) {
	echo("<h2>Tableau de bord des administrateurs</h2>");
	?>
	<div class="user_div_admin">
	<?php
foreach ($optlink as $link) {
echo$link;
}
}
?>
<?php } ?>
</div>