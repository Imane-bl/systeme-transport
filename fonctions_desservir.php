<?php
require_once('db_connection.php');

function getDesservirById(int $idL, int $idA): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Desservir WHERE id_arret = $1 AND id_ligne = $2";
    pg_prepare($ptrDB, "reqSelectById", $query);
    $ptrQuery = pg_execute($ptrDB, "reqSelectById", array($idA, $idL));

    if (!$ptrQuery) {
        pg_close($ptrDB);
        return ["message" => "Erreur lors de l'exécution de la requête."];
    }

    $resu = pg_fetch_assoc($ptrQuery) ?: ["message" => "Aucune correspondance trouvée."];
    
    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $resu;
}

function getAllDesservir(): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Desservir";
    $ptrQuery = pg_query($ptrDB, $query);

    $result = $ptrQuery ? pg_fetch_all($ptrQuery) : [];
    
    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $result ?: [];
}

function insertDesservir(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "INSERT INTO G21_Desservir(id_ligne, id_arret, ordre) VALUES ($1, $2, $3)";
    pg_prepare($ptrDB, "reqInsertDesservir", $query);
    $result = pg_execute($ptrDB, "reqInsertDesservir", [$assoc['id_ligne'], $assoc['id_arret'], $assoc['ordre']]);
    
    pg_close($ptrDB);
    return $result !== false;
}



function updateDesservir(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "UPDATE G21_Desservir  SET  id_arret = $2, ordre = $3 WHERE id_ligne= $1 ";
    pg_prepare($ptrDB, "reqUpdate", $query);
    $result = pg_execute($ptrDB, "reqUpdate", [
        $assoc['id_ligne'], $assoc['id_arret'], $assoc['ordre']
    ]);

    if ($result) {
        echo "<p style='color:green;'>Arrêt desservi mis à jour avec succès.</p>";
        
        $querySelect = "SELECT * FROM G21_Desservir WHERE id_ligne = $1";
        $resultSelect = pg_query_params($ptrDB, $querySelect, [$assoc['id_ligne']]);
        $updatedRow = pg_fetch_assoc($resultSelect);
        
        echo "<h3>Arrêt desservi mis à jour avec succès.:</h3><pre>";
        print_r($updatedRow);
        echo "</pre>";
    } else {
        echo "<p style='color:red;'>Erreur lors de la mise à jour.</p>";
    }

    pg_close($ptrDB);
    return $result !== false;
}
































function deleteDesservir(int $idL, int $idA): bool {
    $ptrDB = connexion();
    
    $query = "DELETE FROM G21_Desservir WHERE id_ligne = $1 AND id_arret = $2";
    pg_prepare($ptrDB, "reqDeleteDesservir", $query);
    $result = pg_execute($ptrDB, "reqDeleteDesservir", [$idL, $idA]);
    
    pg_close($ptrDB);
    return $result !== false;
}
?>
