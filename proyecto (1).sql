-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-11-2025 a las 22:16:19
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `iddetalle` int(11) NOT NULL,
  `idventa` int(11) NOT NULL,
  `idproducto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`iddetalle`, `idventa`, `idproducto`, `cantidad`, `subtotal`) VALUES
(1, 7, 4, 1, 15.00),
(2, 8, 4, 3, 45.00),
(3, 9, 4, 1, 15.00),
(4, 10, 4, 2, 30.00),
(5, 11, 4, 1, 15.00),
(6, 13, 5, 2, 40.00),
(7, 14, 5, 2, 40.00),
(8, 17, 4, 5, 75.00),
(9, 18, 5, 2, 40.00),
(10, 20, 4, 2, 30.00),
(11, 20, 7, 1, 15.00),
(12, 21, 6, 1, 25.00),
(13, 22, 4, 2, 30.00),
(14, 23, 8, 1, 20.00),
(15, 24, 7, 1, 15.00),
(16, 35, 7, 1, 15.00),
(17, 36, 4, 1, 15.00),
(18, 37, 13, 2, 40.00),
(19, 38, 4, 2, 30.00),
(20, 39, 13, 2, 40.00),
(21, 39, 17, 2, 20.00),
(22, 40, 4, 1, 15.00),
(23, 40, 7, 1, 15.00),
(24, 41, 4, 2, 30.00),
(25, 41, 13, 1, 20.00),
(26, 42, 6, 2, 50.00),
(27, 43, 6, 2, 50.00),
(28, 44, 16, 2, 20.00),
(29, 44, 13, 1, 20.00),
(30, 45, 4, 1, 15.00),
(31, 45, 8, 1, 20.00),
(32, 46, 7, 1, 15.00),
(33, 46, 15, 1, 10.00),
(34, 47, 14, 1, 20.00),
(35, 48, 4, 2, 30.00),
(36, 48, 7, 1, 15.00),
(37, 48, 6, 1, 25.00),
(38, 49, 4, 1, 15.00),
(39, 49, 5, 1, 20.00),
(40, 49, 7, 1, 15.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `idproducto` int(11) NOT NULL,
  `nombreproducto` varchar(50) NOT NULL,
  `precio` float NOT NULL,
  `stock` int(11) NOT NULL,
  `categoria` enum('plato','jugo') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`idproducto`, `nombreproducto`, `precio`, `stock`, `categoria`) VALUES
(4, 'Pollo Comun', 15, 0, 'plato'),
(5, 'Pipocas de Pollo', 20, 0, 'plato'),
(6, 'Salchi Pollo', 25, 0, 'plato'),
(7, 'Coca Cola 1L', 15, 9, 'jugo'),
(8, 'Fanta 3L', 20, 8, 'jugo'),
(9, 'Sprite 3L', 20, 8, 'jugo'),
(10, 'Doble mixto', 20, 0, 'plato'),
(11, 'Milanesa', 17, 0, 'plato'),
(13, 'JUGO DEL VALLE', 20, 7, 'jugo'),
(14, 'Silpancho', 20, 1, 'plato'),
(15, 'sopita', 10, 0, 'plato'),
(16, 'sopa', 10, 0, 'plato'),
(17, 'maruchan', 10, 0, 'plato'),
(18, 'mila', 10, 0, 'plato');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `idreporte` int(11) NOT NULL,
  `idventa` int(11) DEFAULT NULL,
  `fecha` date NOT NULL,
  `total_platos` decimal(10,2) DEFAULT 0.00,
  `total_jugos` decimal(10,2) DEFAULT 0.00,
  `total_general` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `reportes`
--

INSERT INTO `reportes` (`idreporte`, `idventa`, `fecha`, `total_platos`, `total_jugos`, `total_general`) VALUES
(1, NULL, '2025-11-17', 20.00, 0.00, 20.00),
(2, NULL, '2025-11-18', 55.00, 15.00, 70.00),
(3, NULL, '2025-11-19', 35.00, 15.00, 50.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `idusuario` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` int(11) NOT NULL,
  `nombreusuario` varchar(50) NOT NULL,
  `telefono` int(11) NOT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'cajero'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`idusuario`, `usuario`, `password`, `nombreusuario`, `telefono`, `rol`) VALUES
(1, 'admin', 1234, 'Administrador', 6666, 'admin'),
(2, 'facu', 1310, 'Facundo Mamani', 3434, 'cajero'),
(3, 'omarin', 0, 'Omar', 7676, 'cajero');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `idventa` int(11) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `idusuario` int(11) NOT NULL,
  `cliente` varchar(100) DEFAULT 'Cliente',
  `tipo` varchar(50) DEFAULT 'Local'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish2_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`idventa`, `fecha`, `total`, `idusuario`, `cliente`, `tipo`) VALUES
