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
    <h2>Nouveau prêt</h2>
    <form action="#" method="post">

    <div class="mb-3">
         <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" required>
    </div>
     
    <div class="mb-3">
       <label for="email">E-mail</label>
      <input class="form-control" type="email" id="email" name="email" required>
    </div>
     
    <div class="mb-3">
      <label for="equipement">Équipement</label>
      <select class="form-select" id="equipement" name="equipement">
        <option value="VP-001">Vidéoprojecteur</option>
        <option value="VP-002">Ordinateur portable</option>
        <option value="VP-003">Caméra HD</option>
        <option value="VP-004">Microphone USB</option>
      </select>
    </div>


      <div class="row mb-3">
        <div class="col-md-6">
          <label for="date_sortie">Date de sortie</label>
          <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
        </div>
        <div class="col-md-6">
           <label for="date_retour">Retour prévu</label>
            <input class="form-control" type="date" id="date_retour" name="date_retour" required>
        </div>
      </div>

  
      <label for="remarques">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-muted py-3 border-top">
    <p>© 2026 ITUniversity</p>
  </footer>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
   
</body>
</html>