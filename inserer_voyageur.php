<?php
require_once 'fonctions_voyageur.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $nom_voyageur = $_POST['nom'];
    $prenom_voyageur = $_POST['prénom'];
    $telephone_voyageur = $_POST['téléphone'];
    $email_voyageur = $_POST['email'];
    $id_ligne = $_POST['id_ligne'];

    // Préparer les données sous forme de tableau associatif
    $assoc = [
        'nom' => $nom_voyageur,
        'prénom' => $prenom_voyageur,
        'téléphone' => $telephone_voyageur,
        'email' => $email_voyageur,
        'id_ligne' => $id_ligne
    ];

    // Insertion du voyageur dans la base de données
    $result = insertVoyageur($assoc);

    if ($result) {
        
        session_start();
        $_SESSION['table'] = 'g21_voyageur';
        header("Location: table.php");
        exit;
    } else {
        // En cas d'erreur, on l'affiche
        echo "<p class='error-message'>Erreur lors de l'insertion du voyageur.</p>";
        echo "<a href='insertion_voyageur.html'>Retour au formulaire</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion Voyageur</title>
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
