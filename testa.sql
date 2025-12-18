-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 18 déc. 2025 à 07:46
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
-- Base de données : `testa`
--

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

DROP TABLE IF EXISTS `connexion`;
CREATE TABLE IF NOT EXISTS `connexion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `inscription_id` int DEFAULT NULL,
  `email_tente` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `succes` tinyint(1) NOT NULL,
  `adresse_ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_connexion` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `inscription_id` (`inscription_id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `connexion`
--

INSERT INTO `connexion` (`id`, `inscription_id`, `email_tente`, `succes`, `adresse_ip`, `date_connexion`) VALUES
(1, 1, 'laetitiamezair2023@gmail.com', 1, '::1', '2025-12-07 23:24:25'),
(2, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-14 11:59:50'),
(3, NULL, 'inesmezair@gmail.com', 0, '::1', '2025-12-15 15:04:06'),
(4, NULL, 'maissamezair@gmail.com', 0, '::1', '2025-12-15 15:04:35'),
(5, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 15:04:54'),
(6, NULL, 'inesmezair@gmail.com', 0, '::1', '2025-12-15 15:05:59'),
(7, NULL, 'inesmezair@gmail.com', 0, '::1', '2025-12-15 15:10:03'),
(8, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 15:10:25'),
(9, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 15:12:26'),
(10, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 15:12:45'),
(11, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 16:17:09'),
(12, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 16:17:21'),
(13, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 16:18:51'),
(14, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 16:19:19'),
(15, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 16:21:06'),
(16, NULL, 'laetitiamezair@gmail.com', 0, '::1', '2025-12-15 20:44:54'),
(17, NULL, 'laetitiamezair@gmail.com', 0, '::1', '2025-12-15 20:49:15'),
(18, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 20:49:30'),
(19, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 20:52:41'),
(20, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 20:52:49'),
(21, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 20:53:00'),
(22, NULL, 'laetitiamezair2023@gmail.com', 0, '::1', '2025-12-15 20:53:13'),
(23, 1, 'laetitiamezair2023@gmail.com', 1, '::1', '2025-12-15 20:55:23'),
(24, NULL, 'laetitiamezair@gmail.com', 0, '::1', '2025-12-15 20:58:49'),
(25, 1, 'laetitiamezair2023@gmail.com', 1, '::1', '2025-12-15 20:59:07'),
(26, NULL, 'laetitiamezair@gmail.com', 0, '::1', '2025-12-15 20:59:38'),
(27, 2, 'laetitiamezair@gmail.com', 1, '::1', '2025-12-15 21:00:08'),
(28, 2, 'laetitiamezair@gmail.com', 1, '::1', '2025-12-15 21:59:45');

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

DROP TABLE IF EXISTS `contact`;
CREATE TABLE IF NOT EXISTS `contact` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sujet` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `date_envoi` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`id`, `nom`, `email`, `sujet`, `message`, `date_envoi`) VALUES
(1, 'laetitia', 'laetitiamezair2023@gmail.com', 'prix de vl', 'fhsdufhsburghekleh', '2025-11-17 10:33:54'),
(2, 'laetitia', 'laetitiamezair2023@gmail.com', 'prix de vl', 'dvnhgvs', '2025-11-17 13:48:38'),
(3, 'iness', 'ines@gmail.com', 'classe economique', 'des infos sur la classe economique ', '2025-11-17 13:51:58'),
(4, 'iness', 'ines@gmail.com', 'classe economique', 'khjroityrt', '2025-11-17 15:27:09'),
(5, 'iness', 'ines@gmail.com', 'classe economique', ':;;', '2025-12-14 22:15:32'),
(6, 'iness', 'ines@gmail.com', 'classe economique', '1212', '2025-12-15 21:08:49');

-- --------------------------------------------------------

--
-- Structure de la table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
CREATE TABLE IF NOT EXISTS `hotels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ville` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_chambre` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` decimal(2,1) DEFAULT NULL,
  `prix_moyen` decimal(8,2) DEFAULT NULL,
  `popularite` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `hotels`
--

INSERT INTO `hotels` (`id`, `nom`, `ville`, `adresse`, `type_chambre`, `note`, `prix_moyen`, `popularite`) VALUES
(1, 'Hotel de la Paix', 'Corte', '12 rue Napoléon', 'Double', 4.5, 80.00, 85),
(2, 'Le Refuge', 'Ajaccio', '8 avenue Fesch', 'Suite', 4.7, 120.00, 90),
(3, 'Villa Bastia', 'Bastia', '5 rue Fesch', 'Simple', 4.2, 65.00, 70),
(4, 'Hôtel du Port', 'Porto-Vecchio', '3 quai Saint-Jean', 'Double', 4.8, 150.00, 95),
(5, 'Maison Calvi', 'Calvi', '10 rue de la Plage', 'Suite', 4.3, 110.00, 80);

-- --------------------------------------------------------

--
-- Structure de la table `inscription`
--

DROP TABLE IF EXISTS `inscription`;
CREATE TABLE IF NOT EXISTS `inscription` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_inscription` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `inscription`
--

INSERT INTO `inscription` (`id`, `email`, `mot_de_passe`, `date_inscription`) VALUES
(1, 'laetitiamezair2023@gmail.com', '$2y$10$2UsNMSOtVduywFXNhnWLmeE9N8RkxPxnZvJapufm5KUEYP67c1RMe', '2025-12-07 23:23:19'),
(2, 'laetitiamezair@gmail.com', '$2y$10$Nd2.dcn23CYyOYIXuICha.kKHw/Dkd17nobK6i5Nc/JrJ/IY0Op5i', '2025-12-15 20:59:57');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` enum('vol','hotel','restaurant') COLLATE utf8mb4_unicode_ci NOT NULL,
  `vol_id` int DEFAULT NULL,
  `hotel_id` int DEFAULT NULL,
  `restaurant_id` int DEFAULT NULL,
  `source` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destination` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_vol` date DEFAULT NULL,
  `voyageurs` int DEFAULT NULL,
  `checkin` date DEFAULT NULL,
  `checkout` date DEFAULT NULL,
  `chambres` int DEFAULT NULL,
  `adultes` int DEFAULT NULL,
  `enfants` int DEFAULT NULL,
  `date_restaurant` date DEFAULT NULL,
  `heure` time DEFAULT NULL,
  `personnes` int DEFAULT NULL,
  `nom_client` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ville` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_etablissement` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prix` decimal(10,2) DEFAULT '0.00',
  `observations` text COLLATE utf8mb4_unicode_ci,
  `date_reservation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `restaurants`
--

DROP TABLE IF EXISTS `restaurants`;
CREATE TABLE IF NOT EXISTS `restaurants` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ville` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specialite` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` float DEFAULT NULL,
  `prix_moyen` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `restaurants`
--

INSERT INTO `restaurants` (`id`, `nom`, `ville`, `adresse`, `specialite`, `note`, `prix_moyen`) VALUES
(1, 'A Nepita', 'Ajaccio', '4 Rue San Lazaro', 'Cuisine Corse', 4.8, 45),
(2, 'U Fanale', 'Calvi', 'Route de Porto', 'Poissons & Fruits de mer', 4.7, 40),
(3, 'Le Grill', 'Bastia', '3 Boulevard Paoli', 'Viandes grillées', 4.5, 35),
(4, 'Chez Serafino', 'Bastia', 'Rue Fontan', 'Cuisine familiale', 4.6, 30),
(5, 'L\'Auberge du Pêcheur', 'Bonifacio', 'Quai Banda Del Ferro', 'Poissons', 4.7, 50),
(6, 'Le Goeland', 'Propriano', 'Plage du Lido', 'Méditerranéen', 4.4, 38),
(7, 'La Table de Sabine', 'Porto-Vecchio', 'Quai Pascal Paoli', 'Gastronomique', 4.9, 70),
(8, 'Le Marina', 'Porto-Vecchio', 'Avenue Georges Pompidou', 'Pizza & Grillades', 4.3, 25),
(9, 'La Riviera', 'Cargèse', 'Port de Cargèse', 'Cuisine Corse', 4.5, 32);

-- --------------------------------------------------------

--
-- Structure de la table `vols`
--

DROP TABLE IF EXISTS `vols`;
CREATE TABLE IF NOT EXISTS `vols` (
  `id` int NOT NULL AUTO_INCREMENT,
  `source` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `depart` time NOT NULL,
  `arrivee` time NOT NULL,
  `date` date NOT NULL,
  `compagnie` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `vols`
--

INSERT INTO `vols` (`id`, `source`, `destination`, `depart`, `arrivee`, `date`, `compagnie`, `prix`) VALUES
(1, 'Paris', 'Bastia', '08:00:00', '09:30:00', '2025-02-18', 'Air France', 330.00),
(2, 'Lyon', 'Ajaccio', '10:00:00', '12:00:00', '2025-02-18', 'EasyJet', 180.00),
(3, 'Marseille', 'Bastia', '09:15:00', '10:45:00', '2025-02-18', 'Air Corsica', 210.00),
(4, 'Paris', 'Bastia', '06:00:00', '07:30:00', '2025-02-18', 'Air France', 290.00),
(5, 'Paris', 'Bastia', '08:00:00', '09:30:00', '2025-02-18', 'Air Corsica', 310.00),
(6, 'Paris', 'Bastia', '11:15:00', '12:50:00', '2025-02-18', 'Transavia', 180.00),
(7, 'Paris', 'Bastia', '14:40:00', '16:05:00', '2025-02-18', 'EasyJet', 120.00),
(8, 'Paris', 'Bastia', '18:00:00', '19:30:00', '2025-02-18', 'Volotea', 155.00),
(19, 'Lyon', 'Ajaccio', '10:00:00', '12:00:00', '2025-02-18', 'EasyJet', 180.00),
(20, 'Lyon', 'Ajaccio', '22:00:00', '23:30:00', '2025-12-30', 'EasyJet', 1750.00),
(21, 'Lyon', 'Ajaccio', '22:00:00', '23:30:00', '2025-12-29', 'Transavia', 190.00),
(22, 'Marseille', 'Bastia', '09:15:00', '10:45:00', '2025-02-18', 'Air Corsica', 210.00);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
