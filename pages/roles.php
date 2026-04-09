       <?php
require_once("../config/config.php");
require_once("../config/auth.php");

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);

// 🔹 AJOUT : récupérer les applications
$apps = $pdo->query("SELECT * FROM Application")->fetchAll(PDO::FETCH_ASSOC);

// On récupère les rôles avec la BDD de l'application
$req = $pdo->query("
    SELECT r.idRoleAppli, r.idAppli, a.nomAppli, a.bddAppli
    FROM RoleApplicatif r
    JOIN Application a ON r.idAppli = a.idAppli
");
$roles = $req->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Gestion de rôle</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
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

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        .btn {
            padding: 6px 10px;
            border: none;
            border-radius: 4px;
            color: white;
            background: #d46b6b;
            cursor: pointer;
        }

        .btn:hover {
            background: #c84e4e;
        }

        td.actions {
            text-align: center;
        }

        #form-ajout {
            display: none;
            margin: 15px 0;
            padding: 15px;
            background: #fafafa;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        #form-ajout input,
        #form-ajout select {
            /* 🔹 AJOUT pour le select */
            display: block;
            width: 100%;
            margin-bottom: 10px;
            padding: 6px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Gestion de rôle</h2>

        <div class="top-bar">
            <button class="btn" id="btn-ajouter">+ Ajouter</button>
            
        </div>

        <!-- FORMULAIRE -->
        <div id="form-ajout">
            <h3>Ajouter un rôle</h3>
            <form action="../scripts/createRole.php" method="POST">
                <!-- 🔹 ICI REMPLACEMENT INPUT PAR SELECT -->
                <select name="idAppli" required>
                    <option value="">Sélectionner une application</option>

                    <?php foreach ($apps as $app) : ?>
                        <option value="<?= htmlspecialchars($app['idAppli']) ?>">
                            <?= htmlspecialchars($app['nomAppli']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <input type="text" name="id" placeholder="Identifiant du rôle" required>



                <input type="text" name="mdp" placeholder="Mot de passe" required>

                <button type="submit" class="btn">Ajouter</button>
            </form>
        </div>

        <!-- TABLEAU -->
        <table>
            <thead>
                <tr>
                    <th>Identifiant du rôle</th>
                    <th>Nom de l'application</th>
                    <th>BDD de l'application</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role) : ?>
                    <tr>
                        <td><?= htmlspecialchars($role['idRoleAppli']) ?></td>
                        <td><?= htmlspecialchars($role['nomAppli']) ?></td>
                        <td><?= htmlspecialchars($role['bddAppli']) ?></td>
                        <td class="actions">
                            <a href="../pages/modifierRole.php?id=<?= htmlspecialchars($role['idRoleAppli']) ?>&appli=<?= htmlspecialchars($role['idAppli']) ?>">
                                <button class="btn">Modifier</button>
                            </a>
                            <a href="../scripts/deleteRole.php?id=<?= htmlspecialchars($role['idRoleAppli']) ?>&appli=<?= htmlspecialchars($role['idAppli']) ?>">
                                <button class="btn">Supprimer</button>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        const bouton = document.getElementById("btn-ajouter");
        const formulaire = document.getElementById("form-ajout");
        bouton.addEventListener("click", function() {
            formulaire.style.display = (formulaire.style.display === "none") ? "block" : "none";
        });
    </script>
</body>

</html>