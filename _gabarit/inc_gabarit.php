<!DOCTYPE html>
<html lang="fr">
	<head>
		<?php require"../_include/inc_head.php"?>
	</head>
	<body>
		<header>
			<?php require "../_include/inc_entete.php"?>
			<nav class="nav">
				<?php require "../_include/inc_menu.php"; ?>
			</nav>
		</header>
		<main>
			<div>
				<?php require $this->vue; ?>				
			</div>
		</main>
		<footer>
			<?php require "../_include/inc_pied.php"; ?>
		</footer>
	</body>
	<script src="_js/script.js"></script>
</html>