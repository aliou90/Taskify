<?php
if (isset($_POST['team_add_new'])) {
    $teamID = $_POST['team_add_new'];
    if (isset($_POST['team_add_new_submit'])) {
        // Validation formulaire
        $teamName = $_POST['team_name'];
        $description =$_POST['description'];
        $createdBy = $user_id;
        $created = team_add($bdd, $teamName, $description, $createdBy);
        if ($created) {
            // Activation de la session
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            // Nouveau message de succès à afficher dans tasks.php
            $_SESSION['info'] = "L'équipe " . $teamName . " a été créée avec succès. !";
        }
    }
    
} 
else if (isset($_GET['team_add_new'])) {
    $teamID = $_GET['team_add_new'];
}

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

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
        <form action="teams.php" method="post">
            <div class="mb-3">
            <h1>Créer une équipe</h1>
            </div>
            <div class="mb-3">
                <label for="team_name" class="form-label">Nom de l'équipe</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="team_name" name="team_name" required>
                    <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <div class="input-group">
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    <span class="input-group-text"><i class="fas fa-file-alt"></i></span>
                </div>
            </div>
            <div class="text-center">
                <input type="hidden" name="team_add_new" id="" value="<?= $_GET['team_add_new'] ?? $_POST['team_add_new']  ?>">
                <button type="submit" name="team_add_new_submit" class="btn btn-primary"><i class="fas fa-save"></i> Ajouter l'équipe</button>
            </div>
        </form>
    </div>
  </div>
</div>
