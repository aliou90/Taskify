<?php
// Activer Session 
session_start();
// Déjà connecté
if (isset($_SESSION["user_id"])) {
  header('Location: index.php');
}

// Importations des élément de configuration, paramètrage et vérification
require_once(__DIR__."/assets/imports.php");
require_once(__DIR__."/includes/functions.php");
require_once(__DIR__."/includes/sessions.php");

// Gestion de la trequête de connexion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $res = user_login($bdd, $email, $password);
  if ($res) {
    header('Location: profile.php');
  }
  else {
    $error = "Nom d'utilisateur ou mot de passe incorrecte.";
  }
}

// Entête de page
require_once(__DIR__."/includes/header.php");


?>


<?php
// Formulaire de connexion
require_once(__DIR__."/contents/login-content.php");
?>


<?php require_once(__DIR__."/includes/footer.php"); ?>