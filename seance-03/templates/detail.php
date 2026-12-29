<p><a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a></p>

<div class="card mb-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 class="card-title h5 mb-0">
        <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
      </h2>
      <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
    </div>

    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary"
         href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>">Emprunter</a>
    <?php endif; ?>
  </div>
</div>

<h3 class="h5">Historique des prêts</h3>

<?php if (empty($historique)): ?>
  <p class="text-muted">Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
  <ul class="list-group">
    <?php foreach ($historique as $pret): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>
          <?= e($pret['emprunteur']) ?> :
          <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
          <?php if (!empty($pret['date_retour_effective'])): ?>
            <span class="text-muted">(retour effectif : <?= e($pret['date_retour_effective']) ?>)</span>
          <?php endif; ?>
        </span>

        <?php if (empty($pret['date_retour_effective'])): ?>
          <form method="post"
                action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                class="d-inline">
            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>