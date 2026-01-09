<?php

require_once '../config/db.php';

try {
    $id = $_GET['id'] ?? null;

    if (!$id) {
        exit("ID manquant");
    }

    $CRUDEdit = $db->prepare("SELECT * FROM user WHERE id = ?");
    $CRUDEdit->execute([$id]);
    $user = $CRUDEdit->fetch();

    if (!$user) {
        throw new Exception('Utilisateur introuvable');
    }

} catch (Exception $e) {
    exit('Erreur : ' . $e->getMessage());
}

require "../_partials/_updateForm.php";