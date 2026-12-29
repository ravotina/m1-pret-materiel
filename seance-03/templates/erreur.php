<div class="text-center py-5">
  <h1 class="display-4">Erreur <?= (int) ($code ?? 500) ?></h1>
  <p class="lead"><?= e($message ?? 'Une erreur est survenue.') ?></p>
  <a class="btn btn-primary" href="<?= e(url('/')) ?>">Retour à l'accueil</a>
</div>