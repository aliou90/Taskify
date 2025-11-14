<?php
if (!empty($_POST['email']) && !empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {

    // Récupérer les valeurs soumises
    $email = $_POST['email'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $activation_code =  $_POST['reset_code'];
  
    // Appeler la fonction pour mettre à jour le mot de passe
    $errors = user_update_password($bdd, $email, $new_password, $confirm_password);
    if ($errors) {
      // Renvoyer les erreurs en JSON
      header('Content-Type: application/json');
      echo json_encode(array('error' => $errors));
    } else {
      // Renvoyer le message de succès en JSON
      header('Content-Type: application/json');
      echo json_encode(array('success' => 'Votre compte a été mis à jour avec succès!'));
    }
  } else {
    //
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Veuillez renseigner tous les champs'));
}  