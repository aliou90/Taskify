<?php
// Connexion à la base de données
try {
    // Tentative de connexion à la base de données MySQL
    $bdd = new PDO('mysql:host=localhost;dbname=taskify', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $bdd->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND, "SET NAMES 'UTF8'");
    // Définir le format français pour les dates
    $bdd->exec("SET lc_time_names = 'fr_FR'");

    //print "Connéecté à la base de données MySQL." . PHP_EOL;

} catch (PDOException $e) {
    // En cas d'erreur, connexion à la base de données SQLite
    $bdd = new PDO('sqlite:' . __DIR__ . '/taskify.db');
    //print "Connéecté à la base de données SQLite." . PHP_EOL;
    
}
