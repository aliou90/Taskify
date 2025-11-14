<?php

try {
    // Tentative de connexion à la base de données MySQL
    $bdd = new PDO('mysql:host=localhost', 'root', '');
    // Définir le format français pour les dates
    $bdd->exec("SET lc_time_names = 'fr_FR'");

    $bdd->exec("DROP DATABASE IF EXISTS taskify");
    $bdd->exec("CREATE DATABASE taskify");

    // Connexion à la base de données MySQL
    try {
        $bdd = new PDO('mysql:host=localhost;dbname=taskify', 'root', '');
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $bdd->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND, "SET NAMES 'UTF8'");

        //print "Connéecté à la base de données MySQL." . PHP_EOL;
        // Création des tables
        include("create-mysql-db.php");
    } catch (PDOException $e) {
        print "Erreur MySQL: " . $e->getMessage() . "<br/>";
    }

} catch (PDOException $e) {
    // En cas d'erreur, connexion à la base de données SQLite
    $bdd = new PDO('sqlite:' . __DIR__ . '/taskify.db');
    //print "Connéecté à la base de données SQLite." . PHP_EOL;
    // Création des tables
    include("create-sqlite-db.php");
}



// INSERTION DES DONNÉES D'ESSAI
include("insert-datas.php");
?>
