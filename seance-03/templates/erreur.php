<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= e($titre ?? 'Erreur') ?></title>
</head>
<body>
  <h1>Erreur <?= (int) ($code_aff ?? 500) ?></h1>
  <p><?= e($message_aff ?? '') ?></p>
  <p><a href="/">Retour à l'accueil</a></p>
</body>
</html>