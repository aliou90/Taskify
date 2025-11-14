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
// vérification de la soumission du formulaire
if($_SERVER['REQUEST_METHOD'] == 'POST') {
  // récupération des données du formulaire
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  
  // vérification de la validité des données
  $errors = [];
  if(empty($name)) {
    $errors[] = 'Le nom est obligatoire.';
  }
  if(empty($email)) {
    $errors[] = 'L\'email est obligatoire.';
  } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'L\'email n\'est pas valide.';
  }
  if(empty($password)) {
    $errors[] = 'Le mot de passe est obligatoire.';
  } elseif(strlen($password) < 6) {
    $errors[] = 'Le mot de passe doit avoir au moins 6 caractères.';
  }
  if($password !== $confirm_password) {
    $errors[] = 'Les mots de passe ne correspondent pas.';
  }
  
  // si les données sont valides, créer le compte
  if(empty($errors)) {
      // génération d'un code d'activation
      $activation_code = bin2hex(random_bytes(16));
    // code pour créer le compte
    $result = user_create_account($bdd, $name, $email, $password, $activation_code, $app);
    if (!$result) {
        $_SESSION["subscriber_email"] = $email;
        $_SESSION["subscriber_name"] = $name;
        $_SESSION['activation_code'] = $activation_code;
        header('Location: resend_confirmation_email.php');
    }else {
        $errors[] = $result;
    }

  }
}

// inclure les fichiers de configuration et les fonctions utilisateur
require_once(__DIR__."/includes/header.php");
?>

<?php
// Formulaire de connexion
include_once(__DIR__."/contents/signup-content.php");
?>





<?php require_once(__DIR__."/includes/footer.php"); ?>