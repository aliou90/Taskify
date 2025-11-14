<?php
// SUSPENDRE UNE TÄCHE
// Vérifier si le formulaire a été soumis
if (isset($_POST['suspend'])) {
    // Vérifier si l'ID de la tâche a été fourni
    if (isset($_POST['task_id'])) {
        $task_id = $_POST['task_id'];

        // Appeler la fonction task_suspend pour suspendre la tâche
        task_suspend($bdd, $task_id);

        // Nouveau message de succès à afficher dans tasks.php
        $_SESSION['info'] = 'La tâche a été suspendue avec succès. !';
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
}

// QUITTER DE TACHE
if (isset($_POST['quit'])) {
  $memberID = $_POST['member_id'];
  $taskID = $_POST['task_id'];
  task_del_member($bdd, $memberID, $taskID);
  // Nouveau message de succès à afficher dans tasks.php
  $_SESSION['info'] = "Vous avez quitté la tâche avec succès !";
}

// SUPPRIMER UNE TÄCHE
// Vérifier si le formulaire de suppression a été soumis
if (isset($_POST['delete'])) {
  // Vérifier si l'ID de la tâche a été fourni
  if (isset($_POST['task_id'])) {
      $task_id = $_POST['task_id'];

      // Appeler la fonction task_delete pour supprimer la tâche
      task_delete($bdd, $task_id);

      // Nouveau message de succès à afficher dans tasks.php
      $_SESSION['info'] = 'La tâche et les données associées ont été supprimées avec succès. !';
  }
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
  
      <form action="tasks.php" method="post">
        <div class="d-flex justify-content-between mb-3">
          <button type="submit" name="task_add_new" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Ajouter une tâche</button>
        </div>
      </form>
      <form action="tasks.php" method="post">
          <div class="input-group">
            <input type="search" class="form-control" placeholder="Rechercher...">
            <button class="btn btn-outline-secondary"  type="submit"><i class="fas fa-search"></i></button>
          </div>
      </form>

      <?php
      // Récupération des tâches de l'utilisateur connecté
      $tasks = user_get_tasks($bdd, $user_id);

      // Affichage des tâches dans une table
      ?>
      <table class="table table-hover table-responsive">
        <thead class=" bg-primary">
          <tr>
            <th scope="col">#</th>
            <th scope="col">Tâche</th>
            <th scope="col">Début</th>
            <th scope="col">Statut</th>
            <th scope="col">Fin</th>
            <th scope="col" class=" text-center">Membres</th>
            <th scope="col" class=" text-center">Valider</th>
            <th scope="col"  class=" text-center">Gestion</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tasks as $index => $task): ?>
            <tr>
              <td><?php echo $task['id'] ?></td>
              <td><?php echo $task['designation'] ?></td>
              <td><span class="badge bg-light text-dark"><?php echo formatDateTime($task['start_date']) ?></span></td>
              <?php if ($task['status'] == "En cours"): ?>
                <td><span class="badge bg-warning text-dark"><?php echo $task['status'] ?></span></td>
              <?php elseif ($task['status'] == "En attente"): ?>
                <td><span class="badge bg-secondary text-white"><?php echo $task['status'] ?></span></td>
              <?php elseif ($task['status'] == "Terminée"): ?>
                <td><span class="badge bg-success text-dark"><?php echo $task['status'] ?></span></td>
              <?php elseif ($task['status'] == "Suspendue"): ?>
                <td><span class="badge bg-danger text-dark"><?php echo $task['status'] ?></span></td>
              <?php endif ?>
              <td><span class="badge bg-light text-dark"><?php echo formatDateTime($task['end_date']) ?></span></td>
                <td>
                  <div class="d-grid">
                  <div class="btn-group" role="group">
                    <a href="tasks.php?task_show_members=<?= $task['id'] ?>" title="Voir les membres" class="btn btn-light btn-sm"><i class="fas fa-eye"></i> <small>Voir</small></a>
                    
                      <?php if ( ($task['role'] == 'admin' || $task['created_by'] == $name) && $task['status'] != 'Terminée' && $task['status'] != 'Suspendue' ): ?>
                          <a href="tasks.php?task_add_members=<?= $task['id'] ?>" title="Ajouter Membre" class="btn btn-outline-primary btn-sm"><i class="fas fa-plus"></i> <small>Ajouter</small></a>
                      <?php endif ?> 

                      <?php if ($task['created_by'] != $name ): ?>
                          <small>
                          <form action="tasks.php" method="post">
                              <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
                              <input type="hidden" name="member_id" value="<?= $user_id  ?>">
                              <button type="submit" name="quit" class="btn btn-warming text-black-50"><i class="fas fa-trash "></i> Quitter</button>
                          </form>
                          </small>
                      <?php endif ?>                     
                    </div> 
                  </div>
                </td>

              <td>
                <div class="d-grid justify-content-center">
                  <div class=" btn-group" role="group">   
                    <?php $my_state = task_show_my_state($bdd, $user_id, $task['id']) ?>               
                        <div class="d-grid">
                          <?php if ( $my_state): ?>
                            <span title="terminée" class="btn btn-success btn-sm"><i class="fas fa-check"></i> <small>Validée</small></span>
                          <?php elseif ( $task['status'] != 'Terminée' && $task['status'] != 'Suspendue' ): ?>
                            <a href="tasks.php?task_finish=<?= $task['id'] ?>"" title="Valider cette tâche" class="btn btn-outline-success btn-sm"><i class="fas fa-check"></i> <small>Valider</small></a>
                          <?php endif ?>
                        </div>
                  </div>
                </div>
              </td>

              <td>
                <div class="d-grid">
                  <div class="btn-group" role="group">
                    <?php if ($task['created_by'] == $name): ?>
                            <a href="tasks.php?task_modify_infos=<?= $task['id'] ?>" title="Modifier infos" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i> <small>Modifier</small></a>
                    <?php endif ?>

                    <?php if ($task['created_by'] == $name && $task['status'] != 'Terminée' && $task['status'] != 'Suspendue' ): ?>
                        <form action="tasks.php" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir suspendre la tâche ?');">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <button type="submit" name="suspend" title="Suspendre la tâche" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-pause"></i> <small>Suspendre</small>
                            </button>
                        </form>
                    <?php endif ?>

                    <?php if ($task['created_by'] == $name ): ?>
                        <form action="tasks.php" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement la tâche ? \n NB: Les fichiers associés seront aussi supprimés');">
                            <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>">
                            <button type="submit" name="delete" title="Supprimer la tâche" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash-alt"></i> <small>Supprimer</small>
                            </button>
                        </form>
                    <?php endif ?>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
