<!-- NAVIGATION PRINCIPALE -->
<nav class="nav_div">
  <details class="menu-disclosure">
    <summary class="menu-button">
      Navigation
      <span aria-hidden="true" class="arrow-down">▲</span>
    </summary>

    <ul class="menu nav_ul">
      <li><div><p><a href="index.php?m=etablissement&a=index">Voir les établissements référencés</a></p></div></li>
      <li><div><p><a href="index.php?m=article&a=index">Afficher tous les articles</a></p></div></li>
      <li><div><p><a href="index.php?m=_default&a=contact">Contactez-nous</a></p></div></li>
      <li><div><p><a href="index.php?m=_default&a=resources">Ressources de l'ONU sur le handicap</a></p></div></li>
      <li><div><p><a href="index.php?m=_default&a=partners">Voir nos partenaires galactiques</a></p></div></li>
      
    </ul>
  </details>
</nav>
<?php if (isset($_SESSION["name"])): ?>

  <!-- MENU PROFIL (connecté) -->
  <nav class="nav_div">
    <details class="menu-disclosure">
      <summary class="menu-button">
        Menu profil
        <span aria-hidden="true" class="arrow-down">▲</span>
      </summary>

      <ul class="menu nav_ul">
        <li><div><p><a href="index.php?m=user&a=disconnect">Déconnexion</a></p></div></li>
        <li><div><p><a href="index.php?m=enterprise&a=index">Votre espace pro!</a></p></div></li>
        <li><div><p><a href="index.php?m=user&a=index">Votre tableau de bord</a></p></div></li>
      </ul>
    </details>
  </nav>

  <?php if (isadmin() === true): ?>
    <!-- MENU ADMINISTRATION -->
    <nav class="nav_div">
      <details class="menu-disclosure">
        <summary class="menu-button">
          Menu administration
          <span aria-hidden="true" class="arrow-down">▲</span>
        </summary>

        <ul class="menu nav_ul">
          <li><div><p><a href="index.php?m=article&a=redac">Écrire un nouvel article</a></p></div></li>
          <li><div><p><a href="index.php?m=article&a=moderate">Commentaires en attente de modération</a></p></div></li>
          <li><div><p><a href="index.php?m=enterprise&a=validation">Entreprises en attente de vérification</a></p></div></li>
          <li><div><p><a href="index.php?m=etablissement&a=moderate">critiques en attente de modération</a></p></div></li>
          <li><div><p><a href="index.php?m=newsleter&a=index">Gestion des newsletters</a></p></div></li>
          <li><div><p><a href="index.php?m=mud&a=webmud">Un petit cadeau de noël pour mes admins préférés?</a></p></div></li>
        </ul>
      </details>
    </nav>
  <?php endif; ?>

<?php else: ?>

  <!-- MENU PROFIL (invité) -->
  <nav class="nav_div">
    <details class="menu-disclosure">
      <summary class="menu-button">
        Menu profil
        <span aria-hidden="true" class="arrow-down">▲</span>
      </summary>

      <ul class="menu nav_ul">
        <li><div><p><a href="index.php?m=user&a=login">Connexion</a></p></div></li>
        <li><div><p><a href="index.php?m=user&a=register">Créer un compte</a></p></div></li>
      </ul>
    </details>
  </nav>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const menus = document.querySelectorAll('details.menu-disclosure');

  menus.forEach(menu => {
    const summary = menu.querySelector('summary.menu-button');

    // init aria-expanded pour ceux éventuellement ouverts au chargement
    if (summary) summary.setAttribute('aria-expanded', menu.open ? 'true' : 'false');

    // un seul ouvert + sync aria-expanded
    menu.addEventListener('toggle', () => {
      if (summary) summary.setAttribute('aria-expanded', menu.open ? 'true' : 'false');

      if (menu.open) {
        menus.forEach(other => {
          if (other !== menu && other.open) {
            const s = other.querySelector('summary.menu-button');
            other.open = false;
            if (s) s.setAttribute('aria-expanded', 'false');
          }
        });
      }
    });
  });

  // Échap ferme le menu ouvert
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    const openMenu = document.querySelector('details.menu-disclosure[open]');
    if (openMenu) {
      const s = openMenu.querySelector('summary.menu-button');
      openMenu.open = false;
      if (s) s.setAttribute('aria-expanded', 'false');
    }
  });
});
</script>
