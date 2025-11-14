<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Récupérer les données du formulaire
  $nameS = $_POST['name']; // $name == name Sent (nom envoyé)
  $birthdayS = $_POST['birthday'];
  $countryS = $_POST['country'];
  $cityS = $_POST['city'];
  $jobS = $_POST['job'];
  $pictureS = $_FILES['picture'];

  // Appeler la fonction user_modify_infos pour mettre à jour les informations de l'utilisateur
  $modify = user_modify_infos($bdd, $user_id, $nameS, $birthdayS, $countryS, $cityS, $jobS, $pictureS);

  if ($modify) {
    // Activation de la session
    if (session_status() == PHP_SESSION_NONE) {
      session_start();
    }
    // Nouveau message
    $_SESSION['info'] = "Les modifications ont été appliquées avec succès!"; 

  }else {
    $_SESSION['info'] = "Les modifications n'ont pas abouties"; 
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
<div class="container mt-5">
    <div class="row">

      <!-- DEBUT PHOTO DE PROFILE  -->
      <div class="col-md-4 mb-3">
        <div class="card">
          <div class="card-header bg-primary text-white">
            <h5 class="card-title"><i class="fas fa-user"></i> Profil utilisateur</h5>
          </div>
          <div class="card-body">
            <?php if (!empty($picture) && file_exists("assets/images/profiles/".$picture)) { ?>
              <img src="assets/images/profiles/<?= $picture ?>" width="100" height="70" class="img-thumbnail mb-3" alt="Photo de profil">
            <?php } else { ?>
              <img src="assets/images/profiles/default-0.png" width="100" height="70" class="img-thumbnail mb-3" alt="Photo de profil">
            <?php } ?>
            <table>
              <tr>
                <td>
                  <h6 class="card-text">Prénom Nom</h6>
                </td>
                <td><?= $name ?></td>
              </tr>
              <tr>
                <td>
                   <h6 class="card-text">Adresse e-mail</h6>
                </td>
                <td>
                  <?= $email ?>
                </td>
              </tr>

              <tr>
                <td>
                  <h6 class="card-text">Pays : </h6>
                </td>
                <td><?= $country ?></td>
              </tr>
            </table>
            
              <!-- Bouton pour ouvrir le modal -->
              <p class="card-text float-end"><a href="#" data-bs-toggle="modal" data-bs-target="#editModal">Modifier</a></p>

              <!-- Modal -->
              <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                      <div class="modal-content">
                          <div class="modal-header">
                              <h5 class="modal-title" id="editModalLabel">Modifier le profil</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                              <form action="profile.php" method="post" enctype="multipart/form-data">
                                  <div class="mb-3">
                                      <label for="name" class="form-label">Nom</label>
                                      <input type="text" name="name" class="form-control" id="name" value="<?= $name ?>">
                                  </div>
                                  <div class="mb-3">
                                      <label for="birthday" class="form-label">Date de naissance</label>
                                      <input type="date" name="birthday" class="form-control" id="birthday" value="<?= $birthday ?>">
                                  </div>
                                  <div class="mb-3">
                                      <label for="country" class="form-label">Pays</label>
                                      <input type="text" name="country" class="form-control" id="country" value="<?= $country ?>">
                                  </div>
                                  <div class="mb-3">
                                      <label for="city" class="form-label">Ville</label>
                                      <input type="text" name="city" class="form-control" id="city" value="<?= $city ?>">
                                  </div>
                                  <div class="mb-3">
                                      <label for="job" class="form-label">Profession</label>
                                      <input type="text" name="job" class="form-control" id="job" value="<?= $job ?>">
                                  </div>
                                  <div class="mb-3">
                                      <label for="picture" class="form-label">Photo</label>
                                      <input type="file" name="picture" class="form-control" id="picture">
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    <input type="submit" value="Enregistrer" class="btn btn-primary">
                                </div>
                              </form>
                          </div>                          
                      </div>
                  </div>
              </div>

          </div>
        </div>
      </div>
      <!-- FIN PHOTO DE PROFILE  -->

      <!-- DEBUT AFFICHAGE DE LA TÀCHE LA PLUS LA RÉCENTE   -->
      <?php
      // Récupération des tâches de l'utilisateur connecté
      $tasks = user_get_last_tasks($bdd, $user_id);

      ?>
      <div class="col-md-8">
        <div class="card">
          <div class="card-header bg-primary text-white">
            <h5 class="card-title"><i class="fas fa-tasks"></i> Tâches</h5>
          </div>
          <div class="card-body">
            <table class="table">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">Tâche</th>
                  <th scope="col">Date fin</th>
                  <th scope="col">Statut</th>
                  <th scope="col">Équipes</th>
                  <th scope="col">Valider</th>
                </tr>
              </thead>
              <tbody>
              <?php foreach ($tasks as $index => $task): ?>
                <tr>
                  <th scope="row"><?= $task['id'] ?></th>
                  <td>
                    <a href="tasks.php?task_show_members=<?= $task['id']; ?>" class=" text-decoration-none" >
                        <?= $task['designation'] ?>
                    </a>
                  </td>
                  <td><?= $task['end_date'] ?></td>
                  <?php if ($task['status'] == "En cours"): ?>
                      <td><span class="badge bg-warning text-dark"><?php echo $task['status'] ?></span></td>
                    <?php elseif ($task['status'] == "En attente"): ?>
                      <td><span class="badge bg-secondary text-white"><?php echo $task['status'] ?></span></td>
                    <?php elseif ($task['status'] == "Terminée"): ?>
                      <td><span class="badge bg-success text-dark"><?php echo $task['status'] ?></span></td>
                    <?php elseif ($task['status'] == "Suspendue"): ?>
                      <td><span class="badge bg-danger text-dark"><?php echo $task['status'] ?></span></td>
                    <?php endif ?>

                    <td class="text-center d-grid">
                  <div class="btn-group" role="group">
                    <a href="tasks.php?task_show_members=<?= $task['id'] ?>" title="Voir les membres" class="btn btn-light btn-sm"><i class="fas fa-eye"></i> <small>Voir</small></a>
                    
                      <?php if ( ($task['role'] == 'admin' || $task['created_by'] == $name) && $task['status'] != 'Terminée' && $task['status'] != 'Suspendue' ): ?>
                          <a href="tasks.php?task_add_members=<?= $task['id'] ?>" title="Ajouter Membre" class="btn btn-outline-primary btn-sm"><i class="fas fa-plus"></i> <small>Ajouter</small></a>
                      <?php endif ?>                      
                    </div> 
                </td>
                <td>
                    <div class="btn-group" role="group">   
                    <?php $my_state = task_show_my_state($bdd, $user_id, $task['id']) ?>               
                      <?php if ( $my_state): ?>
                        <span title="terminée" class="btn btn-success btn-sm"><i class="fas fa-check"></i> <small>Validée</small></span>
                      <?php elseif ( $task['status'] != 'Terminée' && $task['status'] != 'Suspendue' ): ?>
                        <a href="tasks.php?task_finish=<?= $task['id'] ?>"" title="Valider cette tâche" class="btn btn-outline-success btn-sm"><i class="fas fa-check"></i> <small>Valider</small></a>
                      <?php endif ?>
                    </div>
                </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <!-- FIN AFFICHAGE DE LA TÀCHE LA PLUS LA RÉCENTE   -->

      <!-- DEBUT AFFICHAGE DES ÉQUIPES   -->
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="card-title"><i class="fas fa-users"></i> Équipes</h5>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between">
          <div class="team-container">
          <div class="row">
            <?php 
              // RECUPÉRER LES ÉQUIPES DE L'UTILISATEUR CONNECTÉ
              $teams = user_get_teams($bdd, $user_id);

              foreach($teams as $team):
              ?>
                <div class="col">
                <a href="teams.php?team_show_members=<?= $team['id']; ?>" class=" text-decoration-none" >
                  <div class="card">
                    <div class="card-body">
                      <h3 class="card-title"><i class="fas fa-users"></i></h3>
                      <p class="card-text"><?= $team['team_name'] ?></p>
                    </div>
                  </div>
                  </a>
                </div>                
             
            <?php endforeach ?>
            </div>
          </div>
        </div>
      </div>
<!-- FIN AFFICHAGE DES ÉQUIPES -->
      </div>
    </div>
  </div>