<?php

require_once("../config/config.php");

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);

    $idRole = $_GET['id'];
    $idAppli = $_GET['appli'];

    $req = $pdo->prepare("DELETE FROM RoleApplicatif WHERE idRoleAppli = ? AND idAppli = ?");
    $req->execute([$idRole, $idAppli]);

    header('Location: ../public/index.php?page=role');
    
    exit();
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
