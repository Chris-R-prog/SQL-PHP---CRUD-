<?php
session_start();
require './config/db.php';
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../css/style.css">
        <title>PHP - SQL | LE CRUD </title>
    </head>
    <header>
        <h1>Welcome to PHP Website MySQL</h1>
    </header>
    <body>
        <h2>Ajouter un Utilisateur</h2>

        <form class="form" action="../Projet/crud_user/create.php" method="POST" >
        <div class="input-group">
            <Label for="name">Nom</Label>
            <input id="name" name="name" type="text" placeholder="Nom" maxlength="75" required>
        </div>
        <div class="input-group">
            <Label for="firstName">Prénom</Label>
            <input id="firstName" name="firstName" type="text" placeholder="Prénom" maxlength="75" required>
        </div>
        <div class="input-group">
            <Label for="email">Email</Label>
            <input id="email" name="email" type="email" placeholder="Email" maxlength="75" required>
        </div>
        <div class="input-group">
            <Label for="phone">Téléphone</Label>
            <input id="phone" name="phone" type="text" placeholder="Téléphone" maxlength="14">
        </div>
        <button type="submit">Ajouter</button>
        </form>

        <section class="data_display">
            <h2>Affichage des données</h2>
            <div>
                <?php
                    require './_partials/_usersList.php'
                ?>
            </div>
        </section>
    </body>
    </html>
<?php

