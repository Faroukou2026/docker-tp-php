<?php
$version = getenv("APP_VERSION") ?: "1.0.0";
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Informations</title>
</head>
<body>
  <h1>Informations sur l'application</h1>
  <p>Nom : TP Docker PHP</p>
  <p>Version : <?= htmlspecialchars($version) ?></p>
  <p>Technologies : PHP, Apache, Docker</p>
  <p><a href="/">Retour à l'accueil</a></p>
</body>
</html>
