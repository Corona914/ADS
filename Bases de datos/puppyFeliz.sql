-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 23-06-2025 a las 19:33:21
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `puppyFeliz`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id_admin` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contraseña` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id_admin`, `nombre`, `correo`, `contraseña`) VALUES
(1, 'Martin Corona', 'martin_2004@icloud.com', 'puppy12345'),
(2, 'Corona', 'martin@icloud.com', '$2y$10$AU3fqdW/ee.8DLxCA640M.iTo1kMUzpP4Ei9IQAv.aKITxwSgrbLq'),
(3, 'roberto', 'roberto@icloud.com', '$2y$10$fr6m5VxiKKWwnKy2D3IThOaY/ecZ6WITrWvA1IpH2rI521IG3Jbp2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin_decide_solicitud`
--

CREATE TABLE `admin_decide_solicitud` (
  `id_decision_solicitud` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `id_solicitud` int(11) NOT NULL,
  `fecha_hora_decision` datetime DEFAULT current_timestamp(),
  `tipo_decision` enum('Aprobada','Rechazada','Puesta en Espera') NOT NULL,
  `comentarios_decision` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin_registra_mascota`
--

CREATE TABLE `admin_registra_mascota` (
  `id_registro_mascota` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha_hora_registro` datetime DEFAULT current_timestamp(),
  `notas_registro` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `admin_registra_mascota`
--

INSERT INTO `admin_registra_mascota` (`id_registro_mascota`, `id_admin`, `id_mascota`, `fecha_hora_registro`, `notas_registro`) VALUES
(29, 2, 29, '2025-06-11 23:27:30', NULL),
(30, 2, 30, '2025-06-11 23:40:39', NULL),
(31, 2, 31, '2025-06-11 23:41:23', NULL),
(32, 2, 32, '2025-06-11 23:42:14', NULL),
(33, 2, 33, '2025-06-11 23:43:21', NULL),
(34, 2, 34, '2025-06-11 23:44:01', NULL),
(35, 2, 35, '2025-06-11 23:44:36', NULL),
(36, 2, 36, '2025-06-11 23:45:15', NULL),
(37, 2, 37, '2025-06-11 23:45:52', NULL),
(38, 2, 38, '2025-06-11 23:46:59', NULL),
(39, 2, 39, '2025-06-11 23:47:36', NULL),
(40, 2, 40, '2025-06-11 23:49:09', NULL),
(41, 2, 41, '2025-06-11 23:50:12', NULL),
(42, 2, 42, '2025-06-11 23:51:01', NULL),
(43, 2, 43, '2025-06-11 23:52:01', NULL),
(44, 2, 44, '2025-06-11 23:53:55', NULL),
(47, 2, 47, '2025-06-12 00:07:16', NULL),
(48, 2, 48, '2025-06-23 11:30:11', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin_sube_multimedia`
--

CREATE TABLE `admin_sube_multimedia` (
  `id_subida_multimedia` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `id_multimedia` int(11) NOT NULL,
  `fecha_hora_subida` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `admin_sube_multimedia`
--

INSERT INTO `admin_sube_multimedia` (`id_subida_multimedia`, `id_admin`, `id_multimedia`, `fecha_hora_subida`) VALUES
(19, 2, 19, '2025-06-11 23:27:30'),
(20, 2, 20, '2025-06-11 23:40:39'),
(21, 2, 21, '2025-06-11 23:41:23'),
(22, 2, 22, '2025-06-11 23:42:14'),
(23, 2, 23, '2025-06-11 23:43:21'),
(24, 2, 24, '2025-06-11 23:44:01'),
(25, 2, 25, '2025-06-11 23:44:36'),
(26, 2, 26, '2025-06-11 23:45:15'),
(27, 2, 27, '2025-06-11 23:45:52'),
(28, 2, 28, '2025-06-11 23:46:59'),
(29, 2, 29, '2025-06-11 23:47:36'),
(30, 2, 30, '2025-06-11 23:49:09'),
(31, 2, 31, '2025-06-11 23:50:12'),
(32, 2, 32, '2025-06-11 23:51:01'),
(33, 2, 33, '2025-06-11 23:52:01'),
(34, 2, 34, '2025-06-11 23:53:55'),
(37, 2, 37, '2025-06-12 00:07:16'),
(38, 2, 38, '2025-06-23 11:30:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `donaciones`
--

CREATE TABLE `donaciones` (
  `id_donacion` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_donacion` datetime DEFAULT current_timestamp(),
  `metodo_pago` varchar(50) NOT NULL,
  `comentario` text DEFAULT NULL,
  `id_transaccion_externa` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id_mascota` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `especie` varchar(50) NOT NULL,
  `raza` varchar(50) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `tamaño` enum('Miniatura','Pequeño','Mediano','Grande','Gigante') DEFAULT 'Mediano',
  `genero` enum('Macho','Hembra','Desconocido') DEFAULT 'Desconocido',
  `descripcion` text DEFAULT NULL,
  `estado` enum('Disponible','Adoptado','En Proceso','Reservado','No Disponible') DEFAULT 'Disponible',
  `fecha_ingreso_refugio` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id_mascota`, `nombre`, `especie`, `raza`, `edad`, `tamaño`, `genero`, `descripcion`, `estado`, `fecha_ingreso_refugio`) VALUES
(29, 'Rocky', 'Perro', 'Pastor Alemán', 4, 'Grande', 'Macho', 'entrenado', 'Disponible', '2025-06-04'),
(30, 'Luna', 'Perro', 'Chihuahua', 2, 'Pequeño', 'Hembra', 'Muy juguetona y cariñosa. Ideal para departamento.', 'Disponible', '2024-08-10'),
(31, 'Max', 'Perro', 'labrador ', 3, 'Grande', 'Macho', 'Leal y activo. Le encanta jugar con niños.', 'Disponible', '2024-07-22'),
(32, 'Sasha', 'Perro', 'Border Collie', 3, 'Mediano', 'Hembra', 'Muy inteligente y obediente.', 'Disponible', '2024-10-01'),
(33, 'Flash', 'Perro', 'Mestizo', 5, 'Grande', 'Macho', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-12-12'),
(34, 'Lila', 'Gato', 'Mestizo', 6, 'Pequeño', 'Hembra', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-01-13'),
(35, 'Doritos', 'Perro', 'Mestizo', 7, 'Grande', 'Macho', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-02-14'),
(36, 'Lia', 'Gato', 'Mestizo', 1, 'Grande', 'Hembra', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-03-15'),
(37, 'Thor', 'Perro', 'Mestizo', 2, 'Pequeño', 'Macho', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-04-16'),
(38, 'Daniela', 'Gato', 'Mestizo', 3, 'Grande', 'Hembra', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-05-17'),
(39, 'Apolo', 'Perro', 'Mestizo', 4, 'Grande', 'Macho', 'Rescatado en condiciones difíciles, busca un hogar lleno de amor.', 'Disponible', '2024-06-18'),
(40, 'Mía', 'Gato', 'Siámes', 1, 'Pequeño', 'Hembra', 'Tranquila y muy limpia. Ideal para espacios pequeños.', 'Disponible', '2025-01-04'),
(41, 'Tommy', 'Perro', 'Pug', 2, 'Pequeño', 'Macho', 'Adorable y juguetón. Perfecto para interiores.', 'Disponible', '2025-02-12'),
(42, 'Alfi', 'Gato', 'Mestizo', 2, 'Pequeño', 'Macho', 'Jugueton, adorable.', 'Disponible', '2024-10-20'),
(43, 'Betita', 'Gato', 'Mestizo', 5, 'Pequeño', 'Hembra', 'Muy inteligente, sociable y cariñosa.', 'Disponible', '2024-12-03'),
(44, 'Salchicho', 'Perro', 'labrador ', 9, 'Grande', 'Macho', 'Protector, adorable, super cariñoso', 'Disponible', '2024-12-12'),
(47, 'Keyla', 'Perro', 'Galgo Afgano', 4, 'Gigante', 'Hembra', 'Juguetona, Traviesa, Inteligente', 'Disponible', '2025-05-08'),
(48, 'Rabanita', 'Gato', 'Mestizo', 1, 'Pequeño', 'Hembra', 'Gata amorosa, llena de amor y lista para recibir mucho cariño.', 'Disponible', '2024-10-20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_contacto`
--

CREATE TABLE `mensajes_contacto` (
  `id_mensaje` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `asunto` varchar(255) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` datetime DEFAULT current_timestamp(),
  `leido` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mensajes_contacto`
--

INSERT INTO `mensajes_contacto` (`id_mensaje`, `nombre`, `email`, `asunto`, `mensaje`, `fecha_envio`, `leido`) VALUES
(1, 'juan', 'juan@gmail.com', 'duda sobre cuidados', 'Quisiera saber si tengo que tener cuidados especiales con Alfredo el gato gris', '2025-06-08 21:58:07', 1),
(3, 'roberto', 'martin_2004@icloud.com', 'hola', 'quiero adoptar', '2025-06-10 09:36:59', 1),
(4, 'Gael', 'martin@alumno.ipn.mx', 'Adopcion', 'quisiera adoptar un gato', '2025-06-10 10:48:04', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `multimedia_mascotas`
--

CREATE TABLE `multimedia_mascotas` (
  `id_multimedia` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `tipo_archivo` enum('Imagen','Video') NOT NULL,
  `url_archivo` varchar(255) NOT NULL,
  `descripcion_archivo` text DEFAULT NULL,
  `fecha_carga_original` timestamp NOT NULL DEFAULT current_timestamp(),
  `es_principal` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `multimedia_mascotas`
--

INSERT INTO `multimedia_mascotas` (`id_multimedia`, `id_mascota`, `tipo_archivo`, `url_archivo`, `descripcion_archivo`, `fecha_carga_original`, `es_principal`) VALUES
(19, 29, 'Imagen', 'uploads/mascotas/29_1749706050_rocky_pastor.jpg', NULL, '2025-06-12 05:27:30', 1),
(20, 30, 'Imagen', 'uploads/mascotas/30_1749706839_luna_perro.jpg', NULL, '2025-06-12 05:40:39', 1),
(21, 31, 'Imagen', 'uploads/mascotas/31_1749706883_Labrador-mayor-2.jpg', NULL, '2025-06-12 05:41:23', 1),
(22, 32, 'Imagen', 'uploads/mascotas/32_1749706934_sasha_perro.jpg', NULL, '2025-06-12 05:42:14', 1),
(23, 33, 'Imagen', 'uploads/mascotas/33_1749707001_flash_mestizo.jpg', NULL, '2025-06-12 05:43:21', 1),
(24, 34, 'Imagen', 'uploads/mascotas/34_1749707041_lila_gato.jpeg', NULL, '2025-06-12 05:44:01', 1),
(25, 35, 'Imagen', 'uploads/mascotas/35_1749707076_doritos_perro.jpeg', NULL, '2025-06-12 05:44:36', 1),
(26, 36, 'Imagen', 'uploads/mascotas/36_1749707115_lia_gato.jpeg', NULL, '2025-06-12 05:45:15', 1),
(27, 37, 'Imagen', 'uploads/mascotas/37_1749707152_thor_perro.jpeg', NULL, '2025-06-12 05:45:52', 1),
(28, 38, 'Imagen', 'uploads/mascotas/38_1749707219_daniela_gato.jpeg', NULL, '2025-06-12 05:46:59', 1),
(29, 39, 'Imagen', 'uploads/mascotas/39_1749707256_apolo_perro.jpg', NULL, '2025-06-12 05:47:36', 1),
(30, 40, 'Imagen', 'uploads/mascotas/40_1749707349_mia_gato.jpg', NULL, '2025-06-12 05:49:09', 1),
(31, 41, 'Imagen', 'uploads/mascotas/41_1749707412_pug_perro.jpg', NULL, '2025-06-12 05:50:12', 1),
(32, 42, 'Imagen', 'uploads/mascotas/42_1749707461_alfi_gato.JPG', NULL, '2025-06-12 05:51:01', 1),
(33, 43, 'Imagen', 'uploads/mascotas/43_1749707521_betita_gato.JPG', NULL, '2025-06-12 05:52:01', 1),
(34, 44, 'Imagen', 'uploads/mascotas/44_1749707635_salchicho_perro.jpg', NULL, '2025-06-12 05:53:55', 1),
(37, 47, 'Imagen', 'uploads/mascotas/47_1749708436_keyla_perro.jpeg', NULL, '2025-06-12 06:07:16', 1),
(38, 48, 'Imagen', 'uploads/mascotas/48_1750699811_Rabanita_gato.jpeg', NULL, '2025-06-23 17:30:11', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimientos_adopcion`
--

CREATE TABLE `seguimientos_adopcion` (
  `id_seguimiento` int(11) NOT NULL,
  `id_solicitud_aprobada` int(11) NOT NULL,
  `fecha_programada_seguimiento` date DEFAULT NULL,
  `fecha_realizacion_seguimiento` datetime DEFAULT NULL,
  `medio_contacto` varchar(100) DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `estado_mascota_reportado` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_adopcion`
--

CREATE TABLE `solicitudes_adopcion` (
  `id_solicitud` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_mascota` int(11) NOT NULL,
  `fecha_solicitud` datetime DEFAULT current_timestamp(),
  `estado_solicitud` enum('Pendiente','Aprobada','Rechazada','En Entrevista','Lista de Espera','Cancelada') DEFAULT 'Pendiente',
  `motivacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `solicitudes_adopcion`
--

INSERT INTO `solicitudes_adopcion` (`id_solicitud`, `id_usuario`, `id_mascota`, `fecha_solicitud`, `estado_solicitud`, `motivacion`) VALUES
(5, 7, 41, '2025-06-15 23:00:47', 'Pendiente', 'quisiera un compañero de vida');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `correo`, `telefono`, `direccion`) VALUES
(1, 'Carlos Ruiz', 'carlos.ruiz@email.com', NULL, NULL),
(3, 'martin', 'martin@alumno.ipn.mx', '1234567890', 'natal'),
(4, 'martin', 'mati@gmail.com', '0987654321', 'recife'),
(5, 'salchicho', 'mar@gmail.com', '1234123453', 'eten'),
(6, 'Juan Carlos Gonzalez Perez', 'jcperez@gmail.com', '1234567888', 'delia 170 col Guadalupe Tepeyac'),
(7, 'Juan Carlos Gonzalez Perez', 'juan@gmail.com', '1234567890', 'delia 170 col Guadalupe Tepeyac');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `admin_decide_solicitud`
--
ALTER TABLE `admin_decide_solicitud`
  ADD PRIMARY KEY (`id_decision_solicitud`),
  ADD UNIQUE KEY `id_solicitud` (`id_solicitud`),
  ADD KEY `fk_ads_admin` (`id_admin`);

--
-- Indices de la tabla `admin_registra_mascota`
--
ALTER TABLE `admin_registra_mascota`
  ADD PRIMARY KEY (`id_registro_mascota`),
  ADD UNIQUE KEY `id_mascota` (`id_mascota`),
  ADD KEY `fk_arm_admin` (`id_admin`);

--
-- Indices de la tabla `admin_sube_multimedia`
--
ALTER TABLE `admin_sube_multimedia`
  ADD PRIMARY KEY (`id_subida_multimedia`),
  ADD UNIQUE KEY `id_multimedia` (`id_multimedia`),
  ADD KEY `fk_asm_admin` (`id_admin`);

--
-- Indices de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  ADD PRIMARY KEY (`id_donacion`),
  ADD UNIQUE KEY `id_transaccion_externa` (`id_transaccion_externa`),
  ADD KEY `fk_don_usuario` (`id_usuario`);

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id_mascota`);

--
-- Indices de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  ADD PRIMARY KEY (`id_mensaje`);

--
-- Indices de la tabla `multimedia_mascotas`
--
ALTER TABLE `multimedia_mascotas`
  ADD PRIMARY KEY (`id_multimedia`),
  ADD KEY `fk_mm_mascota` (`id_mascota`);

--
-- Indices de la tabla `seguimientos_adopcion`
--
ALTER TABLE `seguimientos_adopcion`
  ADD PRIMARY KEY (`id_seguimiento`),
  ADD KEY `fk_seg_solicitud` (`id_solicitud_aprobada`);

--
-- Indices de la tabla `solicitudes_adopcion`
--
ALTER TABLE `solicitudes_adopcion`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `fk_sol_usuario` (`id_usuario`),
  ADD KEY `fk_sol_mascota` (`id_mascota`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `admin_decide_solicitud`
--
ALTER TABLE `admin_decide_solicitud`
  MODIFY `id_decision_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `admin_registra_mascota`
--
ALTER TABLE `admin_registra_mascota`
  MODIFY `id_registro_mascota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `admin_sube_multimedia`
--
ALTER TABLE `admin_sube_multimedia`
  MODIFY `id_subida_multimedia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `donaciones`
--
ALTER TABLE `donaciones`
  MODIFY `id_donacion` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id_mascota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  MODIFY `id_mensaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `multimedia_mascotas`
--
ALTER TABLE `multimedia_mascotas`
  MODIFY `id_multimedia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `seguimientos_adopcion`
--
ALTER TABLE `seguimientos_adopcion`
  MODIFY `id_seguimiento` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_adopcion`
--
ALTER TABLE `solicitudes_adopcion`
  MODIFY `id_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `admin_decide_solicitud`
--
ALTER TABLE `admin_decide_solicitud`
  ADD CONSTRAINT `fk_ads_admin` FOREIGN KEY (`id_admin`) REFERENCES `administradores` (`id_admin`),
  ADD CONSTRAINT `fk_ads_solicitud` FOREIGN KEY (`id_solicitud`) REFERENCES `solicitudes_adopcion` (`id_solicitud`) ON DELETE CASCADE;

--
-- Filtros para la tabla `admin_registra_mascota`
--
ALTER TABLE `admin_registra_mascota`
  ADD CONSTRAINT `fk_arm_admin` FOREIGN KEY (`id_admin`) REFERENCES `administradores` (`id_admin`),
  ADD CONSTRAINT `fk_arm_mascota` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `admin_sube_multimedia`
--
ALTER TABLE `admin_sube_multimedia`
  ADD CONSTRAINT `fk_asm_admin` FOREIGN KEY (`id_admin`) REFERENCES `administradores` (`id_admin`),
  ADD CONSTRAINT `fk_asm_multimedia` FOREIGN KEY (`id_multimedia`) REFERENCES `multimedia_mascotas` (`id_multimedia`) ON DELETE CASCADE;

--
-- Filtros para la tabla `donaciones`
--
ALTER TABLE `donaciones`
  ADD CONSTRAINT `fk_don_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL;

--
-- Filtros para la tabla `multimedia_mascotas`
--
ALTER TABLE `multimedia_mascotas`
  ADD CONSTRAINT `fk_mm_mascota` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`) ON DELETE CASCADE;

--
-- Filtros para la tabla `seguimientos_adopcion`
--
ALTER TABLE `seguimientos_adopcion`
  ADD CONSTRAINT `fk_seg_solicitud` FOREIGN KEY (`id_solicitud_aprobada`) REFERENCES `solicitudes_adopcion` (`id_solicitud`) ON DELETE CASCADE;

--
-- Filtros para la tabla `solicitudes_adopcion`
--
ALTER TABLE `solicitudes_adopcion`
  ADD CONSTRAINT `fk_sol_mascota` FOREIGN KEY (`id_mascota`) REFERENCES `mascotas` (`id_mascota`),
  ADD CONSTRAINT `fk_sol_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
