<?php
    //require_once("env.php")
    try{
        $db = new PDO("mysql:host=localhost;dbname=projet_sql_php", "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
    catch(PDOException $error){ 
        echo "Erreur : " . $error->getMessage();
    }

    //On peut utiliser des variables pour mettre les éléments de connexion dans .env
    