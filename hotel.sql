-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : sam. 07 fév. 2026 à 13:17
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `hotel`
--

-- --------------------------------------------------------

--
-- Structure de la table `chambres`
--

DROP TABLE IF EXISTS `chambres`;
CREATE TABLE IF NOT EXISTS `chambres` (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero` int DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `prix` int DEFAULT NULL,
  `statut` enum('Disponible','Reservée') DEFAULT 'Disponible',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `date_arrivee` date DEFAULT NULL,
  `date_depart` date DEFAULT NULL,
  `chambre` int DEFAULT NULL,
  `statut` enum('En attente','Acceptée','Refusée') DEFAULT 'En attente',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`id`, `nom`, `email`, `date_arrivee`, `date_depart`, `chambre`, `statut`) VALUES
(15, 'sidne', 'sidne@gmail.com', '2026-01-30', '2026-01-31', 101, 'En attente'),
(16, 'molaye', 'moyale@gmail.com', '2026-01-30', '2026-02-01', 101, 'Acceptée'),
(14, 'sidne', 'sidne@gmail.com', '2026-01-30', '2026-01-31', 1, ''),
(5, 'sidne', 'sidne@gmail.com', '2026-01-28', '2026-01-31', 100, ''),
(7, 'sidne', 'sidne@gmail.com', '2026-01-29', '2026-01-31', 1, ''),
(8, 'moh', 'moh@gmil.com', '2026-01-29', '2026-02-01', 101, 'Acceptée'),
(9, 'mohmed', 'sidne@gmail.com', '2026-01-29', '2026-02-01', 1, ''),
(10, 'CHEIK', 'sidne@gmail.com', '2026-01-29', '2026-01-31', 101, 'Acceptée'),
(11, 'CHEIK', 'sidne@gmail.com', '2026-01-29', '2026-01-31', 1, ''),
(17, 'moyale', 'moyale@gmail.com', '2026-01-30', '2026-02-01', 100, ''),
(18, 'karim', 'karim@gmail.com', '2026-02-06', '2026-02-08', 101, 'En attente'),
(19, 'karim', 'karim@gmail.com', '2026-02-06', '2026-02-08', 101, 'En attente'),
(22, 'didi', 'didi@gmail.com', '2026-02-07', '2026-02-14', 101, 'En attente');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
