<?php
// Configuration de la connexion à la base de données
// IMPORTANT : Copiez ce fichier en db_connection.php et modifiez les valeurs
function connexion() {
  $db_host = 'votre_serveur'; // Ex: localhost ou 172.16.20.14
  $db_name = 'votre_base'; // Nom de votre base de données
  $db_user = 'votre_utilisateur'; // Votre nom d'utilisateur
  $db_pass = 'votre_mot_de_passe'; // Votre mot de passe
    $conn = pg_connect("host=$db_host dbname=$db_name user=$db_user password=$db_pass");
    if (!$conn) {
        echo "Erreur : Échec de la connexion à la base de données!";
        exit;
    }
    return $conn;
}
?>
