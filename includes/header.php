<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $page['title']?></title>
	<!-- Importation des CDN pour Bootstrap -->
    <!-- & Glyphicons Bootstrap -->
    <?= $bootstrap5_css ?>

</head>
<body>

<?php require_once(__DIR__."/menu.php") ?>

<!-- Mise à jour des informations de la base de données -->

<!-- Code pour l'application Taskify -->