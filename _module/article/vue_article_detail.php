	<h1><?=mhe($contain['art_titre'])?></h1>
	<p><strong>Catégorie :</strong> <?=mhe($contain['cat_nom'])?></p>
	<p><strong>Par :</strong> <em><?=mhe($contain['use_name'])?></em></p>
	<p><strong>Publié le :</strong> <?=mhe(date_converter($contain['art_date']))?></p>
	<h2>Texte de l'article</h2>
	<p><?=$contain['art_text']?></p>
	<hr>
	<h3>Commentaires</h3>
	<?php
	if($comments->num_rows==0){
		echo("<p>Aucun commentaire n'a été déposé sur cet article pour le moment.</p>");
		if($connected==false){
			echo("<a class='button slide button_article_detail' href=\"index.php?m=user&a=login\">Connectez-vous</a><p>Pour laisser un petit mot gentil.</p>");
		}
	}else{
		foreach($comments as $comrow){
			if($comrow["com_published"]==true){ ?>
				<h3 class="article_detail_h3"><?=mhe($comrow["use_name"]);?> à dit : </h3>
				<p class="article_detail_date">Le : <?=mhe(date_converter($comrow["com_date"]));?></p>
				<p><?=mhe($comrow["com_texte"]);?></p>
				<?php
				if(($_SESSION["name"]==$comrow["use_name"]) or (isadmin()==true)){ ?>
				<a class="button slide button_article_detail" href="index.php?m=comment&a=del&id=<?=mhe($comrow["com_id"]);?>&back=<?=mhe($id);?>&nmv=<?=mhe($comrow["use_name"]);?>">Supprimer commentaire</a>
				<?php } }?> <hr> <?php } } ?>
		
		<?php if($connected==true){ ?>
		<div class="formulaire_div">
		<h3>Laisser un commentaire</h3>
		<form method="post" action="<?= hlien("article", "detail&id=$id") ?>">
			<div class='form-group'>
				<label class='form-control' for='com_text'>Tappez votre commentaire.</label>
				<textarea class='form-control' id='com_text' name='com_text'></textarea>
			</div>
			<div class="formulaire_bouton">
			<input class="button slide bouton_form" type="submit" name="btsubmit" value="Poster le commentaire"/>
			</div>
		</div>
			<hr>
		<?php  } ?>
	<a class="button slide button_article_detail" href="index.php?m=article&a=index">Retour à tous les articles</a>