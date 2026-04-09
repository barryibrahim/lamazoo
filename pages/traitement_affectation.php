<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../DTB/PdoManager.php';

$pdo = (new PdoManager())->getPdo();

// Récupération des données
$personnel = $_POST['personnel'] ?? null;
$roles = $_POST['roles'] ?? [];

if ($personnel) {

    // Supprimer les anciennes habilitations
    $stmt = $pdo->prepare("DELETE FROM EstHabilite WHERE numMatriculePerso = ?");
    $stmt->execute([$personnel]);

    // Ajouter les nouvelles
    foreach ($roles as $idAppli => $idRole) {

        if (!empty($idRole)) {

            $stmt = $pdo->prepare("
                INSERT INTO EstHabilite (numMatriculePerso, idAppli, idRoleAppli)
                VALUES (?, ?, ?)
            ");

            $stmt->execute([$personnel, $idAppli, $idRole]);
        }
    }
}

// Redirection vers la page
header("Location: ../public/index.php?page=accueil");
exit;
