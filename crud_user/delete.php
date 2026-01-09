<?php

require_once '../config/db.php'; // !=include on a une fatal error ici et once pour être sûr de ne pas avoir 2 connexion en même temps

try {
    $id = $_POST['id'] ?? null;

    if (!$id) {
        exit("ID manquant");
    }

    $db->beginTransaction(); 
    $CRUDDelete = $db -> prepare("DELETE FROM user WHERE id = :id");

    $CRUDDelete -> execute([':id' => $id]);

    $db->commit();  

    header("Location: ../index.php");
    exit;

} catch (PDOException $e) {
    $db->rollBack();
    exit("Erreur SQL : " . $e->getMessage());
}

?>