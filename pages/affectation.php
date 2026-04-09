<?php
// Affichage complet des erreurs pour debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Pas de doublon session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../DTB/PdoManager.php'; // chemin vers ta classe PDO
$pdo = (new PdoManager())->getPdo();


//  Récupérer le personnel

$reqPersonnel = $pdo->query("SELECT numMatriculePerso, nomPerso, prenomPerso FROM Personnel ORDER BY nomPerso");
$personnels = $reqPersonnel->fetchAll(PDO::FETCH_ASSOC);


// 2️Récupérer les applications

$reqApplications = $pdo->query("SELECT idAppli, nomAppli FROM Application ORDER BY idAppli");
$applications = $reqApplications->fetchAll(PDO::FETCH_ASSOC);


// 3️Récupérer les rôles par application

$rolesParAppli = [];
foreach ($applications as $appli) {
    $stmt = $pdo->prepare("SELECT idRoleAppli FROM RoleApplicatif WHERE idAppli = ? ORDER BY idRoleAppli");
    $stmt->execute([$appli['idAppli']]);
    $rolesParAppli[$appli['idAppli']] = $stmt->fetchAll(PDO::FETCH_COLUMN);
}


// 4️ Personnel sélectionné

$selectedPersonnel = $_POST['personnel'] ?? ($personnels[0]['numMatriculePerso'] ?? null);


//  Récupérer habilitations actuelles

$habilitations = [];
if ($selectedPersonnel) {
    $stmt = $pdo->prepare("SELECT idAppli, idRoleAppli FROM EstHabilite WHERE numMatriculePerso = ?");
    $stmt->execute([$selectedPersonnel]);
    $habilitations = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // clé=idAppli, valeur=idRoleAppli
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Affectation des rôles</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        h2 {
            text-align: center;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        select {
            width: 100%;
            padding: 5px;
        }

        button {
            padding: 6px 12px;
            margin-top: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #45a049;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Affectation des rôles</h2>

        <!-- Formulaire sélection du personnel -->
        <form method="post" action="">
            <label for="personnel">Sélectionner un membre du personnel :</label>
            <select id="personnel" name="personnel" onchange="this.form.submit()">
                <?php foreach ($personnels as $perso) : ?>
                    <option value="<?= htmlspecialchars($perso['numMatriculePerso']) ?>" <?= $perso['numMatriculePerso'] == $selectedPersonnel ? 'selected' : '' ?>>
                        <?= htmlspecialchars($perso['prenomPerso'] . ' ' . $perso['nomPerso']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- Formulaire affectation des rôles -->
        <form method="post" action="../pages/traitement_affectation.php">

            <input type="hidden" name="personnel" value="<?= htmlspecialchars($selectedPersonnel) ?>">

            <table>
                <tr>
                    <th>Nom Application</th>
                    <th>Rôle applicatif associé</th>
                </tr>
                <?php foreach ($applications as $appli) : ?>
                    <tr>
                        <td><?= htmlspecialchars($appli['nomAppli']) ?></td>
                        <td>
                            <select name="roles[<?= htmlspecialchars($appli['idAppli']) ?>]">
                                <option value="">Pas de rôle associé</option>
                                <?php foreach ($rolesParAppli[$appli['idAppli']] as $role) : ?>
                                    <option value="<?= htmlspecialchars($role) ?>" <?= (isset($habilitations[$appli['idAppli']]) && $habilitations[$appli['idAppli']] == $role) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($role) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <button type="submit">Enregistrer</button>
        </form>
    </div>
</body>

</html>