(7, '2025-09-30 23:03:02', 15.00, 1, 'Cliente', 'Local'),
(8, '2025-09-30 23:04:32', 45.00, 1, 'Cliente', 'Local'),
(9, '2025-09-30 23:12:22', 15.00, 1, 'Cliente', 'Local'),
(10, '2025-09-30 23:47:08', 30.00, 1, 'Cliente', 'Local'),
(11, '2025-09-30 23:51:38', 15.00, 1, 'Cliente', 'Local'),
(12, '2025-10-15 21:11:36', 15.00, 1, 'Cliente', 'Local'),
(13, '2025-10-16 22:47:23', 40.00, 1, 'Cliente', 'Local'),
(14, '2025-10-16 22:47:35', 40.00, 1, 'Cliente', 'Local'),
(15, '2025-10-16 22:47:46', 60.00, 1, 'Cliente', 'Local'),
(16, '2025-10-16 22:52:02', 60.00, 1, 'Cliente', 'Local'),
(17, '2025-10-16 23:41:09', 75.00, 1, 'Cliente', 'Local'),
(18, '2025-10-16 23:43:41', 40.00, 1, 'Cliente', 'Local'),
(20, '2025-10-17 08:21:32', 45.00, 1, 'Cliente', 'Local'),
(21, '2025-10-18 00:48:23', 25.00, 1, 'Cliente', 'Local'),
(22, '2025-11-05 20:20:51', 30.00, 1, 'Cliente', 'Local'),
(23, '2025-11-05 20:42:54', 20.00, 1, 'Cliente', 'Local'),
(24, '2025-11-05 21:30:07', 15.00, 1, 'Cliente', 'Local'),
(25, '2025-11-05 21:42:33', 50.00, 1, 'Cliente', 'Local'),
(26, '2025-11-05 21:42:41', 75.00, 1, 'Cliente', 'Local'),
(27, '2025-11-05 21:43:01', 125.00, 1, 'Cliente', 'Local'),
(28, '2025-11-05 21:47:56', 15.00, 1, 'Cliente', 'Local'),
(29, '2025-11-05 21:48:02', 35.00, 1, 'Cliente', 'Local'),
(30, '2025-11-05 21:48:14', 15.00, 1, 'Cliente', 'Local'),
(31, '2025-11-05 21:50:06', 15.00, 1, 'Cliente', 'Local'),
(32, '2025-11-05 21:50:42', 15.00, 1, 'Cliente', 'Local'),
(33, '2025-11-05 21:54:22', 15.00, 1, 'Cliente', 'Local'),
(34, '2025-11-05 21:56:14', 15.00, 1, 'Cliente', 'Local'),
(35, '2025-11-05 21:57:59', 30.00, 1, 'Cliente', 'Local'),
(36, '2025-11-05 22:06:05', 15.00, 1, 'Cliente', 'Local'),
(37, '2025-11-05 22:06:22', 40.00, 1, 'Cliente', 'Local'),
(38, '2025-11-05 23:38:20', 30.00, 1, 'Cliente', 'Local'),
(39, '2025-11-06 00:02:26', 60.00, 1, 'Facundo', 'Para llevar'),
(40, '2025-11-06 23:09:30', 30.00, 1, 'Facundo ', 'Para llevar'),
(41, '2025-11-12 01:30:06', 50.00, 1, 'omar', 'Para llevar'),
(42, '2025-11-12 01:33:37', 50.00, 1, 'Cliente', 'Local'),
(43, '2025-11-13 00:20:18', 50.00, 1, 'Cliente', 'Local'),
(44, '2025-11-17 21:59:46', 40.00, 1, 'MILDER', 'Para llevar'),
(45, '2025-11-17 22:40:43', 35.00, 1, 'Cliente', 'Local'),
(46, '2025-11-17 22:44:54', 25.00, 1, 'Cliente', 'Local'),
(47, '2025-11-17 22:45:39', 20.00, 1, 'Cliente', 'Local'),
(48, '2025-11-18 20:49:25', 70.00, 1, 'Facundo Mamani', 'Para llevar'),
(49, '2025-11-19 01:12:24', 50.00, 1, 'Andrea', 'Para llevar');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`iddetalle`),
  ADD KEY `idventa` (`idventa`),
  ADD KEY `idproducto` (`idproducto`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`idproducto`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`idreporte`),
  ADD KEY `fk_reporte_venta` (`idventa`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idusuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`idventa`),
  ADD KEY `idusuario` (`idusuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `iddetalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `idproducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `idreporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idusuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `idventa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`idventa`) REFERENCES `ventas` (`idventa`),
  ADD CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`idproducto`) REFERENCES `productos` (`idproducto`);

--
-- Filtros para la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD CONSTRAINT `fk_reporte_venta` FOREIGN KEY (`idventa`) REFERENCES `ventas` (`idventa`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`idusuario`) REFERENCES `usuarios` (`idusuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
