<?php
if (isset($_POST['team_show_members'])) {
    $teamID = $_POST['team_show_members'];
} 
else if (isset($_GET['team_show_members'])) {
    $teamID = $_GET['team_show_members'];
}

?>

<div class="modal-body">
<!-- Contenu du modal -->
<table class="table table-hover">
    <?php $team = team_get_by_id($bdd, $teamID)?>
    <caption class="text-center" align="top">
        <a href="teams.php?team_show_members=<?= $teamID ?>" class=" text-decoration-none">
            <h3><?= $team['team_name'] . " : Vue des Membres " ?></h3>
        </a>
        <div class="mt-3"><u><b>Description</b></u> : <?= $team['description'] ?></div>
        <div class="mt-2">
            <u><b>Créé par</b></u> : <?= $team['name'] ?> 
        </div>
    </caption>
    <?php 
    // AFFICHAGE DES MEMBRE
        if (isset($_GET['team_show_members'])) {

            // Rôle de l'utilisateur connecté dans cette tâche
            $my_role = team_get_my_role($bdd, $user_id, $teamID);
    ?>
    <thead class=" bg-dark text-white">
    <tr>
        <th scope="col">Nom</th>
        <th scope="col">Email</th>
        <th scope="col">Rôle</th>
        <th scope="col" class=" bg-secondary text-center">Voir</th>
    </tr>
    </thead>
    <tbody>
    <!-- Affichage de membres -->
    <?php $members = team_show_members($bdd, $teamID) ?>
        <?php foreach ($members as  $member): ?>
            <tr>
                <td>
                    <?= $member['name']?>
                </td>
                <td>
                    <?= $member['email']?>
                </td>
                <td>
                <?php if ($member['id'] == $team['created_by'] ) : ?>
                    <span class="badge badge-lg-success text-black-50"><i class="fas fa-user-shield"></i> Créateur</span>
                <?php elseif ($member['id'] != $team['created_by'] && $member['role'] === "admin"): ?>
                    <span class="badge badge-lg-success text-black-50"><i class="fas fa-user-shield"></i> Admin</span>
                <?php else: ?>
                    <span class="badge badge-lg-light text-dark"><i class="fas fa-user"></i> Invité</span>
                <?php endif ?>
                </td>

                <td>
                    <div class="d-grid justify-content-center">
                    <div class="btn-group" role="group">
                        <form action="teams.php" method="post">
                            <input type="hidden" name="member_id" value="<?= $member['id']  ?>">
                            <button type="submit"  name="team_show_members" value="<?= $teamID?>" class=" btn btn-outline-primary  btn-sm" >
                                <i class=" fas fa-eye "></i> Voir 
                            </button>                                    
                        </form>
                    </div>
                    </div>
                </td>
            </tr>   
        <?php endforeach ?>
    </tbody>
<?php 
}
// AFFICHAGE RÉPONSE D'UN MEMBRE
if (isset($_POST['team_show_members'])) {
    if (isset($_POST['member_id'])) {
        $memberID = $_POST['member_id'];
        $member = user_search_by_id($bdd, $memberID);
        ?>
        <tbody>
            <tr>
                <td>
                <div class="card text-center">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title"><i class="fas fa-user"></i> Profil utilisateur</h5>
                    </div>
                    <div class="card-body">
                        <img src="https://via.placeholder.com/150" class="img-thumbnail mb-3" alt="Photo de profil">
                        <h6><?= $member['name'] ?></h6>
                        <div class="profile-info">
                            <div>
                                <strong>Adresse e-mail:</strong>
                                <span><?= $member['email'] ?></span>
                            </div>
                            <div>
                                <strong>Pays:</strong>
                                <span><?= $member['country'] ?></span>
                            </div>
                            <div>
                                <strong>Ville:</strong>
                                <span><?= $member['city'] ?></span>
                            </div>
                            <div>
                                <strong>Profession:</strong>
                                <span><?= $member['job'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                </td>
            </tr>
        </tbody>
        <?php
            
        
    }
}
?>
</table>
</div>