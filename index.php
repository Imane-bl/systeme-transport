<?php
session_start();
if (isset($_POST['table'])) {
    $_SESSION['table'] = $_POST['table'];
    header("Location: table.php"); 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
       <link rel="stylesheet" href="style.css"></head>
<body>
    <h1>Choisir une table à afficher</h1>
    <form method="post">
        <select name="table">
            <option value="g21_voyageur">Voyageurs</option>
            <option value="g21_ticket">Tickets</option>
            <option value="g21_ligne">Lignes</option>
            <option value="g21_arret">Arrêts</option>
            <option value="g21_desservir">Desservir</option>
        </select>
        <input type="submit" value="Afficher">
    </form>
</body>
</html>
