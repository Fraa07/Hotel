-- Dump SQL del database del progetto HotelBooking.
-- Contiene struttura tabelle, vincoli e dati di esempio.

-- Impostazioni iniziali della sessione SQL.
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `5i11_hotel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `camera`
--

CREATE TABLE `camera` (
  `id_camera` int NOT NULL,
  `id_hotel` int DEFAULT NULL,
  `numero` int DEFAULT NULL,
  `tipologia` enum('singola','doppia','suite') DEFAULT NULL,
  `stato` enum('libera','occupata','manutenzione') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `camera`
--

INSERT INTO `camera` (`id_camera`, `id_hotel`, `numero`, `tipologia`, `stato`) VALUES
(1, 1, 101, 'singola', 'libera'),
(2, 1, 102, 'doppia', 'libera'),
(3, 1, 103, 'suite', 'manutenzione'),
(4, 2, 201, 'doppia', 'libera'),
(5, 2, 202, 'suite', 'libera'),
(6, 3, 301, 'singola', 'libera'),
(7, 3, 302, 'doppia', 'occupata'),
(8, 4, 401, 'singola', 'libera'),
(9, 4, 402, 'doppia', 'libera'),
(10, 4, 403, 'suite', 'libera'),
(11, 5, 501, 'singola', 'libera'),
(12, 5, 502, 'doppia', 'occupata'),
(13, 5, 503, 'suite', 'manutenzione'),
(14, 6, 601, 'singola', 'libera'),
(15, 6, 602, 'doppia', 'libera'),
(16, 6, 603, 'suite', 'libera'),
(17, 7, 701, 'singola', 'libera'),
(18, 7, 702, 'doppia', 'libera'),
(19, 7, 703, 'suite', 'occupata'),
(20, 8, 801, 'singola', 'libera'),
(21, 8, 802, 'doppia', 'libera'),
(22, 8, 803, 'suite', 'libera');

-- --------------------------------------------------------

--
-- Table structure for table `hotel`
--

CREATE TABLE `hotel` (
  `id_hotel` int NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `indirizzo` varchar(200) DEFAULT NULL,
  `stelle` int DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `hotel`
--

INSERT INTO `hotel` (`id_hotel`, `nome`, `indirizzo`, `stelle`, `foto`) VALUES
(1, 'Hotel Milano Centro', 'Via Roma 10, Milano', 4, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=600'),
(2, 'Grand Palace', 'Piazza Duomo 5, Milano', 5, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=600'),
(3, 'Hotel Lago', 'Via Lago 22, Como', 3, 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?w=600'),
(4, 'Hotel Riviera', 'Lungomare 12, Rimini', 4, 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=600'),
(5, 'Alpine Resort', 'Via delle Nevi 18, Cortina', 5, 'https://images.unsplash.com/photo-1501117716987-c8e1ecb210f8?w=600'),
(6, 'City Inn Roma', 'Via Appia 45, Roma', 3, 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=600'),
(7, 'Hotel Napoli Mare', 'Via Posillipo 77, Napoli', 4, 'https://images.unsplash.com/photo-1521783988139-893ce32b9f4a?w=600'),
(8, 'Venice Boutique', 'Calle San Marco 5, Venezia', 5, 'https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?w=600');

-- --------------------------------------------------------

--
-- Table structure for table `prenotazione`
--

CREATE TABLE `prenotazione` (
  `id_prenotazione` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_camera` int DEFAULT NULL,
  `data_inizio` date DEFAULT NULL,
  `data_fine` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pasword` varchar(255) NOT NULL,
  `nome` varchar(50) DEFAULT NULL,
  `cognome` varchar(50) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `tentativi` int DEFAULT '0',
  `bloccato_fino` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `camera`
--
ALTER TABLE `camera`
  ADD PRIMARY KEY (`id_camera`),
  ADD KEY `id_hotel` (`id_hotel`);

--
-- Indexes for table `hotel`
--
ALTER TABLE `hotel`
  ADD PRIMARY KEY (`id_hotel`);

--
-- Indexes for table `prenotazione`
--
ALTER TABLE `prenotazione`
  ADD PRIMARY KEY (`id_prenotazione`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_camera` (`id_camera`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `camera`
--
ALTER TABLE `camera`
  MODIFY `id_camera` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `hotel`
--
ALTER TABLE `hotel`
  MODIFY `id_hotel` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `prenotazione`
--
ALTER TABLE `prenotazione`
  MODIFY `id_prenotazione` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `camera`
--
ALTER TABLE `camera`
  ADD CONSTRAINT `camera_ibfk_1` FOREIGN KEY (`id_hotel`) REFERENCES `hotel` (`id_hotel`);

--
-- Constraints for table `prenotazione`
--
ALTER TABLE `prenotazione`
  ADD CONSTRAINT `prenotazione_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `prenotazione_ibfk_2` FOREIGN KEY (`id_camera`) REFERENCES `camera` (`id_camera`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
