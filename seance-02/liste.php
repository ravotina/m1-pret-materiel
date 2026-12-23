<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.html">Prêt de matériel</a>
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navPrincipale">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.html">Accueil</a></li>
                <li class="nav-item"><a class="nav-link active" href="liste.html">Équipements</a></li>
                <li class="nav-item"><a class="nav-link" href="formulaire.html">Nouveau prêt</a></li>
            </ul>
            </div>
        </div>
    </nav>

  <main class="container py-4">
    <h2>Équipements</h2>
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

  <footer class="text-center text-muted py-3 border-top">
    <p>© 2026 ITUniversity</p>
  </footer>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
