<?php 
// SUPPRIMER UNE ÉQUIPE
// Vérifier si le formulaire de suppression a été soumis
if (isset($_POST['delete'])) {
    // Vérifier si l'ID de l'équipe a été fourni
    if (isset($_POST['team_id'])) {
        $team_id = $_POST['team_id'];
  
        // Appeler la fonction team_delete pour supprimer l'équipe
        team_delete($bdd, $team_id);
  
        // Activation de la session
        if (session_status() == PHP_SESSION_NONE) {
          session_start();
        }
        // Nouveau message de succès à afficher dans tasks.php
        $_SESSION['info'] = "L'équipe a été supprimée avec succès. !";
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
<form action="teams.php" method="post">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Equipes</h3>
            <button type="submit" name="team_add_new" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Créer une équipe</button>
        </div>
      </form>
      <form action="tasks.php" method="post">
          <div class="input-group">
            <input type="search" class="form-control" placeholder="Rechercher...">
            <button class="btn btn-outline-secondary"  type="submit"><i class="fas fa-search"></i></button>
          </div>
      </form>
        <table class="table table-hover v">
            <thead class="text-center bg-dark text-white">
                <tr>
                <th scope="col">#</th>    
                <th scope="col">Nom du l'équipe</th>
                <th scope="col">Créateur</th>
                <th scope="col">Membre(s)</th>
                <th scope="col">Gestion</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $teams = user_get_teams($bdd, $user_id);
                // Code PHP pour récupérer les équipes de la base de données et les afficher dans une boucle
                foreach($teams as $team) { 
                ?>
                <tr>
                <td><?php echo $team['id'] ?></td>
                <td><?php echo $team['team_name'] ?></td>
                <td><?php echo $team['created_by'] ?></td>
                <td class=" text-center">
                    <div class="d-grid">
                        <div class="btn-group" role="group">
                            <a href="teams.php?team_show_members=<?= $team['id'] ?>" title="Voir les membres" class="btn btn-outline-primary"><i class="fas fa-eye"></i> <small>Voir</small></a>
                            <?php if ($team['role'] == "admin" || $team['created_by'] == $name): ?>
                                <a href="teams.php?team_add_members=<?= $team['id'] ?>" title="Ajouter un membre" class="btn btn-outline-primary"><i class="fas fa-add"></i> <small>Ajouter</small></a>
                            <?php endif ?>
                        </div>
                    </div>
                </td>
                <td class=" text-center">
                    <div class="d-grid">
                        <div class="btn-group" role="group">                
                        <?php if ($team['created_by'] == $name): ?>
                            <a href="teams.php?team_modify=<?= $team['id'] ?>" title="Modifier les infos" class="btn btn-primary"><i class="fas fa-edit"></i> <small>Modifier</small></a>
                            <form action="teams.php" method="post" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette équipe ? ');">
                                <input type="hidden" name="team_id" value="<?php echo $team['id']; ?>">
                                <button type="submit" name="delete" title="Supprimer l'équipe" class="btn btn-danger"><i class="fas fa-trash-alt"></i> <small>Supprimer</small></button>                
                            </form>
                        <?php endif ?>
                        </div>
                    </div>
                </td>
                
                </tr>
                <?php } ?>
            </tbody>
        </table>