<?php
// Activer Session 
session_start();
// Déjà connecté
if (isset($_SESSION["user_id"])) {
  header('Location: index.php');
}

// Importations des élément de configuration, paramètrage et vérification
require_once(__DIR__."/assets/imports.php");
require_once(__DIR__."/includes/functions.php");
require_once(__DIR__."/includes/sessions.php");

?>

<?php
// vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // récupérer l'adresse e-mail saisie dans le formulaire
  $email = $_POST['email'];

  // vérifier si l'e-mail existe dans la base de données
  $getMsg = user_forgot_password($bdd, $email, $app, true);
    // afficher un message de succès pour indiquer que l'e-mail de réinitialisation a été envoyé
    if ($getMsg) {
        $error = $getMsg;
    }else {
        $success = 'Un e-mail de réinitialisation de mot de passe a été envoyé à l\'adresse ' . $email . '.';
    }

}


// inclure les fichiers de configuration et les fonctions utilisateur
require_once(__DIR__."/includes/header.php");
?>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card mt-5">
        <div class="card-body">
        <?php if (isset($error)): ?>
          <div class="alert alert-danger" role="alert"><span class="fas fa-warning"></span><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if (isset($success)): ?>
          <div class="alert alert-success" role="alert"><span class="fas fa-universal-access"></span><?php echo $success; ?></div>
        <?php endif; ?>
        <div class="text-right">
            <a href="login.php" class="link link-success">Retour vers la page de connexion</a>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<?php require_once(__DIR__."/includes/footer.php"); ?>