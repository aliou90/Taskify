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
// Gestion de la requête du formulaire
if($_SERVER['REQUEST_METHOD'] == 'GET') {
    $result = user_send_confirmation_email($_SESSION['subscriber_email'], $_SESSION['activation_code'], $app);
    if (!$result) {
        $error = "Erreur lors de l'envoi du message de confirmation.\n Veuillez réessayer plut tard.";
    }
}

// inclure les fichiers de configuration et les fonctions utilisateur
require_once(__DIR__."/includes/header.php");
?>
<?php if (!isset($error)): ?>
<?php if (isset($_SESSION["subscriber_email"])):?>
    <div class="alert alert-success text-center">
        <h3>Votre compte a été créé avec succès.</h3>
        <p> Nous vous avons envoyé un message de confirmation sur votre addresse email.
            Veuillez cliquer sur le lien d'activation pour activer votre compte. 
        </p>
        <br>
            <span class="alert alert-info">Vous n'avez pas reçu l'email de confimation ? </span>
            <br><br><br>
            <p class="link-group">Vérifiez dans vos SPAM ou 
            <a href="resend_confirmation_email.php" role="button" type="button" class="btn btn-outline-primary">Renvoyez un email de confirmation</a>
            </p>
        </p>
    </div>
<?php endif?>
<?php endif?>


<?php require_once(__DIR__."/includes/footer.php"); ?>
