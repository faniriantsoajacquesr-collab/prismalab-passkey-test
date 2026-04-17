<h1>Liste des critiques a modérer</h1>
<?php if($result->num_rows==0){
	echo("Aucune critique en atante de modération, vous avez terminé.<br><a href=\"index.php?m=etablissement&a=index\">revenir aux établissements</a>");
}else{ ?>
<?php foreach($result as $row){ ?>
		<tr>
		<td><h2><?=mhe($row['use_name'])?></h2></td>
		<td> - sur l'établissement : <?=mhe($row['eta_nom']);?></td><br>
		<?php
		$convert=new dateTime($row["vot_dtm"]);
		$row["vot_dtm"]=$convert->format("d/m/Y h:i");
		?>
		<td> - posté le : <?=mhe($row['vot_dtm']) ?></td><br>
		
		<td> - contenu : <?=mhe($row['vot_critique'])?></td><br>
		</tr>
	<?php
	if($row["vot_published"]==false){
				$status="critique en atante de modération.";
				$corplink="publier";
			}else{
				$status="l\'avie à été approuvé.";
				$corplink="retirer";
			} ?>
		<td> - <?=$status;?></td><br>
		<td><a href="index.php?m=etablissement&a=chgpub&votid=<?=mhe($row['vot_id'])?>"><?=$corplink;?>.</a></td><br>
		<td><a href="index.php?m=vote&a=del&id=<?=mhe($row["vot_id"])?>">supprimer.</a></td><br>		
<?php } } ?>
</table>