-- Baza danych dla systemu postaci
-- Data utworzenia: 02.12.2025
-- Silnik: MariaDB 10.4.32
-- PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Baza: `creator`
--

-- --------------------------------------------------------

--
-- Tabela dla postaci graczy
--

CREATE TABLE `characters` (
  `id` int(11) NOT NULL,
  `nickname` varchar(50) NOT NULL,
  `class` varchar(30) NOT NULL,
  `strength` int(11) NOT NULL,
  `intelligence` int(11) NOT NULL,
  `agility` int(11) NOT NULL,
  `level` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Klucze dla tabeli `characters`
--
ALTER TABLE `characters`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT dla tabeli `characters`
--
ALTER TABLE `characters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;