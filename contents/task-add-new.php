<?php
// Vérifier si l'ID de la tâche à modifier est passé en paramètre
if (isset($_GET['task_add_new']) || isset($_POST['task_add_new'])): ?>

<?php
// AJOUTER TACHE APRÈS SOUMISSION
// Vérifier si le formulaire a été soumis
if (isset($_POST['task_add_submit'])) {
  // Récupérer les valeurs du formulaire
  $designation = $_POST['designation'];
  $description = $_POST['description'];
  $start_date = $_POST['start_date'];
  $end_date = $_POST['end_date'];
  $created_by = $user_id; 
  $file_required = isset($_POST['file_required']) ? 1 : 0;
  $text_required = isset($_POST['text_required']) ? 1 : 0;

  // Appeler la fonction task_add() pour ajouter la tâche
  $added = task_add($bdd, $designation, $description, $start_date, $end_date, $created_by, $file_required, $text_required);


  if ($added) {
        // Ajout du fichier du créateur
    // Vérifier si un fichier a été sélectionné
        if (!empty($_FILES['creator_file']['name'])) {
            $file_name = $added . '_' . $designation;
            $file_extension = pathinfo($_FILES['creator_file']['name'], PATHINFO_EXTENSION);
            $file_name_with_extension = $file_name . '.' . $file_extension;
            $file_path = 'assets/files/tasks/' . $file_name_with_extension;

            // Déplacer le fichier téléchargé vers le répertoire spécifié
            move_uploaded_file($_FILES['creator_file']['tmp_name'], $file_path);

            // Mettre à jour le champ creator_file dans la base de données avec le nom du fichier
            task_add_creator_filename($bdd, $file_name_with_extension, $added);
        }
        
        // Nouveau message de succès à afficher dans tasks.php
        $_SESSION['info'] = "La tâche ". $designation ." a été ajoutée avec succès !";
        
        // GESTION DES MESSAGE
        if (isset($_SESSION['info'])) {
          ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            
              <strong><?= $_SESSION['info']; unset($_SESSION['info']); ?></strong> 
            </div>
            <?php
        }
  }

  
}else {
  // Afficher le formulaire de modification
?>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <h3 class="text-center">Créer une nouvelle tâche</h3>
      <form action="tasks.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label for="designation" class="form-label">Désignation* :</label>
          <div class="input-group">
            <input type="text" class="form-control" id="designation" name="designation" value="" required>
            <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
          </div>
        </div>
        <div class="mb-3">
          <label for="description" class="form-label">Description* :</label>
          <div class="input-group">
            <textarea class="form-control" id="description" name="description" required></textarea>
            <span class="input-group-text"><i class="fas fa-file-alt"></i></span>
          </div>
        </div>
        <div class="mb-3">
          <label for="designation" class="form-label">Fichier d'énoncé:</label>
          <div class="input-group">
            <input type="file" class="form-control" id="creator_file" name="creator_file" value="">
            <span class="input-group-text"><i class="fas fa-file-text"></i></span>
          </div>
        </div>
        <div class="mb-3">
          <label for="start_date" class="form-label">Date de début* :</label>
          <div class="input-group">
            <input type="date" class="form-control" id="start_date" name="start_date" required>
            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
          </div>
        </div>
        <div class="mb-3">
          <label for="end_date" class="form-label">Date de fin* :</label>
          <div class="input-group">
            <input type="date" class="form-control" id="end_date" name="end_date" required>
            <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
          </div>
        </div>
        <hr>
        <div class="mb-3">
          <label class="form-label">Type de Réponse requis pour les membres :</label>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="file_required" name="file_required">
            <label class="form-check-label" for="file_required">
              Fichier requis
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="text_required" name="text_required">
            <label class="form-check-label" for="text_required">
              Texte requis
            </label>
          </div>
        </div>
        <hr>
        <div class="text-center">
          <input type="hidden" name="task_add_new" id="" value="<?= $_GET['task_add_new'] ?? $_POST['task_add_new']  ?>">
          <button type="submit" name="task_add_submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php 
}
?>
<?php endif?>