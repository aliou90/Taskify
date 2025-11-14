<?php
// Activer Session 
session_start();
// Importations des élément de configuration, paramètrage et vérification
require_once(__DIR__."/assets/imports.php");
require_once(__DIR__."/includes/functions.php");
require_once(__DIR__."/includes/sessions.php");

// inclure les fichiers de configuration et les fonctions utilisateur
require_once(__DIR__."/includes/header.php");
?>

<style>
  .card-img-custom {
    height: 200px;
    object-fit: cover;
  }
</style>

    <main class="container py-5">
        <h1 class="text-center">Taskify! Super application de gestion de tâches</h1>
        <p class="lead text-center">Bienvenue ! Organisez votre travail efficacement.</p>

        <section id="features" class="my-5">
            <h2 class="text-center mb-4">Fonctionnalités principales</h2>
                <div class="row">
                <div class="col-md-4">
                    <div class="card text-center">
                    <img src="assets/images/logos/taskify2.png" class="card-img-top card-img-custom" alt="Gestion des tâches">
                    <div class="card-body">
                        <h3 class="card-title">Gestion des tâches</h3>
                        <p class="card-text">Créez, organisez et suivez vos tâches facilement. Affectez des membres, définissez des priorités et des échéances.</p>
                    </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                    <img src="assets/images/logos/collaboration.png" class="card-img-top card-img-custom" alt="Collaboration">
                    <div class="card-body">
                        <h3 class="card-title">Collaboration</h3>
                        <p class="card-text">Travaillez en équipe sur les tâches. Invitez vos collègues, partagez des commentaires et des fichiers, suivez les progrès.</p>
                    </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                    <img src="assets/images/logos/notifications.gif" class="card-img-top card-img-custom" alt="Notifications">
                    <div class="card-body">
                        <h3 class="card-title">Notifications</h3>
                        <p class="card-text">Restez informé(e) en temps réel. Recevez des notifications sur les mises à jour de tâches, les commentaires et les échéances.</p>
                    </div>
                    </div>
                </div>
                </div>

        </section>

        <section id="cta" class="text-center">
            <?php if(isset($_SESSION['user_id'])): ?>
                <h2>Vous êtes connectés !</h2>
                <p>Rejoignez votre compte pour profiter de toutes les fonctionnalités de notre application.</p>
                <a href="profile.php" class="btn btn-primary">Rejoindre</a>
            <?php else: ?>
                <h2>Prêt à commencer ?</h2>
                <p>Inscrivez-vous dès maintenant pour profiter de toutes les fonctionnalités de notre application.</p>
                <a href="signup.php" class="btn btn-primary">Inscription</a>
            <?php endif ?>
        </section>
    </main>




<?php require_once(__DIR__."/includes/footer.php"); ?>




