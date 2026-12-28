
<?php
require __DIR__ . './../inc/db.php';

$pdo = connecter();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$req = $pdo->prepare("SELECT id, reference, designation, etat FROM equipements WHERE id = ?");
$req->execute([$id]);
$equipement = $req->fetch();

// 3. Si identifiant invalide ou inexistant → 404
if ($id == 0 || !$equipement) {
    http_response_code(404);
    echo "<!DOCTYPE html><html lang='fr'><head><meta charset='UTF-8'><title>404</title></head><body>";
    echo "<h1>404 — Équipement introuvable</h1>";
    echo "<p><a href='liste.php'>Retour à la liste</a></p>";
    echo "</body></html>";
    exit;
}

// 4. Historique des prêts (plus récent en premier)
$reqH = $pdo->prepare(
    "SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
     FROM prets
     WHERE equipement_id = ?
     ORDER BY date_sortie DESC"
);
$reqH->execute([$id]);
$historique = $reqH->fetchAll();




$reqH = $pdo->prepare(
    "SELECT id, equipement_id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
     FROM prets
     WHERE equipement_id = ?
     ORDER BY date_sortie DESC"
);
$reqH->execute([$id]);
$historique = $reqH->fetchAll();



$titrePage  = $equipement['reference'];
$pageActive = 'liste';
include __DIR__ . '/inc/header.php';

?>


  <main class="container py-4">
    <p><a href="liste.php">← Retour à la liste</a></p>

    <div class="card mb-4">
      <div class="card-body">
        <h2 class="card-title h5">
            <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
           <?php
          if ($equipement['etat'] === 'Disponible') {
              $couleur = 'bg-success';
          } elseif ($equipement['etat'] === 'Prêté') {
              $couleur = 'bg-warning text-dark';
          } elseif ($equipement['etat'] === 'En panne') {
              $couleur = 'bg-danger';
          } else {
              $couleur = 'bg-secondary';
          }
          ?>
          <span class="badge <?= $couleur ?>"><?= e($equipement['etat']) ?></span>
        </div>

        </h2>
        <!-- <p class="card-text">Salle B12 · acheté en 2023</p> -->

        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-primary"
             href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
        <?php endif; ?>


      </div>
    </div>

    <h3 class="h5">Historique des prêts</h3>
    <!-- <ul>
      <?php foreach ($historique as $pret): ?>
        <li>
          <?= e($pret['emprunteur']) ?> : <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
        </li>
      <?php endforeach; ?>
    </ul> -->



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
            <form method="post" action="retour.php" class="d-inline">
              <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
              <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>

  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>