<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "db_connection.php";

$conn = connexion();
$table = $_SESSION['table'] ?? null;
if (!$table) {
    echo "Table non définie.";
    exit;
}

// Construction WHERE
$where = [];
foreach ($_GET as $key => $value) {
    $where[] = "$key = '" . pg_escape_string($conn, $value) . "'";
}
if (empty($where)) {
    echo "Aucune clé fournie.";
    exit;
}

$where_sql = implode(" AND ", $where);
$query = "SELECT * FROM $table WHERE $where_sql";
$result = pg_query($conn, $query);
if (!$result || pg_num_rows($result) === 0) {
    echo "Aucun résultat trouvé.";
    exit;
}
$data = pg_fetch_assoc($result);

// Préparer les blocs de détails selon la table
$ligne = $arret = $voyageur = null;

// Fonction pour afficher un nom plus convivial des champs
function getNomChamp($champ) {
    $mapping = [
        'id_ligne' => 'Ligne',
        'id_arret' => 'Arrêt',
        'id_voyageur' => 'Voyageur',
        'id_ticket' => 'Ticket'
        
    ];
    
    return $mapping[$champ] ?? $champ;
}

if ($table === 'g21_desservir') {
    if (!empty($data['id_ligne'])) {
        $res = pg_query($conn, "SELECT * FROM g21_ligne WHERE id_ligne = " . (int)$data['id_ligne']);
        $ligne = pg_fetch_assoc($res);
    }
    if (!empty($data['id_arret'])) {
        $res = pg_query($conn, "SELECT * FROM g21_arret WHERE id_arret = " . (int)$data['id_arret']);
        $arret = pg_fetch_assoc($res);
    }
} elseif ($table === 'g21_voyageur') {
    if (!empty($data['id_ligne'])) {
        $res = pg_query($conn, "SELECT * FROM g21_ligne WHERE id_ligne = " . (int)$data['id_ligne']);
        $ligne = pg_fetch_assoc($res);
    }
} elseif ($table === 'g21_ticket') {
    if (!empty($data['id_voyageur'])) {
        $res = pg_query($conn, "SELECT * FROM g21_voyageur WHERE id_voyageur = " . (int)$data['id_voyageur']);
        $voyageur = pg_fetch_assoc($res);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Détails de l'enregistrement</h2>
    <table class="data-table">
        <?php foreach ($data as $champ => $valeur): ?>
            <tr>
                <th><?= htmlspecialchars(getNomChamp($champ)) ?></th>
                <td><?= htmlspecialchars($valeur) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if ($ligne): ?>
        <h3>Détails de la ligne associée</h3>
        <table class="data-table">
            <?php foreach ($ligne as $champ => $val): ?>
                <tr>
                    <th><?= htmlspecialchars(getNomChamp($champ)) ?></th>
                    <td><?= htmlspecialchars($val) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <?php if ($arret): ?>
        <h3>Détails de l'arrêt associé</h3>
        <table class="data-table">
            <?php foreach ($arret as $champ => $val): ?>
                <tr>
                    <th><?= htmlspecialchars(getNomChamp($champ)) ?></th>
                    <td><?= htmlspecialchars($val) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <?php if ($voyageur): ?>
        <h3>Détails du voyageur associé</h3>
        <table class="data-table">
            <?php foreach ($voyageur as $champ => $val): ?>
                <tr>
                    <th><?= htmlspecialchars(getNomChamp($champ)) ?></th>
                    <td><?= htmlspecialchars($val) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <br>
    <a href="table.php" class="button"> Retour</a>
</div>
</body>
</html>