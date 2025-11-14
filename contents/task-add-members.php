<?php 
if (isset($_GET['task_add_members'])) {
    $taskID = $_GET['task_add_members'];
}else if (isset($_POST['task_add_members'])) {
    $taskID = $_POST['task_add_members'];
    
    // AJOUTER MEMBRE DE TACHE
    if (isset($_POST['add_member'])) {
        $memberID = $_POST['member_id'];
        task_add_member($bdd, $memberID, $taskID);
    }


    // SUPPRIMER MEMBRE DE TACHE
    if (isset($_POST['del_member'])) {
        $memberID = $_POST['member_id'];
        task_del_member($bdd, $memberID, $taskID);
    }

    // CHANGER RÖLE DANS LA TÄCHE
    if (isset($_POST['role'])) {
        $memberID = $_POST['member_id'];
        $role = $_POST['role'];
        task_change_member_role($bdd, $memberID, $taskID, $role);
    }


        // INVITER UN MEMBRE
        if (isset($_POST['invite_member'])) {
            $memberEmail = $_POST['guest_email'];
            if(!filter_var($memberEmail, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['info'] = 'L\'email n\'est pas valide.';
            }else {
                $res = task_invitation($bdd, $memberEmail, $taskID, $app, $name);   
            }
            if (isset($res) && $res == 1) {            
                // Nouveau message
                $_SESSION['info'] = "L'utilisateur " . $memberEmail . " a été ajouté à votre tâche d'équipe avec succès. !";
            }else if (isset($res) && $res == 2) {
                // Nouveau message
                $_SESSION['info'] = "Un email d'invitation a été envoyé à " . $memberEmail;        
            }else if ( isset($res) && $res == 0) {
                // Nouveau message
                $_SESSION['info'] = "Une erreur s'st produite. Veuillez réessayer s'il vous plaît."; 
            }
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

<div class="modal-body">
        <!-- Contenu du modal -->
        <table class="table table-hover">
            <?php $task = task_get_by_id($bdd, $taskID )?>
            <caption class="text-center" align="top">
                <a href="tasks.php?task_add_members=<?= $taskID ?>" class=" text-decoration-none">
                    <h3><?= $task['designation']. ' : Gestion des membres' ?></h3>
                </a>
                <div class="mt-3"><u><b>Description</b></u> : <?= $task['description'] ?></div>
                <div class="mt-2">
                    <u><b>Créé par</b></u> : <?= $task['name'] ?> <b>le </b> <?= formatDateTime($task['created_at']) ?>
                </div>
                
            </caption>

          <thead class=" bg-dark text-white">
            <tr>
              <th scope="col">Nom</th>
              <th scope="col">Email</th>
              <th scope="col">Ajouter / Supprimer un membre</th>
              <th scope="col">Définir rôle</th>
            </tr>
          </thead>
          <tbody>
           <!-- Affichage des membres -->
            <?php $team_members = user_get_all_my_contacts($bdd, $user_id ) ?>
            <?php $task_members = task_show_members($bdd, $taskID) ?>
            <?php foreach ($task_members as $member): ?>
                <tr>
                    <td>
                        <?= $member['name'] ?>
                    </td>
                    <td>
                        <?= $member['email'] ?>
                    </td>
                    <td class="d-d-grid ">
                    <form action="tasks.php" method="post">
                            <input type="hidden" name="task_add_members" value="<?= $taskID ?>">
                            <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                        <?php if ($task['created_by'] == $member['id']): ?>
                            <span class="badge bg-success text-dark"><?= 'Créateur' ?></span>
                        <?php elseif ($member['id'] != $task['created_by'] && $member['id'] == $user_id ): ?>
                            <span class="badge bg-light text-dark"><?= 'Vous ' ?></span> 
                        <?php else: ?>
                            <button type="submit" name="del_member" class="btn btn-lg-danger text-black-50"><i class="fas fa-trash "></i> Supprimer</button>
                        <?php endif ?>
                    </form>                    </td>
                    <td>
                    <?php if ($task['created_by'] == $member['id']): ?>
                        <span class="badge bg-success text-dark"><?= 'Admin' ?></span>
                    <?php elseif ($task['created_by'] && $member['id']  && $member['id'] == $user_id ): ?>
                        <span class="badge bg-light text-dark"><?= 'Admin ' ?></span>            
                    <?php else: ?>
                        <form action="tasks.php" method="post">
                            <div class="form-group d-grid">                        
                                <input type="hidden" name="task_add_members" value="<?= $taskID ?>">
                                <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                                <select class="form-control" name="role" id="role">
                                        <?php if ($member['role'] == "admin"): ?>
                                            <option value="admin" selected>Admin</option>
                                            <option value="guest">Invité</option>
                                        <?php else: ?>
                                            <option value="admin">Admin</option>
                                            <option value="guest" selected>Invité</option>
                                        <?php endif ?>
                                </select>
                                <input type="submit" value="Enregistrer">
                            </div>
                        </form>
                    <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php foreach ($team_members as $member): ?>
                <?php if (!in_array($member['id'], array_column($task_members, 'id'))): ?>
                <tr>
                    <td>
                        <?= $member['name'] ?>
                    </td>
                    <td>
                        <?= $member['email'] ?>
                    </td>
                    <td class="d-d-grid ">
                    <form action="tasks.php" method="post">
                        <input type="hidden" name="task_add_members" value="<?= $taskID ?>">
                        <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                        <button type="submit" name="add_member" class="btn btn-lg-primary text-black-50"><i class="fas fa-add"></i> Ajouter</button>
                    </form>
                    </td>
                    <td></td>                    
                </tr>
                <?php endif ?>
            <?php endforeach ?>

          </tbody>
            <caption align="bottom">
                <span>
                <i class=" fas fa-info-circle text-dark"></i>
                <i>Ceci est la liste des membres des équipes que vous avez créées ou dont vous faites partie. <br></i>
                <b><small>Si vous n'avez pas encore d'équipe, veuillez en créer une <a href="teams.php?team_add_new">ici</a></small></b>
                </span>
                <span class=" float-end">
                <form action="tasks.php" method="post">
                    <div class="form-control btn-group">
                        <input type="hidden" name="task_add_members" value="<?= $taskID ?>">
                        <label for="guest" class="form-label">Inviter par e-mail :</label>
                        <div class="input-group">
                            <input type="email" name="guest_email" class="form-control" required>
                            <button type="submit" name="invite_member" class="btn btn-lg btn-primary"><i class="fas fa-user-plus"></i></button>
                        </div>
                    </div>
                </form>
                </span>
            </caption>
        </table>
        
      </div>