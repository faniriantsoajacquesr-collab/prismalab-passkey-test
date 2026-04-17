<h2>Gérer les managers de <?=mhe($managers_list[0]["ent_name"])?></h2>
Depuis cette page vous pouvez afficher touts les utilisateurs de prismalab ayant des droits de management sur cette entreprise
<ul>
<?php foreach($managers_list as $manager){ ?>
	<li><?=mhe($manager["use_name"])?><br>
	<?php if(count($managers_list)>1){ ?>
		<a href="index.php?m=enterprise&a=remanager&id=<?=mhe($manager["rlm_id"])?>&eid=<?=mhe($manager["rlm_enterprise"])?>&uid=<?=mhe($manager["rlm_manager"])?>">Retirer <?=mhe($manager["use_name"])?></a>
	<?php } ?> </li>
	
<?php } ?>
</ul>
<br>
<h2>Ajouter un manager pour <?=mhe($managers_list[0]["ent_name"])?></h2>
<div class="formulaire_div">
<form method="post" action="<?=hlien("enterprise","staf&id=$enterprise_id")?>">
	<?=token_pop()?>
	<div class='form-group'>
		<label for='username'>Entrez le nom ou pseudo de la personne à ajouter</label>
		<input id='username' name='username' type='text'  class='form-control' />
	</div>
	
	<div class='formulaire_bouton'>
		<input class="button slide bouton_form" type="submit" name="search" value="Rechercher" />
	</div>
	<?php
	if(isset($_POST["search"]) and ($resulth->num_rows==0)){ ?>
		<h2>Résultats de votre recherche</h2>
		Aucun résultats trouvés.
	<?php }else if(isset($_POST["search"]) and ($resulth->num_rows>0)){ ?>
		<h2>Résultats de votre recherche</h2>
		<?php
		while($person=mysqli_fetch_assoc($resulth)){ ?>
			<input type="radio" name="user_id" value="<?=mhe($person["use_id"])?>"><?=mhe($person["use_name"])?></input>
		<?php } ?>
		
		<div class='formulaire_bouton'>
			<input class="button slide bouton_form" type="submit" name="save" value="sauvegarder" />
		</div>
	<?php } ?>
		</form>              
		