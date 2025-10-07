<?php
require_once('fonctions_arret.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $nom_arret = $_POST['nom_arret'];
    $adresse_arret = $_POST['adresse_arret'];
    $type_arret = $_POST['type_arret'];

    // Préparer les données sous forme de tableau associatif
    $assoc = [
        'nom_arret' => $nom_arret,
        'adresse_arret' => $adresse_arret,
        'type_arret' => $type_arret
    ];

    // Insertion de l'arrêt dans la base de données
    $result = insertArret($assoc);

    if ($result) {
    
        session_start();
        $_SESSION['table'] = 'g21_arret';
        header("Location: table.php");
        exit;
    } else {
        echo "<p class='error-message'>Erreur lors de l'insertion de l'arrêt.</p>";
        echo "<a href='insertion_arret.html'>Retour au formulaire</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion arrêt</title>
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
            font-size: 24px;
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
