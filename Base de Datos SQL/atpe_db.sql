-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3307
-- Tiempo de generación: 03-10-2025 a las 04:50:47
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
-- Base de datos: `atpe_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones`
--

CREATE TABLE `asignaciones` (
  `id_asignacion` int(11) NOT NULL,
  `id_bus` int(11) NOT NULL,
  `id_piloto` int(11) NOT NULL,
  `fecha_asignacion` datetime DEFAULT current_timestamp(),
  `estado` enum('Activa','Finalizada') DEFAULT 'Activa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignaciones`
--

INSERT INTO `asignaciones` (`id_asignacion`, `id_bus`, `id_piloto`, `fecha_asignacion`, `estado`) VALUES
(3, 1, 3, '2025-09-26 18:42:36', 'Activa'),
(4, 2, 4, '2025-09-26 18:42:36', 'Activa');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `buses`
--

CREATE TABLE `buses` (
  `id_bus` int(11) NOT NULL,
  `numero_bus` varchar(10) NOT NULL,
  `placa` varchar(10) NOT NULL,
  `estado` enum('Activo','Descanso','Inactivo') DEFAULT 'Activo',
  `ubicacion_actual` enum('Cobán','En ruta','San Cristóbal') DEFAULT 'Cobán'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `buses`
--

INSERT INTO `buses` (`id_bus`, `numero_bus`, `placa`, `estado`, `ubicacion_actual`) VALUES
(1, 'M-01', '123-ABC', 'Activo', 'Cobán'),
(2, 'M-02', '456-DEF', 'Activo', 'San Cristóbal'),
(4, 'M-03', 'e3e32-AHG', 'Descanso', 'Cobán'),
(5, 'M-04', 'etg_I65Ueh', 'Inactivo', 'Cobán');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reclamos`
--

CREATE TABLE `reclamos` (
  `id_reclamo` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_bus` int(11) DEFAULT NULL,
  `descripcion` text NOT NULL,
  `fecha_reclamo` datetime DEFAULT current_timestamp(),
  `estado` enum('Pendiente','Sin resolver','Resuelto') DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reclamos`
--

INSERT INTO `reclamos` (`id_reclamo`, `id_usuario`, `id_bus`, `descripcion`, `fecha_reclamo`, `estado`) VALUES
(6, 2, NULL, 'No me gusto el trato del piloto, parecía acosador.', '2025-10-01 21:50:09', 'Sin resolver'),
(8, 2, 2, 'reclamo2 juan', '2025-10-02 08:49:09', 'Sin resolver'),
(9, 2, 1, 'reclamo3', '2025-10-02 08:49:19', 'Resuelto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_reclamos`
--

CREATE TABLE `respuestas_reclamos` (
  `id_respuesta` int(11) NOT NULL,
  `id_reclamo` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha_respuesta` datetime DEFAULT current_timestamp(),
  `es_admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `respuestas_reclamos`
--

INSERT INTO `respuestas_reclamos` (`id_respuesta`, `id_reclamo`, `id_usuario`, `mensaje`, `fecha_respuesta`, `es_admin`) VALUES
(1, 6, 1, 'Muy buena noche, perdone que la experiencia haya sido lamentable, espero que podamos ver como resolver el inconveniente. Como podemos ayudarle?', '2025-10-01 21:51:29', 1),
(2, 6, 2, 'Quiero un reembolso.', '2025-10-01 22:02:30', 0),
(3, 6, 1, 'entiendo, se lo hare llegar personalmente, en donde gusta recoger el dinero? coban o sancristobal.', '2025-10-01 22:04:20', 1),
(4, 6, 2, 'Mmmm, me parece que en las oficinas de Cobán es mas seguro, gracias por responder. No diré el nombre del piloto por educación. Gracias!!.', '2025-10-01 22:13:23', 0),
(5, 6, 2, 'Hola', '2025-10-02 08:34:54', 0),
(6, 6, 2, 'pelon', '2025-10-02 08:36:53', 0),
(7, 8, 1, 'Que paso?', '2025-10-02 08:49:53', 1),
(8, 8, 2, 'qwww', '2025-10-02 08:59:16', 0),
(9, 8, 1, 'grrgr', '2025-10-02 09:00:13', 1),
(10, 6, 1, 't4etr', '2025-10-02 09:00:20', 1),
(11, 6, 1, 'yrdy', '2025-10-02 09:00:27', 1),
(12, 8, 2, '1234', '2025-10-02 09:02:03', 0),
(13, 8, 1, 'hola', '2025-10-02 09:08:43', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(20) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `descripcion`) VALUES
(1, 'Administrador', 'Acceso total al sistema'),
(2, 'Piloto', 'Conductor de microbús'),
(3, 'Usuario', 'Cliente/pasajero');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `creado_por` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_completo`, `usuario`, `contrasena`, `id_rol`, `estado`, `fecha_creacion`, `creado_por`) VALUES
(1, 'Administrador Principal', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 'Activo', '2025-09-26 16:53:48', NULL),
(2, 'Juan', 'Juan26', '$2y$10$IQ2FiluBs5bZ4aHQc0eTBuUdrcwqIfmNWnGmt27eP1NR60AnBOKde', 3, 'Activo', '2025-09-26 17:44:13', NULL),
(3, 'Juan Pérez', 'juan.piloto', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'Activo', '2025-09-26 18:42:36', NULL),
(4, 'María García', 'maria.piloto', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 'Activo', '2025-09-26 18:42:36', NULL),
(5, 'rosell', 'rosell', '$2y$10$O.1ATBraD.0WbDQY/eeD9.OKub7G23fgrG24d.DWduTL8C7yqxDrq', 3, 'Activo', '2025-10-02 08:53:29', NULL),
(6, 'lebron', 'usuario 69', '$2y$10$F3ZlFsNXpnKVSl1Yn97gueL0jCIbKUPTnt1E1tM18aZxmyVKIimma', 3, 'Activo', '2025-10-02 09:09:48', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viajes`
--

CREATE TABLE `viajes` (
  `id_viaje` int(11) NOT NULL,
  `id_bus` int(11) DEFAULT NULL,
  `id_piloto` int(11) DEFAULT NULL,
  `fecha_salida` datetime DEFAULT NULL,
  `fecha_llegada` datetime DEFAULT NULL,
  `estado_viaje` enum('En curso','Finalizado','Cancelado') DEFAULT 'En curso'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viajes`
--

INSERT INTO `viajes` (`id_viaje`, `id_bus`, `id_piloto`, `fecha_salida`, `fecha_llegada`, `estado_viaje`) VALUES
(1, 1, 3, '2025-09-26 18:52:11', '2025-09-26 18:52:14', 'Finalizado'),
(2, 1, 3, '2025-09-26 18:52:15', '2025-09-26 18:52:21', 'Finalizado'),
(3, 1, 3, '2025-09-26 18:52:26', '2025-09-26 18:52:27', 'Finalizado'),
(4, 1, 3, '2025-10-02 08:51:34', '2025-10-02 08:51:39', 'Finalizado'),
(5, 1, 3, '2025-10-02 08:51:42', '2025-10-02 08:52:16', 'Finalizado');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaciones`
--
ALTER TABLE `asignaciones`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD KEY `id_bus` (`id_bus`),
  ADD KEY `id_piloto` (`id_piloto`);

--
-- Indices de la tabla `buses`
--
ALTER TABLE `buses`
  ADD PRIMARY KEY (`id_bus`),
  ADD UNIQUE KEY `placa` (`placa`);

--
-- Indices de la tabla `reclamos`
--
ALTER TABLE `reclamos`
  ADD PRIMARY KEY (`id_reclamo`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_bus` (`id_bus`);

--
-- Indices de la tabla `respuestas_reclamos`
--
ALTER TABLE `respuestas_reclamos`
  ADD PRIMARY KEY (`id_respuesta`),
  ADD KEY `id_reclamo` (`id_reclamo`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `id_rol` (`id_rol`),
  ADD KEY `creado_por` (`creado_por`);

--
-- Indices de la tabla `viajes`
--
ALTER TABLE `viajes`
  ADD PRIMARY KEY (`id_viaje`),
  ADD KEY `id_bus` (`id_bus`),
  ADD KEY `id_piloto` (`id_piloto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaciones`
--
ALTER TABLE `asignaciones`
  MODIFY `id_asignacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `buses`
--
ALTER TABLE `buses`
  MODIFY `id_bus` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `reclamos`
--
ALTER TABLE `reclamos`
  MODIFY `id_reclamo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `respuestas_reclamos`
--
ALTER TABLE `respuestas_reclamos`
  MODIFY `id_respuesta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `viajes`
--
ALTER TABLE `viajes`
  MODIFY `id_viaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignaciones`
--
ALTER TABLE `asignaciones`
  ADD CONSTRAINT `asignaciones_ibfk_1` FOREIGN KEY (`id_bus`) REFERENCES `buses` (`id_bus`),
  ADD CONSTRAINT `asignaciones_ibfk_2` FOREIGN KEY (`id_piloto`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `reclamos`
--
ALTER TABLE `reclamos`
  ADD CONSTRAINT `reclamos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `reclamos_ibfk_2` FOREIGN KEY (`id_bus`) REFERENCES `buses` (`id_bus`);

--
-- Filtros para la tabla `respuestas_reclamos`
--
ALTER TABLE `respuestas_reclamos`
  ADD CONSTRAINT `respuestas_reclamos_ibfk_1` FOREIGN KEY (`id_reclamo`) REFERENCES `reclamos` (`id_reclamo`) ON DELETE CASCADE,
  ADD CONSTRAINT `respuestas_reclamos_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`),
  ADD CONSTRAINT `usuarios_ibfk_2` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `viajes`
--
ALTER TABLE `viajes`
  ADD CONSTRAINT `viajes_ibfk_1` FOREIGN KEY (`id_bus`) REFERENCES `buses` (`id_bus`),
  ADD CONSTRAINT `viajes_ibfk_2` FOREIGN KEY (`id_piloto`) REFERENCES `usuarios` (`id_usuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
