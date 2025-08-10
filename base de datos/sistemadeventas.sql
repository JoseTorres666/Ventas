-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3307
-- Tiempo de generación: 24-04-2025 a las 14:42:23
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
-- Base de datos: `sistemadeventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_carrito`
--

CREATE TABLE `tb_carrito` (
  `id_carrito` int(11) NOT NULL,
  `nro_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` int(11) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_carrito`
--

INSERT INTO `tb_carrito` (`id_carrito`, `nro_venta`, `id_producto`, `cantidad`, `precio_unitario`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(43, 1, 102, 1, 600, 1, '2025-04-22 13:51:47', '0000-00-00 00:00:00'),
(46, 2, 103, 1, 123, 1, '2025-04-22 14:50:30', '0000-00-00 00:00:00'),
(47, 3, 100, 1, 10, 1, '2025-04-22 16:38:18', '0000-00-00 00:00:00'),
(48, 3, 101, 1, 15, 1, '2025-04-22 16:38:22', '0000-00-00 00:00:00'),
(49, 3, 103, 1, 123, 1, '2025-04-22 16:38:26', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_categorias`
--

CREATE TABLE `tb_categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(255) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_categorias`
--

INSERT INTO `tb_categorias` (`id_categoria`, `nombre_categoria`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(1, 'liquidos', 1, '2025-04-13 22:33:18', '2025-04-13 22:33:18'),
(2, 'aceite', 1, '2025-04-13 16:46:10', '0000-00-00 00:00:00'),
(3, 'aceite de iguana', 1, '2025-04-13 16:46:30', '2025-04-13 16:57:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_cliente`
--

CREATE TABLE `tb_cliente` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `ci_nit` varchar(255) NOT NULL,
  `celular` varchar(50) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_cliente`
--

INSERT INTO `tb_cliente` (`id_cliente`, `nombre`, `ci_nit`, `celular`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(1, 'jose', '123456789', '12345', 1, '2025-04-21 06:45:57', '2025-04-21 06:45:57'),
(2, 'awdawdwad', '21321321', '12342', 1, '2025-04-21 06:45:57', '2025-04-21 06:45:57'),
(3, 'coca-cola', '123', '32', 1, '2025-04-21 03:05:37', '0000-00-00 00:00:00'),
(4, 'juan peres', '43443', '1212', 1, '2025-04-21 03:05:54', '0000-00-00 00:00:00'),
(5, 'JUAN', '1111', '7777', 1, '2025-04-22 14:33:38', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_compras`
--

CREATE TABLE `tb_compras` (
  `id_compra` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nro_compra` int(11) NOT NULL,
  `fecha_compra` datetime NOT NULL,
  `id_proveedor` int(11) NOT NULL,
  `comprobante` varchar(255) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `precio_compra` varchar(100) NOT NULL,
  `precio_unitario` varchar(100) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_compras`
--

INSERT INTO `tb_compras` (`id_compra`, `id_producto`, `nro_compra`, `fecha_compra`, `id_proveedor`, `comprobante`, `id_usuario`, `precio_compra`, `precio_unitario`, `cantidad`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(1, 100, 123, '2025-04-16 21:24:15', 2, '123', 1, '12', '0', 2, 1, '2025-04-16 21:24:15', '2025-04-16 21:24:15'),
(2, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 16:58:34', '0000-00-00 00:00:00'),
(3, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 16:58:46', '0000-00-00 00:00:00'),
(4, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 16:59:02', '0000-00-00 00:00:00'),
(5, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 16:59:15', '0000-00-00 00:00:00'),
(6, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 16:59:20', '0000-00-00 00:00:00'),
(7, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 17:01:30', '0000-00-00 00:00:00'),
(8, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '12', 12, 1, '2025-04-17 17:01:32', '0000-00-00 00:00:00'),
(9, 102, 11111, '2025-04-17 00:00:00', 1, 'FACTURA', 1, '123', '12333', 12, 1, '2025-04-17 17:02:13', '0000-00-00 00:00:00'),
(10, 102, 11111, '2025-04-17 00:00:00', 1, 'FACTURA', 1, '123', '12333', 12, 1, '2025-04-17 17:03:36', '0000-00-00 00:00:00'),
(11, 101, 3333, '2025-04-17 00:00:00', 2, 'FACTURA', 1, '333', '12', 12, 1, '2025-04-17 17:03:59', '0000-00-00 00:00:00'),
(12, 101, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '33', 12, 1, '2025-04-17 17:05:19', '0000-00-00 00:00:00'),
(13, 101, 123, '2025-04-17 00:00:00', 2, '', 1, '123', '123', 4, 1, '2025-04-17 17:07:56', '0000-00-00 00:00:00'),
(14, 102, 123, '2025-04-17 00:00:00', 2, 'FACTURA', 1, '123', '333', 23, 1, '2025-04-17 17:08:48', '0000-00-00 00:00:00'),
(15, 102, 123, '2025-04-17 00:00:00', 2, 'FACTURA', 1, '123', '333', 23, 1, '2025-04-17 17:09:13', '0000-00-00 00:00:00'),
(16, 100, 123, '2025-04-17 00:00:00', 2, 'FACTURA', 1, '123', '21', 21, 1, '2025-04-17 17:15:15', '0000-00-00 00:00:00'),
(17, 100, 123, '2025-04-17 00:00:00', 2, 'FACTURA', 1, '123', '21', 21, 1, '2025-04-17 17:23:04', '0000-00-00 00:00:00'),
(18, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '11', 12, 1, '2025-04-17 17:23:21', '0000-00-00 00:00:00'),
(19, 100, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '123', 2, 1, '2025-04-17 17:25:43', '0000-00-00 00:00:00'),
(20, 101, 123, '2025-04-17 00:00:00', 2, 'RECIBO', 1, '123', '1111', 22, 1, '2025-04-17 17:39:21', '0000-00-00 00:00:00'),
(21, 102, 123, '2025-04-17 17:43:00', 2, 'RECIBO', 1, '123', '12', 21, 1, '2025-04-17 17:43:40', '0000-00-00 00:00:00'),
(22, 101, 123, '2025-04-17 17:48:00', 2, 'RECIBO', 1, '123', '123', 56, 1, '2025-04-17 17:48:46', '0000-00-00 00:00:00'),
(23, 100, 2123, '2025-04-18 11:05:00', 2, 'RECIBO', 1, '123', '22', 21, 1, '2025-04-18 11:05:28', '0000-00-00 00:00:00'),
(25, 102, 123, '2025-04-18 11:35:00', 2, 'RECIBO', 1, '222', '2', 5, 1, '2025-04-18 11:36:00', '0000-00-00 00:00:00'),
(26, 103, 123, '2025-04-18 11:36:00', 2, 'RECIBO', 1, '222', '12', 9, 1, '2025-04-18 11:36:42', '0000-00-00 00:00:00'),
(27, 102, 123, '2025-04-18 12:19:00', 2, 'RECIBO', 1, '123', '12', 2, 0, '2025-04-18 12:19:39', '2025-04-20 15:15:54'),
(28, 103, 123, '2025-04-18 12:22:00', 2, 'RECIBO', 1, '123', '23', 2, 0, '2025-04-18 12:22:09', '2025-04-20 15:15:32'),
(29, 100, 123, '2025-04-18 13:57:00', 1, 'RECIBO', 1, '123', '123', 12, 0, '2025-04-18 13:57:53', '2025-04-20 13:14:21'),
(30, 100, 4321, '2025-04-19 12:55:00', 1, 'RECIBO', 1, '321', '12', 12, 0, '2025-04-19 12:55:15', '2025-04-20 13:12:40'),
(31, 103, 8989, '2025-04-22 14:31:00', 2, 'RECIBO', 1, '800', '10', 11, 0, '2025-04-22 14:31:51', '2025-04-22 14:32:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_productos`
--

CREATE TABLE `tb_productos` (
  `id_producto` int(11) NOT NULL,
  `codigo` varchar(255) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `stock_minimo` int(11) DEFAULT 5,
  `stock_maximo` int(11) DEFAULT NULL,
  `precio_compra` varchar(255) NOT NULL,
  `precio_venta` varchar(255) NOT NULL,
  `fecha_ingreso` datetime NOT NULL,
  `imagen` text DEFAULT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_productos`
--

INSERT INTO `tb_productos` (`id_producto`, `codigo`, `nombre`, `descripcion`, `stock`, `stock_minimo`, `stock_maximo`, `precio_compra`, `precio_venta`, `fecha_ingreso`, `imagen`, `id_usuario`, `id_categoria`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(100, '123', 'coca-cola', 'retornable 2l', 16, 5, 22, '12', '10', '2025-04-16 15:19:00', '2025-04-16-03-19-40__coca-cola-plastic-bottle-isolate.png', 1, 1, 1, '2025-04-16 15:19:40', '2025-04-22 14:29:17'),
(101, '124', 'fanta', 'retornable', 9, 10, 33, '12', '15', '2025-04-16 15:23:00', '2025-04-16-03-23-40__png-transparent-fizzy-drinks-fan.png', 1, 1, 1, '2025-04-16 15:23:40', '2025-04-18 14:01:37'),
(102, '123', '30001015124100198', 'Scaner ', 10, 1, 1, '600', '600', '2025-04-16 23:43:51', '2025-04-16-17-47-34__lector-de-codigo-de-barras-1d-zk.png', 1, 3, 1, '2025-04-16 23:43:51', '2025-04-16 17:47:34'),
(103, '1234', '058231312744', 'DVD LG', 8, 1, 1, '123', '123', '2025-04-16 17:51:00', '2025-04-16-05-51-05__images.png', 1, 1, 1, '2025-04-16 17:51:05', '0000-00-00 00:00:00'),
(205, '768', 'fgh', 'dsgfdsgdsfg', 10, 0, 0, '12', '14', '2025-04-19 11:41:00', '2025-04-19-11-41-11__Captura.PNG', 1, 1, 0, '2025-04-19 11:41:11', '2025-04-19 12:55:56'),
(206, '4656', 'ewrwrwe', 'ewrwrwer', 12, 5, 111, '23', '98', '2025-04-19 11:42:00', '2025-04-19-11-43-01__', 1, 1, 0, '2025-04-19 11:43:01', '2025-04-19 11:43:25'),
(207, '12323123', '22222', 'asdsafs', 12, 5, NULL, '10', '15', '2025-04-22 14:27:00', '2025-04-22-02-28-09__images.png', 1, 3, 0, '2025-04-22 14:28:09', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_proveedores`
--

CREATE TABLE `tb_proveedores` (
  `id_proveedor` int(11) NOT NULL,
  `nombre_proveedor` varchar(255) NOT NULL,
  `celular` varchar(50) NOT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `empresa` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `estado` int(11) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_proveedores`
--

INSERT INTO `tb_proveedores` (`id_proveedor`, `nombre_proveedor`, `celular`, `telefono`, `empresa`, `email`, `direccion`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(1, '7887', '123', '123', '123', 'jose@gmail.com', 'villa pagador z/sud este', 1, '2025-04-16 16:32:55', '2025-04-22 14:30:00'),
(2, 'jose', '123', '123', 'coca', NULL, 'villa/pagador', 1, '2025-04-16 11:04:19', '2025-04-16 11:43:38'),
(3, '1111', '222233', '444', '0000', NULL, '4456', 0, '2025-04-22 14:30:20', '2025-04-22 14:30:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_roles`
--

CREATE TABLE `tb_roles` (
  `id_rol` int(11) NOT NULL,
  `rol` varchar(255) NOT NULL,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_roles`
--

INSERT INTO `tb_roles` (`id_rol`, `rol`, `fyh_creacion`, `fyh_actualizacion`, `estado`) VALUES
(1, 'administrador', '2025-04-13 02:17:52', '2025-04-12 21:08:17', 1),
(2, 'usuario', '2025-04-12 20:36:37', '0000-00-00 00:00:00', 1),
(3, 'cajero', '2025-04-13 11:06:08', '0000-00-00 00:00:00', 1),
(5, 'asdsa', '2025-04-13 11:28:57', '0000-00-00 00:00:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_usuarios`
--

CREATE TABLE `tb_usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombres` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_user` text NOT NULL,
  `token` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_usuarios`
--

INSERT INTO `tb_usuarios` (`id_usuario`, `nombres`, `email`, `password_user`, `token`, `id_rol`, `fyh_creacion`, `fyh_actualizacion`, `estado`) VALUES
(1, 'adminnn', 'admin@gmail.com', '$2y$10$IZ0aQsHKHtU9m0BefyWSpeSfJK0YEhN6XbgwE7yWBRTEcrpE647xe', '', 1, '2025-04-13 22:04:17', '2025-04-22 14:27:01', 1),
(2, 'jose', 'jose@gmail.com', '$2y$10$1SkVqRtkBakwI7j.xQ3NTedyZupD1ajbhDG1k/ya90xAy3L3/qqjO', '', 3, '2025-04-14 17:01:15', '0000-00-00 00:00:00', 1),
(3, 'usuario', 'usuario@gmail.com', '$2y$10$zOIP8kBPdaivY.V91g58nOisjEjUMIrPmJswBo9wtAnutO7/T22ru', '', 5, '2025-04-14 17:17:48', '2025-04-14 17:28:18', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_ventas`
--

CREATE TABLE `tb_ventas` (
  `id_venta` int(11) NOT NULL,
  `nro_venta` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `total_pagado` int(11) NOT NULL,
  `estado` int(11) NOT NULL DEFAULT 1,
  `fyh_creacion` datetime NOT NULL,
  `fyh_actualizacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `tb_ventas`
--

INSERT INTO `tb_ventas` (`id_venta`, `nro_venta`, `id_cliente`, `total_pagado`, `estado`, `fyh_creacion`, `fyh_actualizacion`) VALUES
(16, 1, 4, 600, 1, '2025-04-22 13:51:50', '0000-00-00 00:00:00'),
(18, 2, 5, 120, 1, '2025-04-23 14:57:18', '0000-00-00 00:00:00'),
(19, 3, 5, 140, 1, '2025-04-23 16:38:45', '0000-00-00 00:00:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tb_carrito`
--
ALTER TABLE `tb_carrito`
  ADD PRIMARY KEY (`id_carrito`),
  ADD KEY `id_venta` (`nro_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `tb_categorias`
--
ALTER TABLE `tb_categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `tb_cliente`
--
ALTER TABLE `tb_cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `tb_compras`
--
ALTER TABLE `tb_compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_proveedor` (`id_proveedor`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `tb_productos`
--
ALTER TABLE `tb_productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `tb_proveedores`
--
ALTER TABLE `tb_proveedores`
  ADD PRIMARY KEY (`id_proveedor`);

--
-- Indices de la tabla `tb_roles`
--
ALTER TABLE `tb_roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `tb_ventas`
--
ALTER TABLE `tb_ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `nro_venta` (`nro_venta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tb_carrito`
--
ALTER TABLE `tb_carrito`
  MODIFY `id_carrito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT de la tabla `tb_categorias`
--
ALTER TABLE `tb_categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tb_cliente`
--
ALTER TABLE `tb_cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tb_compras`
--
ALTER TABLE `tb_compras`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `tb_productos`
--
ALTER TABLE `tb_productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT de la tabla `tb_proveedores`
--
ALTER TABLE `tb_proveedores`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tb_roles`
--
ALTER TABLE `tb_roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tb_ventas`
--
ALTER TABLE `tb_ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tb_carrito`
--
ALTER TABLE `tb_carrito`
  ADD CONSTRAINT `tb_carrito_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `tb_productos` (`id_producto`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tb_compras`
--
ALTER TABLE `tb_compras`
  ADD CONSTRAINT `tb_compras_ibfk_1` FOREIGN KEY (`id_proveedor`) REFERENCES `tb_proveedores` (`id_proveedor`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_compras_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `tb_productos` (`id_producto`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_compras_ibfk_3` FOREIGN KEY (`id_usuario`) REFERENCES `tb_usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Filtros para la tabla `tb_productos`
--
ALTER TABLE `tb_productos`
  ADD CONSTRAINT `tb_productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `tb_categorias` (`id_categoria`) ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_productos_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `tb_usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Filtros para la tabla `tb_usuarios`
--
ALTER TABLE `tb_usuarios`
  ADD CONSTRAINT `tb_usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `tb_roles` (`id_rol`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `tb_ventas`
--
ALTER TABLE `tb_ventas`
  ADD CONSTRAINT `tb_ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `tb_cliente` (`id_cliente`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `tb_ventas_ibfk_2` FOREIGN KEY (`nro_venta`) REFERENCES `tb_carrito` (`nro_venta`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
