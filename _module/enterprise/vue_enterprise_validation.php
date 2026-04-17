<p><a href="index.php">quitter.</a></p>
<h2>Validation des entreprises!</h2>
Bienvenue sur votre espace de gestion des entreprises.
<br>
Retrouvez ci après toutes les entreprises en attente de validation manuelle par un administrateur.
<br>
Pour des raisons de sécurité, nous mettons en place une procédure de validation manuel des entreprises par les administrateurs.
<hr>
<?php
if($all_enterprise->num_rows==0){ ?>
Aucune entreprise à modérer.
<br>
<p><a href="index.php?m=user&a=index">Retourner au tableau de bord</a></p>
<?php } ?>

<ul>
<?php while($firm=mysqli_fetch_assoc($all_enterprise)){ ?>
	</article>
	<li><h3><?=mhe($firm["ent_name"]);?></h3>
	<p>Adresse : <?=mhe($firm["ent_adress"]);?></p>
	<p>Email : <?=mhe($firm["ent_mail"]);?></p>
	<p>numéro de siren : <?=mhe($firm["ent_siren"]);?></p>
	<p><a href="index.php?m=enterprise&a=validation&id=<?=mhe($firm['ent_id'])?>">Valider <?=mhe($firm['ent_name'])?></a></p>
	<p><a href="index.php?m=enterprise&a=del&id=<?=mhe($firm['ent_id'])?>">refuser <?=mhe($firm['ent_name'])?></a></p>
	</li>
	</article>
<?php } ?>
</ul>