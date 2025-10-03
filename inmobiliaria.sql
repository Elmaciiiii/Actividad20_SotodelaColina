-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-10-2025 a las 09:11:19
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `inmobiliaria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viviendas`
--

CREATE TABLE `viviendas` (
  `id` int(3) NOT NULL,
  `tipo` varchar(15) DEFAULT NULL,
  `zona` varchar(15) DEFAULT NULL,
  `direccion` varchar(30) DEFAULT NULL,
  `dormitorios` int(1) DEFAULT NULL,
  `precio` float(10,2) DEFAULT NULL,
  `tamano` int(5) DEFAULT NULL,
  `extras` set('Piscina','Jardín','Garage','Parrilla','Seguridad 24hs','SUM') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viviendas`
--

INSERT INTO `viviendas` (`id`, `tipo`, `zona`, `direccion`, `dormitorios`, `precio`, `tamano`, `extras`) VALUES
(6, 'Departamento', 'Este', 'Carlos Tejedor 3681', 5, 120000.00, 20, 'Jardín'),
(7, 'Departamento', 'Este', 'Carlos Tejedor 3684', 1, 20.00, 200, 'Jardín,Garage'),
(8, 'Local', 'Centro', 'Mendoza 4374', 1, 125000.00, 500, 'Jardín,SUM'),
(9, 'Cochera', 'Este', 'Carlos Tejedor 3600', 5, 50000.00, 60, 'Garage,Seguridad 24hs'),
(10, 'Departamento', 'Este', 'dasdasd', 1, 33.00, 33, 'Piscina'),
(12, 'PH', 'Oeste', 'Mendoza 4374', 4, 500.00, 40, 'Garage,Seguridad 24hs');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `viviendas`
--
ALTER TABLE `viviendas`
  MODIFY `id` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
