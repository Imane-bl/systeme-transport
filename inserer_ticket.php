<?php
// Inclure les fonctions nécessaires
require_once('fonctions_ticket.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $prix_ticket = $_POST['prix_ticket'];
    $type_ticket = $_POST['type_ticket'];
    $id_voyageur = $_POST['id_voyageur'];

    // Préparer les données sous forme de tableau associatif
    $assoc = [
        'prix_ticket' => $prix_ticket,
        'type_ticket' => $type_ticket,
        'id_voyageur' => $id_voyageur
    ];

    // Insertion du ticket dans la base de données
    $result = insertTicket($assoc);

    if ($result) {
    
        session_start();
        $_SESSION['table'] = 'g21_ticket';
        header("Location: table.php");
        exit;
    } else {
        echo "<p class='error-message'>Erreur lors de l'insertion de ticket.</p>";
        echo "<a href='insertion_ticket.html'>Retour au formulaire</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion ticket</title>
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
