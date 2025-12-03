-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-12-2025 a las 05:46:22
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
-- Base de datos: `inversiones_emily`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalles_pedido`
--

CREATE TABLE `detalles_pedido` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalles_pedido`
--

INSERT INTO `detalles_pedido` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`) VALUES
(1, 2, 6, 1, 20.00),
(2, 3, 3, 1, 10.00),
(3, 4, 3, 1, 10.00),
(4, 5, 3, 1, 10.00),
(5, 6, 3, 1, 10.00),
(6, 7, 3, 1, 10.00),
(7, 8, 2, 1, 15.00),
(8, 9, 3, 1, 10.00),
(9, 10, 3, 1, 10.00),
(10, 11, 3, 1, 10.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inversiones`
--

CREATE TABLE `inversiones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo_inversion_id` int(11) NOT NULL,
  `monto_invertido` decimal(15,2) NOT NULL,
  `valor_actual` decimal(15,2) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `estado` enum('Activa','Finalizada') NOT NULL DEFAULT 'Activa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` varchar(50) NOT NULL DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `user_id`, `producto_id`, `total`, `fecha_pedido`, `estado`) VALUES
(2, 8, 0, 20.00, '2025-12-02 19:56:28', 'pendiente'),
(3, 8, 0, 10.00, '2025-12-02 20:43:17', 'pendiente'),
(4, 8, 0, 10.00, '2025-12-02 21:15:05', 'pendiente'),
(5, 9, 0, 10.00, '2025-12-03 03:21:31', 'pendiente'),
(6, 9, 0, 10.00, '2025-12-03 03:23:55', 'pendiente'),
(7, 9, 0, 10.00, '2025-12-03 03:39:03', 'pendiente'),
(8, 9, 0, 15.00, '2025-12-03 03:48:13', 'listo'),
(9, 9, 0, 10.00, '2025-12-03 03:48:25', 'pendiente'),
(10, 9, 0, 10.00, '2025-12-03 04:05:50', 'pendiente'),
(11, 9, 0, 10.00, '2025-12-03 04:17:08', 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen` varchar(255) NOT NULL DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `imagen`) VALUES
(1, 'Copias a Blanco y Negro', 'Impresión de documentos por página en alta calidad láser.', 0.25, 9999, 'copias.png'),
(2, 'Cita Cédula y Pasaporte', 'Gestión y agendamiento de su cita ante el SAIME para la expedición o renovación de documentos de identidad.', 15.00, 9999, 'Pasaporte.png'),
(3, 'Antecedentes Penales', 'Solicitud y entrega del Certificado de Antecedentes Penales de forma rápida y segura.', 10.00, 9999, 'antecedentes.png'),
(4, 'Licencia de Conducir', 'Trámite completo para la obtención por primera vez o renovación de su licencia de conducir en todos los grados.', 50.00, 9999, 'licencia.png'),
(5, 'Plastificado de Documentos', 'Proteja sus documentos importantes con nuestro servicio de plastificado de alta durabilidad. Precio por unidad.', 2.00, 9999, 'plastificado.png'),
(6, 'Fondos Negro de Títulos', 'Digitalización y preparación de fondos negros para títulos universitarios y de bachiller, listos para trámites.', 20.00, 9999, 'fondo_negro.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_inversion`
--

CREATE TABLE `tipos_inversion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `nivel_riesgo` enum('Bajo','Medio','Alto') NOT NULL DEFAULT 'Medio'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `transacciones`
--

CREATE TABLE `transacciones` (
  `id` int(11) NOT NULL,
  `inversion_id` int(11) NOT NULL,
  `tipo_transaccion` enum('Depósito','Retiro','Rendimiento','Comisión') NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `nombre_completo` varchar(200) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `cedula` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `nombre_completo`, `email`, `password`, `rol`, `telefono`, `fecha_registro`, `cedula`) VALUES
(1, 'Luis', 'Gómez', 'Luis Gómez', 'luisdgf2009@gmail.com', '$2y$10$p/4d2.IHTXwnnYhNBIG.9e9YKp/Ic6VQrugoEKyU5212QrZT547iu', 'cliente', NULL, '2025-11-27 02:27:58', ''),
(2, 'Administrador Principal', '', '', 'admin@inversionesemily.com', '$2y$10$EHqpZq4sLpp43LKJSUhXV.n/K/v.4nRWcs7xL8a62aCnsU1k7dMFO', 'admin', NULL, '2025-11-28 17:08:40', 'V-00000000'),
(7, 'Lismary Fernández', '', '', 'luisdgf@gmail.com', '$2y$10$8pwpO5jSkDW1gdUodtmZ.OWIxkersjnAl7QczbMt2jorczvdjFuIy', '', NULL, '2025-11-28 17:39:59', '14639365'),
(8, 'Marcos Polo', '', '', 'chespirito@gmail.com', '$2y$10$pcxLm8uI1n8Ma49fTw49duF7kFYTFF9YqnAGAOEKhFI/9dALHrihy', '', NULL, '2025-11-28 17:57:31', '15963258'),
(9, 'Luis Gómez', '', '', 'acetaminofen82@gmail.com', '$2y$10$9PAM0Qb/AmXla8FKKBkbmOVOS1msmpvW0c7PVuVgvBezT3Epp8.AG', '', NULL, '2025-12-03 03:21:03', '31928685');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `inversiones`
--
ALTER TABLE `inversiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inversiones_usuarios_idx` (`usuario_id`),
  ADD KEY `fk_inversiones_tipos_idx` (`tipo_inversion_id`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_inversion`
--
ALTER TABLE `tipos_inversion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `transacciones`
--
ALTER TABLE `transacciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_transacciones_inversiones_idx` (`inversion_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`),
  ADD UNIQUE KEY `cedula` (`cedula`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `inversiones`
--
ALTER TABLE `inversiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `tipos_inversion`
--
ALTER TABLE `tipos_inversion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `transacciones`
--
ALTER TABLE `transacciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `chat_messages_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `detalles_pedido`
--
ALTER TABLE `detalles_pedido`
  ADD CONSTRAINT `detalles_pedido_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detalles_pedido_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `inversiones`
--
ALTER TABLE `inversiones`
  ADD CONSTRAINT `fk_inversiones_tipos` FOREIGN KEY (`tipo_inversion_id`) REFERENCES `tipos_inversion` (`id`) ON UPDATE NO ACTION,
  ADD CONSTRAINT `fk_inversiones_usuarios` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `transacciones`
--
ALTER TABLE `transacciones`
  ADD CONSTRAINT `fk_transacciones_inversiones` FOREIGN KEY (`inversion_id`) REFERENCES `inversiones` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
