-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2025 a las 01:04:06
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
-- Base de datos: `educacionit`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `litros` float NOT NULL,
  `precio` float NOT NULL,
  `precio_descuento` float NOT NULL,
  `marca` varchar(20) NOT NULL,
  `imagen` varchar(150) NOT NULL,
  `sabor` text NOT NULL,
  `SKU` text NOT NULL,
  `categoriaId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `litros`, `precio`, `precio_descuento`, `marca`, `imagen`, `sabor`, `SKU`, `categoriaId`) VALUES
(1, 'Coca-Cola Sabor Original', 2.25, 36360, 25452, 'Coca Cola', 'https://coca-colaentucasa.com/media/catalog/product/c/o/coccol-orig-nor-pet-2.25l-8pz_1.jpg?optimize', 'Cola Original', 'COCCOL-ORIG-NOR-PET-2.25L-8pz', 1),
(2, 'Coca-Cola Sabor Original 1,75 Lt', 1.75, 30600, 27540, 'Coca Cola', 'https://coca-colaentucasa.com/media/catalog/product/c/o/coccol-orig-nor-pet-2.25l-8pz_1.jpg?optimize', 'Cola Original', 'COCCOL-ORIG-NOR-PET-1.75L-8pz', 1),
(3, 'Benedictino Sin Gas 600 Ml', 0.6, 16200, 12960, 'Benedictino', 'https://coca-colaentucasa.com/media/catalog/product/7/7/7790895647741-femsa2_1.png?optimize=low&fit=', 'Original-Limón', 'BEN-SINGAS-NOR-PET-600ml-12pz', 2);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
