-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 05 juin 2025 à 11:16
-- Version du serveur : 8.0.31
-- Version de PHP : 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `lawyermanagement`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrator`
--

DROP TABLE IF EXISTS `administrator`;
CREATE TABLE IF NOT EXISTS `administrator` (
  `administrator_id` varchar(20) NOT NULL,
  `city` varchar(40) NOT NULL,
  `address` varchar(40) NOT NULL,
  PRIMARY KEY (`administrator_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `administrator`
--

INSERT INTO `administrator` (`administrator_id`, `city`, `address`) VALUES
('Admin', 'Kinshasa', 'AV/lukunga n42');

-- --------------------------------------------------------

--
-- Structure de la table `booking`
--

DROP TABLE IF EXISTS `booking`;
CREATE TABLE IF NOT EXISTS `booking` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `date` varchar(20) NOT NULL,
  `description` varchar(300) NOT NULL,
  `client_id` varchar(20) NOT NULL,
  `lawyer_id` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `heure_debut` time DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  PRIMARY KEY (`booking_id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `booking`
--

INSERT INTO `booking` (`booking_id`, `date`, `description`, `client_id`, `lawyer_id`, `status`, `heure_debut`, `heure_fin`) VALUES
(35, '2024-09-24', 'thtryrf', 'Client653bfb87d2f36', 'Lawyer667a9bd48a591', 'Soumis', '10:00:00', '11:00:00'),
(36, '2024-09-26', 'gh,jbn', 'Client653bfb87d2f36', 'Lawyer667a9bd48a591', 'Accepted', NULL, NULL),
(37, '2024-09-19', 'je veux aussi', 'Client653bfb87d2f36', 'Lawyer65f49fb1555c9', 'Confirmé', '12:30:00', '13:30:00'),
(38, '2024-09-26', 'je veux ass', 'Client653d02654e94e', 'Lawyer667a9bd48a591', 'Soumis', '10:00:00', '11:00:00'),
(39, '2024-09-21', 'jkghkfykf', 'Client653d02654e94e', 'Lawyer65f49fb1555c9', 'Confirmé', '10:00:00', '11:00:00'),
(40, '2024-09-27', 'hyhy', 'Client653d02654e94e', 'Lawyer667a9bd48a591', 'Soumis', '10:00:00', '11:00:00'),
(41, '2024-09-26', 'fkhgububujefb', 'Client653bfb87d2f36', 'Lawyer667a9bd48a591', 'En attente', NULL, NULL),
(42, '2024-09-19', 'je suis rocher ', 'Client653d02654e94e', 'Lawyer65f49fb1555c9', 'Confirmé', '10:30:00', '11:30:00'),
(43, '2024-09-25', 'jgbn ghv uyjvuuv ', 'Client653d02654e94e', 'Lawyer65f49fb1555c9', 'Confirmé', '12:30:00', '13:30:00'),
(44, '2024-09-28', 'je veux un divorce ', 'Client653bfb87d2f36', 'Lawyer65f49fb1555c9', 'Confirmé', '08:00:00', '09:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

DROP TABLE IF EXISTS `client`;
CREATE TABLE IF NOT EXISTS `client` (
  `client_id` varchar(20) NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `full_address` varchar(200) NOT NULL,
  `city` varchar(100) NOT NULL,
  `zip_code` varchar(50) NOT NULL,
  `image` varchar(200) NOT NULL,
  PRIMARY KEY (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`client_id`, `contact_number`, `full_address`, `city`, `zip_code`, `image`) VALUES
('Client653bfb87d2f36', '0828929446', 'masina, 42 sans-fil', 'Kinshasa', '00243', '20231027200351_5b8f3d9f30460aeedbe6a235e2d001d3.jpg '),
('Client653d02654e94e', '0813215745', 'Gombe sahumba', 'Kinshasa', '24578 ', '20231028144525_boys-dp-from-funkylife-46.jpg '),
('Client6628af9fc5fb9', '08143554991', 'masina, 42 sans-fil', 'Kinshasa', '00243 ', '20240424070711_CBKE7712.JPG '),
('Client6628b334795df', '08132157415', 'Gombe sahumba', 'Kinshasa', '00243 ', '20240424072228_IJDY7538.JPG '),
('Client66805916899e1', '0813215746', 'Gombe sahumba', 'Kinshasa', '00243 ', '20240629185726_bienvenue.jpg '),
('Client66891276efe67', '0830992834', 'LUKUNGA 42', 'Goma', '00243 ', '20240706094630_YETG9076.JPG '),
('Client66ee0dc53ba5d', '0830992831', 'LUKUNGA 42', 'Kinshasa', '00243 ', '20240921000525_ASIE3303.PNG '),
('Client66ee0e9e23c4f', '0830992831', 'LUKUNGA 42', 'Kinshasa', '00243 ', '20240921000902_ASIE3303.PNG ');

-- --------------------------------------------------------

--
-- Structure de la table `creneaux`
--

DROP TABLE IF EXISTS `creneaux`;
CREATE TABLE IF NOT EXISTS `creneaux` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jour` varchar(50) DEFAULT NULL,
  `heure_debut` time DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  `avocat_id` varchar(20) DEFAULT NULL,
  `disponible` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_avocat_lawyer` (`avocat_id`)
) ENGINE=MyISAM AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `creneaux`
--

INSERT INTO `creneaux` (`id`, `jour`, `heure_debut`, `heure_fin`, `avocat_id`, `disponible`) VALUES
(34, 'Lundi', '10:00:00', '11:00:00', 'Lawyer65f49fb1555c9', 0),
(49, 'Lundi', '10:00:00', '11:00:00', 'Lawyer667a9bd48a591', 1),
(47, 'Lundi', '12:30:00', '13:30:00', 'Lawyer65f49fb1555c9', 1),
(50, 'Mardi', '10:30:00', '11:30:00', 'Lawyer65f49fb1555c9', 1),
(51, 'Jeudi', '15:00:00', '16:00:00', 'Lawyer65f49fb1555c9', 1),
(52, 'Lundi', '09:00:00', '09:30:00', 'Lawyer66ec976da33d0', 1),
(53, 'Lundi', '10:00:00', '11:00:00', 'Lawyer66ec976da33d0', 1),
(54, 'Samedi', '08:00:00', '09:00:00', 'Lawyer65f49fb1555c9', 1);

-- --------------------------------------------------------

--
-- Structure de la table `lawyer`
--

DROP TABLE IF EXISTS `lawyer`;
CREATE TABLE IF NOT EXISTS `lawyer` (
  `lawyer_id` varchar(20) NOT NULL,
  `contact_Number` varchar(15) NOT NULL,
  `university_College` varchar(100) NOT NULL,
  `degree` varchar(100) NOT NULL,
  `passing_year` varchar(100) NOT NULL,
  `full_address` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `zip_code` varchar(50) NOT NULL,
  `practise_Length` varchar(100) NOT NULL,
  `case_handle` varchar(500) NOT NULL,
  `speciality` varchar(100) NOT NULL,
  `image` varchar(150) NOT NULL,
  PRIMARY KEY (`lawyer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `lawyer`
--

INSERT INTO `lawyer` (`lawyer_id`, `contact_Number`, `university_College`, `degree`, `passing_year`, `full_address`, `city`, `zip_code`, `practise_Length`, `case_handle`, `speciality`, `image`) VALUES
('Lawyer65f49fb1555c9', '089957723', 'UPC', 'Licencier', '2022', 'UPN', 'Kinshasa', '00243', '1-3 Ans', 'Affaire commerciale,', 'Affaire commerciale,', '20240315192121_GCMI2700.JPG'),
('Lawyer667a9bd48a591', '08512352467', 'UPC', 'Master', '2016', 'Gombe sahumba', 'Lubumbashi', '00243', '1-5 Ans', 'Affaire criminelle,Affaire civile,', 'Affaire civile', '20240625102836_comments-6.jpg'),
('Lawyer66ec976da33d0', '0995219121', 'UPC', 'Master', '2022', 'LIMETE DILANDOS 13', 'Kinshasa', '', '1-5 years', '', 'Criminal Law', '20240625102836_comments-6.jpg'),
('Lawyer66ecc6d481d5c', '0830992836', 'UPC', 'LLM', '2019', 'LUKUNGA 42', 'Kinshasa', '00243', '1-5 Ans', 'Affaire civile,Juridiction de mandamus,Affaire fiscale,', 'Droit des contrats', '20240706094630_YETG9076.JPG');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

DROP TABLE IF EXISTS `notification`;
CREATE TABLE IF NOT EXISTS `notification` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `client_id` varchar(20) DEFAULT NULL,
  `rdv_id` varchar(20) DEFAULT NULL,
  `message` text,
  `date_envoi` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `client_id` (`client_id`),
  KEY `rdv_id` (`rdv_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `u_id` varchar(20) NOT NULL,
  `first_Name` varchar(100) NOT NULL,
  `last_Name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  PRIMARY KEY (`u_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`u_id`, `first_Name`, `last_Name`, `email`, `password`, `status`, `role`) VALUES
('Admin', 'admin', 'admin', 'admin@gmail.com', 'admin', 'Active', 'Admin'),
('Client653bfb87d2f36', 'nigel', 'Makuena', 'nigel@gmail.com', 'nigel2008', 'Active', 'Utilisateur'),
('Client653d02654e94e', 'Rocher', 'Stone', 'stone@gmail.com', 'rocher2003', 'Active', 'Utilisateur'),
('Client6628af9fc5fb9', 'rais', 'tshibangu', 'rais@gmail.com ', 'rais2000 ', 'Active', 'Utilisateur'),
('Client6628b334795df', 'Audrey', 'Ngomba', 'drey@gmail.com ', 'drey2002 ', 'Block', 'Utilisateur'),
('Client66805916899e1', 'freston', 'ngoy', 'freston@gmail.com', 'freston2003 ', 'Active', 'Utilisateur'),
('Client66891276efe67', 'zeus', 'zeus', 'zeus@gmail.com ', 'zeus2000 ', 'Active', 'Utilisateur'),
('Client66ee0dc53ba5d', 'Mashika', 'tematrius', 'nolymashika27@gmail.com ', 'admin ', 'Active', 'Utilisateur'),
('Client66ee0e9e23c4f', 'Mashika', 'tematrius', 'nolymashika241@gmail.com ', 'admin ', 'Active', 'Utilisateur'),
('Lawyer65f49fb1555c9', 'Adonis', 'Monga', 'adonis1@gmail.com', 'adonis2003', 'Active', 'Avocat'),
('Lawyer667a9bd48a591', 'esteban', 'kalonji', 'esteban@gmail.com', 'esteban2001 ', 'Active', 'Avocat'),
('Lawyer66ec976da33d0', 'Caleb', 'Ndeke', 'calebndeke@gmail.com', 'caleb2002', 'Active', 'Avocat'),
('Lawyer66ecc6d481d5c', 'Mashika', 'tematrius', 'nolymashika20@gmail.com ', 'mashika2003 ', 'Active', 'Utilisateur'),
('Lawyer66ee032e40967', 'Mashika', 'tematrius', 'nolymashika22@gmail.com ', 'admin ', 'Activer', 'Avocat'),
('Lawyer66ee04791c00a', 'Mashika', 'tematrius', 'nolymashika96@gmail.com ', 'admin ', 'Activer', 'Avocat'),
('Lawyer66ee06e5a2616', 'Mashika', 'tematrius', 'nolymashika90@gmail.com ', 'admin ', 'Activer', 'Avocat');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
