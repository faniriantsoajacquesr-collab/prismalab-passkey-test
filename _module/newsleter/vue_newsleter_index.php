<h1>Tableau de gestion des newsletters</h1>
	<p class="p_newsleter">Voici l'interface de gestion des newsletters.</p>
	<p>Le tableau ci-dessous montre l'historique des newsletters envoyées.<br>
	Sous chaque entrée de l'historique, trois commandes sont à disposition :</p>
	<br>
	<p>Éditer : pour modifier le contenu de la newsletter, y apporter un correctif, poursuivre son édition... etc ;</p>
	<p>Supprimer : pour retirer cette entrée de l'historique, (attention les données ne pourrons être retrouvées) ;</p>
	<p>Envoyer : pour expédier la newsletter à toutes les adresses mails enregistrés dans le système.</p>
	<a class="button slide button_newsleter button_main" href="index.php?m=newsleter&a=redac">Écrire une nouvelle newsletter</a>
		<?php
		foreach($result as $row) {
		?>
		<hr>
		<h4>Sujet</h4>
		<p><?=mhe($row['new_subject'])?></p>
		<br>
		<p>Ecris le : <?=mhe(date_converter($row['new_date']))?></p>
		<h4>Contenu</h4>
		<p><?=mhe($row['new_contain'])?></p>
		<div class="newsleter_div_button">
		<a class="button slide button_main button_newsleter" href="index.php?m=newsleter&a=edit&id=<?=$row['new_id']?>">Editer</a>
		<a class="button slide button_main button_newsleter" href="<?=hlien("newsleter","del","id",$row["new_id"])?>">Supprimer</a>
		<a class="button slide button_main button_newsleter" href="index.php?m=newsleter&a=send&id=<?=$row['new_id']?>">Envoyer la newsletter</a>
		</div>
		<?php } ?>