<h2>Espace pro!</h2>
Bienvenue sur votre espace de gestion des entreprises.
<br>
Retrouvez ci après toutes les entreprises que vous avez enregistrées sur prismalab.
<br>
Vous pouvez gérer les données de ses entreprises, voir les chalanges en cours, proposer de nouveaux chalanges...
<p><a href="index.php?m=enterprise&a=addnew">Ajouter une nouvelle entreprise</a></p>
<hr>
<?php
if($all_enterprise->num_rows==0){ ?>
Vous n'avez ajouté aucune entreprise pour le mmoment.
<br>
<p><a href="index.php?m=enterprise&a=addnew">Ajouter une entreprise</a></p>
<?php } ?>

<ul>
<?php while($firm=mysqli_fetch_assoc($all_enterprise)){ ?>
	</article>
	<li><h3><?=mhe($firm["ent_name"]);?></h3>
	<p>Adresse : <?=mhe($firm["ent_adress"]);?></p>
	<p>Email : <?=mhe($firm["ent_mail"]);?></p>
	<p>numéro de siren : <?=mhe($firm["ent_siren"]);?></p>
	<?php if($firm['ent_validation']==0){ ?>
	<p>En attente de vérification. Consultez notre politique de sécurité pour en savoir plus.</p>
	<?php }else{ ?>
	<p>L'entreprise a été validée manuellement par les administrateurs.</p>
	<?php } ?>
	<p><a href="index.php?m=enterprise&a=staf&id=<?=mhe($firm['ent_id'])?>">gérer les administrateurs de <?=mhe($firm['ent_name'])?></a></p>
	<p><a href="index.php?m=enterprise&a=edit&id=<?=mhe($firm['ent_id'])?>">éditer <?=mhe($firm['ent_name'])?></a></p>
	<p><a href="index.php?m=enterprise&a=del&id=<?=mhe($firm['ent_id'])?>">supprimer <?=mhe($firm['ent_name'])?></a></p>
	</li>
	</article>
<?php } ?>
</ul>