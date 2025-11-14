<?php if(isset($user_id)) { ?>
<?php
// Récupérer le nombre de notifications non lues
$unreadNotificationsNumber = user_count_unread_notifications($bdd, $user_id);
// Récupérer les notifications non lues
$unreadNotifications = user_get_unread_notifications($bdd, $user_id);
?>
<?php } ?>

<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Taskify</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#myNavbar" aria-controls="myNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php"><i class="fas fa-home"></i> Accueil</a>
        </li>
        <?php if(isset($user_id)) { ?>
            <li class="nav-item">
            <a class="nav-link" href="tasks.php"><i class="fas fa-tasks"></i> Tâches</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="teams.php"><i class="fas fa-users"></i> Équipes</a>
            </li>
        <?php } ?>
        </ul>
        <ul class="navbar-nav ml-auto">
          <?php if(isset($user_id)) { ?>
            <li class="nav-item">
              <a class="nav-link" class="nav-link" data-bs-toggle="modal" href="#notificationsModal">
                <span class="fas fa-bell"></span> Notifications
                <?php if ($unreadNotificationsNumber > 0) : ?>
                  <sup><span class="badge bg-danger" id="unreadNotifications"><?php echo $unreadNotificationsNumber; ?></span></sup>
                <?php endif; ?>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="profile.php"><span class="fas fa-user"></span> Mon Compte</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php"><span class="fas fa-sign-out-alt"></span> Déconnexion</a>
            </li>
          <?php } else { ?>
            <li class="nav-item">
              <a class="nav-link" href="signup.php"><span class="fas fa-user-plus"></span> S'inscrire</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php"><span class="fas fa-sign-in-alt"></span> Connexion</a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </nav>
</header>


  <!-- Modal de notifications -->
  <div class="modal fade" id="notificationsModal" tabindex="-1" aria-labelledby="notificationsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="notificationsModalLabel">Notifications</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if(isset($user_id)) { ?>
            <?php if ($unreadNotifications > 0) : ?>
              <ul class="list-group">
                <?php foreach ($unreadNotifications as $notification) : ?>
                  <li class="list-group-item">
                    <?php echo $notification['message']; ?>
                    <?php echo "<a href= 'tasks.php?task_show_members=". $notification['task_id'] ."'> Voir </a>"; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else : ?>
              <p>Aucune notification non lue.</p>
            <?php endif; ?>
          <?php } ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
        </div>
      </div>
    </div>
  </div>
