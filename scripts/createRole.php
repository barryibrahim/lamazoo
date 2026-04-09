<?php

require_once("../config/config.php");

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);

    // récupérer les données
    $idRole = $_POST['id'];
    $idAppli = $_POST['idAppli'];
    $mdp = $_POST['mdp'];

    // insertion
    $req = $pdo->prepare("INSERT INTO RoleApplicatif (idAppli, idRoleAppli, mdpRoleAppli)
                          VALUES (?, ?, ?)");

    $req->execute([$idAppli, $idRole, $mdp]);

    header('Location: ../public/index.php?page=role');
    exit();
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
