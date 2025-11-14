<?php
// Inclure la configuration de la base de données et les fonctions
require_once "database/config.php";

// Vérifier si l'ID de l'utilisateur est fourni via la requête Ajax
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    // Récupération des tâches de l'utilisateur
    $tasks = user_get_tasks($bdd, $user_id);

    // Envoyer les tâches au format JSON
    echo json_encode($tasks);
}

// Fonction pour récupérer les tâches de l'utilisateur
function user_get_tasks($bdd, $id) {
    $stmt = $bdd->prepare("SELECT tasks.id, tasks.description, tasks.created_by, tasks.created_at, tasks.status, tasks.start_date, tasks.end_date, users.name as created_by
                            FROM tasks
                            LEFT JOIN task_assignments_users ON tasks.id = task_assignments_users.task_id
                            LEFT JOIN task_assignments_teams ON tasks.id = task_assignments_teams.task_id
                            LEFT JOIN users ON tasks.created_by = users.id
                            WHERE task_assignments_users.user_id = ?
                            OR task_assignments_teams.team_id IN (
                                SELECT team_id FROM team_members WHERE user_id = ?
                            )
                            GROUP BY tasks.id");
    $stmt->execute([$id, $id]);
    $tasks = $stmt->fetchAll();
    return $tasks;
}
