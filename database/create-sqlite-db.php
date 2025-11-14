<?php 
// BD SQLite
$bdd = new PDO('sqlite:' . __DIR__ . '/taskify.db');

// Création de la table "users"
$bdd->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    birthday DATE,
    country TEXT,
    city TEXT,
    job TEXT,
    picture TEXT,
    activation_code TEXT,
    status INTEGER NOT NULL DEFAULT 0
)");

// Création de la table "teams"
$bdd->exec("CREATE TABLE IF NOT EXISTS teams (
    id INTEGER PRIMARY KEY,
    team_name TEXT NOT NULL,
    description TEXT NOT NULL,
    created_by INTEGER NOT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)
)");

// Création de la table "team_members"
$bdd->exec("CREATE TABLE IF NOT EXISTS team_members (
    team_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    role TEXT NOT NULL DEFAULT 'guest',
    PRIMARY KEY (team_id, user_id),
    FOREIGN KEY (team_id) REFERENCES teams(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

// Création de la table "tasks"
$bdd->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY,
    designation TEXT NOT NULL,
    description TEXT NOT NULL,
    created_by INTEGER NOT NULL,
    created_at DATE NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE DEFAULT NULL,
    status TEXT NOT NULL DEFAULT 'En attente',
    creator_file TEXT,
    file_required INTEGER NOT NULL DEFAULT 0,
    text_required INTEGER NOT NULL DEFAULT 0,
    FOREIGN KEY (created_by) REFERENCES users(id)
)");

// Création de la table de liaison "task_assignments_users"
$bdd->exec("CREATE TABLE IF NOT EXISTS task_assignments_users (
    task_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    state INTEGER NOT NULL DEFAULT 0,
    member_file TEXT,
    member_text TEXT,
    role TEXT NOT NULL DEFAULT 'guest',
    PRIMARY KEY (task_id, user_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

// Création de la table "comments"
$bdd->exec("CREATE TABLE IF NOT EXISTS comments (
    id INTEGER PRIMARY KEY,
    comment TEXT NOT NULL,
    comment_date DATETIME NOT NULL,
    user_id INTEGER NOT NULL,
    task_id INTEGER NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (task_id) REFERENCES tasks(id)
)");

// Création de la table "tasks_invitations"
$bdd->exec("CREATE TABLE IF NOT EXISTS tasks_invitations (
    id INTEGER PRIMARY KEY,
    task_id INTEGER NOT NULL,
    email TEXT NOT NULL,
    FOREIGN KEY (task_id) REFERENCES tasks(id)
)");

// Création de la table "teams_invitations"
$bdd->exec("CREATE TABLE IF NOT EXISTS teams_invitations (
    id INTEGER PRIMARY KEY,
    team_id INTEGER NOT NULL,
    email TEXT NOT NULL,
    FOREIGN KEY (team_id) REFERENCES teams(id)
)");

// Création de la table "notifications"
$bdd->exec("CREATE TABLE IF NOT EXISTS  notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    created_by INTEGER NOT NULL,
    task_id INTEGER NOT NULL,
    type TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (task_id) REFERENCES tasks(id)
)");

// Création de la table "notifications_views"
$bdd->exec("CREATE TABLE IF NOT EXISTS  notification_views (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    notification_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    seen INTEGER DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (notification_id) REFERENCES notifications(id)
)");

echo "Tables créées avec succès !" . PHP_EOL;


?>