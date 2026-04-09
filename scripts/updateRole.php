<?php

require_once("../config/config.php");

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);

    $oldIdRole = $_POST['oldIdRole'];
    $oldIdAppli = $_POST['oldIdAppli'];

    $idRole = $_POST['idRole'];
    $idAppli = $_POST['idAppli'];
    $mdp = $_POST['mdp'];

    $req = $pdo->prepare("
        UPDATE RoleApplicatif 
        SET idRoleAppli = ?, idAppli = ?, mdpRoleAppli = ?
        WHERE idRoleAppli = ? AND idAppli = ?
    ");

    $req->execute([$idRole, $idAppli, $mdp, $oldIdRole, $oldIdAppli]);

    header('Location: ../pages/modifierRole.php?id=' . $idRole . '&appli=' . $idAppli . '&success=1');
    exit();
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
