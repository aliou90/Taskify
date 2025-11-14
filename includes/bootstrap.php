<?php
/* -----------------------------------------------------*/
        // VÉRIFICATION ET MISE À JOUR DES DONNÉES
/*-------------------------------------------------------*/

// Recupération des informations complètes de l'utilisateur
$user = user_search_by_id($bdd, $user_id);
$email = $user['email'];
$birthday = $user['birthday'];
$country = $user['country'];
$city = $user['city'];
$job = $user['job'];
$picture = $user['picture'];

// Mise à jour des status des tâches 
tasks_status_update($bdd);

// Revérification des tâches non accomplies
task_verify_member_state($bdd);  
// Création d'une équipe par défaut pour l'utilisateur connecté
user_default_team($bdd, $user_id, $name);
// Rejoindre les invitations en attente
join_team($bdd, $email, $user_id);
join_task($bdd, $email, $user_id);

// Recupérer les notifications
user_set_notifications($bdd, $user_id);



?>