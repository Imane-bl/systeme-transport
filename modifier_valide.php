<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once "db_connection.php";

$conn = connexion();
if (!$conn) die(" Connexion échouée");

$table = $_POST['table'] ?? null;
if (!$table) die(" Table manquante");

//  Cas spécial : g21_desservir (clé primaire composée, on modifie juste `ordre`)
if ($table === 'g21_desservir') {
    $id_ligne = $_POST['id_ligne'] ?? null;
    $id_arret = $_POST['id_arret'] ?? null;
    $ordre = $_POST['ordre'] ?? null;

    if (!$id_ligne || !$id_arret || $ordre === null) {
        die(" Données manquantes.");
    }

    $query = "UPDATE g21_desservir SET ordre = $1 WHERE id_ligne = $2 AND id_arret = $3";
    pg_prepare($conn, "updateOrdre", $query);
    $res = pg_execute($conn, "updateOrdre", [$ordre, $id_ligne, $id_arret]);

    if ($res) {
        header("Location: table.php");
        exit;
    } else {
        echo " Échec de la modification.";
    }
}

//  Cas général : modification standard pour autres tables
else {
    // Récupérer la clé primaire dynamiquement
    $pk_query = "
        SELECT a.attname
        FROM pg_index i
        JOIN pg_attribute a ON a.attrelid = i.indrelid AND a.attnum = ANY(i.indkey)
        WHERE i.indrelid = '{$table}'::regclass AND i.indisprimary;
    ";
    $pk_result = pg_query($conn, $pk_query);
    $primaryKey = pg_fetch_result($pk_result, 0, 0);

    $id = $_POST['id'] ?? null;
    if (!$id) die(" ID manquant");

    // Construction de la requête UPDATE
    $set = [];
    $values = [];
    $i = 1;

    foreach ($_POST as $champ => $val) {
        if (in_array($champ, ['table', 'id', $primaryKey])) continue; // ne pas modifier la clé primaire
        $set[] = "$champ = $$i";
        $values[] = $val;
        $i++;
    }

    $values[] = $id;
    $query = "UPDATE $table SET " . implode(', ', $set) . " WHERE $primaryKey = $$i";

    pg_prepare($conn, "updateSimple", $query);
    $res = pg_execute($conn, "updateSimple", $values);

    if ($res) {
        header("Location: table.php");
        exit;
    } else {
        echo " Échec de la modification.";
    }
}
?>
