-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 02:53 PM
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
-- Database: `sst_proyecto`
--

-- --------------------------------------------------------

--
-- Table structure for table `incidentes`
--

CREATE TABLE `incidentes` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `trabajador` varchar(100) NOT NULL,
  `area` varchar(100) NOT NULL,
  `tipo_incidente` varchar(100) NOT NULL,
  `gravedad` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'Reportado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incidentes`
--

INSERT INTO `incidentes` (`id`, `fecha`, `trabajador`, `area`, `tipo_incidente`, `gravedad`, `descripcion`, `estado`) VALUES
(1, '2026-05-12', 'Carlos Pérez', 'Bodega', 'Caída a nivel', 'Leve', 'El trabajador resbaló por piso mojado, sin lesiones graves.', 'Cerrado'),
(2, '2026-06-03', 'Ana Gómez', 'Planta de producción', 'Corte con herramienta', 'Moderado', 'Corte superficial en mano izquierda al manipular cuchilla industrial.', 'En investigación'),
(3, '2026-06-20', 'Luis Martínez', 'Oficina', 'Caída de objeto', 'Leve', 'Caja cayó de un estante, golpe leve en hombro.', 'Reportado'),
(5, '2026-06-30', 'PRUEBA', 'BODEGA', 'CAIDA', 'Moderado', 'PRUEBA', 'Reportado');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios_registrados`
--

CREATE TABLE `usuarios_registrados` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `mensaje` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios_registrados`
--

INSERT INTO `usuarios_registrados` (`id`, `nombre`, `correo`, `mensaje`, `fecha_registro`) VALUES
(1, 'prueba ', 'prueba@gmail.com', 'mas pruebas ', '2026-07-01 02:29:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `incidentes`
--
ALTER TABLE `incidentes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usuarios_registrados`
--
ALTER TABLE `usuarios_registrados`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `incidentes`
--
ALTER TABLE `incidentes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `usuarios_registrados`
--
ALTER TABLE `usuarios_registrados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
