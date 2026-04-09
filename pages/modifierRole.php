<?php
require_once("../config/config.php");

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);

// Vérification des paramètres
if (!isset($_GET['id']) || !isset($_GET['appli'])) {
    die("Erreur : paramètres manquants");
}

$idRole = $_GET['id'];
$idAppli = $_GET['appli'];

// Récupération du rôle
$req = $pdo->prepare("SELECT * FROM RoleApplicatif WHERE idRoleAppli = ? AND idAppli = ?");
$req->execute([$idRole, $idAppli]);

$role = $req->fetch(PDO::FETCH_ASSOC);

// Si aucun résultat
if (!$role) {
    die("Erreur : rôle introuvable");
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Modifier un rôle</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            /* Fond clair neutre */
        }

        .container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            border-top: 6px solid #dc3545;
            /* Bordure rouge uniquement */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #dc3545;
            /* Titre rouge */
        }

        label {
            margin-top: 10px;
            display: block;
            font-weight: bold;
            color: #dc3545;
            /* Labels rouges */
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            /* Fond des inputs blanc */
        }

        input:focus {
            outline: none;
            border-color: #dc3545;
            box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
        }

        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #dc3545;
            /* Bouton rouge */
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #c82333;
            /* Rouge plus foncé au survol */
        }

        .success {
            background: #d4edda;
            /* Vert clair pour succès */
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Modifier le rôle</h2>

        <?php if (isset($_GET['success'])) : ?>
            <div class="success">  Rôle modifié avec succès</div>
        <?php endif; ?>

        <form action="../scripts/updateRole.php" method="POST">

            <input type="hidden" name="oldIdRole" value="<?= htmlspecialchars($role['idRoleAppli']) ?>">
            <input type="hidden" name="oldIdAppli" value="<?= htmlspecialchars($role['idAppli']) ?>">

            <label>Identifiant rôle :</label>
            <input type="text" name="idRole" value="<?= htmlspecialchars($role['idRoleAppli']) ?>" required>

            <label>Application :</label>
            <input type="text" name="idAppli" value="<?= htmlspecialchars($role['idAppli']) ?>" required>

            <label>Mot de passe :</label>
            <input type="text" name="mdp" value="<?= htmlspecialchars($role['mdpRoleAppli']) ?>" required>

            <button type="submit" class="btn">Enregistrer</button>

        </form>

    </div>

</body>

</html> 