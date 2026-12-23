
<?php
require __DIR__ . '/inc/db.php';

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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail équipement | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>


<body>

   <nav class="navbar navbar-expand-md navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navPrincipale">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link active" href="liste.php">Équipements</a></li>
                <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
            </ul>
            </div>
        </div>
    </nav>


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
    <ul>
      <?php foreach ($historique as $pret): ?>
        <li>
          <?= e($pret['emprunteur']) ?> : <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </main>

  <footer class="text-center text-muted py-3 border-top">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>