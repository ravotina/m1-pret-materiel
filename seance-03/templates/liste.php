<?php
require __DIR__ . '/../inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();


$q = $_GET['q'] ?? '';

if ($q !== '') {
    $stmt = $pdo->prepare(
        "SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference"
    );
    $stmt->execute(['%' . $q . '%']);
    $equipements = $stmt->fetchAll();
} else {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
}


$titrePage  = 'Équipements';
$pageActive = 'liste';
include __DIR__ . '/inc/header.php';

?>

  <main class="container py-4">
    <h2>Équipements</h2>
    <form method="get" action="liste.php" class="mb-3">
      <div class="input-group">
        <input type="text" class="form-control" name="q" placeholder="Rechercher une désignation..."
              value="<?= e($q) ?>">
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

        <?php foreach ($equipements as $eq){ ?>
            <tr>
              <td><?php echo htmlspecialchars($eq['reference']); ?></td>
              <td><?php echo htmlspecialchars($eq['designation']); ?></td>

               <?php
                if ($eq['etat'] === 'Disponible') {
                    $couleur = 'bg-success';
                } elseif ($eq['etat'] === 'Prêté') {
                    $couleur = 'bg-warning text-dark';
                } elseif ($eq['etat'] === 'En panne') {
                    $couleur = 'bg-danger';
                } else {
                    $couleur = 'bg-secondary';
                }
                ?>


              <td><span class="badge <?php echo $couleur; ?>"><?php echo htmlspecialchars($eq['etat']); ?></span></td>
             <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr> 

        <?php } ?>

    

        </tbody>
        </table>

    </div>
  </main>

<?php include __DIR__ . '/inc/footer.php'; ?>
