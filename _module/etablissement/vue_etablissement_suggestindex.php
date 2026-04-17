<h1>liste des établissements suggérés par les utilisateurs</h1>
Voici la liste des centres suggéré par les utilisateurs.
<br>
charge aux administrateurs de les accèpter ou les refuser.
<hr>
<table class="table table-striped table-bordered table-hover">
	<?php
	if($suggestions->num_rows>0){
		foreach($suggestions as $row) { ?>
			<tr>
			<td><h2><?=mhe($row['sug_nom'])?></h2></td>
			<td> - adresse : <?=mhe($row['sug_adresse'])?></td>
			<td> - pays : <?=mhe($row['pay_nom'])?></td>
			<td> - téléphone : <?=mhe($row['sug_telephone'])?></td>
			<td> - faxe : <?=mhe($row['sug_fax'])?></td>
			<td> - publique accueillis : <?=mhe($row['hand_nom'])?></td>
			<td> - langues renseignées par l'utilisateur : <?=mhe($row['sug_langages'])?></td>
			<td> - description renseignée par l'utilisateur : <br>
				<?=mhe($row['sug_description'])?>
			</td>
			<td><a href="index.php?m=etablissement&a=suggestvalidate&id=<?=$row["sug_id"]?>">accèpter les informations</a></td>
			<td><a href="index.php?m=etablissement&a=suggestremove&id=<?=$row["sug_id"]?>">supprimer les informations</a></td>
			</tr>
			<?php }
	}else{ ?>
		Aucune suggestion déposé en atante de validation pour l'instant.
	<?php } ?>
</table>