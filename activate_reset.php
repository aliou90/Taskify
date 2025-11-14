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

// Gestion des requêtes du formulaire
if (isset($_GET["reset_code"]) || ( isset($_POST["reset_code"]) && !isset($_POST["confirm_password"])) ) {
    if (isset($_GET["reset_code"])) {
      $activation_code = $_GET['reset_code'];
    }else if (isset($_POST["reset_code"])) {
      $activation_code = $_POST['reset_code'];
    }
    $user = user_check_activation_code($bdd, $activation_code);  
    if ($user) {
      $email = $user['email'];
    }
    
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier si les champs ont été soumis avec des valeurs non vides
    if (!empty($_POST['email']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
  
        // Récupérer les valeurs soumises
        $email = $_POST['email'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        $activation_code =  $_POST['reset_code'];
  
        // Appeler la fonction pour mettre à jour le mot de passe
        $errors = user_update_password($bdd, $email, $new_password, $confirm_password);
        if ($errors) {
          $error = $errors;
        }else {
          $success = "<p>Votre compte a été mis à jour avec succès!  <a href='login.php' class='btn btn-outline-success' role='button'>Se connecter</a></p>";
        }
    } else {
    $error = "Veuillez renseigner les chanmps";
  }
}else {
    header("location: index.php");
}


// Entête de page
require_once(__DIR__."/includes/header.php");

?>

<div class="container mt-3">
  <div class="row justify-content-center">
    <div class="col-md-6">
<?php
if (isset($email)):
  // Formulaire de modification de mot de passe
  echo "<div class='alert alert-success text-center'><h4>Créez un nouveau mot de passe</h4></div>";

?>
<?php if (isset($error)): ?>
      <div class="alert alert-danger" role="alert"><span class="fas fa-warning"></span><?php echo $error; ?></div>
      <?php endif; ?>
<?php if (isset($success)): ?>
      <div class="alert alert-success" role="alert"><span class="fas fa-universal-access"></span><?php echo $success; ?></div>
       
<?php else: ?>
    <form method="POST" action="activate_reset.php">
        <div class="mb-3">
        <label for="newPassword" class="form-label">Nouveau mot de passe</label>
        <input type="password" class="form-control" id="newPassword" name="new_password" required>
        </div>
        <div class="mb-3">
        <label for="confirmPassword" class="form-label">Confirmer le nouveau mot de passe</label>
        <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
        <input type="hidden" name="email" value="<?= $email; ?>">
        <input type="hidden" name="reset_code" value="<?= $activation_code; ?>">
        </div>
        <div class="d-grid">
        <button type="submit" class="btn btn-primary">Mettre à jour le mot de passe</button>
        </div>
    </form>
    <?php endif; ?>
    </div>
  </div>
</div>

<?php else: ?>
    <div class='container alert alert-danger text-center'>
        <p><h5>Le code d'activation est invalide ou votre compte a déjà été activé.</h5></p>
    </div>
<?php endif; ?>