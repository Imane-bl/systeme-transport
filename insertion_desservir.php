<?php
include("db_connection.php");

// Récupération des lignes et des arrêts
$lignes = $conn->query("SELECT id_ligne, nom_ligne FROM ligne");
$arrets = $conn->query("SELECT id_arret, nom_arret FROM arret");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion d'un arrêt desservi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 500px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
            margin-top: 15px;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Ajouter une liaison Ligne-Arrêt</h2>
    <form action="inserer_desservir.php" method="POST">
        <label for="id_ligne">Ligne :</label>
        <select id="id_ligne" name="id_ligne" required>
            <?php while ($ligne = $lignes->fetch_assoc()) : ?>
                <option value="<?= $ligne['id_ligne'] ?>"><?= htmlspecialchars($ligne['nom_ligne']) ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="id_arret">Arrêt :</label>
        <select id="id_arret" name="id_arret" required>
            <?php while ($arret = $arrets->fetch_assoc()) : ?>
                <option value="<?= $arret['id_arret'] ?>"><?= htmlspecialchars($arret['nom_arret']) ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="ordre">Ordre :</label>
        <input type="number" id="ordre" name="ordre" required><br><br>

        <input type="submit" value="Ajouter un arrêt desservi">
    </form>
</div>

</body>
</html>
