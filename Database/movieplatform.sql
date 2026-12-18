-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 18 nov. 2026 à 17:51
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `movieplatform`
--
CREATE DATABASE IF NOT EXISTS movieplatform
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE movieplatform;

-- --------------------------------------------------------

--
-- Structure de la table `actors`
--

CREATE TABLE `actors` (
  `id_actors` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `actors`
--

INSERT INTO `actors` (`id_actors`, `name`) VALUES
(1, 'Tom Hanks'),
(2, 'Robin Wright'),
(3, 'Brad Pitt'),
(4, 'Shia LaBeouf'),
(5, 'Matthew McConaughey'),
(6, 'Anne Hathaway'),
(7, 'Joaquin Phoenix'),
(8, 'Robert De Niro'),
(9, 'Leonardo DiCaprio'),
(10, 'Kate Winslet'),
(11, 'Cillian Murphy'),
(12, 'Emily Blunt'),
(13, 'Miles Teller'),
(14, 'J.K. Simmons'),
(15, 'David Morse'),
(16, 'Marlon Brando'),
(17, 'Al Pacino'),
(18, 'Liam Neeson'),
(19, 'Ben Kingsley'),
(20, 'Joseph Gordon-Levitt'),
(21, 'Michael B. Jordan'),
(22, 'Hailee Steinfeld'),
(23, 'Sam Worthington'),
(24, 'Zoe Saldana'),
(25, 'Russell Crowe'),
(26, 'Amanda Seyfried'),
(27, 'Justin Timberlake'),
(28, 'Florence Pugh'),
(29, 'Sebastian Stan'),
(30, 'Matt Damon'),
(31, 'Tom Holland'),
(32, 'Dylan O\'Brien'),
(33, 'Kaya Scodelario'),
(34, 'Jason Statham'),
(35, 'Emmy Raver-Lampman'),
(36, 'Annabelle Wallis');

-- --------------------------------------------------------

--
-- Structure de la table `cart_items`
--

CREATE TABLE `cart_items` (
  `id_users` int(11) NOT NULL,
  `id_movies` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id_categories` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id_categories`, `name`) VALUES
(2, 'Action'),
(1, 'Drama');

-- --------------------------------------------------------

--
-- Structure de la table `directors`
--

CREATE TABLE `directors` (
  `id_directors` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `directors`
--

INSERT INTO `directors` (`id_directors`, `name`) VALUES
(1, 'Robert Zemeckis'),
(2, 'David Ayer'),
(3, 'Christopher Nolan'),
(4, 'Todd Phillips'),
(5, 'James Cameron'),
(6, 'Damien Chazelle'),
(7, 'Frank Darabont'),
(8, 'Francis Ford Coppola'),
(9, 'Steven Spielberg'),
(10, 'Ryan Coogler'),
(11, 'Ridley Scott'),
(12, 'Andrew Niccol'),
(13, 'Jake Schreier'),
(14, 'Wes Ball'),
(15, 'Jean-Francois Richet');

-- --------------------------------------------------------

--
-- Structure de la table `movies`
--

CREATE TABLE `movies` (
  `id_movies` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `price` decimal(7,2) NOT NULL,
  `poster` varchar(500) NOT NULL,
  `release_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `movies`
--

INSERT INTO `movies` (`id_movies`, `title`, `price`, `poster`, `release_date`) VALUES
(1, 'Forrest Gump', 7.99, 'Posters/Drame/Forrest_Gump.webp', '1994-06-23'),
(2, 'Fury', 8.99, 'Posters/Drame/Fury.webp', '2014-10-15'),
(3, 'Interstellar', 11.99, 'Posters/Drame/Interstellar.webp', '2014-11-04'),
(4, 'Joker', 9.99, 'Posters/Drame/Joker.webp', '2019-10-01'),
(5, 'Titanic', 7.99, 'Posters/Drame/Titanic.webp', '1997-12-18'),
(6, 'Oppenheimer', 12.99, 'Posters/Drame/Oppenheimer.webp', '2023-07-19'),
(7, 'Whiplash', 7.99, 'Posters/Drame/Whiplash.webp', '2014-10-10'),
(8, 'The Green Mile', 7.99, 'Posters/Drame/The_Green_Mile.webp', '1999-12-10'),
(9, 'The Godfather', 8.99, 'Posters/Drame/The_Godfather.webp', '1972-03-14'),
(10, 'Schindler\'s List', 8.99, 'Posters/Drame/Schindlers_List.webp', '1993-12-15'),
(11, 'Inception', 10.99, 'Posters/Action/Inception.webp', '2010-07-15'),
(12, 'Sinners', 12.99, 'Posters/Action/Sinners.webp', '2025-04-16'),
(13, 'Avatar', 9.99, 'Posters/Action/Avatar.webp', '2009-12-16'),
(14, 'Gladiator', 8.99, 'Posters/Action/Gladiator.webp', '2000-05-04'),
(15, 'In Time', 7.99, 'Posters/Action/In_Time.webp', '2011-10-27'),
(16, 'Thunderbolts', 12.99, 'Posters/Action/Thunderbolts.webp', '2025-04-30'),
(17, 'The Odyssey', 14.99, 'Posters/Action/The_Odyssey.webp', '2026-07-15'),
(18, 'The Maze Runner', 8.99, 'Posters/Action/The_Maze_Runner.webp', '2014-09-10'),
(19, 'The Beekeeper', 10.99, 'Posters/Action/The_Beekeeper.webp', '2024-01-08'),
(20, 'Mutiny', 13.99, 'Posters/Action/Mutiny.webp', '2026-08-19');

-- --------------------------------------------------------

--
-- Structure de la table `movie_actors`
--

CREATE TABLE `movie_actors` (
  `id_movies` int(11) NOT NULL,
  `id_actors` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `movie_actors`
--

INSERT INTO `movie_actors` (`id_movies`, `id_actors`) VALUES
(1, 1),
(1, 2),
(2, 3),
(2, 4),
(3, 5),
(3, 6),
(4, 7),
(4, 8),
(5, 9),
(5, 10),
(6, 11),
(6, 12),
(7, 13),
(7, 14),
(8, 1),
(8, 15),
(9, 16),
(9, 17),
(10, 18),
(10, 19),
(11, 9),
(11, 20),
(12, 21),
(12, 22),
(13, 23),
(13, 24),
(14, 7),
(14, 25),
(15, 26),
(15, 27),
(16, 28),
(16, 29),
(17, 30),
(17, 31),
(18, 32),
(18, 33),
(19, 34),
(19, 35),
(20, 34),
(20, 36);

-- --------------------------------------------------------

--
-- Structure de la table `movie_categories`
--

CREATE TABLE `movie_categories` (
  `id_movies` int(11) NOT NULL,
  `id_categories` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `movie_categories`
--

INSERT INTO `movie_categories` (`id_movies`, `id_categories`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2);

-- --------------------------------------------------------

--
-- Structure de la table `movie_directors`
--

CREATE TABLE `movie_directors` (
  `id_movies` int(11) NOT NULL,
  `id_directors` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `movie_directors`
--

INSERT INTO `movie_directors` (`id_movies`, `id_directors`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 3),
(7, 6),
(8, 7),
(9, 8),
(10, 9),
(11, 3),
(12, 10),
(13, 5),
(14, 11),
(15, 12),
(16, 13),
(17, 3),
(18, 14),
(19, 2),
(20, 15);

-- --------------------------------------------------------

--
-- Structure de la table `purchases`
--

CREATE TABLE `purchases` (
  `id_movies` int(11) NOT NULL,
  `id_users` int(11) NOT NULL,
  `purchase_date` datetime NOT NULL,
  `purchase_price` decimal(7,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id_users` int(11) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`id_actors`);

--
-- Index pour la table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id_users`,`id_movies`),
  ADD KEY `id_movies` (`id_movies`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id_categories`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Index pour la table `directors`
--
ALTER TABLE `directors`
  ADD PRIMARY KEY (`id_directors`);

--
-- Index pour la table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id_movies`);

--
-- Index pour la table `movie_actors`
--
ALTER TABLE `movie_actors`
  ADD PRIMARY KEY (`id_movies`,`id_actors`),
  ADD KEY `id_actors` (`id_actors`);

--
-- Index pour la table `movie_categories`
--
ALTER TABLE `movie_categories`
  ADD PRIMARY KEY (`id_movies`,`id_categories`),
  ADD KEY `id_categories` (`id_categories`);

--
-- Index pour la table `movie_directors`
--
ALTER TABLE `movie_directors`
  ADD PRIMARY KEY (`id_movies`,`id_directors`),
  ADD KEY `id_directors` (`id_directors`);

--
-- Index pour la table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id_movies`,`id_users`),
  ADD KEY `id_users` (`id_users`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_users`),
  ADD UNIQUE KEY `pseudo` (`pseudo`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `actors`
--
ALTER TABLE `actors`
  MODIFY `id_actors` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id_categories` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `directors`
--
ALTER TABLE `directors`
  MODIFY `id_directors` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `movies`
--
ALTER TABLE `movies`
  MODIFY `id_movies` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id_users` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`id_movies`) REFERENCES `movies` (`id_movies`);

--
-- Contraintes pour la table `movie_actors`
--
ALTER TABLE `movie_actors`
  ADD CONSTRAINT `movie_actors_ibfk_1` FOREIGN KEY (`id_movies`) REFERENCES `movies` (`id_movies`),
  ADD CONSTRAINT `movie_actors_ibfk_2` FOREIGN KEY (`id_actors`) REFERENCES `actors` (`id_actors`);

--
-- Contraintes pour la table `movie_categories`
--
ALTER TABLE `movie_categories`
  ADD CONSTRAINT `movie_categories_ibfk_1` FOREIGN KEY (`id_movies`) REFERENCES `movies` (`id_movies`),
  ADD CONSTRAINT `movie_categories_ibfk_2` FOREIGN KEY (`id_categories`) REFERENCES `categories` (`id_categories`);

--
-- Contraintes pour la table `movie_directors`
--
ALTER TABLE `movie_directors`
  ADD CONSTRAINT `movie_directors_ibfk_1` FOREIGN KEY (`id_movies`) REFERENCES `movies` (`id_movies`),
  ADD CONSTRAINT `movie_directors_ibfk_2` FOREIGN KEY (`id_directors`) REFERENCES `directors` (`id_directors`);

--
-- Contraintes pour la table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`id_movies`) REFERENCES `movies` (`id_movies`),
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`id_users`) REFERENCES `users` (`id_users`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
