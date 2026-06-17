-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2026 at 10:00 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `restorani_baza`
--

-- --------------------------------------------------------

--
-- Table structure for table `gradovi`
--

CREATE TABLE `gradovi` (
  `id` int(11) NOT NULL,
  `naziv` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gradovi`
--

INSERT INTO `gradovi` (`id`, `naziv`) VALUES
(1, 'Beograd'),
(4, 'Kragujevac'),
(3, 'Niš'),
(2, 'Novi Sad');

-- --------------------------------------------------------

--
-- Table structure for table `korisnici`
--

CREATE TABLE `korisnici` (
  `id` int(11) NOT NULL,
  `ime` varchar(30) NOT NULL,
  `prezime` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `lozinka` varchar(255) NOT NULL,
  `uloga_id` int(11) NOT NULL,
  `aktivan` tinyint(1) DEFAULT 1,
  `aktivacioni_token` varchar(100) DEFAULT NULL,
  `zakljucan` tinyint(1) DEFAULT 0,
  `broj_pokusaja` int(11) DEFAULT 0,
  `vreme_poslednjeg_pokusaja` datetime DEFAULT NULL,
  `vreme_registracije` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `korisnici`
--

INSERT INTO `korisnici` (`id`, `ime`, `prezime`, `email`, `lozinka`, `uloga_id`, `aktivan`, `aktivacioni_token`, `zakljucan`, `broj_pokusaja`, `vreme_poslednjeg_pokusaja`, `vreme_registracije`) VALUES
(1, 'Milan', 'Adminovic', 'admin@gmail.com', '$2y$10$C8.wS.8NbyL30X9k0MvNseC9R9Kx4y3C7v9a2C3eFfA7vXg6E9o62', 1, 1, NULL, 0, 0, NULL, '2026-06-15 19:32:54'),
(2, 'Petar', 'Petrovic', 'korisnik@gmail.com', '$2y$10$C8.wS.8NbyL30X9k0MvNseC9R9Kx4y3C7v9a2C3eFfA7vXg6E9o62', 2, 1, NULL, 0, 1, '2026-06-15 21:39:42', '2026-06-15 19:32:54'),
(3, 'Korisnik', 'Korisnik', 'korisnik1@gmail.com', '$2y$10$cq4trAbKT0qYldbsV5Z2SuYh.SuNQGCxJJgJGMtPweYVu15vryqsG', 2, 1, 'cf8f5018f924a36905f69f342578f810', 0, 0, NULL, '2026-06-15 19:40:20'),
(4, 'admin', 'admin', 'admin1@gmail.com', '$2y$10$Lbn7hV.u/0i9mXMx7OXKQebVZSx4l0u26a.oiRvoDiI3hKHSgI0zu', 1, 1, NULL, 0, 0, NULL, '2026-06-15 19:45:16');

-- --------------------------------------------------------

--
-- Table structure for table `logovanja_korisnika`
--

CREATE TABLE `logovanja_korisnika` (
  `id` int(11) NOT NULL,
  `korisnik_id` int(11) NOT NULL,
  `vreme_logovanja` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `logovanja_korisnika`
--

INSERT INTO `logovanja_korisnika` (`id`, `korisnik_id`, `vreme_logovanja`) VALUES
(1, 2, '2026-06-15 17:32:54'),
(2, 1, '2026-06-15 18:32:54'),
(3, 3, '2026-06-15 19:43:07'),
(4, 4, '2026-06-15 19:46:05'),
(5, 4, '2026-06-15 19:47:08'),
(6, 4, '2026-06-16 12:24:54'),
(7, 3, '2026-06-16 12:25:34'),
(8, 4, '2026-06-16 12:26:00'),
(9, 4, '2026-06-16 12:32:50'),
(10, 4, '2026-06-16 12:48:19'),
(11, 3, '2026-06-17 18:37:35'),
(12, 4, '2026-06-17 18:37:51'),
(13, 4, '2026-06-17 18:57:23'),
(14, 3, '2026-06-17 19:29:10'),
(15, 3, '2026-06-17 19:31:50');

-- --------------------------------------------------------

--
-- Table structure for table `restorani`
--

CREATE TABLE `restorani` (
  `id` int(11) NOT NULL,
  `naziv` varchar(100) NOT NULL,
  `slika_original` varchar(255) NOT NULL,
  `slika_thumb` varchar(255) NOT NULL,
  `cena_indeks` int(11) NOT NULL CHECK (`cena_indeks` between 1 and 4),
  `grad_id` int(11) NOT NULL,
  `opis` text NOT NULL,
  `vreme_kreiranja` timestamp NOT NULL DEFAULT current_timestamp(),
  `adresa` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restorani`
--

INSERT INTO `restorani` (`id`, `naziv`, `slika_original`, `slika_thumb`, `cena_indeks`, `grad_id`, `opis`, `vreme_kreiranja`, `adresa`) VALUES
(1, 'Restoran Lorenzo & Kakalamba', 'lorenzo.jpg', 'lorenzo.jpg', 3, 1, 'Jedinstven spoj firentinske i pirotske kuhinje u samom srcu Beograda, ambijent koji nikoga ne ostavlja ravnodušnim.', '2026-06-15 19:32:54', 'Cetinjska 26, Beograd'),
(2, 'Salaš 137', 'salas137.jpg', 'salas137.jpg', 2, 2, 'Autentični vojvođanski ambijent na Čeneju, idealan za uživanje u domaćoj hrani, tamburašima i vrhunskim lokalnim vinima.', '2026-06-15 19:32:54', 'Međunarodni put 137, Beograd'),
(3, 'Kafana Galija', 'galija.jpg', 'galija.jpg', 1, 3, 'Kultno niško mesto sa tradicijom dugom nekoliko decenija. Poznato po vrhunskom roštilju na ćumur i boemskoj atmosferi.', '2026-06-15 19:32:54', 'Nikole Pašića 35, Niš'),
(4, 'Frida', 'frida.jpg', 'frida.jpg', 3, 1, 'Mesto strasti, dobre hrane i žive muzike u Beton Hali. Kombinacija španskih i meksičkih ukusa sa pogledom na Savu.', '2026-06-16 12:38:55', 'Karađorđeva 2-4, Beton Hala, Beograd'),
(5, 'Kafana Upitnik', 'upitnik.jpg', 'upitnik.jpg', 2, 1, 'Najstarija kafana u Beogradu, osnovana davne 1823. godine. Autentičan ambijent sa tradicionalnim srpskim jelima pod sačem.', '2026-06-16 12:38:55', 'Kralja Petra 6, Beograd'),
(6, 'Tri Šešira', 'tri_sesira.jpg', 'tri_sesira.jpg', 4, 1, 'Biser Skadarlije koji čuva duh starog Beograda od 1864. godine. Poznat po tamburašima i vrhunskim nacionalnim specijalitetima.', '2026-06-16 12:38:55', 'Skadarska 29, Beograd'),
(7, 'Project 72 Wine & Deli', 'project72.jpg', 'project72.jpg', 3, 2, 'Moderan novosadski restoran posvećen lokalnim namirnicama i vrhunskim srpskim vinima spakovanim u kreativne i moderne tanjire.', '2026-06-16 12:38:55', 'Kosovska 7a, Novi Sad'),
(8, 'Čarda Aqua Doria', 'aqua_doria.jpg', 'aqua_doria.jpg', 2, 2, 'Smeštena na samoj obali Dunava podno Petrovaradinske tvrđave. Najbolja riblja čorba, pečeni som i nezaobilazni tamburaši.', '2026-06-16 12:38:55', 'Kamenički put bb, Petrovaradin'),
(9, 'Kafana Mrak', 'mrak.jpg', 'mrak.jpg', 1, 3, 'Legendarna niška kafana gde se za mesto uvek traži karta više. Gurmanska pljeskavica, domaća vešalica i čuvene niške salate.', '2026-06-16 12:38:55', 'Bulevar 12. februara br. 93, Niš'),
(10, 'Stambolijski', 'stambolijski.jpg', 'stambolijski.jpg', 3, 3, 'Restoran smešten u orijentalnom zdanju iz 19. veka u Nišu. Spoj tradicionalne balkanske kuhinje i modernog kulinarstva.', '2026-06-16 12:38:55', 'Koste Stamenkovića 9, Niš'),
(11, 'Restoran Panorama', 'panorama.jpg', 'panorama.jpg', 4, 4, 'Smešten na vrhu hotela u Kragujevcu sa spektakularnim pogledom na ceo grad. Internacionalni meni i bogata karta pića.', '2026-06-16 12:38:55', 'Slobode 32, Kragujevac'),
(12, 'Kafana Balkan', 'balkan.jpg', 'balkan.jpg', 1, 4, 'Tradicionalno mesto u Kragujevcu za ljubitelje kuvanih jela, domaće proje, kajmaka i pravog šumadijskog pečenja.', '2026-06-16 12:38:55', 'Trg Radomira Putnika 3, Kragujevac'),
(13, 'Amici', 'amici.jpg', 'amici.jpg', 2, 1, 'Mali, ušuškani italijanski restoran na Vračaru. Autentične paste, rižota i pice iz krušne peći u porodičnoj atmosferi.', '2026-06-16 12:38:55', 'Borislava Pekića 1, Vračar, Beograd');

-- --------------------------------------------------------

--
-- Table structure for table `rezervacije`
--

CREATE TABLE `rezervacije` (
  `id` int(11) NOT NULL,
  `korisnik_id` int(11) NOT NULL,
  `restoran_id` int(11) NOT NULL,
  `datum_rezervacije` date NOT NULL,
  `vreme_rezervacije` varchar(10) NOT NULL,
  `broj_osoba` int(11) NOT NULL,
  `vreme_kreiranja` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rezervacije`
--

INSERT INTO `rezervacije` (`id`, `korisnik_id`, `restoran_id`, `datum_rezervacije`, `vreme_rezervacije`, `broj_osoba`, `vreme_kreiranja`) VALUES
(1, 2, 1, '2026-06-20', '20:00', 4, '2026-06-15 19:32:54'),
(2, 2, 2, '2026-06-21', '14:30', 2, '2026-06-15 19:32:54'),
(3, 3, 3, '2026-06-17', '18:00', 2, '2026-06-15 19:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `uloge`
--

CREATE TABLE `uloge` (
  `id` int(11) NOT NULL,
  `naziv` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `uloge`
--

INSERT INTO `uloge` (`id`, `naziv`) VALUES
(1, 'Admin'),
(2, 'Korisnik');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gradovi`
--
ALTER TABLE `gradovi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `naziv` (`naziv`);

--
-- Indexes for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `uloga_id` (`uloga_id`);

--
-- Indexes for table `logovanja_korisnika`
--
ALTER TABLE `logovanja_korisnika`
  ADD PRIMARY KEY (`id`),
  ADD KEY `korisnik_id` (`korisnik_id`);

--
-- Indexes for table `restorani`
--
ALTER TABLE `restorani`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grad_id` (`grad_id`);

--
-- Indexes for table `rezervacije`
--
ALTER TABLE `rezervacije`
  ADD PRIMARY KEY (`id`),
  ADD KEY `korisnik_id` (`korisnik_id`),
  ADD KEY `restoran_id` (`restoran_id`);

--
-- Indexes for table `uloge`
--
ALTER TABLE `uloge`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `naziv` (`naziv`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gradovi`
--
ALTER TABLE `gradovi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `korisnici`
--
ALTER TABLE `korisnici`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `logovanja_korisnika`
--
ALTER TABLE `logovanja_korisnika`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `restorani`
--
ALTER TABLE `restorani`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `rezervacije`
--
ALTER TABLE `rezervacije`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `uloge`
--
ALTER TABLE `uloge`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `korisnici`
--
ALTER TABLE `korisnici`
  ADD CONSTRAINT `korisnici_ibfk_1` FOREIGN KEY (`uloga_id`) REFERENCES `uloge` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `logovanja_korisnika`
--
ALTER TABLE `logovanja_korisnika`
  ADD CONSTRAINT `logovanja_korisnika_ibfk_1` FOREIGN KEY (`korisnik_id`) REFERENCES `korisnici` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restorani`
--
ALTER TABLE `restorani`
  ADD CONSTRAINT `restorani_ibfk_1` FOREIGN KEY (`grad_id`) REFERENCES `gradovi` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `rezervacije`
--
ALTER TABLE `rezervacije`
  ADD CONSTRAINT `rezervacije_ibfk_1` FOREIGN KEY (`korisnik_id`) REFERENCES `korisnici` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `rezervacije_ibfk_2` FOREIGN KEY (`restoran_id`) REFERENCES `restorani` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
