<h1>PRISMALAB</h1>
<p>Bienvenue!</p>
<h2>Accessibilité et Autonomie : une nouvelle approche</h2>

<p><strong>Prismalab</strong> n’est pas seulement un espace de réflexion : c’est un mouvement, une communauté, un laboratoire d’idées et d’actions concrètes. Ici, nous plaçons l’accessibilité au centre de tout — dans le numérique, dans la vie quotidienne, et dans la société.</p>

<hr>

<h2>Un partenaire engagé pour l’accessibilité</h2>
<p>Notre conviction est simple : l’accessibilité ne doit jamais être une option, mais un droit fondamental. Prismalab accompagne les particuliers, les associations et les entreprises dans l’intégration de pratiques inclusives, pour bâtir une société réellement ouverte et égalitaire.</p>

<hr>

<h3>Pour les professionnels</h3>
<p>Nous vous guidons pour rendre vos services, vos produits et vos projets accessibles dès leur conception. C’est une garantie de qualité, mais aussi un engagement fort vis-à-vis de vos usagers et clients.</p>

<h3>Pour les particuliers</h3>
<p>Face aux obstacles du quotidien, Prismalab propose des conseils, des ressources et une communauté solidaire. Que vous soyez une personne en situation de handicap, un senior ou un proche aidant, vous trouverez ici un appui concret pour gagner en autonomie.</p>

<hr>

<h2>Un outil unique contre les dérives institutionnelles</h2>
<p>Prismalab s’est doté d’un outil inédit permettant de donner la parole à celles et ceux qui connaissent de l’intérieur les établissements spécialisés. Trop souvent, ces institutions verrouillent la communication et réduisent au silence les témoignages qui dérangent. Inspirés par les constats répétés de l’ONU sur l’état alarmant du milieu médico-social en France, nous avons choisi de créer un espace où l’expérience vécue peut enfin s’exprimer librement, à l’abri des censures et des pressions.</p>

<p>Nous en faisons une mission : révéler les dysfonctionnements, dénoncer les dérives du handicap business et défendre le droit inaliénable à l’autodétermination. Prismalab se tiendra toujours aux côtés de celles et ceux qui refusent le cloisonnement et réclament une société plus juste.</p>
<p><a href="index.php?m=_default&a=resources">Ressources officiels sur le traitement du handicap en france</a></p>
<hr>

<h2>Expertise et collaboration</h2>
<p>Derrière Prismalab, il y a des passionnés, des experts, des bénévoles, mais surtout des personnes convaincues que le changement se construit ensemble. En rejoignant notre réseau, vous accédez à des ressources uniques, mais vous devenez aussi acteur d’un mouvement collectif.</p>

<hr>

<h3>Des avantages concrets pour nos collaborateurs</h3>
<p>En partageant vos savoirs et vos expériences, vous gagnez en visibilité et en légitimité. Nous vous offrons un espace pour publier vos articles, relayer vos actualités, et être mis en relation avec celles et ceux qui recherchent vos compétences.</p>

<ul>
  <li>Valorisez vos contributions auprès d’une communauté engagée</li>
  <li>Partagez vos articles et vos retours d’expérience</li>
  <li>Bénéficiez d’une mise en avant dans nos réseaux et contacts</li>
  <li>Renforcez votre crédibilité dans le champ de l’accessibilité et de l’inclusion</li>
</ul>

<hr>

<h2>Une communauté ouverte à toutes et tous</h2>
<p>Prismalab, c’est une grande famille d’idées et de projets. En devenant membre, vous pouvez commenter, échanger, participer à nos espaces thématiques et recevoir nos actualités. Et ce n’est qu’un début : de nouveaux outils viendront bientôt enrichir la plateforme pour repousser les limites de l’accessibilité et de l’innovation inclusive.</p>
<hr>
<h2>Consultez Nos Derniers Articles !</h2>
<div class="dernier_article">
    <?php foreach ($lastart as $row) { ?>
        <div class="dernier_article_div">
            <h2><a class="article_lien" href="index.php?m=article&a=detail&id=<?= $row['art_id'] ?>"><?= mhe($row['art_titre']) ?></a></h2>
            <p><strong>Catégorie :</strong> <?= mhe($row['cat_nom']) ?></p>
            <?php
            $dtpublished=new dateTime($row["art_date"]);
            $row["art_date"]=$dtpublished->format("d/m/Y");
            ?>
            <p><strong>Écrit par :</strong> <?=mhe($row['use_name'])?></p>
            <p><strong>Contenu :</strong> <?=$row['art_text']."... en découvrir plus sur l'article !"?></p>
        </div>
    <?php } ?>
</div>
<hr>
<h2>Échangez avec la Communauté</h2>
<div class="dernier_com">
    <?php foreach($result as $row){ ?>
        <div class="dernier_com_div">
            <h2><?=mhe($row['use_name'])?></h2>
            <p><strong>Sur l'article :</strong> <?=mhe($row['art_titre']);?></p>
            <?php
            $convert=new dateTime($row["com_date"]);
            $row["com_date"]=$convert->format("d/m/Y h:i");
            ?>
            <p><strong>Posté le :</strong> <?=mhe($row['com_date']) ?></p>
            <?php if(strlen($row['com_texte'])<=120){ ?>
                <p><strong>Contenu :</strong> <?=mhe($row['com_texte'])?></p>
            <?php }else{ ?>
                <p><strong>Contenu :</strong> <?=mhe(substr($row['com_texte'],0,120))."... en découvrir plus sur l'article !"?></p>
            <?php } ?>
        </div>
    <?php } ?>
</div>
