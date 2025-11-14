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
<div class="tab-pane fade show active" id="tasks" role="tabpanel">
      <h1 class="mb-4">Gestion des tâches</h1>

      <?php if (isset($_GET['task_show_members']) || isset($_POST['task_show_members']) ){
        include_once('contents/task-show-members.php');
      }else if (isset($_GET['task_modify_infos']) || isset($_POST['task_modify_infos']) ) {
        include_once(__DIR__.'/contents/task-modify-infos.php');

      }else if (isset($_GET['task_add_members']) || isset($_POST['task_add_members']) ) {
        include_once(__DIR__.'/contents/task-add-members.php');

      }else if (isset($_GET['task_add_new']) || isset($_POST['task_add_new'])) {
        include_once(__DIR__.'/contents/task-add-new.php');

      }else if (isset($_GET['task_finish']) || isset($_POST['task_finish'])) {
        include_once(__DIR__.'/contents/task-finish.php');
      }
       else {
        include_once(__DIR__.'/contents/task-list.php');
      }
      ?>
</div>


<?php require_once(__DIR__."/includes/footer.php"); ?>