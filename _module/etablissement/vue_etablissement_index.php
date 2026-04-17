<h1>liste des établissements référencé sur Prismalab</h1>
Retrouvez ici tout les établissements actuellement référencés sur handscop, avec le nombres de votes et la moyenne des votes reçus.
<br>
il vous suffit de cliquer sur le nom d'un établissement pour ouvrir sa fiche détaillée et afficher les informations détaillées (le contenu des commentairs reçus, etc.)
<br>
<?=$opttitle?>
<?=$optmsg?>
<?=$optlink?>
<h2>Filtrer les établissements</h2>
Vous pouvez filtrer les établissement par publiques accuillis en cliquant sur une catégorie si après.
<br>
Pour sauter cette partie, passez au titre de niveau suivant.
<br>
<ul>
<li><a href="index.php?m=etablissement&a=index">désactiver les filtres.</a></li>
<?php foreach($filters as $filter){
	echo("<li><a href=\"index.php?m=etablissement&a=index&flt=".$filter['hand_id']."\">".mhe($filter['hand_nom'])."</a></li>");
}
?> 
</ul>
<h1><?=$uptitle?></h1>
<?php
if($result==null){
	echo("Aucun établissement n'a encore été référencé dans cette catégorie.<br>");
}else{ ?>
<table class="table table-striped table-bordered table-hover">
	<?php
	foreach($result as $row) { ?>
		<tr>
		<td><h2><a href="index.php?m=etablissement&a=seeall&id=<?=mhe($row['eta_id'])?>"><?=mhe($row['eta_nom'])?></a></h1></td>
		<td> - adresse : <?=mhe($row['eta_adresse'])?></td>
		<td> - publique accueillis : <?=mhe($row['hand_nom'])?></td>
		<td> - nombre de votes reçus : <?=mhe(etablissement::countround($row['eta_id'],1))?></td>
		<td> - moyenne des votes : <?=mhe(etablissement::countround($row['eta_id'],2))?> étoiles sur 5.</td>
		<?php if((isadmin()==true) or (ismodo()==true)){ ?>
			<td><a href="index.php?m=etablissement&a=edit&id=<?=$row["eta_id"]?>">éditer les informations</a></td>
			<td><a href="index.php?m=etablissement&a=del&id=<?=$row["eta_id"]?>">Supprimer l'établissement.</a></td>
		<?php } ?>
		</tr>
	<?php } } ?>
	</table>