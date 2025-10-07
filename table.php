<?php
session_start();
require_once "db_connection.php";
require_once "Table_Affichage.php"; 

$table = $_SESSION['table'] ?? null;

echo "<a href='index.php'> Retour</a><br><br>";

switch ($table) {
    case 'g21_voyageur':
        afficher_voyageurs();
        break;
    case 'g21_ticket':
        afficher_tickets();
        break;
    case 'g21_ligne':
        afficher_lignes();
        break;
    case 'g21_arret':
        afficher_arrets();
        break;
    case 'g21_desservir':
        afficher_desservir();
        break;
    default:
        echo "Table inconnue.";
        break;
}
?>
