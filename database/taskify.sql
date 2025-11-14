-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 20 juil. 2023 à 03:03
-- Version du serveur : 10.4.21-MariaDB
-- Version de PHP : 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `taskify`
--

-- --------------------------------------------------------

--
-- Structure de la table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `comment_date` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `type` enum('update','comment','deadline') COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `notification_views`
--

CREATE TABLE `notification_views` (
  `id` int(11) NOT NULL,
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `seen` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `designation` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` date NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('En attente','En cours','Terminée','Suspendue') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'En attente',
  `creator_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_required` int(1) NOT NULL DEFAULT 0,
  `text_required` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tasks`
--

INSERT INTO `tasks` (`id`, `designation`, `description`, `created_by`, `created_at`, `start_date`, `end_date`, `status`, `creator_file`, `file_required`, `text_required`) VALUES
(1, 'SysAdmin', 'SysAdmin Task1 ', 1, '2023-07-16', '2023-07-16', '2023-09-15', 'En cours', NULL, 0, 1),
(2, 'DevOps tâche1', 'Tâche1 pour les DevOps !', 2, '2023-07-20', '2023-07-13', '2023-09-21', 'En cours', NULL, 0, 1);

-- --------------------------------------------------------

--
-- Structure de la table `tasks_invitations`
--

CREATE TABLE `tasks_invitations` (
  `id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `task_assignments_users`
--

CREATE TABLE `task_assignments_users` (
  `task_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `state` int(1) NOT NULL DEFAULT 0,
  `member_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `member_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','guest') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guest'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `task_assignments_users`
--

INSERT INTO `task_assignments_users` (`task_id`, `user_id`, `state`, `member_file`, `member_text`, `role`) VALUES
(1, 1, 0, NULL, NULL, 'admin'),
(2, 2, 0, NULL, NULL, 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `teams`
--

CREATE TABLE `teams` (
  `id` int(11) NOT NULL,
  `team_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `teams`
--

INSERT INTO `teams` (`id`, `team_name`, `description`, `created_by`) VALUES
(1, 'Équipe de user1', 'Cette équipe a été créée par défaut pour l\'utilisateur user1.', 1),
(2, 'Équipe de user2', 'Cette équipe a été créée par défaut pour l\'utilisateur user2.', 2);

-- --------------------------------------------------------

--
-- Structure de la table `teams_invitations`
--

CREATE TABLE `teams_invitations` (
  `id` int(11) NOT NULL,
  `team_id` int(11) NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `team_members`
--

CREATE TABLE `team_members` (
  `team_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('admin','guest') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guest'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `team_members`
--

INSERT INTO `team_members` (`team_id`, `user_id`, `role`) VALUES
(1, 1, 'guest'),
(2, 2, 'guest');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birthday` date DEFAULT NULL,
  `country` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `job` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activation_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `birthday`, `country`, `city`, `job`, `picture`, `activation_code`, `status`) VALUES
(1, 'Aliou Mbengue', 'user1@example.com', '$2y$12$Ie1zUTD8AQi6/xgrcJq07eWPsbfFyqlzcEodIEetrYRaNSwLBUAeS', '1996-11-14', 'Sénégal', 'Dakar', 'Informatique', 'profile-1.jpg', NULL, 1),
(2, 'User2', 'user2@example.com', '$2y$12$gfjOFT9V9fgg0PNEpocdwuRNmInx8pvqLwqAQ/m.14OZogVpQKSsG', '1999-07-30', 'Sénégal', 'Pikine', 'Cuisinier', 'profile-2.png', NULL, 1),
(3, 'user3', 'user3@example.com', '$2y$12$XbgINuJ/DqX9j4oSaWsKN.Ij8EqLPwvKog/Sa7Jz4WiI3yrbmYKSa', NULL, NULL, NULL, NULL, NULL, NULL, 1),
(4, 'user4', 'user4@example.com', '$2y$12$WHUn89zsHHs6CsbCmd6Sze4bksUHQJ5L5QJRUnnAhWHjRbG7PSHSS', NULL, NULL, NULL, NULL, NULL, NULL, 1),
(5, 'user5', 'user5@example.com', '$2y$12$AP3K7iA/acPPaz8MoQwX7./gXJcCzWkmsBG0Lw6g/bkI/jBFeZc4K', NULL, NULL, NULL, NULL, NULL, NULL, 1),
(6, 'user6', 'user6@example.com', '$2y$12$eXimQ13xi3p946XWZnv9D.Q/QqDkeHbKw4e8DoPO7ASGMq7hpEhN.', NULL, NULL, NULL, NULL, NULL, NULL, 1),
(7, 'user7', 'user7@example.com', '$2y$12$RSwIFUM/4PvvqtLlfaz13emxzD5v0N3C3jH/Rl1OoEeYMNTsQ2/Sm', NULL, NULL, NULL, NULL, NULL, NULL, 1),
(8, 'user8', 'user8@example.com', '$2y$12$c0XR.QNkOKARmPKB9zKn1.6G9tfurm6mQVc62rJckBnOvh0EwGgBm', NULL, NULL, NULL, NULL, NULL, NULL, 1),
(9, 'user9', 'user9@example.com', '$2y$12$gVsTvpaB/Tk/0jOoxF2pY.PVwIf2tzLRQ2pTO6/L8gYDfBq9M.ldO', NULL, NULL, NULL, NULL, NULL, NULL, 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `task_id` (`task_id`);

--
-- Index pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `task_id` (`task_id`);

--
-- Index pour la table `notification_views`
--
ALTER TABLE `notification_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `notification_id` (`notification_id`);

--
-- Index pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Index pour la table `tasks_invitations`
--
ALTER TABLE `tasks_invitations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `task_id` (`task_id`);

--
-- Index pour la table `task_assignments_users`
--
ALTER TABLE `task_assignments_users`
  ADD PRIMARY KEY (`task_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Index pour la table `teams_invitations`
--
ALTER TABLE `teams_invitations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `team_id` (`team_id`);

--
-- Index pour la table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`team_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `notification_views`
--
ALTER TABLE `notification_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `tasks_invitations`
--
ALTER TABLE `tasks_invitations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `teams_invitations`
--
ALTER TABLE `teams_invitations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `notification_views`
--
ALTER TABLE `notification_views`
  ADD CONSTRAINT `notification_views_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notification_views_ibfk_2` FOREIGN KEY (`notification_id`) REFERENCES `notifications` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `tasks_invitations`
--
ALTER TABLE `tasks_invitations`
  ADD CONSTRAINT `tasks_invitations_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `task_assignments_users`
--
ALTER TABLE `task_assignments_users`
  ADD CONSTRAINT `task_assignments_users_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `task_assignments_users_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `teams_invitations`
--
ALTER TABLE `teams_invitations`
  ADD CONSTRAINT `teams_invitations_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `team_members`
--
ALTER TABLE `team_members`
  ADD CONSTRAINT `team_members_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `team_members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
