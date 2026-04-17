<form method="post" action="index.php?m=article&a=index" aria-describedby="help">
  <p id="help">Cliquez pour développer la liste des filtres ou les rubriques, échappe pour refermer.</p>

  <details id="filterPanel">
    <summary>Filtrer par programme</summary>

    <?php foreach ($filters as $prog): ?>
      <details class="prog" data-prog="<?= (int)$prog['prog_id'] ?>">
        <summary><?= mhe($prog['prog_nom']) ?></summary>

        <button type="submit" name="filter" value="prog-<?= (int)$prog['prog_id'] ?>">
          Tout <?= mhe($prog['prog_nom']) ?>
        </button>

        <?php foreach ($prog['categories'] as $cat): ?>
          <button type="submit" name="filter" value="cat-<?= (int)$cat['cat_id'] ?>">
            <?= mhe($cat['cat_nom']) ?>
          </button>
        <?php endforeach; ?>
      </details>
    <?php endforeach; ?>

  </details>
</form>

<script>
(function () {
  const panel = document.getElementById('filterPanel');
  if (!panel) return;

  // Forcer un seul programme ouvert à la fois
  panel.querySelectorAll('details.prog').forEach(prog => {
    prog.addEventListener('toggle', function () {
      if (this.open) {
        panel.querySelectorAll('details.prog').forEach(other => {
          if (other !== this) {
            other.open = false;
          }
        });
      }
    });
  });

  // Échap replie programme ou panneau global
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    const openProg = panel.querySelector('details.prog[open]');
    if (openProg) {
      openProg.open = false;
      const sum = openProg.querySelector('summary');
      if (sum) sum.focus();
      e.preventDefault();
      return;
    }
    if (panel.open) {
      panel.open = false;
      const sum = panel.querySelector('> summary');
      if (sum) sum.focus();
      e.preventDefault();
    }
  });
})();
</script>

<h1>Liste des articles</h1>
<?php foreach ($result as $row) { ?>
	<div class="article">
		<h2><a href="index.php?m=article&a=detail&id=<?=$row['art_id']?>"><?= mhe($row['art_titre']) ?></a></h2>
		<p><strong>Dans la catégorie :</strong> <?= mhe($row['cat_nom']) ?></p><br>
		<p><strong>Publié le :</strong> <?=mhe(date_converter($row['art_date'])) ?></p><br>
		<p><strong>Écrit par :</strong> <em><?=mhe($row['use_name'])?></em></p><br>
		<p><strong>Contenu :</strong> <?=substr($row['art_text'],0,280)."..."?></p><br>
		<a class="button slide bouton_article" href="index.php?m=article&a=detail&id=<?=$row['art_id']?>">Lire la suite</a>
		<?php
	if(isadmin()==true){
			if($row["art_published"]==false){
				$status="L'article est actuellement enregistré en brouillon";
				$corplink="Publier";
			}else{
				$status="L'article est actuellement publié";
				$corplink="Passer en brouillon";
			} ?>
		<p><?=$status;?></p><br>
		<div class="article_bouton_admin">
		<a class="button slide" href="index.php?m=article&a=chgpub&artid=<?=mhe($row["art_id"])?>"><?=$corplink;?></a>
		<a class="button slide" href="index.php?m=article&a=edit&artid=<?=mhe($row["art_id"])?>">Éditer</a>
		<a class="button slide" href="index.php?m=article&a=del&artid=<?=mhe($row["art_id"])?>">Supprimer</a>
		</div>
		<?php } ?>
	</div>
<hr>
<?php } ?>