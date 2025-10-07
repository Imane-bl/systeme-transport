<?php
require_once('fonctions_ligne.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $nom_ligne = $_POST['nom_ligne'];
    $type_ligne = $_POST['type_ligne'];
    $frequence = $_POST['frequence'];  // Modifié de 'fréquence' à 'frequence'
    $heure_debut = $_POST['heure_debut'];  // Modifié de 'heure_début' à 'heure_debut'
    $heure_fin = $_POST['heure_fin'];
    $capacite = $_POST['capacite'];

    // Préparer les données sous forme de tableau associatif
    $assoc = [
        'nom_ligne' => $nom_ligne,
        'type_ligne' => $type_ligne,
        'fréquence' => $frequence,
        'heure_début' => $heure_debut,
        'heure_fin' => $heure_fin,
        'capacite' => $capacite
    ];

    // Insertion de la ligne dans la base de données
    $result = insertLigne($assoc);

    if ($result) {
        
        session_start();
        $_SESSION['table'] = 'g21_ligne';
        header("Location: table.php");
        exit;
    } else {
        echo "<p class='error-message'>Erreur lors de l'insertion de ligne.</p>";
        echo "<a href='insertion_ligne.html'>Retour au formulaire</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion ligne</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f4f4f4;
        }

        .error-message {
            font-size: 30px;
            font-weight: bold;
            color: red;
            text-align: center;
        }
        
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0066cc;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Le contenu HTML n'apparaîtra que si une erreur survient -->
</body>
</html>
