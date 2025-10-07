<?php
require_once('db_connection.php');

// Fonction pour récupérer tous les tickets
function getAllTickets(): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Ticket";  // Requête pour récupérer tous les tickets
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

// Fonction pour récupérer un ticket par son ID
function getTicketById(int $id): array {
    $ptrDB = connexion();
    
    $query = "SELECT * FROM G21_Ticket WHERE id_ticket = $1";
    pg_prepare($ptrDB, "reqPrepSelectById", $query);
    $ptrQuery = pg_execute($ptrDB, "reqPrepSelectById", array($id));

    if (!$ptrQuery) {
        echo 'Erreur : ' . pg_last_error($ptrDB);
        pg_close($ptrDB);
        return ["message" => "Erreur lors de l'exécution de la requête."];
    }

    $resu = pg_fetch_assoc($ptrQuery) ?: ["message" => "Identifiant de ticket non valide : $id"];
    
    pg_free_result($ptrQuery);
    pg_close($ptrDB);
    
    return $resu;
}

// Fonction pour insérer un nouveau ticket
function insertTicket(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "INSERT INTO G21_Ticket ( prix_ticket, type_ticket, id_voyageur) 
              VALUES ($1, $2, $3)";
    pg_prepare($ptrDB, "reqInsert", $query);
    $result = pg_execute($ptrDB, "reqInsert", [
         $assoc['prix_ticket'], $assoc['type_ticket'], $assoc['id_voyageur']
    ]);
    
    pg_close($ptrDB);
    return $result !== false;
}

// Fonction pour mettre à jour un ticket existant
function updateTicket(array $assoc): bool {
    $ptrDB = connexion();
    
    $query = "UPDATE G21_Ticket 
              SET prix_ticket = $2, type_ticket = $3, id_voyageur = $4
              WHERE id_ticket = $1";
    pg_prepare($ptrDB, "reqUpdate", $query);
    $result = pg_execute($ptrDB, "reqUpdate", [
        $assoc['id_ticket'], $assoc['prix_ticket'], $assoc['type_ticket'], $assoc['id_voyageur']
    ]);

    pg_close($ptrDB);
    return $result !== false;
}

// Fonction pour supprimer un ticket
function deleteTicket(int $id): bool {
    $ptrDB = connexion();
    
    $query = "DELETE FROM G21_Ticket WHERE id_ticket = $1";
    pg_prepare($ptrDB, "reqDelete", $query);
    $result = pg_execute($ptrDB, "reqDelete", array($id));
    
    pg_close($ptrDB);
    return $result !== false;
}
?>

