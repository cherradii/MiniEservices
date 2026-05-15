-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 15 mai 2026 à 20:42
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `minieservices`
--

-- --------------------------------------------------------

--
-- Structure de la table `absences`
--

CREATE TABLE `absences` (
  `idAbs` int(11) NOT NULL,
  `nom_pren_Etd` varchar(100) NOT NULL,
  `nom_module` varchar(200) NOT NULL,
  `dateAbs` date NOT NULL,
  `heureDeb` time NOT NULL,
  `heureFin` time NOT NULL,
  `justification` varchar(20) NOT NULL,
  `motif` text NOT NULL,
  `niveau` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `absences`
--

INSERT INTO `absences` (`idAbs`, `nom_pren_Etd`, `nom_module`, `dateAbs`, `heureDeb`, `heureFin`, `justification`, `motif`, `niveau`) VALUES
(1, 'Salma CHERRADI', 'Architecture des ordinateurs', '2026-05-15', '08:30:00', '10:30:00', 'Non', '', 'GI1'),
(2, 'Adil Lahlou', 'Architecture des ordinateurs', '2026-05-15', '08:30:00', '10:30:00', 'Non', '', 'GI1'),
(3, 'Salma CHERRADI', 'Architecture des ordinateurs', '2026-05-22', '11:12:00', '11:12:00', 'Non', '', 'GI1'),
(4, 'Hajar EL MAHAJER', 'Architecture des ordinateurs', '2026-05-22', '11:12:00', '11:12:00', 'Non', '', 'GI1'),
(5, 'Adil Lahlou', 'Culture and Art skills', '2026-05-29', '18:29:00', '18:29:00', 'Non', '', 'GI1');

-- --------------------------------------------------------

--
-- Structure de la table `etudiants`
--

CREATE TABLE `etudiants` (
  `idEtd` int(11) NOT NULL,
  `nomEtprenom` varchar(30) NOT NULL,
  `pht` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `etudiants`
--

INSERT INTO `etudiants` (`idEtd`, `nomEtprenom`, `pht`) VALUES
(7, 'Salma CHERRADI', '1.PNG'),
(8, 'Hajar EL MAHAJER', 'eserviceslogo1.png'),
(9, 'Adil Lahlou', 'ensah.png');

-- --------------------------------------------------------

--
-- Structure de la table `filieres`
--

CREATE TABLE `filieres` (
  `idFiliere` int(11) NOT NULL,
  `filiereAlias` varchar(20) NOT NULL,
  `filiereNom` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `filieres`
--

INSERT INTO `filieres` (`idFiliere`, `filiereAlias`, `filiereNom`) VALUES
(1, 'GI', 'Génie Informatique'),
(2, 'ID', 'Ingénierie de Données');

-- --------------------------------------------------------

--
-- Structure de la table `modules`
--

CREATE TABLE `modules` (
  `idModule` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `semestre` varchar(5) NOT NULL,
  `idNiv` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `modules`
--

INSERT INTO `modules` (`idModule`, `titre`, `semestre`, `idNiv`) VALUES
(1, 'Recherche opérationnelle et théorie des graphes', 'S1', 1),
(2, 'Architecture des ordinateurs', 'S1', 1),
(3, 'Langage C avancé et structures de données', 'S1', 1),
(4, 'Systèmes d’Information et Bases de Données Relationnelles', 'S1', 1),
(5, 'Réseaux informatiques', 'S1', 1),
(6, 'Culture and Art skills', 'S1', 1),
(7, 'Langues Etrangères (Anglais / Français)', 'S1', 1),
(8, 'Ingénierie de prompts pour développeurs', 'S2', 1),
(9, 'Architecture Logicielle et UML', 'S2', 1),
(10, 'Web1 : Technologie du Web et PHP5', 'S2', 1),
(11, 'Langues Etrangères (Anglais / Français)', 'S2', 1),
(12, 'Algorithmique Avancée et complexité', 'S2', 1),
(13, 'Programmation Orientée Objet C++', 'S2', 1),
(14, 'Linux et programmation système', 'S2', 1),
(15, 'Python pour les sciences de données', 'S1', 2),
(16, 'Programmation Java Avancée', 'S1', 2),
(17, 'Langues et Communication Professionnelle 2 & Soft Skills', 'S1', 2),
(18, 'Linux et programmation système', 'S1', 2),
(19, 'Administration des Bases de données Avancées', 'S1', 2),
(20, 'Administration réseaux et systèmes', 'S1', 2);

-- --------------------------------------------------------

--
-- Structure de la table `niveaux`
--

CREATE TABLE `niveaux` (
  `idNiveau` int(11) NOT NULL,
  `niveauAlias` varchar(20) NOT NULL,
  `idF` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `niveaux`
--

INSERT INTO `niveaux` (`idNiveau`, `niveauAlias`, `idF`) VALUES
(1, 'GI1', 1),
(2, 'GI2', 1),
(3, 'GI3 - BI', 1),
(4, 'GI3 - GL', 1),
(5, 'ID1', 2),
(6, 'ID2', 2),
(7, 'ID3', 2);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `idUser` int(11) NOT NULL,
  `login` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`idUser`, `login`, `password`, `role`, `status`) VALUES
(1, 'salma', 'f6852b2a3ac0cd7e69c801f69eddb57a', 'etd', 1),
(2, 'mohamed', '309cd3800aacbd003ac36199fa537295', 'prof', 1),
(3, 'hajar', '9ccc598773c3b627675dcf47d1b16c5b', 'admin', 1),
(5, 'test', '098f6bcd4621d373cade4e832627b4f6', 'etd', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`idAbs`);

--
-- Index pour la table `etudiants`
--
ALTER TABLE `etudiants`
  ADD PRIMARY KEY (`idEtd`);

--
-- Index pour la table `filieres`
--
ALTER TABLE `filieres`
  ADD PRIMARY KEY (`idFiliere`);

--
-- Index pour la table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`idModule`),
  ADD KEY `fk_mod2niv` (`idNiv`);

--
-- Index pour la table `niveaux`
--
ALTER TABLE `niveaux`
  ADD PRIMARY KEY (`idNiveau`),
  ADD KEY `fk_niv2fil` (`idF`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`idUser`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `absences`
--
ALTER TABLE `absences`
  MODIFY `idAbs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `etudiants`
--
ALTER TABLE `etudiants`
  MODIFY `idEtd` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `filieres`
--
ALTER TABLE `filieres`
  MODIFY `idFiliere` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `modules`
--
ALTER TABLE `modules`
  MODIFY `idModule` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `niveaux`
--
ALTER TABLE `niveaux`
  MODIFY `idNiveau` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `fk_mod2niv` FOREIGN KEY (`idNiv`) REFERENCES `niveaux` (`idNiveau`);

--
-- Contraintes pour la table `niveaux`
--
ALTER TABLE `niveaux`
  ADD CONSTRAINT `fk_niv2fil` FOREIGN KEY (`idF`) REFERENCES `filieres` (`idFiliere`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
