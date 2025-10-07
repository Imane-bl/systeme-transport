<?php
require_once('fonctions_desservir.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_ligne = $_POST['id_ligne'];
    $id_arret = $_POST['id_arret'];
    $ordre = $_POST['ordre'];

    $assoc = [
        'id_ligne' => $id_ligne,
        'id_arret' => $id_arret,
        'ordre' => $ordre
    ];

    $result = insertDesservir($assoc);

    if ($result) {
        
        session_start();
        $_SESSION['table'] = 'g21_desservir';
        header("Location: table.php");
        exit;
    } else {
        echo "<p class='error-message'>Erreur lors de l'insertion de la desserte.</p>";
        echo "<a href='insertion_desservir.html'>Retour au formulaire</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertion desserte</title>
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
