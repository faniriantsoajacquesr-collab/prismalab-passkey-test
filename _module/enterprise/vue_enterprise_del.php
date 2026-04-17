<h2>Supprimer l'entreprise</h2>
<p>
ATTENTION!
<br>
Voulez vous vraiment supprimer l'entreprise <?=mhe($ent_name)?><br>
<br>
Si vous cliquez sur oui, toutes les données liées a cette entreprise seront supprimées sans récupération possible.
<br>
</p>
<p>
Cela inclue:
<ul>
<li>Toutes les donnés consernant cette entreprise tel que le nom, l'adresse, le siren...</li>
<li>Le lien entre cette entreprise et toutes les personnes définit comme manager.</li>
<li>tout chalange passé ou en cours</li>
<li>La classification, les XP, la progression de l'entreprise.</li>
</ul>
</p>
<p>
Veuillez noter que si des signalements ont été effectués par des utilisateurs ou utilisatrices de prismalab, les donnés incriminées seront conservées le temps d'examin par les administrateur.
</p>
<hr>
<div class="formulaire_div">
<form method="post" action="<?=hlien("enterprise","del&id=$enterprise_id")?>">
	<?=token_pop()?>
	<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="no" value="NON" />
	</div>
	
		<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="yes" value="OUI" />
	</div>
	</form>              