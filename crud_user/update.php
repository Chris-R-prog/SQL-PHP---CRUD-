<?php
$errors = [];

$id = $_POST['id'] ?? null;
$name = trim($_POST['name'] ?? '');
$firstName = trim($_POST['firstName'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if (!$id) {
    $errors[] = "ID manquant";
}

if ($name === '') {
    $errors[] = "Le nom est obligatoire";
}

if ($firstName === '') {
    $errors[] = "Le prénom est obligatoire";
}

if ($email === '') {
    $errors[] = "L’email est obligatoire";
}

if (mb_strlen($name) > 75) {
    $errors[] = "Nom trop long";
}

if (mb_strlen($firstName) > 75) {
    $errors[] = "Prénom trop long";
}

if (mb_strlen($phone) > 11) {
    $errors[] = "Télephone non conforme";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email invalide";
}

if (!empty($errors)) {
    exit(implode('<br>', $errors));
}

require_once '../config/db.php';

$db->beginTransaction(); 

try {
$CRUDUpdate = $db->prepare(
"UPDATE user 
 SET nom = :Nom, prenom = :Prenom, email = :email, telephone = :telephone
WHERE id = :id"
);

$CRUDUpdate->execute([
        ':Nom'       => $name,
        ':Prenom'=> $firstName,
        ':email'     => $email,
        ':telephone'     => $phone,
        ':id'     => $id
    ]);

$db->commit();  

header("Location: ../index.php");
    exit;

} catch (PDOException $e) {
    $db->rollBack();
    exit("Erreur SQL : " . $e->getMessage());
}