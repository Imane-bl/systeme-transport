<?php
require_once('db_connection.php');
require_once('fonctions_voyageur.php');
function getLigneById(int $id): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Ligne WHERE id_ligne = $1";
    pg_prepare($ptrDB, "reqPrepSelectById", $query);
    $ptrQuery = pg_execute($ptrDB, "reqPrepSelectById", array($id));

    if (!$ptrQuery) {
        echo 'Erreur : ' . pg_last_error($ptrDB);
        pg_close($ptrDB);
        return ["message" => "Erreur lors de l'exécution de la requête."];
    }

    $resu = pg_fetch_assoc($ptrQuery) ?: ["message" => "Identifiant de ligne non valide : $id"];
    
    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $resu;
}

function getAllLignes(): array {
    $ptrDB = connexion();
    
    // Requête pour récupérer toutes les lignes
    $query = "SELECT * FROM G21_Ligne";//CHANGER LE NOM LIGNE 
    $ptrQuery = pg_query($ptrDB, $query);
    
    $result = pg_fetch_all($ptrQuery) ?: [];
      if (!$ptrQuery) {
        echo 'Erreur : ' . pg_last_error($ptrDB);
        pg_close($ptrDB);
        return [];
    }

    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $result;
}


function insertLigne(array $assoc): bool {
    $ptrDB = connexion();
    
    // Requête préparée pour insérer une nouvelle ligne
    $query = "INSERT INTO G21_Ligne (nom_ligne, type_ligne, fréquence, heure_début, heure_fin, capacite) VALUES ($1,$2,$3,$4,$5,$6)";
    pg_prepare($ptrDB, "reqInsert", $query);
    $result = pg_execute($ptrDB, "reqInsert", [$assoc['nom_ligne'], $assoc['type_ligne'], $assoc['fréquence'], $assoc['heure_début'], $assoc['heure_fin'], $assoc['capacite']]);
    
    pg_close($ptrDB);
    return $result !== false;

}


function updateLigne(array $assoc): bool {
    $ptrDB = connexion();
    
    // Requête de mise à jour
    $query = "UPDATE G21_Ligne 
              SET nom_ligne = $2, type_ligne = $3, fréquence = $4, heure_début = $5, heure_fin = $6, capacite = $7
              WHERE id_ligne = $1";
    pg_prepare($ptrDB, "reqUpdate", $query);
    $result = pg_execute($ptrDB, "reqUpdate", [
        $assoc['id_ligne'], $assoc['nom_ligne'], $assoc['type_ligne'],
        $assoc['fréquence'], $assoc['heure_début'], $assoc['heure_fin'], $assoc['capacite']
    ]);

    if ($result) {
        echo "<p style='color:green;'>Ligne mise à jour avec succès.</p>";
        
        // Récupérer la ligne après mise à jour
        $querySelect = "SELECT * FROM G21_Ligne WHERE id_ligne = $1";
        $resultSelect = pg_query_params($ptrDB, $querySelect, [$assoc['id_ligne']]);
        $updatedRow = pg_fetch_assoc($resultSelect);
        
        echo "<h3>Ligne après mise à jour :</h3><pre>";
        print_r($updatedRow);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>Erreur lors de la mise à jour.</p>";
    }

    pg_close($ptrDB);
    return $result !== false;
}

function deleteLigne(string $id): bool {

    $ptrDB = connexion();
    //supprimer les liasons associées a la ligne
    $queryDeleteDesservir = "DELETE FROM G21_Desservir WHERE id_ligne = $1";
    pg_prepare($ptrDB, "reqDeleteDesservir", $queryDeleteDesservir);
    $resultDesservir = pg_execute($ptrDB, "reqDeleteDesservir", [$id]);

    if ($resultDesservir === false) {
        echo "<p style='color:red;'>Erreur lors de la suppression des liaisons associés.</p>";
        pg_close($ptrDB);
        return false;
    }
    //supprimer les ticket des voyageurs de cette ligne
    $queryDeleteTicket = "DELETE FROM G21_ticket WHERE id_voyageur in ( select id_voyageur FROM G21_Voyageur WHERE id_ligne = $1)";
    pg_prepare($ptrDB, "reqDeleteTicket", $queryDeleteTicket);
    $resultTicket = pg_execute($ptrDB, "reqDeleteTicket", [$id]);

    if ($resultTicket === false) {
        echo "<p style='color:red;'>Erreur lors de la suppression des tickets associés.</p>";
        pg_close($ptrDB);
        return false;
    }
    //supprimer les voyageurs de cette ligne
     $queryDeleteVoyageurs = "DELETE FROM G21_Voyageur WHERE id_ligne = $1";
    pg_prepare($ptrDB, "reqDeleteVoyageurs", $queryDeleteVoyageurs);
    $resultVoyageurs = pg_execute($ptrDB, "reqDeleteVoyageurs", [$id]);

    if ($resultVoyageurs === false) {
        echo "<p style='color:red;'>Erreur lors de la suppression des Voyageur associés.</p>";
        pg_close($ptrDB);
        return false;
    }
    //supprimer la ligne
    $query = "DELETE FROM  G21_Ligne  WHERE id_ligne = $1";
    pg_prepare($ptrDB, "reqDelete", $query);
    $result = pg_execute($ptrDB, "reqDelete", [$id]);
    
    pg_close($ptrDB);
    return $result !== false;
}


?>
