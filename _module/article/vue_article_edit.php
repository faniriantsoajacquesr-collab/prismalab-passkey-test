<h1>Édition des informations de l'article</h1>
<div class="formulaire_div">
<form method="post" action="<?= hlien("article", "edit&artid=$artid") ?>">
	<div class="form-group">
  <p id="help">Cliquez pour développer la liste des filtres ou les rubriques, échappe pour refermer.</p>

  <details id="filterPanel">
    <summary>Filtrer par programme</summary>

    <?php foreach ($filters as $prog): ?>
      <details class="prog" data-prog="<?= (int)$prog['prog_id'] ?>">
        <summary><?= mhe($prog['prog_nom']) ?></summary>
        <?php foreach ($prog['categories'] as $cat): ?>
            <input type="radio" name="art_categorie" value="<?= (int)$cat['cat_id'] ?>" <?= ($cat['cat_id']==$art_categorie?'checked':'') ?>> <?= mhe($cat['cat_nom']) ?>
        <?php endforeach; ?>
      </details>
    <?php endforeach; ?>

  </details>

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

	</div>
	<div class='form-group'>
	<label for='art_titre'>Modifier le titre pour cet article</label>
		<input id='art_titre' name='art_titre' type='text' value="<?=mhe($art_titre);?>" class='form-control' />
	</div>
	<div class='form-group'>
		<label for='art_text'>Modifier le texte principal de l'article</label>
		<textarea class='form-control form-control-grand' name="art_text" id="art_text" ><?=$art_text;?></textarea>
	</div>
	<div class="formulaire_bouton">
	<input class="button slide bouton_form" type="submit" name="btsubmit" value="Enregistrer" />
	</div>
</form>
</div>