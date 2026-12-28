<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo "Méthode non autorisée. Utilisez le bouton « Enregistrer le retour ».";
    exit;
}

$pretId = isset($_POST['pret_id']) ? (int) $_POST['pret_id'] : 0;


$req = $pdo->prepare("SELECT id, equipement_id, date_retour_effective FROM prets WHERE id = ?");
$req->execute([$pretId]);
$pret = $req->fetch();

if (!$pret) {
    http_response_code(404);
    echo "Prêt introuvable.";
    exit;
}

if (!empty($pret['date_retour_effective'])) {
    header('Location: detail.php?id=' . (int) $pret['equipement_id']);
    exit;
}

try {
    $pdo->beginTransaction();

    $majPret = $pdo->prepare("UPDATE prets SET date_retour_effective = ? WHERE id = ?");
    $majPret->execute([date('Y-m-d'), $pretId]);

    $majEq = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $majEq->execute([$pret['equipement_id']]);

    $pdo->commit();

    header('Location: detail.php?id=' . (int) $pret['equipement_id']);
    exit;
} catch (Throwable $ex) {
    $pdo->rollBack();
    http_response_code(500);
    echo "Erreur lors de l'enregistrement du retour : " . e($ex->getMessage());
    exit;
}