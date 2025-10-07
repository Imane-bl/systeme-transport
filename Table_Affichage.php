
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nom de la page</title>
    <link rel="stylesheet" href="style.css"> <!-- ← ICI LE LIEN CSS -->
</head>
<body>

<?php


require_once "db_connection.php";


/**
 * Affiche la liste des voyageurs avec la ligne associée
 */
function afficher_voyageurs() {
    $conn = connexion();
    
    // Stocker la table actuelle dans la session
    $_SESSION['table'] = 'g21_voyageur';
    
    // Requête avec jointure pour obtenir le nom de la ligne
    $query = "SELECT v.*, l.nom_ligne, l.type_ligne 
              FROM g21_voyageur v
              JOIN g21_ligne l ON v.id_ligne = l.id_ligne
              ORDER BY v.id_voyageur";
    
    $res = pg_query($conn, $query);
    
    if (!$res) {
        echo "<p>Erreur dans la requête : " . pg_last_error($conn) . "</p>";
        return;
    }
    
    echo "<h2>Liste des Voyageurs</h2>";
    echo "<a href='insertion_voyageur.html' class='btn-add'>+ Ajouter un voyageur</a>";
    echo "<table border='1' class='data-table'>";
    echo "<tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Téléphone</th>
            <th>Email</th>
       
            <th>Actions</th>
          </tr>";
    
    while ($row = pg_fetch_assoc($res)) {
        echo "<tr>
                <td>{$row['id_voyageur']}</td>
                <td>{$row['nom']}</td>
                <td>{$row['prénom']}</td>
                <td>{$row['téléphone']}</td>
                <td>{$row['email']}</td>
               
                <td class='actions'>
                    <a href='consulter.php?id_voyageur={$row['id_voyageur']}' class='btn-view'>Voir</a>
                    <a href='modifier.php?id={$row['id_voyageur']}' class='btn-edit'>Modifier</a>
                    <a href='supprimer.php?id={$row['id_voyageur']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer ce voyageur ?\")' class='btn-delete'>Supprimer</a>
                </td>
              </tr>";
    }
    
    echo "</table>";
    pg_free_result($res);
    pg_close($conn);
}

/**
 * Affiche la liste des tickets 
 */
function afficher_tickets() {
    $conn = connexion();
    
    // Stocker la table actuelle dans la session
    $_SESSION['table'] = 'g21_ticket';
    
    // Requête avec jointure pour obtenir les infos du voyageur
    $query = "SELECT t.*, v.nom, v.prénom 
              FROM g21_ticket t
              JOIN g21_voyageur v ON t.id_voyageur = v.id_voyageur
              ORDER BY t.id_ticket";
    
    $res = pg_query($conn, $query);
    
    if (!$res) {
        echo "<p>Erreur dans la requête : " . pg_last_error($conn) . "</p>";
        return;
    }
    
    echo "<h2>Liste des Tickets</h2>";
    echo "<a href='insertion_ticket.html' class='btn-add'>+ Ajouter un ticket</a>";
    echo "<table border='1' class='data-table'>";
    echo "<tr>
            <th>ID</th>
            <th>Type</th>
            <th>Prix</th>
          
            <th>Actions</th>
          </tr>";
    
    while ($row = pg_fetch_assoc($res)) {
        echo "<tr>
                <td>{$row['id_ticket']}</td>
                <td>{$row['type_ticket']}</td>
                <td>{$row['prix_ticket']} €</td>
              
                <td class='actions'>
                    <a href='consulter.php?id_ticket={$row['id_ticket']}' class='btn-view'>Voir</a>
                    <a href='modifier.php?id={$row['id_ticket']}' class='btn-edit'>Modifier</a>
                    <a href='supprimer.php?id={$row['id_ticket']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer ce ticket ?\")' class='btn-delete'>Supprimer</a>
                </td>
              </tr>";
    }
    
    echo "</table>";
    pg_free_result($res);
    pg_close($conn);
}

/**
 * Affiche la liste des lignes 
 */
