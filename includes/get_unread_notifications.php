<?php
// Inclure les fichiers nécessaires et initialiser la connexion à la base de données

// Récupérer le nombre de notifications non lues
$unreadNotifications = user_count_unread_notifications($bdd, $user_id);

// Créer un tableau associatif pour la réponse JSON
$response = array('unreadNotifications' => $unreadNotifications);

// Convertir la réponse en format JSON
$jsonResponse = json_encode($response);

// Envoyer la réponse JSON
header('Content-Type: application/json');
echo $jsonResponse;
?>
