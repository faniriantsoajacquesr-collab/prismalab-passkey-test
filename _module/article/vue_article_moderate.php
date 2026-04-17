<h1>Liste des commentaires à modérer</h1>
<?php if($result->num_rows==0){
	echo("<br><br><p>Aucun commentaire en atante de modération, vous avez terminé.<br><a class='button slide moderation_button moderation_button_grand' href=\"index.php?m=article&a=index\">Revenir aux articles</a></p>");
}else{ ?>
<?php foreach($result as $row){ ?>
		<h2><?=mhe($row['use_name'])?></h2>
		<p><strong>Sur l'article :</strong> <?=mhe($row['art_titre']);?></p>
		<?php
		$convert=new dateTime($row["com_date"]);
		$row["com_date"]=$convert->format("d/m/Y h:i");
		?>
		<p><strong>Posté le :</strong> <?=mhe($row['com_date']) ?></p>
		<p><strong>Contenu :</strong> <?=mhe($row['com_texte'])?></p>
	<?php
	if($row["com_published"]==false){
				$status="Commentaire en attente de modération";
				$corplink="Publier";
			}else{
				$status="Le commentaire a été approuvé";
				$corplink="Retirer";
			} ?>
		<p><strong><?=$status;?><strong></p>
		<a class="button slide moderation_button" href="index.php?m=article&a=compub&comid=<?=mhe($row['com_id'])?>"><?=$corplink;?></a>
		<a class="button slide moderation_button" href="index.php?m=comment&a=del&id=<?=mhe($row["com_id"])?>">Supprimer</a>
		<hr>	
<?php } } ?>