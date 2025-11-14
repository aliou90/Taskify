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

// GESTION DES MESSAGE
if (isset($_SESSION['info'])) {
?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <strong><?= $_SESSION['info']; unset($_SESSION['info']); ?></strong> 
    </div>
<?php
}
?>
<main class="container">
<!-- Content -->
<div class="row">
    <div class="col mx-auto">
      <h2 class="mb-4">Gestion des équipes</h2>
        <?php if (isset($_GET['team_add_new']) || isset($_POST['team_add_new'])){
            include_once(__DIR__.'/contents/team-add-new.php');

        } else if (isset($_GET['team_modify']) || isset($_POST['team_modify'])){
            include_once(__DIR__.'/contents/team-modify.php');

        } else if (isset($_GET['team_add_members']) || isset($_POST['team_add_members'])){
            include_once(__DIR__.'/contents/team-add-members.php');

        } else if (isset($_GET['team_show_members']) || isset($_POST['team_show_members'])){
            include_once(__DIR__.'/contents/team-show-members.php');
            
        } else{
            include_once(__DIR__.'/contents/team-list.php');
        } ?>

    </div>
</div>
</main>

<?php require_once(__DIR__."/includes/footer.php"); ?>