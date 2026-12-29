<h2 class="mb-3">Équipements</h2>

<form method="get" action="<?= e(url('/equipements')) ?>" class="mb-3">
  <div class="input-group">
    <input type="text" class="form-control" name="q" placeholder="Rechercher une désignation..."
           value="<?= e($q ?? '') ?>">
    <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle">
    <thead>
      <tr>
        <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($equipements)): ?>
        <tr>
          <td colspan="4" class="text-center text-muted">Aucun équipement</td>
        </tr>
      <?php else: ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
            <td>
              <a class="btn btn-sm btn-outline-primary"
                 href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>