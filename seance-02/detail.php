<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Détail équipement | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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
    <p><a href="liste.html">← Retour à la liste</a></p>

    <div class="card mb-4">
      <div class="card-body">
        <h2 class="card-title h5">
          VP-001 · Vidéoprojecteur
          <span class="badge bg-success">Disponible</span>
        </h2>
        <p class="card-text">Salle B12 · acheté en 2023</p>
        <a class="btn btn-primary" href="formulaire.html">Emprunter</a>
      </div>
    </div>

    <h3 class="h5">Historique des prêts</h3>
    <ul>
      <li>Rakoto : 12/11 → 14/11</li>
      <li>Rasoa  : 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="text-center text-muted py-3 border-top">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>