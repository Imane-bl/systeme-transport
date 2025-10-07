<?php
require_once('db_connection.php');

function getArretById(int $id): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Arret WHERE id_arret = $1";
    pg_prepare($ptrDB, "reqPrepSelectById", $query);
    $ptrQuery = pg_execute($ptrDB, "reqPrepSelectById", array($id));

    if (!$ptrQuery) {
        echo 'Erreur : ' . pg_last_error($ptrDB);
        pg_close($ptrDB);
        return ["message" => "Erreur lors de l'exécution de la requête."];
    }

    $resu = pg_fetch_assoc($ptrQuery) ?: ["message" => "Identifiant d'arrêt non valide : $id"];
    
    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $resu;
}

function getAllArrets(): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Arret";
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

function insertArret(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "INSERT INTO G21_Arret ( nom_arret, adresse_arret, type_arret) VALUES ($1, $2, $3 )";
    pg_prepare($ptrDB, "reqInsert", $query);
    $result = pg_execute($ptrDB, "reqInsert", [$assoc['nom_arret'], $assoc['adresse_arret'], $assoc['type_arret']]);
    
    pg_close($ptrDB);
    return $result !== false;
}

function updateArret(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "UPDATE G21_Arret SET nom_arret = $2, adresse_arret = $3, type_arret = $4 WHERE id_arret = $1";
    pg_prepare($ptrDB, "reqUpdate", $query);
    $result = pg_execute($ptrDB, "reqUpdate", [
        $assoc['id_arret'], $assoc['nom_arret'], $assoc['adresse_arret'], $assoc['type_arret']
    ]);

    if ($result) {
        echo "<p style='color:green;'>Arrêt mis à jour avec succès.</p>";
        
        $querySelect = "SELECT * FROM G21_Arret WHERE id_arret = $1";
        $resultSelect = pg_query_params($ptrDB, $querySelect, [$assoc['id_arret']]);
        $updatedRow = pg_fetch_assoc($resultSelect);
        
        echo "<h3>Arrêt après mise à jour :</h3><pre>";
        print_r($updatedRow);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>Erreur lors de la mise à jour.</p>";
    }

    pg_close($ptrDB);
    return $result !== false;
}

function deleteArret(string $id): bool {
    $ptrDB = connexion();

    //supprimer les liasons associées a la ligne
    $queryDeleteDesservir = "DELETE FROM G21_Desservir WHERE id_arret = $1";
    pg_prepare($ptrDB, "reqDeleteDesservir", $queryDeleteDesservir);
    $resultDesservir = pg_execute($ptrDB, "reqDeleteDesservir", [$id]);

    if ($resultDesservir === false) {
        echo "<p style='color:red;'>Erreur lors de la suppression des liaisons associées.</p>";
        pg_close($ptrDB);
        return false;
    }
    $query = "DELETE FROM G21_Arret WHERE id_arret = $1";
    pg_prepare($ptrDB, "reqDelete", $query);
    $result = pg_execute($ptrDB, "reqDelete", [$id]);
    
    pg_close($ptrDB);
    return $result !== false;
}
?>

