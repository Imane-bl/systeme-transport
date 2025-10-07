<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once "db_connection.php";

$conn = connexion();
if (!$conn) die(" Connexion échouée");

//  La table peut venir de GET ou de session
$table = $_GET['table'] ?? $_SESSION['table'] ?? null;
if (!$table) die(" Table manquante");

//  Traitement spécial pour g21_desservir (clé composée)
if ($table === 'g21_desservir') {
    $id_ligne = $_GET['id_ligne'] ?? null;
    $id_arret = $_GET['id_arret'] ?? null;
    if (!$id_ligne || !$id_arret) die(" ID ligne ou arrêt manquant");

    $res = pg_query_params($conn,
        "SELECT * FROM g21_desservir WHERE id_ligne = $1 AND id_arret = $2",
        [$id_ligne, $id_arret]
    );
} else {
    $id = $_GET['id'] ?? null;
    if (!$id) die(" ID manquant");

    //  Récupération de la clé primaire
    $pk_query = "
        SELECT a.attname
        FROM pg_index i
        JOIN pg_attribute a ON a.attrelid = i.indrelid AND a.attnum = ANY(i.indkey)
        WHERE i.indrelid = '{$table}'::regclass AND i.indisprimary;
    ";
    $pk_result = pg_query($conn, $pk_query);
    $primaryKey = pg_fetch_result($pk_result, 0, 0);

    $res = pg_query_params($conn, "SELECT * FROM $table WHERE $primaryKey = $1", [$id]);
}

if (!$res || pg_num_rows($res) === 0) die(" Enregistrement introuvable");
$data = pg_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Modifier</title>
</head>
<body>
    <h1>Modifier un enregistrement de la table <?php echo htmlspecialchars($table); ?></h1>

    <form action="modifier_valide.php" method="post">
        <input type="hidden" name="table" value="<?php echo htmlspecialchars($table); ?>">

        <?php if ($table === 'g21_desservir'): ?>
            <input type="hidden" name="id_ligne" value="<?php echo htmlspecialchars($id_ligne); ?>">
            <input type="hidden" name="id_arret" value="<?php echo htmlspecialchars($id_arret); ?>">
        <?php else: ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
        <?php endif; ?>

        <ul>
        <?php foreach ($data as $champ => $valeur): ?>
            <li>
                <label><strong><?php echo ucfirst(str_replace('_', ' ', $champ)); ?> :</strong></label>

                <?php if (
                    ($table === 'g21_desservir' && in_array($champ, ['id_ligne', 'id_arret'])) ||
                    ($table !== 'g21_desservir' && isset($primaryKey) && $champ === $primaryKey)
                ): ?>
                    <input type="text" name="<?php echo $champ; ?>" value="<?php echo htmlspecialchars($valeur); ?>" readonly>
                <?php elseif ($champ === 'ordre' && $table === 'g21_desservir'): ?>
                    <input type="number" name="ordre" value="<?php echo htmlspecialchars($valeur); ?>" required>
                <?php else: ?>
                    <input type="text" name="<?php echo $champ; ?>" value="<?php echo htmlspecialchars($valeur); ?>">
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        </ul>

        <input type="submit" value=" Enregistrer les modifications">
    </form>

    <a href="table.php">Retour à la table</a>
</body>
</html>
