<?php
// Ajouter un commentaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_show_members']) && isset($_POST['comment']) ) {
    $taskID = $_POST['task_show_members'];
    $comment = $_POST['comment'];
    $userID = $_SESSION['user_id'];

    // Mettre à jour les vues des notifications
    $notified = user_notification_viewed($bdd, $user_id, $taskID);

    // Appeler la fonction pour ajouter un commentaire
    task_add_comment($bdd, $userID, $taskID, $comment);
    
} else if (isset($_POST['task_show_members'])) {
    $taskID = $_POST['task_show_members'];
} else if (isset($_GET['task_show_members'])) {
    $taskID = $_GET['task_show_members'];

    // Mettre à jour les vues des notifications
    $notified = user_notification_viewed($bdd, $user_id, $taskID);

}
?>

<?php

?>


<div class="modal-body">
        <!-- Contenu du modal -->
        <table class="table table-hover table-responsive">
            <?php $task = task_get_by_id($bdd, $taskID)?>
            <caption class="text-center" align="top">
                <a href="tasks.php?task_show_members=<?= $taskID ?>" class=" text-decoration-none">
                    <h3><?= $task['designation'] . " : État d'avancement " ?></h3>
                </a>
                <div class="mt-3"><u><b>Description</b></u> : <?= $task['description'] ?></div>
                <div class="mt-2">
                    <u><b>Créé par</b></u> : <?= $task['name'] ?> <b>le </b> <?= formatDateTime($task['created_at']) ?>
                </div>
                <div class=" float-end">
                    <?php 
                        $get_creator_file = task_get_creator_filename($bdd, $taskID);
                        if ($get_creator_file) {
                            ?>
                            <div class="card">
                            <img class="card-img-top" src="assets/images/logos/taskify1.png" alt="Card image cap" style="max-width: 50px; max-height: 50px;">
                                <div class="card-body">
                                    <p class="card-text">Télécharger l'énoncé'</p>
                                </div>
                                <div class="card-body">
                                    <a href="assets/files/tasks/<?= $get_creator_file ?>" class="card-link">Ouvrir</a>
                                    <a href="assets/files/tasks/<?= $get_creator_file ?>" class="card-link" download="download">Télécharger</a>
                                </div>
                            </div>
                            <?php
                        }
                    ?>
                    
                </div>
            </caption>
            <?php 
            // AFFICHAGE DES MEMBRE
                if (isset($_GET['task_show_members'])) {

                    // Rôle de l'utilisateur connecté dans cette tâche
                    $my_role = task_get_my_role($bdd, $user_id, $taskID);
            ?>
          <thead class=" bg-dark text-white">
            <tr>
              <th scope="col">Nom</th>
              <th scope="col">Email</th>
              <th scope="col">État - Échéance : <?= $task['end_date'] ?></th>

              <?php // Affichage entête réponse(s) seulement pour les admins de la tâche  ?>
              <?php if ($my_role): ?>
                <th colspan="2" class=" bg-secondary text-center">Réponse(s)</th>
              <?php endif ?>
            </tr>
          </thead>
          <tbody>
            <!-- Affichage de membres -->
            <?php $members = task_show_members($bdd, $taskID) ?>
                <?php foreach ($members as  $member): ?>
                    <tr>
                        <td>
                            <?= $member['name']?>
                        </td>
                        <td>
                            <?= $member['email']?>
                        </td>
                        <td>
                            <?php if ($member['state'] == 0 ): ?>
                                <span class="badge badge-lg-warning text-black-50"><i class="fas fa-spinner"></i> En cours</span>
                            <?php else: ?>
                                <span class="badge badge-lg-success text-dark"><i class="fas fa-check"></i> Terminée</span>
                            <?php endif ?>
                        </td>

                        <?php // Affichage réponse(s) seulement pour les admins de la tâche  ?>
                        <?php if ($my_role): ?>
                        <td class=" d-grid bg-light">
                            <div class="btn-group" role="group">
                            <?php if ($task['file_required']) {
                                if ($member['state'] == 1) {
                                ?>
                                    <a href="assets/files/tasks/<?= $member['member_file']  ?>" class=" btn-outline-info  btn-sm" ><i class=" fas fa-file-archive"></i> Fichier <i class=" fas fa-eye"></i></a>
                                    <a href="assets/files/tasks/<?= $member['member_file']  ?>" class=" btn-outline-info  btn-sm"  download="download"><i class=" fas fa-download"></i></a>
                                    
                                <?php
                                }
                            }?>
                            </div>
                        </td>
                        <td class="bg-light">
                            <div class="btn-group" role="group">
                            <?php if ($task['text_required']) {
                                if ($member['state'] == 1) {
                                ?>
                                    <form action="tasks.php" method="post">
                                        <input type="hidden" name="member_name" value="<?= $member['name']  ?>">
                                        <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                                        <button type="submit"  name="task_show_members" value="<?= $taskID?>" class=" btn btn-outline-primary  btn-sm" ><i class=" fas fa-layers-text "></i> Texte <i class=" fas fa-eye"></i></button>                                    
                                    </form>
                                <?php
                                }
                            }?>
                            </div>
                        </td>
                        <?php endif; // Affichage réponse(s) seulement pour les admins de la tâche  ?>
                    </tr>   
                <?php endforeach ?>
          </tbody>
          <?php 
            }
            // AFFICHAGE RÉPONSE D'UN MEMBRE
            if (isset($_POST['task_show_members'])) {
                if (isset($_POST['member_id'])) {
                    $memberID = $_POST['member_id'];
                    $memberName = $_POST['member_name'];
                    $member_text = task_get_member_text($bdd, $memberID, $taskID);
                    $member_file = task_get_member_file($bdd, $memberID, $taskID);
                    if ($member_text) {
            ?>
            <tbody>
                <tr>
                    <td>                
                        <div class="form-group">
                            <label for="member_text" class="form-label">
                                Réponse du membre : <b><strong><?= $memberName ?></strong></b>
                            </label>
                            <?php 
                            if ($member_file) {
                            ?>
                            <span class=" float-end"><i class="text-right fas fa-file"></i> 
                            Fichier 
                                    <a href="assets/files/tasks/<?= $member_file ?>" class=" btn-outline-info  btn-sm" ><i class=" fas fa-eye"></i></a>
                                    <a href="assets/files/tasks/<?= $member_file  ?>" class=" btn-outline-info  btn-sm"  download="download"><i class=" fas fa-download"></i></a>
                                    
                                <?php
                            }
                            ?>
                            </span>
                            <textarea id="member_text" class="form-control bg-light" readonly><?php echo $member_text; ?></textarea>
                        </div>
                    </td>
                </tr>
            </tbody>            

            <?php   
                    }
                }
            }
            ?>
            <?php
            // Récupérer les commentaires de la tâche
            $comments = task_get_comments($bdd, $taskID); ?>
            <tfoot>
                <tr>
                    <td>
                        <!-- Afficher les commentaires -->
                        <div class="comment-section">
                            <h4>Commentaires</h4>
                            <?php if(!empty($comments)):?>
                            <?php foreach ($comments as $comment): ?>
                                <div class="comment">
                                    <p class="comment-text"><?= $comment['comment'] ?></p>
                                    <p class="comment-info"><?= $comment['name'] ?> - <?= $comment['comment_date'] ?></p>
                                </div>
                            <?php endforeach; ?>
                            <?php else: ?>
                                <i>
                                    <em>Pas encore de commentaire.</em>
                                </i>
                            <?php endif ?>
                        </div>

                        <!-- Formulaire de commentaire -->
                        <div class="comment-form">
                            <h4>Ajouter un commentaire</h4>
                            <form action="tasks.php" method="POST">
                                <input type="hidden" name="task_show_members" value="<?= $taskID ?>">
                                <div class=" input-group">
                                <textarea name="comment" rows="4" cols="50" placeholder="Entrez votre commentaire" required></textarea>
                                </div>
                                <button type="submit" class=" btn btn-primary">Envoyer</button>
                            </form>
                        </div>

                    </td>
                </tr>
            </tfoot>
        </table>
      </div>