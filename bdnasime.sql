-- phpMyAdmin SQL Dump
-- version 3.5.2.2
-- http://www.phpmyadmin.net
--
-- Client: 127.0.0.1
-- Généré le: Lun 25 Septembre 2023 à 00:41
-- Version du serveur: 5.5.27-log
-- Version de PHP: 5.4.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de données: `bdnasime`
--
CREATE DATABASE `bdnasime` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `bdnasime`;

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id_admin` int(11) NOT NULL,
  `pseudo` varchar(255) NOT NULL,
  `mdp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Contenu de la table `admin`
--

INSERT INTO `admin` (`id_admin`, `pseudo`, `mdp`) VALUES
(1, 'moe18@gmail.com', 'moetez1234'),
(2, 'nasim24@gmail.com', 'nasime6604');

-- --------------------------------------------------------

--
-- Structure de la table `cycles`
--

CREATE TABLE IF NOT EXISTS `cycles` (
  `id_cycle` int(11) NOT NULL,
  `n_action` int(11) NOT NULL,
  `n_salle` int(11) NOT NULL,
  `theme_f` varchar(255) NOT NULL,
  `mode_f` varchar(255) NOT NULL,
  `lieu` varchar(255) NOT NULL,
  `gouvernorat` varchar(255) NOT NULL,
  `periode_de` date NOT NULL,
  `periode_a` date NOT NULL,
  `horaire` varchar(50) NOT NULL,
  `formateur_id` int(11) NOT NULL,
  `entreprise` varchar(255) NOT NULL,
  PRIMARY KEY (`id_cycle`),
  KEY `formateur_id` (`formateur_id`),
  KEY `formateur_id_2` (`formateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Contenu de la table `cycles`
--

INSERT INTO `cycles` (`id_cycle`, `n_action`, `n_salle`, `theme_f`, `mode_f`, `lieu`, `gouvernorat`, `periode_de`, `periode_a`, `horaire`, `formateur_id`, `entreprise`) VALUES
(12, 5, 4, 'PHP', 'Info', 'Bizerte', 'Tunis', '2023-09-22', '2023-09-29', '08:00:00', 4569, 'CPN'),
(19, 12, 4, 'MYSQL', 'Info', 'Tunis', 'Tunis', '2023-09-13', '2023-09-22', '18:00:00', 7412, 'CPN'),
(36, 4, 5, 'FRAMEWORK', 'Info', 'Lac', 'Ben Arous', '2023-09-05', '2023-09-20', '11:00:00', 7412, 'CNI'),
(56, 3, 5, 'BOOTSTRAP', 'Info', 'Lac', 'Ben Arous', '2023-09-06', '2023-09-22', '14:00:00', 4569, 'INSAF');

-- --------------------------------------------------------

--
-- Structure de la table `formateurs`
--

CREATE TABLE IF NOT EXISTS `formateurs` (
  `id_formateur` int(11) NOT NULL,
  `nom_prenom_f` varchar(255) NOT NULL,
  `cin_f` varchar(8) NOT NULL,
  `specialite` varchar(255) NOT NULL,
  `direction` varchar(255) NOT NULL,
  PRIMARY KEY (`id_formateur`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Contenu de la table `formateurs`
--

INSERT INTO `formateurs` (`id_formateur`, `nom_prenom_f`, `cin_f`, `specialite`, `direction`) VALUES
(1234, 'Amani Majdoub', '051447', 'Prof', 'Data Science'),
(1472, 'Oussama Abid', '741258', 'Prof Info', 'Bootstrap'),
(4569, 'Elmoetez Billah Abdelali', '147952', 'Etudiant (Stage)', 'Data Science'),
(7412, 'Nasime Aloui', '123658', 'Professeur De Info', 'Data Science');

-- --------------------------------------------------------

--
-- Structure de la table `participants`
--

CREATE TABLE IF NOT EXISTS `participants` (
  `id_int` int(11) NOT NULL AUTO_INCREMENT,
  `nom_prenom` varchar(255) NOT NULL,
  `mdp` varchar(10) NOT NULL,
  `cin` varchar(8) NOT NULL,
  `email` varchar(255) NOT NULL,
  `direction` varchar(255) NOT NULL,
  `cycle_id` int(11) NOT NULL,
  `entreprise` varchar(255) NOT NULL,
  PRIMARY KEY (`id_int`),
  KEY `cycle_id` (`cycle_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Contenu de la table `participants`
--

INSERT INTO `participants` (`id_int`, `nom_prenom`, `mdp`, `cin`, `email`, `direction`, `cycle_id`, `entreprise`) VALUES
(1, 'Amani Majdoub', 'amani1245', '05144770', 'amani@live.fr', 'BOOTSTRAP', 56, 'CPN'),
(2, 'Oussama Hamdi', 'moetez7412', '14785236', 'oussama74@gmail.com', 'MySQL', 19, 'CPN'),
(3, 'Ahmed Maki', 'ahmed0012', '147852', 'ahmed@live.fr', 'FRAMEWORK', 36, 'CPN');

--
-- Contraintes pour les tables exportées
--

--
-- Contraintes pour la table `cycles`
--
ALTER TABLE `cycles`
  ADD CONSTRAINT `cycles_ibfk_1` FOREIGN KEY (`formateur_id`) REFERENCES `formateurs` (`id_formateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `participants`
--
ALTER TABLE `participants`
  ADD CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`cycle_id`) REFERENCES `cycles` (`id_cycle`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
