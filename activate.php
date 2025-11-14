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


// vérification du paramètre d'activation dans l'URL
if(isset($_GET['code'])) {
  $activation_code = $_GET['code'];
  
  // recherche de l'utilisateur correspondant à l'activation code
  $user = user_check_activation_code($bdd, $activation_code);
  
  if($user) {
    // mise à jour de l'état du compte utilisateur
    $activate = user_account_activate($bdd, $user['id']);
    if ($activate == true) {
        $_SESSION["user_id"] = $user['id'];
        $_SESSION["email"] = $user['email'];
        $_SESSION["name"] = $user['name'];

        // Message de bienvenue
        $_SESSION["success"] = "Bienvenue ".$name."! Votre compte a été activé.\n Merci d'avoir rejoint la plateforme ".$app['name'].".\n
        Avec ".$app['name'].", travaillez avec votre équipe, vos collaborateurs, vos étudiants, vos professeurs, vos amis ou votre famille de manière éfficace et organisée.\n
        Ne tardez plus. Rejoindre votre équipe ou créer votre première équipe!";
        // redirection vers la page de connexion avec un message de succès
        header('Location: profile.php');
        exit();
    }else {
      // inclure les fichiers de configuration et les fonctions utilisateur
      require_once(__DIR__."/includes/header.php");

      // Affichage d'un message d'erreur 
      echo "<div class='container alert alert-danger text-center'>
      <p><h5>Erreur lors de l'activation de votre compte. Réessayez s'il vous plaît.</h5></p>
      </div>";
    }
  } else {
        // inclure les fichiers de configuration et les fonctions utilisateur
        require_once(__DIR__."/includes/header.php");
        
        // Affichage d'un message d'erreur 
        echo "<div class='container alert alert-danger text-center'>
        <p><h5>Le code d'activation est invalide ou votre compte a déjà été activé.</h5></p>
        </div>";
  }
} else {
  // redirection vers la page d'erreur
  header('Location: index.php');
  exit();
}


?>



<?php require_once(__DIR__."/includes/footer.php"); ?>
