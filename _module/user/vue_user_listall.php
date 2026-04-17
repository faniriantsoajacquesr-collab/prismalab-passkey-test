<h2>Gestion des utilisateurs</h2>
	<?php foreach ($getinfo as $row) { ?>
		<h4>Pseudo :</h4>
		<p><?= mhe($row['use_name']) ?></p>
		<h4>Profil :</h4>
		<p><?= mhe($row['pro_nom']) ?></p>
		<a class="button slide button_main button_profil" href="index.php?m=user&a=del&id=<?= $row['use_id'] ?>">Supprimer</a>
		<hr>
	<?php } ?>