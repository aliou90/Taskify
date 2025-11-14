<?php 
if (isset($_GET['team_add_members'])) {
    $teamID = $_GET['team_add_members'];
}else if (isset($_POST['team_add_members'])) {
    $teamID = $_POST['team_add_members'];
    
    // AJOUTER MEMBRE D'ÉQUIPE
    if (isset($_POST['add_member'])) {
        $memberID = $_POST['member_id'];
        team_add_member($bdd, $teamID, $memberID);
    }


    // SUPPRIMER MEMBRE D'ÉQUIPE
    if (isset($_POST['del_member'])) {
        $memberID = $_POST['member_id'];
        team_del_member($bdd, $teamID, $memberID);
    }

    // CHANGER RÖLE DANS L'ÉQUIPE
    if (isset($_POST['role'])) {
        $memberID = $_POST['member_id'];
        $role = $_POST['role'];
        team_change_member_role($bdd, $role, $memberID, $teamID);
    }

    // INVITER UN MEMBRE
    if (isset($_POST['invite_member'])) {
        $memberEmail = $_POST['guest_email'];
        if(!filter_var($memberEmail, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['info'] = 'L\'email n\'est pas valide.';
        }else {
            $res = team_invitation($bdd, $memberEmail, $teamID, $app, $name);   
        }
        if (isset($res) && $res == 1) {            
            // Nouveau message
            $_SESSION['info'] = "L'utilisateur " . $memberEmail . " a été ajouté à votre équipe succès. !";
        }else if (isset($res) && $res == 2) {
            // Nouveau message
            $_SESSION['info'] = "Un email d'invitation a été envoyé à " . $memberEmail;        
        }else if ( isset($res) && $res == 0) {
            // Nouveau message
            $_SESSION['info'] = "Une erreur s'st produite. Veuillez réessayer s'il vous plaît."; 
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
}

?>

<div class="modal-body">
        <!-- Contenu du modal -->
        <table class="table table-hover table-responsive">
            <?php $team = team_get_by_id($bdd, $teamID )?>
            <caption class="text-center" align="top">
                <a href="teams.php?team_add_members=<?= $teamID ?>" class=" text-decoration-none">
                    <h3><?= $team['team_name'] . ' : Gestion des membres' ?></h3>
                </a>
                <div class="mt-3"><u><b>Description</b></u> : <?= $team['description'] ?></div>
                <div class="mt-2">
                    <u><b>Créé par</b></u> : <?= $team['name'] ?> 
                </div>
                
            </caption>

          <thead class=" bg-dark text-light">
            <tr>
              <th scope="col">Nom</th>
              <th scope="col">Email</th>
              <th scope="col">Ajouter / Supprimer un membre</th>
              <th scope="col">Définir rôle</th>
            </tr>
          </thead>
          <tbody>
           <!-- Affichage des membres -->
            <?php $team_members = user_get_all_my_contacts($bdd, $user_id ); ?>
            <?php $this_members = team_this_members($bdd, $teamID); ?>

            <?php // Membres de cette équipe  
            foreach ($this_members as $member): ?>
                <tr>
                    <td>
                        <?= $member['name'] ?>
                    </td>
                    <td>
                        <?= $member['email'] ?>
                    </td>
                    <td class="d-d-grid ">
                    <form action="teams.php" method="post">
                            <input type="hidden" name="team_add_members" value="<?= $teamID ?>">
                            <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                        <?php if ($member['id'] == $team['created_by']): ?>
                            <span class="badge bg-success text-dark"><?= 'Créateur' ?></span>
                        <?php elseif ( $member['id'] != $team['created_by'] && $member['id'] == $user_id ): ?>
                            <span class="badge bg-light text-dark"><?= 'Vous ' ?></span>
                        <?php else: ?>
                            <button type="submit" name="del_member" class="btn btn-lg-danger text-black-50"><i class="fas fa-trash "></i> Supprimer</button>
                        <?php endif ?>
                    </form>
                    </td>
                    <td> 
                        <?php if ($team['created_by'] == $member['id']): ?>
                            <span class="badge bg-success text-dark"><?= 'Admin' ?></span> 
                        <?php elseif ($member['id'] != $team['created_by'] && $member['role'] == "admin" && $team['created_by'] != $user_id ): ?>
                            <span class="badge bg-light text-dark"><?= 'Admin ' ?></span>          
                        <?php else: ?>
                            <form action="teams.php" method="post">
                                <div class="form-group d-grid">                        
                                    <input type="hidden" name="team_add_members" value="<?= $teamID ?>">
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

            <?php // Membres de tous mes équipes 
            foreach ($team_members as $member): ?>
                <?php if (!in_array($member['id'], array_column($this_members, 'id'))): ?>
                <tr>
                    <td>
                        <?= $member['name'] ?>
                    </td>
                    <td>
                        <?= $member['email'] ?>
                    </td>
                    <td class="d-d-grid ">
                    <form action="teams.php" method="post">
                        <input type="hidden" name="team_add_members" value="<?= $teamID ?>">
                        <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                        <button type="submit" name="add_member" class="btn btn-lg-primary text-black-50"><i class="fas fa-add"></i> Ajouter</button>
                    </form>
                    </td>
                    <td> 
                    </td>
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
                <form action="teams.php" method="post">
                    <div class="form-control btn-group">
                        <input type="hidden" name="team_add_members" value="<?= $teamID ?>">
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