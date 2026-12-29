<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = trim($_GET['q'] ?? '');

    if ($q !== '') {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
        $stmt->execute(['%' . $q . '%']);
        $equipements = $stmt->fetchAll();
    } else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail($id): void
{
    $pdo = connecter();
    $id = (int) $id;

    $req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $req->execute([$id]);
    $equipement = $req->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $reqH = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
         FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC'
    );
    $reqH->execute([$id]);
    $historique = $reqH->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'historique' => $historique,
    ], $equipement['reference']);
}

function action_formulaire(): void
{
    $pdo = connecter();
    $dispo = $pdo->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    $preselect = isset($_GET['equipement']) ? (int) $_GET['equipement'] : 0;

    $valeurs = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => $preselect,
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    vue('formulaire', [
        'dispo' => $dispo,
        'valeurs' => $valeurs,
        'erreurs' => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];

    $erreurs = [];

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

    if (!empty($erreurs)) {
        $dispo = $pdo->query(
            "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
        )->fetchAll();

        vue('formulaire', [
            'dispo' => $dispo,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
        return;
    }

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

        rediriger('/equipements/' . (int) $valeurs['equipement']);
    } catch (Throwable $ex) {
        $pdo->rollBack();
        $erreurs[] = "Erreur lors de l'enregistrement : " . $ex->getMessage();

        $dispo = $pdo->query(
            "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
        )->fetchAll();

        vue('formulaire', [
            'dispo' => $dispo,
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }
}

function action_retour($id): void
{
    $pdo = connecter();
    $pretId = (int) $id;

    $req = $pdo->prepare('SELECT id, equipement_id, date_retour_effective FROM prets WHERE id = ?');
    $req->execute([$pretId]);
    $pret = $req->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }

    if (!empty($pret['date_retour_effective'])) {
        rediriger('/equipements/' . (int) $pret['equipement_id']);
    }

    try {
        $pdo->beginTransaction();

        $majPret = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $majPret->execute([date('Y-m-d'), $pretId]);

        $majEq = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $majEq->execute([$pret['equipement_id']]);

        $pdo->commit();

        rediriger('/equipements/' . (int) $pret['equipement_id']);
    } catch (Throwable $ex) {
        $pdo->rollBack();
        erreur(500, "Erreur lors de l'enregistrement du retour.");
    }
}