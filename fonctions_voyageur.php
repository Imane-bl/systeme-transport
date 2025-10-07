<?php
require_once('db_connection.php');

function getVoyageurById(int $id): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Voyageur WHERE id_voyageur = $1";
    pg_prepare($ptrDB, "reqPrepSelectById", $query);
    $ptrQuery = pg_execute($ptrDB, "reqPrepSelectById", array($id));

    if (!$ptrQuery) {
        echo 'Erreur : ' . pg_last_error($ptrDB);
        pg_close($ptrDB);
        return ["message" => "Erreur lors de l'exécution de la requête."];
    }

    $resu = pg_fetch_assoc($ptrQuery) ?: ["message" => "Identifiant de voyageur non valide : $id"];
    
    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $resu;
}

function getAllVoyageurs(): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Voyageur";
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

function insertVoyageur(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "INSERT INTO G21_Voyageur ( nom, prénom, téléphone, email, id_ligne) 
              VALUES ($1, $2, $3, $4, $5)";
    pg_prepare($ptrDB, "reqInsert", $query);
    $result = pg_execute($ptrDB, "reqInsert", [
        $assoc['nom'], 
        $assoc['prénom'], 
        $assoc['téléphone'], 
        $assoc['email'], 
        $assoc['id_ligne']
    ]);
    
    pg_close($ptrDB);
    return $result !== false;
}

function updateVoyageur(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "UPDATE G21_Voyageur SET nom = $2, prénom = $3, téléphone = $4, email = $5, id_ligne = $6 
              WHERE id_voyageur = $1";
    pg_prepare($ptrDB, "reqUpdate", $query);
    $result = pg_execute($ptrDB, "reqUpdate", [
        $assoc['id_voyageur'], 
        $assoc['nom'], 
        $assoc['prénom'], 
        $assoc['téléphone'], 
        $assoc['email'], 
        $assoc['id_ligne']
    ]);

    if ($result) {
        echo "<p style='color:green;'>Voyageur mis à jour avec succès.</p>";
        
        $querySelect = "SELECT * FROM G21_Voyageur WHERE id_voyageur = $1";
        $resultSelect = pg_query_params($ptrDB, $querySelect, [$assoc['id_voyageur']]);
        $updatedRow = pg_fetch_assoc($resultSelect);
        
        echo "<h3>Voyageur après mise à jour :</h3><pre>";
        print_r($updatedRow);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>Erreur lors de la mise à jour.</p>";
    }

    pg_close($ptrDB);
    return $result !== false;
}

function deleteVoyageur(string $id): bool {
    $ptrDB = connexion();
    
    // Supprimer les tickets associés au voyageur
    $queryDeleteTickets = "DELETE FROM G21_Ticket WHERE id_voyageur = $1";
    pg_prepare($ptrDB, "reqDeleteTickets", $queryDeleteTickets);
    $resultTickets = pg_execute($ptrDB, "reqDeleteTickets", [$id]);

    if ($resultTickets === false) {
        echo "<p style='color:red;'>Erreur lors de la suppression des tickets associés.</p>";
        pg_close($ptrDB);
        return false;
    }

    // Supprimer le voyageur
    $queryDeleteVoyageur = "DELETE FROM G21_Voyageur WHERE id_voyageur = $1";
    pg_prepare($ptrDB, "reqDeleteVoyageur", $queryDeleteVoyageur);
    $resultVoyageur = pg_execute($ptrDB, "reqDeleteVoyageur", [$id]);

    pg_close($ptrDB);
    
    return $resultVoyageur !== false;
}

?>

