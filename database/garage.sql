-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 29, 2026 at 06:35 AM
-- Server version: 8.4.3
-- PHP Version: 8.5.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `garage`
--

-- --------------------------------------------------------

--
-- Table structure for table `astuces`
--

CREATE TABLE `astuces` (
  `id` int NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `astuces`
--

INSERT INTO `astuces` (`id`, `titre`, `description`, `icon`) VALUES
(1, 'Vérifier les niveaux', 'Contrôlez au moins une fois par mois les niveaux d’huile moteur, de liquide de refroidissement, de liquide de frein et de lave-glace. \r\nUn niveau incorrect peut entraîner une usure prématurée ou des pannes graves.', 'fas fa-oil-can'),
(2, 'Surveiller l’huile moteur', 'Une huile trop noire, trop épaisse ou avec une odeur de brûlé indique qu’il est temps de faire une vidange. \r\nRespecter les intervalles de vidange recommandés prolonge la durée de vie du moteur.', 'fas fa-gauge-high'),
(3, 'Écouter les bruits anormaux', 'Un bruit inhabituel (cliquetis, grincement, sifflement) est souvent le premier signe d’un problème mécanique. Intervenir rapidement permet d’éviter des réparations coûteuses.', 'fas fa-ear-listen'),
(4, 'Contrôler les pneus', 'Des pneus mal gonflés augmentent la consommation de carburant et réduisent la tenue de route. \r\nVérifiez la pression à froid et contrôlez régulièrement l’usure pour votre sécurité.', 'fas fa-car-burst'),
(5, 'Entretenir la batterie', 'Nettoyez les bornes de la batterie pour éviter l’oxydation et vérifiez sa tension, surtout avant l’hiver. Une batterie bien entretenue assure un démarrage fiable.', 'fas fa-car-battery'),
(6, 'Ne pas ignorer les voyants', 'Un voyant allumé n’est jamais à prendre à la légère. Il signale un dysfonctionnement qu’il vaut mieux diagnostiquer rapidement avec une valise de diagnostic.', 'fas fa-triangle-exclamation'),
(7, 'Changer les filtres', 'Les filtres à air, à carburant et d’habitacle doivent être changés régulièrement. Des filtres propres améliorent les performances du moteur et la qualité de l’air dans l’habitacle.', 'fas fa-filter'),
(8, 'Faire chauffer le moteur', 'Évitez les fortes accélérations à froid. Laissez le moteur monter progressivement en température pour réduire l’usure interne.', 'fas fa-temperature-high');

-- --------------------------------------------------------

--
-- Table structure for table `avis`
--

CREATE TABLE `avis` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `message_client` longtext COLLATE utf8mb4_general_ci,
  `nbr_avis` int DEFAULT NULL,
  `is_display` tinyint DEFAULT '0',
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `avis`
--

INSERT INTO `avis` (`id`, `user_id`, `message_client`, `nbr_avis`, `is_display`, `createdAt`) VALUES
(3, 2, 'J&#039;aime bien , continue comme ça 🤗', 5, 1, '2026-01-29 12:47:38'),
(4, 4, 'C&#039;est vraiment utile \r\n\r\nMerci beaucoup 😍😘', 5, 1, '2026-01-29 12:48:34'),
(7, 3, 'J&#039;adore votre site est cool', 4, 1, '2026-02-04 16:08:31'),
(8, 5, 'Bon site web\r\n\r\nC&#039;est cool', 5, 1, '2026-02-04 16:09:19');

-- --------------------------------------------------------

--
-- Table structure for table `category_shop`
--

CREATE TABLE `category_shop` (
  `id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_shop`
--

INSERT INTO `category_shop` (`id`, `nom`) VALUES
(1, 'MOTEURS'),
(2, 'PNEUS'),
(3, 'BATTERIES'),
(4, 'FREINS'),
(5, 'ENTRETIEN MOTEUR');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` int NOT NULL,
  `user_receiver` int DEFAULT NULL,
  `user_connect` int DEFAULT NULL,
  `last_message` text COLLATE utf8mb4_general_ci,
  `is_vue` tinyint DEFAULT NULL,
  `id_createdAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`id`, `user_receiver`, `user_connect`, `last_message`, `is_vue`, `id_createdAt`) VALUES
(1, 9, 3, 'Une photo a été envoyée', 1, '2026-01-30 09:19:33'),
(2, 9, 2, 'Une photo a été envoyée', 1, '2026-02-03 09:28:10'),
(3, 9, 35, 'bonjour', 1, '2026-02-05 15:18:49');

-- --------------------------------------------------------

--
-- Table structure for table `chef_garages`
--

CREATE TABLE `chef_garages` (
  `garage_id` int NOT NULL,
  `chef_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chef_garages`
--

INSERT INTO `chef_garages` (`garage_id`, `chef_id`) VALUES
(1, 6),
(2, 8);

-- --------------------------------------------------------

--
-- Table structure for table `commande_shop`
--

CREATE TABLE `commande_shop` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `garage_id` int DEFAULT NULL,
  `produit_id` int DEFAULT NULL,
  `nom_client` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `numero` text COLLATE utf8mb4_general_ci NOT NULL,
  `methode_paiement` enum('airtel','telma','orange') COLLATE utf8mb4_general_ci NOT NULL,
  `capture_paiement` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `capture_cin` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `quantite` bigint DEFAULT NULL,
  `montant` text COLLATE utf8mb4_general_ci NOT NULL,
  `statut` enum('en attente','confirmer','annuler') COLLATE utf8mb4_general_ci DEFAULT 'en attente',
  `date_commande` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commande_shop`
--

INSERT INTO `commande_shop` (`id`, `user_id`, `garage_id`, `produit_id`, `nom_client`, `numero`, `methode_paiement`, `capture_paiement`, `capture_cin`, `quantite`, `montant`, `statut`, `date_commande`) VALUES
(1, 3, 1, 1, 'Richard Jean', '0325688901', 'orange', '1337439515-IMG_8269.jpg', '1472176861-IMG_8269.jpg', 2, '100000', 'confirmer', '2026-01-26 09:07:09'),
(3, 2, 2, 2, 'ANGELO', '0338952554', 'orange', '1754111808-mecanique2.jpg', '1750343207-mecanique2.jpg', 3, '120000', 'confirmer', '2026-01-30 14:15:45'),
(4, 2, 1, 8, 'ANGELO', '0338952554', 'airtel', '332147476-depannage1.jpg', '530135213-depannage1.jpg', 1, '60000', 'annuler', '2026-01-30 14:17:01'),
(8, 2, 2, 6, 'lion hill', '0338952554', 'airtel', '2133682559-IMG_8262.jpg', '1420716434-cin1.png', 1, '50000', 'confirmer', '2026-02-03 11:57:41'),
(9, 3, 2, 6, 'Lavage', '0328952322', 'orange', '2137824559-sab.png', '1271246956-utilisateur2.png', 1, '50000', 'confirmer', '2026-02-05 12:46:29'),
(10, 35, 1, 10, 'ANGELO', '0328952322', 'orange', '289466887-airtel.png', '1594112987-cin.jpg', 2, '138000', 'confirmer', '2026-02-05 15:16:23');

-- --------------------------------------------------------

--
-- Table structure for table `garages`
--

CREATE TABLE `garages` (
  `id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `phone` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `garages`
--

INSERT INTO `garages` (`id`, `nom`, `location`, `latitude`, `longitude`, `phone`, `image`, `createdAt`) VALUES
(1, 'Garage Rapid', 'Anosizato', -18.93250000, 47.50560000, '0381511244', '69752de8331c4-IMG_8253.jpg', '2026-01-24 23:39:04'),
(2, 'Garage Rapid', 'Ankatso', -18.91620000, 47.56190000, '0385455511', '6975c292653c1-IMG_8252.jpg', '2026-01-25 10:13:22');

-- --------------------------------------------------------

--
-- Table structure for table `garage_services`
--

CREATE TABLE `garage_services` (
  `garage_id` int NOT NULL,
  `service_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `garage_services`
--

INSERT INTO `garage_services` (`garage_id`, `service_id`) VALUES
(1, 4),
(1, 1),
(1, 3),
(2, 4),
(2, 1),
(2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `intro_video`
--

CREATE TABLE `intro_video` (
  `id` int NOT NULL,
  `video` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `intro_video`
--

INSERT INTO `intro_video` (`id`, `video`) VALUES
(1, '6977801368634-_video2.mp4'),
(2, '6977814cd7d18-_video1.mp4'),
(3, '69778162bb72f-_video3.mp4'),
(6, '69831ed95eef5-From KlickPin CF Pin by Block Block on Moteur _ Car window nets Best electric bikes Car fix.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `mdp_app`
--

CREATE TABLE `mdp_app` (
  `pwd` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mdp_app`
--

INSERT INTO `mdp_app` (`pwd`) VALUES
('wahfbdemzxslfsnh');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `user_sender` int DEFAULT NULL,
  `user_receiver` int DEFAULT NULL,
  `produit_id` int DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_general_ci,
  `image` text COLLATE utf8mb4_general_ci,
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_sender`, `user_receiver`, `produit_id`, `content`, `image`, `createdAt`) VALUES
(1, 3, 9, NULL, 'Bonjour 🤗', '', '2026-01-25 23:55:52'),
(2, 9, 3, NULL, 'Un message a été supprimé', '', '2026-01-26 00:03:40'),
(3, 9, 3, NULL, '', 'Un message a été supprimé', '2026-01-29 21:16:22'),
(4, 9, 3, NULL, '', 'Un message a été supprimé', '2026-01-30 04:11:16'),
(5, 9, 3, NULL, '', '476822575-IMG_8377.jpg', '2026-01-30 09:19:33'),
(6, 2, 9, NULL, 'Bonjour', '983686010-IMG_8260.jpg', '2026-02-03 09:28:10'),
(7, 35, 9, NULL, 'Bonjour', 'Un message a été supprimé', '2026-02-05 15:13:32'),
(8, 9, 35, NULL, 'bonjour', '', '2026-02-05 15:18:49');

-- --------------------------------------------------------

--
-- Table structure for table `produit_shop`
--

CREATE TABLE `produit_shop` (
  `id` int NOT NULL,
  `garage_id` int DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `etat` enum('neuf','occasion') COLLATE utf8mb4_general_ci DEFAULT 'neuf',
  `caracteristique` text COLLATE utf8mb4_general_ci NOT NULL,
  `compatibilite` text COLLATE utf8mb4_general_ci NOT NULL,
  `utilisation` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `picture` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `quantite` bigint DEFAULT NULL,
  `statut` enum('stock','rupture') COLLATE utf8mb4_general_ci DEFAULT 'stock',
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produit_shop`
--

INSERT INTO `produit_shop` (`id`, `garage_id`, `category_id`, `nom`, `description`, `etat`, `caracteristique`, `compatibilite`, `utilisation`, `price`, `picture`, `quantite`, `statut`, `createdAt`) VALUES
(1, 1, 1, 'Turbo', 'Dispositif qui augmente la puissance du moteur en compressant l’air admis.', 'occasion', 'Turbine + compresseur\r\nFonctionne avec les gaz d’échappement\r\nAméliore puissance et rendement\r\nPrésent surtout sur moteurs diesel et essence modernes', 'Spécifique au moteur (cylindrée, type, fixation)\r\nDépend du modèle et de la marque du véhicule', 'Augmente les performances Réduit la consommation à puissance équivalente', 50000, '805040237-Turbo.jpg', 10, 'stock', '2026-01-25 00:32:43'),
(2, 2, 2, 'Pneus de secours', 'Pneu utilisé temporairement en cas de crevaison.', 'neuf', 'Taille standard ou galette (plus étroite)  \r\nPression souvent plus élevée  \r\nUsage limité en distance et vitesse', 'Doit correspondre au diamètre de roue du véhicule', 'Dépannage provisoire, remplacement du pneu endommagé', 40000, '1319311617-IMG_8170.jpg', 10, 'stock', '2026-01-25 18:49:12'),
(3, 1, 2, 'Pneus de secours', 'Pneu utilisé temporairement en cas de crevaison.', 'neuf', 'Taille standard ou galette (plus étroite)  \r\nPression souvent plus élevée  \r\nUsage limité en distance et vitesse', 'Doit correspondre au diamètre de roue du véhicule', 'Dépannage provisoire, remplacement du pneu endommagé', 40000, '1110751504-IMG_8170.jpg', 4, 'stock', '2026-01-25 18:49:51'),
(4, 2, 1, 'Bloc moteur', 'Le bloc moteur est la pièce principale du moteur. Il contient les cylindres, les pistons et permet la circulation de l&#039;huile et du liquide de refroidissement. Il garantit la solidité et le bon fonctionnement du moteur.', 'occasion', 'Matière : Aluminium\r\nCylindre : 4\r\nRefroidissement : Liquide\r\nMontage : Prêt à installer', 'Véhicules essence et diesel\r\nToyota, Nissan, Peugeot, Hyundai', 'Remplacement moteur, réparation moteur endommagé', 60000, '76170978-bloc moteur.jpg', 2, 'stock', '2026-01-29 07:19:35'),
(5, 1, 1, 'Bloc moteur', 'Le bloc moteur est la pièce principale du moteur. Il contient les cylindres, les pistons et permet la circulation de l&#039;huile et du liquide de refroidissement. Il garantit la solidité et le bon fonctionnement du moteur.', 'occasion', 'Matière : Aluminium\r\nCylindre : 4\r\nRefroidissement : Liquide\r\nMontage : Prêt à installer', 'Véhicules essence et diesel\r\nToyota, Nissan, Peugeot, Hyundai', 'Remplacement moteur, réparation moteur endommagé', 60000, '1653176032-bloc moteur.jpg', 2, 'stock', '2026-01-29 07:22:29'),
(6, 2, 1, 'Turbo', 'Dispositif qui augmente la puissance du moteur en compressant l’air admis.', 'neuf', 'Turbine + compresseur\r\nFonctionne avec les gaz d’échappement\r\nAméliore puissance et rendement\r\nPrésent surtout sur moteurs diesel et essence modernes', 'Spécifique au moteur (cylindrée, type, fixation)\r\nDépend du modèle et de la marque du véhicule', 'Augmente les performances Réduit la consommation à puissance équivalente', 50000, '169185090-Turbo.jpg', 12, 'stock', '2026-01-29 07:30:21'),
(7, 2, 3, 'Batterie standard', 'Fournit l’énergie électrique au véhicule.', 'neuf', '12 volts  Capacité en Ah (ampère-heure)  Courant de démarrage (A)', 'Selon dimensions, polarité et puissance requise', 'Démarrage du moteur, alimentation des équipements électriques', 60000, '1137772627-Batterie-2.jpg', 3, 'stock', '2026-01-29 07:34:20'),
(8, 1, 3, 'Batterie standard', 'Fournit l’énergie électrique au véhicule.', 'neuf', '12 volts  Capacité en Ah (ampère-heure)  Courant de démarrage (A)', 'Selon dimensions, polarité et puissance requise', 'Démarrage du moteur, alimentation des équipements électriques', 60000, '898916047-Batterie-1.jpg', 10, 'stock', '2026-01-29 07:35:57'),
(9, 2, 4, 'Disque de frein', 'Pièce circulaire permettant le freinage par friction.', 'neuf', 'Plein, ventilé ou perforé  \r\nAcier ou fonte  \r\nDiamètre spécifique', 'Dépend du système de freinage et de l’essieu', 'Ralentissement et arrêt du véhicule', 69000, '1039867280-disque_de_frein.jpg', 2, 'stock', '2026-01-29 07:40:58'),
(10, 1, 4, 'Disque de frein', 'Pièce circulaire permettant le freinage par friction.', 'neuf', 'Plein, ventilé ou perforé  \r\nAcier ou fonte  \r\nDiamètre spécifique', 'Dépend du système de freinage et de l’essieu', 'Ralentissement et arrêt du véhicule', 69000, '1296252973-disque_de_frein.jpg', 0, 'stock', '2026-01-29 07:41:17'),
(11, 2, 5, 'Courroie', 'Synchronise les pièces internes du moteur.', 'neuf', 'Caoutchouc renforcé  \r\nDents crantées  \r\nDurée de vie limitée', 'Spécifique au moteur', 'Synchronisation vilebrequin / arbre à cames, indispensable au bon fonctionnement moteur', 10000, '357228130-courroi.jpg', 3, 'stock', '2026-01-29 07:57:19'),
(12, 1, 5, 'Courroie', 'Synchronise les pièces internes du moteur.', 'neuf', 'Caoutchouc renforcé  \r\nDents crantées  \r\nDurée de vie limitée', 'Spécifique au moteur', 'Synchronisation vilebrequin / arbre à cames, indispensable au bon fonctionnement moteur', 10000, '1072529986-courroi.jpg', 10, 'stock', '2026-01-29 07:57:34'),
(13, 2, 5, 'Bougies d&#039;allumage', 'Produisent l’étincelle pour enflammer le mélange air/carburant.', 'occasion', 'Électrode en cuivre, platine ou iridium  \r\nIndice thermique spécifique', 'Moteurs essence uniquement\r\nSelon filetage et longueur', 'Démarrage du moteur, combustion efficace', 4000, '1790820581-IMG_8177.jpg', 5, 'stock', '2026-01-29 08:02:21'),
(14, 1, 5, 'Bougies d&#039;allumage', 'Produisent l’étincelle pour enflammer le mélange air/carburant.', 'occasion', 'Électrode en cuivre, platine ou iridium  \r\nIndice thermique spécifique', 'Moteurs essence uniquement\r\nSelon filetage et longueur', 'Démarrage du moteur, combustion efficace', 4000, '1184299638-IMG_8177.jpg', 5, 'stock', '2026-01-29 08:03:02'),
(16, 1, 4, 'Plaquette de frein', 'La plaquette de frein est un élément essentiel du système de freinage. Elle assure un ralentissement efficace et sécurisé du véhicule en créant une friction avec le disque de frein. Fabriquée à partir de matériaux résistants à la chaleur et à l’usure, elle garantit une bonne performance de freinage et une longue durée de vie.', 'neuf', 'Matériau : semi-métallique / organique (selon modèle)\r\nRésistance élevée à la chaleur\r\nFreinage stable et silencieux\r\nFaible usure du disque\r\nBonne durabilité et performance constante', 'Compatible avec plusieurs modèles de motos / voitures (à préciser selon le véhicule)\r\nAdaptée aux systèmes de frein à disque\r\nConvient pour l’avant ou l’arrière selon le modèle', 'Utilisation quotidienne, conduite en ville et sur route, adaptée aussi bien pour un usage normal que pour un usage intensif', 25000, '939243760-IMG_8373.jpg', 7, 'stock', '2026-01-29 08:17:50'),
(28, 2, 4, 'Plaquette de frein', 'La plaquette de frein est un élément essentiel du système de freinage. Elle assure un ralentissement efficace et sécurisé du véhicule en créant une friction avec le disque de frein. Fabriquée à partir de matériaux résistants à la chaleur et à l’usure, elle garantit une bonne performance de freinage et une longue durée de vie.', 'neuf', 'Matériau : semi-métallique / organique (selon modèle) Résistance élevée à la chaleur Freinage stable et silencieux Faible usure du disque Bonne durabilité et performance constante', 'Compatible avec plusieurs modèles de motos / voitures (à préciser selon le véhicule)\r\nAdaptée aux systèmes de frein à disque\r\nConvient pour l’avant ou l’arrière selon le modèle', 'Utilisation quotidienne, conduite en ville et sur route, adaptée aussi bien pour un usage normal que pour un usage intensif', 25000, '32035577-IMG_8373.jpg', 5, 'stock', '2026-02-05 11:06:20');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int NOT NULL,
  `garage_id` int DEFAULT NULL,
  `service_id` int DEFAULT NULL,
  `service_item_id` int DEFAULT NULL,
  `chef_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `dates` date DEFAULT NULL,
  `times` time DEFAULT NULL,
  `modeles` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `messages` text COLLATE utf8mb4_general_ci,
  `distances` bigint DEFAULT NULL,
  `adresses` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `statut` enum('en attente','annuler','en route','confirmer') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `garage_id`, `service_id`, `service_item_id`, `chef_id`, `user_id`, `dates`, `times`, `modeles`, `messages`, `distances`, `adresses`, `statut`) VALUES
(1, 2, 3, NULL, 8, 15, '2026-02-02', '09:43:00', 'Raptor', 'Test', NULL, NULL, 'confirmer'),
(2, 2, 1, 5, 8, 15, '2026-07-08', '09:47:00', 'BMW', NULL, NULL, NULL, 'annuler'),
(3, 2, 1, 1, 8, 3, '2026-01-30', '13:48:00', 'Raptor', NULL, NULL, NULL, 'annuler'),
(4, 2, 1, 1, 8, 3, '2026-01-30', '13:48:00', 'Raptor', NULL, NULL, NULL, 'annuler'),
(6, 2, 1, 1, 8, 2, '2026-01-30', '16:51:00', 'Raptor', NULL, NULL, NULL, 'confirmer'),
(7, 1, 3, NULL, 6, 2, '2026-02-02', '14:27:00', 'Peugot', 'Mon moteur ne marche correctement', NULL, NULL, 'confirmer'),
(9, 2, 3, NULL, 8, 4, '2026-02-04', '07:03:00', 'LAND ROVER', 'Mon moteur ne fonctionne pas bien', NULL, NULL, 'annuler'),
(10, 2, 3, NULL, 8, 3, '2026-02-04', '07:05:00', 'BMW', 'Probleme', NULL, NULL, 'confirmer'),
(11, 2, 3, NULL, 8, 2, '2026-02-03', '09:29:00', 'Raptor', 'Test', NULL, NULL, 'confirmer'),
(12, 2, 4, 5, 8, 2, '2026-02-06', '18:41:00', NULL, 'ézzzz', 2, 'Ankatso', 'annuler');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int NOT NULL,
  `role_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'admin'),
(2, 'chef'),
(3, 'employee'),
(4, 'service client'),
(5, 'utilisateur');

-- --------------------------------------------------------

--
-- Table structure for table `service_client`
--

CREATE TABLE `service_client` (
  `logo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_client`
--

INSERT INTO `service_client` (`logo`, `location`, `facebook`, `instagram`, `whatsapp`) VALUES
('1149044415-logo.png', 'Antananarivo', 'https://www.facebook.com', 'https://www.instagram.com', 'https://www.whatsapp.com');

-- --------------------------------------------------------

--
-- Table structure for table `service_items`
--

CREATE TABLE `service_items` (
  `id` int NOT NULL,
  `service_id` int DEFAULT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `prix` decimal(10,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_items`
--

INSERT INTO `service_items` (`id`, `service_id`, `nom`, `description`, `prix`) VALUES
(1, 1, 'Lavage extérieur', 'Nous proposons un service de lavage automobile complet et soigné, adapté à tous types de véhicules.\r\nNos prestations incluent le lavage extérieur, le nettoyage intérieur, l’aspiration des sièges et tapis, le nettoyage du tableau de bord ainsi que le lavage des vitres.', 15000),
(3, 1, 'Lavage intérieur', 'Nous proposons un service de lavage automobile complet et soigné, adapté à tous types de véhicules.\r\nNos prestations incluent le lavage extérieur, le nettoyage intérieur, l’aspiration des sièges et tapis, le nettoyage du tableau de bord ainsi que le lavage des vitres.', 15000),
(4, 3, 'Réparation moteur', 'Notre service mécanique prend en charge l’entretien et la réparation de votre véhicule pour assurer sa performance, sécurité et longévité.\r\nNous intervenons sur le moteur, le système de freinage, la suspension, l’embrayage, la vidange, la batterie et bien plus encore.', 22000),
(5, 4, 'Pneu crevé', 'Notre service de dépannage est disponible pour vous assister en cas de panne ou d’urgence sur la route.\r\nNous intervenons rapidement pour le démarrage de batterie, le remorquage, les pannes mécaniques légères ou les problèmes imprévus.', 600000),
(6, 1, 'Lavage complet', 'Nous proposons un service de lavage automobile complet et soigné, adapté à tous types de véhicules.\r\nNos prestations incluent le lavage extérieur, le nettoyage intérieur, l’aspiration des sièges et tapis, le nettoyage du tableau de bord ainsi que le lavage des vitres.', 15000),
(9, 4, 'Entretien', 'Notre service de dépannage est disponible pour vous assister en cas de panne ou d’urgence sur la route.\r\nNous intervenons rapidement pour le démarrage de batterie, le remorquage, les pannes mécaniques légères ou les problèmes imprévus.', 600000);

-- --------------------------------------------------------

--
-- Table structure for table `service_types`
--

CREATE TABLE `service_types` (
  `id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_types`
--

INSERT INTO `service_types` (`id`, `nom`, `icon`) VALUES
(1, 'Lavage', 'fas fa-shower'),
(3, 'Mécanique', 'fas fa-wrench'),
(4, 'Dépannage', 'fas fa-car-crash');

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `id` int NOT NULL,
  `chef_id` int NOT NULL,
  `employee_id` int NOT NULL,
  `service_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`id`, `chef_id`, `employee_id`, `service_id`) VALUES
(1, 6, 7, 3),
(2, 8, 10, 3),
(4, 8, 12, 4),
(5, 6, 13, 3),
(6, 6, 14, 4),
(7, 8, 21, 4),
(8, 8, 22, 4),
(9, 8, 23, 3),
(10, 8, 24, 3),
(11, 6, 25, 4),
(12, 6, 26, 4),
(13, 6, 27, 3),
(14, 8, 28, 1),
(15, 6, 29, 1),
(16, 6, 30, 1);

-- --------------------------------------------------------

--
-- Table structure for table `time_garage`
--

CREATE TABLE `time_garage` (
  `garage_id` int NOT NULL,
  `jour` enum('lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ouverture` time DEFAULT NULL,
  `fermeture` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `time_garage`
--

INSERT INTO `time_garage` (`garage_id`, `jour`, `ouverture`, `fermeture`) VALUES
(2, 'lundi', '06:00:00', '18:00:00'),
(2, 'mardi', '06:00:00', '18:00:00'),
(2, 'mercredi', '06:00:00', '18:00:00'),
(2, 'jeudi', '06:00:00', '18:00:00'),
(2, 'vendredi', '06:00:00', '18:00:00'),
(1, 'lundi', '06:00:00', '18:00:00'),
(1, 'mardi', '06:00:00', '18:00:00'),
(1, 'mercredi', '06:00:00', '18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `firstname` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT 'profil-default.png',
  `role_id` int NOT NULL,
  `statut` enum('actif','inactif','pause') COLLATE utf8mb4_general_ci DEFAULT 'actif',
  `createdAt` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `phone`, `photo`, `role_id`, `statut`, `createdAt`) VALUES
(1, 'Angelo', 'Belahy', 'angelo@gmail.com', '$2y$10$oN17V7te6iJH3Q3KSsi3Fe06d7wKkeNA/Dc3oeVZdhPFJiyqYFHwi', '0325782656', '634894549-user.jpeg', 1, 'actif', '2026-01-24 21:55:53'),
(2, 'Bernard', 'François', 'utilisateur1@gmail.com', '$2y$10$LabUyAwsAaTN.zEGTZbLU.DnkaThkKSEm38EhPAi2.6ueXIz5bKOq', '0325901663', '163130345-IMG_8260.jpg', 5, 'actif', '2026-01-24 22:02:01'),
(3, 'Richard', 'Jean', 'utilisateur2@gmail.com', '$2y$10$uW1y4RJgCnXwbsUIXW8qd.hXPWFvvT4d4dWTIySjXQOqE7bDxQv26', '0325688901', '1351182227-IMG_8261.jpg', 5, 'actif', '2026-01-24 22:25:44'),
(4, 'Berline', 'Chantal', 'utilisateur3@gmail.com', '$2y$10$p1MEcBMbjIevGfJh2QyQs.ITpvxtAbPwNocXDFRz1BPnqj9ra2az6', '0325901665', '1953757909-IMG_8262.jpg', 5, 'actif', '2026-01-24 22:26:18'),
(5, 'Jean', 'Paul', 'utilisateur4@gmail.com', '$2y$10$F9udF1bTdgCKLVUi49N1ZO8goGb76SsfRhjnHgUKBDRCQUofWWX7K', '0345543215', '1935815350-user_lunette.jpg', 5, 'actif', '2026-01-24 22:26:53'),
(6, 'Ferdinand', 'Benoit', 'chef-benoit@gmail.fr', '$2y$10$0xsDZ/CoAcKTx/raRfrE5OkNw2xzXNKNqhj1AcfyCH5dq.Zxm6cqu', '0385901665', '607058995-chef_anosizato.jpg', 2, 'actif', '2026-01-24 22:38:46'),
(7, 'Philbert', 'Benoit', 'employee1@gmail.com', '$2y$10$pFi6.DQP2k9w0yGVrucjFOabb23DO3NpHFgGci0K0yHxAtY41mLUC', '0335901612', '6975311863060-IMG_8185.jpg', 3, 'actif', '2026-01-24 23:52:40'),
(8, 'Julien', 'Moreau', 'chef-moreau@gmail.fr', '$2y$10$SIOs8X.QHwdvIyCld1/hguAd448n9njpfxmRbbKjF0.ydN88kdMIi', '0383201622', '758746792-chef.jpg', 2, 'inactif', '2026-01-25 10:11:57'),
(9, 'Veronica', 'Julie', 'angelobelahy@gmail.com', '$2y$10$VQ8Xth2EjSGXLZZWXF7wBuBFZH16zfLBI1KeGzDSC/7c.JE/eWqAu', '0325782655', '477173593-service_client.jpg', 4, 'pause', '2026-01-25 11:43:35'),
(10, 'Roi', 'Berno', 'berno.roi@gmail.com', '$2y$10$iLSuLpk7j.Sm0pmRYZA4kOPQkHLWpTt24cLsO9NIGcVvg4QDBwi5G', '0334368990', '6976f3b6b4ac4-mecanique1.jpg', 3, 'pause', '2026-01-26 07:55:18'),
(11, 'Kirikou', 'Anthoine', 'anthoine@gmail.com', '$2y$10$.sPWFpQ/gHa1zQpv.5HK1uIbvUcFo62Moh9K3OvvFRBGUEO55vFB6', '0321123542', '6976f405ef442-mecanique2.jpg', 3, 'actif', '2026-01-26 07:56:38'),
(12, 'Shyn', 'Meolio', 'meolio@gmail.com', '$2y$10$CsvFLYPbbyuqPJ8VLtqzkeDsLFkSLSkZti.OaDv9bwQlmEqiRMH12', '0321299000', '611360172-depannage1.jpg', 3, 'actif', '2026-01-26 07:57:40'),
(13, 'Filio', 'Gerald', 'gerald@gmail.com', '$2y$10$1u0h6FWVmxGWxI0wJkfNbuyAUjt8TyJM2OmZK/.GbY7bQ4/X2b0la', '0334533322', '6976f49dd54ae-mecanique2.jpg', 3, 'actif', '2026-01-26 07:59:10'),
(14, 'Gerlado', 'Crique', 'crique.geraldo@gmail.com', '$2y$10$ZWg/7gHAT.j8qRPMtzYiA.0.kxyuVZFJp4mwbsCMP.sBmsNE2zzKy', '0322211111', '6976f4ceafe00-depannage1.jpg', 3, 'pause', '2026-01-26 07:59:58'),
(21, 'Hill', 'Lion', 'lion.hill@gmail.com', '$2y$10$blUE.awHXcEHhZok9GvW2.Vt1TUOhqy2cOEmdI2AR4ygw8DpiQLLC', '0325322288', '69820d9e16dcd-depannage2.jpg', 3, 'actif', '2026-02-03 18:00:46'),
(22, 'Zo', 'Denise', 'denise.zo@gmail.com', '$2y$10$YV4L8fJRwjgTO10YKd62zOqQFYeeTUmOEau8Xi8cNK..MEBHp5ueq', '0332201663', '69820de2f30e6-depannage3.jpg', 3, 'actif', '2026-02-03 18:01:55'),
(23, 'Rim', 'Rim', 'rim@gmail.com', '$2y$10$.YnuztEXjslfUEhQ4huZr.tozxKIDaMMtj.EqwM1sx3tdl/Le25ya', '0335543344', '69820e52eef04-mecanique2.jpg', 3, 'actif', '2026-02-03 18:03:47'),
(24, 'Melereon', 'Melereon', 'melereon@gmail.com', '$2y$10$36hVBkh/s1BeTdocuXbyvu/DHJRIWXCw3NxW.ameuOyv23xuLv4bm', '0346655532', '69820e7a9f87c-mecanique3.jpg', 3, 'actif', '2026-02-03 18:04:26'),
(25, 'Ferdina', 'Ferdina', 'ferdina@gmail.com', '$2y$10$xUAwc7z8rH8KzFAfJNye7edcgoHSf0Tpb0XZCainup9fLRNfJZ8XK', '0381511321', '69820ef4a50ab-depannage2.jpg', 3, 'actif', '2026-02-03 18:06:29'),
(26, 'Robin', 'Ben', 'ben.robin@gmail.com', '$2y$10$BgIOxISExMIeT2QcfTHq8.LGeKheelmCHu6gZFtzmdy3eEMAArS8i', '0382134498', '69820f3486e9b-depannage3.jpg', 3, 'actif', '2026-02-03 18:07:32'),
(27, 'George', 'King', 'king.gearge@gmail.com', '$2y$10$nOO199RdUkA7hoegA8ZcB.IC1xxzSoehBe/6uSTFkJYtJ1sHATuWi', '0343421189', '69820f8018c6f-mecanique3.jpg', 3, 'actif', '2026-02-03 18:08:48'),
(28, 'Christiano', 'Ronaldo', 'ronaldo@gmail.com', '$2y$10$GTF1NaeqM8UsPxk3yAMm5ujBcuwJt4QOmqECmXtVViP4Bf2WiOYwS', '0384433309', '698211e8226ed-lavage1.jpg', 3, 'actif', '2026-02-03 18:19:04'),
(29, 'Dy', 'General', 'dy@gmail.com', '$2y$10$O3YerAe4roEHn.Y2dtZHqeHDujOO.cigfv2JHLXTH7rSeSe4KKPxm', '0325543256', '698212f0c9b81-lavage1.jpg', 3, 'actif', '2026-02-03 18:23:29'),
(30, 'Judo', 'Cric', 'cric.judo@gmail.com', '$2y$10$JbFztvYXk/ikTksFyaswJO9OHGDzFu0JTWPu886.cxFsriJ.ndknC', '0325900121', '6982138119265-lavage2.jpg', 3, 'actif', '2026-02-03 18:25:53'),
(35, 'Test', 'Test', 'test@gmail.com', '$2y$10$A/WQZHiEZJNoiZO4qLSQMO6hP.aufykw1dzRpFF9xvOMyQNrsvIXG', '0325901611', 'profil-default.png', 5, 'actif', '2026-02-05 15:12:51');

-- --------------------------------------------------------

--
-- Table structure for table `why_us`
--

CREATE TABLE `why_us` (
  `id` int NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `why_us`
--

INSERT INTO `why_us` (`id`, `icon`, `titre`, `description`, `image`) VALUES
(1, 'fas fa-check-circle', 'Qualité garantie', 'Travail soigné avec produits fiables pour protéger durablement votre véhicule automobile', '69781784eee18-img1.jpg'),
(2, 'fas fa-handshake', 'Rapidité assurée', 'Intervention rapide tout en garantissant qualité et sécurité pour votre voiture.', '697818da15c28-2.jpg'),
(3, 'fas fa-stopwatch', 'Équipe qualifiée', 'Mécaniciens expérimentés offrant conseils fiables et solutions adaptées à chaque client.', '6978193ea10e6-mecanique.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `astuces`
--
ALTER TABLE `astuces`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_shop`
--
ALTER TABLE `category_shop`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chef_garages`
--
ALTER TABLE `chef_garages`
  ADD KEY `garage_id` (`garage_id`),
  ADD KEY `chef_id` (`chef_id`);

--
-- Indexes for table `commande_shop`
--
ALTER TABLE `commande_shop`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `garages`
--
ALTER TABLE `garages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `garage_services`
--
ALTER TABLE `garage_services`
  ADD KEY `garage_id` (`garage_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `intro_video`
--
ALTER TABLE `intro_video`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produit_shop`
--
ALTER TABLE `produit_shop`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `garage_id` (`garage_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_items`
--
ALTER TABLE `service_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `service_types`
--
ALTER TABLE `service_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nom` (`nom`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chef_id` (`chef_id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `why_us`
--
ALTER TABLE `why_us`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `astuces`
--
ALTER TABLE `astuces`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `avis`
--
ALTER TABLE `avis`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `category_shop`
--
ALTER TABLE `category_shop`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `commande_shop`
--
ALTER TABLE `commande_shop`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `garages`
--
ALTER TABLE `garages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `intro_video`
--
ALTER TABLE `intro_video`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `produit_shop`
--
ALTER TABLE `produit_shop`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `service_items`
--
ALTER TABLE `service_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `service_types`
--
ALTER TABLE `service_types`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `why_us`
--
ALTER TABLE `why_us`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chef_garages`
--
ALTER TABLE `chef_garages`
  ADD CONSTRAINT `chef_garages_ibfk_1` FOREIGN KEY (`garage_id`) REFERENCES `garages` (`id`),
  ADD CONSTRAINT `chef_garages_ibfk_2` FOREIGN KEY (`chef_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `garage_services`
--
ALTER TABLE `garage_services`
  ADD CONSTRAINT `garage_services_ibfk_1` FOREIGN KEY (`garage_id`) REFERENCES `garages` (`id`),
  ADD CONSTRAINT `garage_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `service_types` (`id`);

--
-- Constraints for table `produit_shop`
--
ALTER TABLE `produit_shop`
  ADD CONSTRAINT `produit_shop_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `category_shop` (`id`),
  ADD CONSTRAINT `produit_shop_ibfk_2` FOREIGN KEY (`garage_id`) REFERENCES `garages` (`id`);

--
-- Constraints for table `service_items`
--
ALTER TABLE `service_items`
  ADD CONSTRAINT `service_items_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `service_types` (`id`);

--
-- Constraints for table `teams`
--
ALTER TABLE `teams`
  ADD CONSTRAINT `teams_ibfk_1` FOREIGN KEY (`chef_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `teams_ibfk_2` FOREIGN KEY (`employee_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `teams_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `service_types` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