function afficher_lignes() {
    $conn = connexion();
    
    // Stocker la table actuelle dans la session
    $_SESSION['table'] = 'g21_ligne';
    
    // Requête principale pour les lignes
    $query = "SELECT l.*, 
                     (SELECT COUNT(*) FROM g21_desservir d WHERE d.id_ligne = l.id_ligne) AS nb_arrets
              FROM g21_ligne l
              ORDER BY l.id_ligne";
    
    $res = pg_query($conn, $query);
    
    if (!$res) {
        echo "<p>Erreur dans la requête : " . pg_last_error($conn) . "</p>";
        return;
    }
    
    echo "<h2>Liste des Lignes</h2>";
    echo "<a href='insertion_ligne.html' class='btn-add'>+ Ajouter une ligne</a>";
    echo "<table border='1' class='data-table'>";
    echo "<tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Type</th>
            <th>Fréquence</th>
            <th>Heures de service</th>
            <th>Capacité</th>
            
            <th>Actions</th>
          </tr>";
    
    while ($row = pg_fetch_assoc($res)) {
        $heures_service = "De {$row['heure_début']} à {$row['heure_fin']}";
        
        echo "<tr>
                <td>{$row['id_ligne']}</td>
                <td>{$row['nom_ligne']}</td>
                <td>{$row['type_ligne']}</td>
                <td>{$row['fréquence']}</td>
                <td>{$heures_service}</td>
                <td>{$row['capacite']} personnes</td>
                
                <td class='actions'>
                    <a href='consulter.php?id_ligne={$row['id_ligne']}' class='btn-view'>Voir</a>
                    <a href='modifier.php?id={$row['id_ligne']}' class='btn-edit'>Modifier</a>
                    <a href='supprimer.php?id={$row['id_ligne']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette ligne et tous ses arrêts associés ?\")' class='btn-delete'>Supprimer</a>
                </td>
              </tr>";
    }
    
    echo "</table>";
    pg_free_result($res);
    pg_close($conn);
}

/**
 * Affiche la liste des arrêts 
 */
function afficher_arrets() {
    $conn = connexion();
    
    // Stocker la table actuelle dans la session
    $_SESSION['table'] = 'g21_arret';
    
    // Requête avec un compteur de lignes desservant chaque arrêt
    $query = "SELECT a.*, 
                    (SELECT COUNT(*) FROM g21_desservir d WHERE d.id_arret = a.id_arret) AS nb_lignes
              FROM g21_arret a
              ORDER BY a.id_arret";
    
    $res = pg_query($conn, $query);
    
    if (!$res) {
        echo "<p>Erreur dans la requête : " . pg_last_error($conn) . "</p>";
        return;
    }
    
    echo "<h2>Liste des Arrêts</h2>";
    echo "<a href='insertion_arret.html' class='btn-add'>+ Ajouter un arrêt</a>";
    echo "<table border='1' class='data-table'>";
    echo "<tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Adresse</th>
            <th>Type</th>
        
            <th>Actions</th>
          </tr>";
    
    while ($row = pg_fetch_assoc($res)) {
        echo "<tr>
                <td>{$row['id_arret']}</td>
                <td>{$row['nom_arret']}</td>
                <td>{$row['adresse_arret']}</td>
                <td>{$row['type_arret']}</td>
               
                <td class='actions'>
                    <a href='consulter.php?id_arret={$row['id_arret']}' class='btn-view'>Voir</a>
                    <a href='modifier.php?id={$row['id_arret']}' class='btn-edit'>Modifier</a>
                    <a href='supprimer.php?id={$row['id_arret']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet arrêt ?\")' class='btn-delete'>Supprimer</a>
                </td>
              </tr>";
    }
    
    echo "</table>";
    pg_free_result($res);
    pg_close($conn);
}

/**
 * Affiche la table de liaison entre les lignes et les arrêts
 */
function afficher_desservir() {
    $conn = connexion();
    
    // Stocker la table actuelle dans la session
    $_SESSION['table'] = 'g21_desservir';
    
    // Requête avec jointures pour obtenir les noms de lignes et d'arrêts
    $query = "SELECT d.*, 
                     l.nom_ligne, l.type_ligne,
                     a.nom_arret, a.adresse_arret
              FROM g21_desservir d
              JOIN g21_ligne l ON d.id_ligne = l.id_ligne
              JOIN g21_arret a ON d.id_arret = a.id_arret
              ORDER BY d.id_ligne, d.ordre";
    
    $res = pg_query($conn, $query);
    
    if (!$res) {
        echo "<p>Erreur dans la requête : " . pg_last_error($conn) . "</p>";
        return;
    }
    
    echo "<h2>Liste des Dessertes</h2>";
    echo "<a href='insertion_desservir.html' class='btn-add'>+ Ajouter une desserte</a>";
    echo "<table border='1' class='data-table'>";
    echo "<tr>
            <th>Ligne</th>
            <th>Arrêt</th>
            <th>Ordre</th>
            <th>Actions</th>
          </tr>";
    
    while ($row = pg_fetch_assoc($res)) {
        echo "<tr>
                <td>{$row['nom_ligne']}</td>
                <td>{$row['nom_arret']}</td>
                <td>{$row['ordre']}</td>
                <td class='actions'>
                    <a href='consulter.php?id_ligne={$row['id_ligne']}&id_arret={$row['id_arret']}' class='btn-view'>Voir</a>
                    <a href='modifier.php?id_ligne={$row['id_ligne']}&id_arret={$row['id_arret']}' class='btn-edit'>Modifier</a>
                    <a href='supprimer.php?id_ligne={$row['id_ligne']}&id_arret={$row['id_arret']}' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette desserte ?\")' class='btn-delete'>Supprimer</a>
                </td>
              </tr>";
    }
    
    echo "</table>";
    pg_free_result($res);
    pg_close($conn);
}
