<?php 
require_once("config.php");

// Création de la table "users"
$bdd->exec("CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `email` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `birthday` DATE,
    `country` VARCHAR(50),
    `city` VARCHAR(50),
    `job` VARCHAR(150),
    `picture` VARCHAR(20),
    `activation_code` VARCHAR(255),
    `status` INT(1) NOT NULL DEFAULT '0',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


// Création de la table "teams"
$bdd->exec("CREATE TABLE IF NOT EXISTS `teams` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `team_name` VARCHAR(50) NOT NULL,
    `description` TEXT NOT NULL,
    `created_by` INT(11) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$bdd->exec("CREATE TABLE IF NOT EXISTS `team_members` (
    `team_id` INT(11) NOT NULL,
    `user_id` INT(11) NOT NULL,
    `role` ENUM('admin', 'guest') NOT NULL DEFAULT 'guest',
    PRIMARY KEY (`team_id`, `user_id`),
    FOREIGN KEY (`team_id`) REFERENCES `teams`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


// Création de la table "tasks"
$bdd->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INT(11) NOT NULL AUTO_INCREMENT,
    `designation` VARCHAR(80) NOT NULL,
    `description` TEXT NOT NULL,
    `created_by` INT(11) NOT NULL,
    `created_at` DATE NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE DEFAULT NULL,
    `status` ENUM('En attente' ,'En cours', 'Terminée', 'Suspendue') NOT NULL DEFAULT 'En attente',
    `creator_file` VARCHAR(255),
    `file_required` INT(1) NOT NULL DEFAULT '0',
    `text_required` INT(1) NOT NULL DEFAULT '0',
    PRIMARY KEY (id),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


// Création de la table de liaison "task_assignments_users"
$bdd->exec("CREATE TABLE IF NOT EXISTS task_assignments_users (
    `task_id` INT(11) NOT NULL,
    `user_id` INT(11) NOT NULL,
    `state` INT(1) NOT NULL DEFAULT '0',
    `member_file` VARCHAR(255),
    `member_text` VARCHAR(255),
    `role` ENUM('admin', 'guest') NOT NULL DEFAULT 'guest',
    PRIMARY KEY (task_id, user_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


// Création de la table "comments"
$bdd->exec("CREATE TABLE IF NOT EXISTS `comments` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `comment` TEXT NOT NULL,
    `comment_date` DATETIME NOT NULL,
    `user_id` INT(11) NOT NULL,
    `task_id` INT(11) NOT NULL,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`task_id`) REFERENCES `tasks`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Création de la table "tasks_invitations"
$bdd->exec("CREATE TABLE IF NOT EXISTS tasks_invitations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    task_id INT(11) NOT NULL,
    email VARCHAR(50) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Création de la table "teams_invitations"
$bdd->exec("CREATE TABLE IF NOT EXISTS teams_invitations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    team_id INT(11) NOT NULL,
    email VARCHAR(50) NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Création de la table "notifications"
$bdd->exec("CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    created_by INT NOT NULL,
    task_id INT NOT NULL,
    type ENUM('update', 'comment', 'deadline') NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");


// Création de la table "notifications_views"
$bdd->exec("CREATE TABLE notification_views (
    id INT PRIMARY KEY AUTO_INCREMENT,
    notification_id INT NOT NULL,
    user_id INT NOT NULL,
    seen BOOLEAN DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (notification_id) REFERENCES notifications(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

echo "Tables créées avec succès !".PHP_EOL;

?>