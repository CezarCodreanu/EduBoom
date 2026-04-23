-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gazdă: 127.0.0.1
-- Timp de generare: nov. 28, 2024 la 08:30 PM
-- Versiune server: 10.4.28-MariaDB
-- Versiune PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Bază de date: `sitegl`
--

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `users`
--

CREATE TABLE `users` (
  `ID` int(10) NOT NULL,
  `Nume` varchar(32) NOT NULL,
  `Parola` varchar(255) NOT NULL,
  `Email` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Eliminarea datelor din tabel `users`
--

INSERT INTO `users` (`ID`, `Nume`, `Parola`, `Email`) VALUES
(11, 'Crap', '$2y$10$4WqKnEOgswLFuzk1bcOANuljxo8zlKckHmVp2.YDw3Dsh.b7OR4t6', 'crap@yahoo.com'),
(12, 'Cezar', '$2y$10$Z6oLQKtbLkAcJh51bPSc2es/Uu1JoYakRh2dkO4Uk1O6aPH6N4YHS', 'cezar@yahoo.com'),
(14, 'codrica', '$2y$10$ek524AQtfDf/kQH50/2phekM1TUGvKsg6Wkpfjw6aoW1727MY71Ea', 'cezasv@yahoo.com'),
(15, 'Carp', '$2y$10$PsC4liYnAmqN2pszQKP6JenSb3aDbQ0Pw9U/VoNVKuT88tDNtv/0e', 'carp123@yahoo.com');

--
-- Indexuri pentru tabele eliminate
--

--
-- Indexuri pentru tabele `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT pentru tabele eliminate
--

--
-- AUTO_INCREMENT pentru tabele `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
