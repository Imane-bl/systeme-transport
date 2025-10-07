<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "db_connection.php";

require_once "fonctions_ligne.php";
require_once "fonctions_voyageur.php";
require_once "fonctions_arret.php";
require_once "fonctions_desservir.php";
require_once "fonctions_ticket.php";

$conn = connexion();
if (!$conn) {
    die(" Connexion échouée");
}
pg_close($conn);

$table = $_SESSION['table'] ?? null;
$id = $_GET['id'] ?? null;

$success = false;

switch ($table) {
    case 'g21_ligne':
        $success = deleteLigne($id);
        break;
    case 'g21_voyageur':
        $success = deleteVoyageur($id);
        break;
    case 'g21_arret':
        $success = deleteArret($id);
        break;
    case 'g21_desservir':
        $id_ligne = $_GET['id_ligne'] ?? null;
        $id_arret = $_GET['id_arret'] ?? null;
        if (!$id_ligne || !$id_arret) {
            die(" ID ligne ou arrêt manquant.");
        }
        $success = deleteDesservir($id_ligne, $id_arret);
        break;
    case 'g21_ticket':
        $success = deleteTicket($id);
        break;
    default:
        die(" Table non supportée.");
}

if (!$success) {
    echo "Erreur lors de la suppression.";
    exit;
}

header("Location: table.php");
exit;

?>
