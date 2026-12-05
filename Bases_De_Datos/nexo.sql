-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-12-2026 a las 22:30:53
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `nexo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos`
--

CREATE TABLE `articulos` (
  `id_articulo` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `tema` varchar(60) NOT NULL,
  `titulo` varchar(180) NOT NULL,
  `resumen` text NOT NULL,
  `contenido` text NOT NULL,
  `recomendaciones` text NOT NULL,
  `senales_alerta` text NOT NULL,
  `fuente` varchar(255) NOT NULL,
  `imagen` varchar(255) DEFAULT 'default_articulo.jpg',
  `tiempo_lectura` varchar(30) DEFAULT '4 min de lectura',
  `fecha_publicacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_profesional` int(11) NOT NULL,
  `id_horario` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','aceptada','rechazada','pendiente_confirmacion','cancelada','completada') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_usuario`, `id_profesional`, `id_horario`, `fecha`, `estado`) VALUES
(1, 14, 4, 7, '2026-12-01 12:22:01', 'rechazada'),
(2, 14, 4, 8, '2026-12-01 12:22:08', 'aceptada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle`, `id_venta`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(1, 1, 6, 1, 320.00),
(2, 2, 7, 1, 230.00),
(3, 2, 6, 1, 320.00),
(4, 2, 5, 1, 180.00),
(5, 3, 6, 1, 320.00),
(6, 3, 7, 1, 230.00),
(7, 4, 6, 1, 320.00),
(8, 4, 8, 2, 350.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id_especialidad` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `especialidades`
--

INSERT INTO `especialidades` (`id_especialidad`, `nombre`) VALUES
(1, 'Ansiedad'),
(5, 'Autoestima'),
(2, 'Depresión'),
(8, 'Desarrollo personal'),
(6, 'Duelo'),
(7, 'Estrés'),
(4, 'Terapia de pareja'),
(3, 'Terapia familiar');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id_horario` int(11) NOT NULL,
  `id_perfil` int(11) NOT NULL,
  `dia_semana` enum('lunes','martes','miercoles','jueves','viernes','sabado','domingo') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id_horario`, `id_perfil`, `dia_semana`, `hora_inicio`, `hora_fin`) VALUES
(1, 1, 'lunes', '09:00:00', '13:00:00'),
(2, 1, 'lunes', '16:00:00', '19:00:00'),
(3, 1, 'martes', '09:00:00', '14:00:00'),
(4, 1, 'miercoles', '10:00:00', '15:00:00'),
(5, 1, 'jueves', '09:00:00', '13:00:00'),
(6, 1, 'viernes', '09:00:00', '12:00:00'),
(7, 2, 'lunes', '07:00:00', '12:13:00'),
(8, 2, 'lunes', '16:00:00', '20:16:00'),
(9, 3, 'lunes', '07:00:00', '12:00:00'),
(10, 3, 'lunes', '16:00:00', '20:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modalidades`
--

CREATE TABLE `modalidades` (
  `id_modalidad` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `modalidades`
--

INSERT INTO `modalidades` (`id_modalidad`, `nombre`) VALUES
(2, 'En línea'),
(1, 'Presencial');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfiles_profesionales`
--

CREATE TABLE `perfiles_profesionales` (
  `id_perfil` int(11) NOT NULL,
  `id_profesional` int(11) NOT NULL,
  `nombre_publico` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `ubicacion` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfiles_profesionales`
--

INSERT INTO `perfiles_profesionales` (`id_perfil`, `id_profesional`, `nombre_publico`, `descripcion`, `ubicacion`, `precio`) VALUES
(1, 1, 'Lic. Ana Gómez', 'Psicóloga especializada en el bienestar emocional y la salud mental. Ofrece acompañamiento psicológico a personas que buscan mejorar su calidad de vida, gestionar sus emociones y afrontar situaciones difíciles.', 'Mérida, Yucatán', 500.00),
(2, 4, 'Guyumil Cordero', 'niocnekasncp', 'tizimin', 230.00),
(3, 5, 'Batman Wayne', 'ejbflisopfbspio´pawk´dpmapewiofnaosclkawnii d', 'tizimin', 230.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_especialidades`
--

CREATE TABLE `perfil_especialidades` (
  `id_perfil` int(11) NOT NULL,
  `id_especialidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil_especialidades`
--

INSERT INTO `perfil_especialidades` (`id_perfil`, `id_especialidad`) VALUES
(1, 1),
(1, 2),
(1, 5),
(2, 1),
(2, 4),
(2, 6),
(3, 2),
(3, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_modalidades`
--

CREATE TABLE `perfil_modalidades` (
  `id_perfil` int(11) NOT NULL,
  `id_modalidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil_modalidades`
--

INSERT INTO `perfil_modalidades` (`id_perfil`, `id_modalidad`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(3, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 10,
  `imagen` varchar(255) DEFAULT 'default.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `titulo`, `descripcion`, `categoria`, `precio`, `stock`, `imagen`) VALUES
(1, 'Guía Práctica para Manejar la Ansiedad', 'Cuaderno de ejercicios cognitivo-conductuales para el día a día.', 'Ansiedad', 250.00, 15, 'default.jpg'),
(2, 'Diario de Autocuidado y Gratitud', 'Bitácora guiada de 90 días para el bienestar emocional.', 'Autoestima', 180.00, 20, 'default.jpg'),
(3, 'Taller Grabado: Primeros Auxilios Psicológicos', 'Acceso a material audiovisual y manual descargable.', 'Guías prácticas', 320.00, 10, 'default.jpg'),
(4, 'Guía Práctica para Manejar la Ansiedad', 'Cuaderno de ejercicios cognitivo-conductuales para el día a día.', 'Ansiedad', 250.00, 15, 'default.jpg'),
(5, 'Diario de Autocuidado y Gratitud', 'Bitácora guiada de 90 días para el bienestar emocional.', 'Autoestima', 180.00, 19, 'default.jpg'),
(6, 'Taller Grabado: Primeros Auxilios Psicológicos', 'Acceso a material audiovisual y manual descargable.', 'Guías prácticas', 320.00, 6, 'default.jpg'),
(7, 'uwu', 'lo que sea uwu', 'ansiedad', 230.00, 8, 'prod_6b0d1424df61d.png'),
(8, 'Libro de autoayuda', 'este material es util para las personas que necesiten el material', 'auto ayuda', 350.00, 0, 'prod_6b0f44b690d74.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesionales`
--

CREATE TABLE `profesionales` (
  `id_profesional` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesionales`
--

INSERT INTO `profesionales` (`id_profesional`, `id_usuario`) VALUES
(1, 2),
(2, 4),
(3, 5),
(4, 13),
(5, 15);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propuestas_cita`
--

CREATE TABLE `propuestas_cita` (
  `id_propuesta` int(11) NOT NULL,
  `id_cita` int(11) NOT NULL,
  `id_horario` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `estado` enum('pendiente','aceptada','rechazada') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `tipo_usuario` enum('normal','profesional','admin') NOT NULL DEFAULT 'normal',
  `fecha_registro` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre_usuario`, `contrasena`, `tipo_usuario`, `fecha_registro`) VALUES
(1, 'Alan', '$2y$10$qM4PbPdKRH8qn88OE6eSFeS48XBaQuwOYDRzoQK0MbbLtCz0fbEsO', 'normal', '2026-11-24 05:06:29'),
(2, 'Alekey', '$2y$10$8W4F6Zgi2p1guUD8zTaH6O7mIudVQD2NwifTqrrhN363iW096EUva', 'normal', '2026-11-24 05:08:22'),
(4, 'psicologo', '$2y$10$JcpGGyRj7Sy18PrX9FmnkusajP3/7w2YGHbl6kA9tNQLn3lTo/koy', 'normal', '2026-11-24 17:24:34'),
(5, 'juancho', '$2y$10$OJyKIZbveohOAIurPeinsuwZYdK6KGPWbCLwe0OTd.BNKVLseO0yK', 'normal', '2026-11-24 17:59:40'),
(6, 'leonel', '$2y$10$tb8fKa/TfGnGFyXj8h.D0ereLI3fF7pnMsBbECA3yPKXHwRE7YAoy', 'normal', '2026-11-24 18:08:08'),
(7, 'mangos', '$2y$10$fjAtASxTcKUBDqD9rmJn5uTmBPALdssVQ0YGouaVYhQ65Sqdb/oEO', 'normal', '2026-11-24 19:37:41'),
(8, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-11-28 23:01:29'),
(9, 'gael@prueba.com', '$2y$10$uW3Q/eageubhz3Jc9IYnuO2NiukwXPwB8Dj6EJ/hOuoD/.Vt/ixEi', 'normal', '2026-11-30 01:21:26'),
(10, 'gael@pruebauwu.com', '$2y$10$LxwmVA9Br6R6KSjVTEb0/ODjNAOh48537tGtu7Mvg1ggaJVsCmXsW', 'admin', '2026-11-30 01:22:50'),
(12, 'QWERTYUIOP', '$2y$10$AYkDne6AMVPQugkhM97NwebRHnfPj0.32rDApSjUZiJ94GK9Kn7wG', 'normal', '2026-12-01 07:42:30'),
(13, 'gael@qwe.com', '$2y$10$9UZOytLPpRir5GucIRKjC.uZZ0Oo3qFLSxokPIKsI7OceoJ8uD0aC', 'profesional', '2026-12-01 16:02:10'),
(14, 'Guyumil12', '$2y$10$KQ.SWIBHfzByw35yQ4gdxObmH0L.weuRiAGhPZzsxV6hCOPjiSoau', 'normal', '2026-12-01 16:28:36'),
(15, 'Batman12', '$2y$10$v/kyhFH888b43J7Cb8Ha6OVd50KJM8LXCzLxOV2Wkm3VvM6CEKt7a', 'profesional', '2026-12-01 18:53:16'),
(17, 'Sanson', '$2y$10$AFIWLHKUGXTw/6ZiELK75ef6tbGx1KtesUxLuiSNBbbWZHjW/f2gS', 'normal', '2026-12-02 18:51:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `fecha_venta` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_usuario`, `total`, `fecha_venta`) VALUES
(1, 10, 320.00, '2026-11-30 00:19:49'),
(2, 12, 730.00, '2026-12-01 01:55:21'),
(3, 14, 550.00, '2026-12-01 10:29:45'),
(4, 14, 1020.00, '2026-12-01 16:16:13');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articulos`
--
ALTER TABLE `articulos`
  ADD PRIMARY KEY (`id_articulo`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `idx_cita_usuario` (`id_usuario`),
  ADD KEY `idx_cita_profesional` (`id_profesional`),
  ADD KEY `idx_cita_horario` (`id_horario`);

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_venta` (`id_venta`),
  ADD KEY `fk_detalle_producto` (`id_producto`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id_especialidad`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id_horario`),
  ADD KEY `id_perfil` (`id_perfil`);

--
-- Indices de la tabla `modalidades`
--
ALTER TABLE `modalidades`
  ADD PRIMARY KEY (`id_modalidad`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `perfiles_profesionales`
--
ALTER TABLE `perfiles_profesionales`
  ADD PRIMARY KEY (`id_perfil`),
  ADD UNIQUE KEY `id_profesional` (`id_profesional`);

--
-- Indices de la tabla `perfil_especialidades`
--
ALTER TABLE `perfil_especialidades`
  ADD PRIMARY KEY (`id_perfil`,`id_especialidad`),
  ADD KEY `id_especialidad` (`id_especialidad`);

--
-- Indices de la tabla `perfil_modalidades`
--
ALTER TABLE `perfil_modalidades`
  ADD PRIMARY KEY (`id_perfil`,`id_modalidad`),
  ADD KEY `id_modalidad` (`id_modalidad`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `profesionales`
--
ALTER TABLE `profesionales`
  ADD PRIMARY KEY (`id_profesional`),
  ADD UNIQUE KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `propuestas_cita`
--
ALTER TABLE `propuestas_cita`
  ADD PRIMARY KEY (`id_propuesta`),
  ADD KEY `idx_propuesta_cita` (`id_cita`),
  ADD KEY `idx_propuesta_horario` (`id_horario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_ventas_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articulos`
--
ALTER TABLE `articulos`
  MODIFY `id_articulo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id_especialidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id_horario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `modalidades`
--
ALTER TABLE `modalidades`
  MODIFY `id_modalidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `perfiles_profesionales`
--
ALTER TABLE `perfiles_profesionales`
  MODIFY `id_perfil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `profesionales`
--
ALTER TABLE `profesionales`
  MODIFY `id_profesional` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `propuestas_cita`
--
ALTER TABLE `propuestas_cita`
  MODIFY `id_propuesta` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `articulos`
--
ALTER TABLE `articulos`
  ADD CONSTRAINT `articulos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `fk_citas_horario` FOREIGN KEY (`id_horario`) REFERENCES `horarios` (`id_horario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_citas_profesional` FOREIGN KEY (`id_profesional`) REFERENCES `profesionales` (`id_profesional`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_citas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`id_perfil`) REFERENCES `perfiles_profesionales` (`id_perfil`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `perfiles_profesionales`
--
ALTER TABLE `perfiles_profesionales`
  ADD CONSTRAINT `perfiles_profesionales_ibfk_1` FOREIGN KEY (`id_profesional`) REFERENCES `profesionales` (`id_profesional`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `perfil_especialidades`
--
ALTER TABLE `perfil_especialidades`
  ADD CONSTRAINT `perfil_especialidades_ibfk_1` FOREIGN KEY (`id_perfil`) REFERENCES `perfiles_profesionales` (`id_perfil`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `perfil_especialidades_ibfk_2` FOREIGN KEY (`id_especialidad`) REFERENCES `especialidades` (`id_especialidad`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `perfil_modalidades`
--
ALTER TABLE `perfil_modalidades`
  ADD CONSTRAINT `perfil_modalidades_ibfk_1` FOREIGN KEY (`id_perfil`) REFERENCES `perfiles_profesionales` (`id_perfil`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `perfil_modalidades_ibfk_2` FOREIGN KEY (`id_modalidad`) REFERENCES `modalidades` (`id_modalidad`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `profesionales`
--
ALTER TABLE `profesionales`
  ADD CONSTRAINT `profesionales_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `propuestas_cita`
--
ALTER TABLE `propuestas_cita`
  ADD CONSTRAINT `fk_propuesta_cita` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_propuesta_horario` FOREIGN KEY (`id_horario`) REFERENCES `horarios` (`id_horario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_ventas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
