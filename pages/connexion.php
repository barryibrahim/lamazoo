<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../DTB/PdoManager.php';
$pdo = (new PdoManager())->getPdo();

// utilisateur (celui de ta base)
$personnel = 3;

// récupérer l'application
$idAppli = $_GET['idAppli'] ?? null;

if (!$idAppli) {
    die(" Application non choisie");
}

// récupérer le rôle
$stmt = $pdo->prepare("SELECT idRoleAppli FROM EstHabilite WHERE numMatriculePerso = ? AND idAppli = ?");
$stmt->execute([$personnel, $idAppli]);
$role = $stmt->fetchColumn();

// TEST AFFICHAGE
echo "<h3>Application : $idAppli</h3>";

if (!$role) {
    die(" Aucun accès à cette application");
}

echo "<h3>Rôle : $role</h3>";

// stocker en session
$_SESSION['role'] = $role;

// redirection vers droits
header("Location: index.php?page=droits");
exit;
