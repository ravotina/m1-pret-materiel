<?php
require __DIR__ . '/inc/db.php';  

$pdo = connecter();

$disponible = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();


$preselect = isset($_GET['equipement']) ? (int) $_GET['equipement'] : 0;


$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => $preselect,
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

$erreurs = [];




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs['emprunteur']  = trim($_POST['emprunteur'] ?? '');
    $valeurs['email']       = trim($_POST['email'] ?? '');
    $valeurs['equipement']  = (int) ($_POST['equipement'] ?? 0);
    $valeurs['date_sortie'] = $_POST['date_sortie'] ?? '';
    $valeurs['date_retour'] = $_POST['date_retour'] ?? '';
    $valeurs['remarques']   = trim($_POST['remarques'] ?? '');

  
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
        $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = "La date de retour ne peut pas être antérieure à la date de sortie.";
    }


    $req = $pdo->prepare("SELECT id, etat FROM equipements WHERE id = ?");
    $req->execute([$valeurs['equipement']]);
    $equipement = $req->fetch();

    if (!$equipement || $equipement['etat'] !== 'Disponible') {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

  
    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();

            $insert = $pdo->prepare(
                "INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $insert->execute([
                $valeurs['equipement'],
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);

            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $maj->execute([$valeurs['equipement']]);

            $pdo->commit();
            // header('Location: liste.php');
            header('Location: detail.php?id=' . (int) $valeurs['equipement']);
            exit;
        } catch (Throwable $ex) {
            $pdo->rollBack();
            $erreurs[] = "Erreur lors de l'enregistrement : " . $ex->getMessage();
        }
    }
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
    <h2>Nouveau prêt</h2>

      <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($erreurs as $err): ?>
              <li><?= e($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

    <form action="formulaire.php" method="post">

    <div class="mb-3">
         <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>
     
    <div class="mb-3">
       <label for="email">E-mail</label>
      <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
    </div>
     
      <div class="mb-3">
        <label class="form-label" for="equipement">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
          <option value="">-- Choisir un équipement --</option>
          <?php foreach ($disponible as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>"
              <?= $valeurs['equipement'] === (int) $eq['id'] ? 'selected' : '' ?>>
              <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>


      <div class="row mb-3">
        <div class="col-md-6">
          <label for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie"  value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>

        <div class="col-md-6">
           <label for="date_retour">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour"   value="<?= e($valeurs['date_retour']) ?>" required>
        </div>

      </div>

  
      <label for="remarques">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"> <?= e($valeurs['remarques']) ?> </textarea>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-muted py-3 border-top">
    <p>© 2026 ITUniversity</p>
  </footer>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>