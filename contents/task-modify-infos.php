<?php
// Vérifier si l'ID de la tâche à modifier est passé en paramètre
if (isset($_GET['task_modify_infos']) || isset($_POST['task_modify_infos'])) {
    
    // Processus de modification
    if (isset($_POST['task_modify_infos'])) {
      
      // Récupérer l'ID de la tâche en post
      $taskID = $_POST['task_modify_infos'];

      $file_required = isset($_POST['file_required']) ? 1 : 0;
      $text_required = isset($_POST['text_required']) ? 1 : 0;
      $init_members_state = isset($_POST['init_state']) ? 1 : 0;
        $modify = task_modify_infos($bdd, $_POST['task_modify_infos'], $_POST['designation'], $_POST['description'], $_POST['start_date'], $_POST['end_date'], $file_required, $text_required );
        // Mise à jour de l'état de validation des membres
        if ($init_members_state == 1) {
          task_reinit_all_member_state($bdd, $taskID);
        }
        if ($modify) {          
          // Ajout du fichier du créateur
          // Vérifier si un fichier a été sélectionné
              if (!empty($_FILES['creator_file']['name'])) {
                $file_name = $_POST['task_modify_infos'] . '_' . $_POST['designation'];
                $file_extension = pathinfo($_FILES['creator_file']['name'], PATHINFO_EXTENSION);
                $file_name_with_extension = $file_name . '.' . $file_extension;
                $file_path = 'assets/files/tasks/' . $file_name_with_extension;

                // Supprimer l'ancien fichier du créateur
                $oldfile = task_get_creator_filename($bdd, $_POST['task_modify_infos']);
                if ($oldfile) {
                  unlink('assets/files/tasks/' . $oldfile);
                }

                // Déplacer le fichier téléchargé vers le répertoire spécifié
                move_uploaded_file($_FILES['creator_file']['tmp_name'], $file_path);

                // Mettre à jour le champ creator_file dans la base de données avec le nom du fichier
                task_add_creator_filename($bdd, $file_name_with_extension, $_POST['task_modify_infos']);
            }

             // Activation de la session
              if (session_status() == PHP_SESSION_NONE) {
                session_start();
              }
              // Nouveau message de succès à afficher dans tasks.php
              $_SESSION['info'] = 'Les modifications ont été appliquées avec succès. !';
              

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
    }else if (isset($_GET['task_modify_infos']) ) {
        // Récupérer l'ID de la tâche en get
        $taskID = $_GET['task_modify_infos'];

        // Récupérer les anciennes données de la tâche par son ID
        $task = task_get_by_id($bdd, $taskID);
        
        // Vérifier si la tâche existe
        if ($task) {
            // Afficher le formulaire de modification avec les anciennes données pré-remplies
            ?>
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-md-6">
              <h3 class="text-center">Modifier la tâche : <?php echo $task['designation']; ?></h3>
              <form action="tasks.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                  <label for="designation" class="form-label">Désignation :</label>
                  <div class="input-group">
                    <input type="text" class="form-control" id="designation" name="designation" value="<?php echo $task['designation']; ?>" required>
                    <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                  </div>
                </div>
                <div class="mb-3">
                  <label for="description" class="form-label">Description :</label>
                  <div class="input-group">
                    <textarea class="form-control" id="description" name="description" required><?php echo $task['description']; ?></textarea>
                    <span class="input-group-text"><i class="fas fa-file-alt"></i></span>
                  </div>
                </div>

                <div class="mb-3">
                    <label for="designation" class="form-label">Changer Fichier d'énoncé: <?= $task['creator_file']?></label>
                    <div class="input-group">
                      <input type="file" class="form-control" id="creator_file" name="creator_file" value="">
                      <span class="input-group-text"><i class="fas fa-file-text"></i></span>
                    </div>
                </div>

                <div class="mb-3">
                  <label for="start_date" class="form-label">Date de début :</label>
                  <div class="input-group">
                    <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $task['start_date']; ?>" required>
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                  </div>
                </div>

                <div class="mb-3">
                  <label for="end_date" class="form-label">Date de fin :</label>
                  <div class="input-group">
                    <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $task['end_date']; ?>" required>
                    <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                  </div>
                </div>

                <hr>
                <div class="mb-3">
                  <label class="form-label">Type de Réponse requis pour les membres :</label>
                  <div class="form-check">
                    <?php if ($task['file_required']): ?>
                      <input class="form-check-input" type="checkbox" value="1" id="file_required" name="file_required" checked >
                    <?php else: ?>
                      <input class="form-check-input" type="checkbox" value="1" id="file_required" name="file_required">
                    <?php endif ?>
                    
                    <label class="form-check-label" for="file_required">
                      Fichier requis
                    </label>
                  </div>

                  <div class="form-check">
                  <?php if ($task['text_required']): ?>
                    <input class="form-check-input" type="checkbox" value="1" id="text_required" name="text_required" checked >
                  <?php else: ?>
                    <input class="form-check-input" type="checkbox" value="1" id="text_required" name="text_required" >
                  <?php endif ?>
                    <label class="form-check-label" for="text_required">
                      Texte requis
                    </label>
                  </div>
                </div>
                <hr>
                <div class=" input-group">
                <span class=" float-end"><i class="fas fa-info-circle    "></i>
                  <i><small>Des membres ont peut être déjà envoyé leur(s) réponse(s), <br></small>
                  <b> Réinitialiser les réponses ? </b></i>
                  <input type="checkbox" name="init_state" id="init_state">
                </span>
                </div>
                <hr>

                <input type="hidden" name="task_modify_infos" id="" value="<?= $_GET['task_modify_infos'] ?? $_POST['task_modify_infos']  ?>">

                <div class="text-center">
                  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Modifier</button>
                </div>
              </form>
            </div>
          </div>
        </div>


            <?php
        } else {
            // Afficher un message d'erreur si la tâche n'existe pas
            echo "La tâche spécifiée n'existe pas.";
            exit;
        }
   

      }

} else {
    // Afficher un message si l'ID de la tâche à modifier n'est pas passé en paramètre
    echo "ID de tâche non spécifié.";
}
?>
