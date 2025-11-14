<?php
// Activer Session 
session_start();
// Déjà connecté
if (!isset($_SESSION["user_id"])) {
  header('Location: login.php');
}

// Importations des élément de configuration, paramètrage et vérification
require_once(__DIR__."/assets/imports.php");
require_once(__DIR__."/includes/functions.php");
require_once(__DIR__."/includes/sessions.php");


// inclure les fichiers de configuration et les fonctions utilisateur
require_once(__DIR__."/includes/header.php");

?>
<?php 

if (isset($_SESSION["success"])): ?>
<div>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?php // Affichage et libération du session success
        echo $_SESSION["success"];
        unset( $_SESSION["success"]);
     ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>


<?php endif; ?>


<?php require_once(__DIR__."/contents/profile-content.php");?>


<?php require_once(__DIR__."/includes/footer.php"); ?>