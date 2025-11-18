-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-11-2025 a las 00:00:04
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
-- Base de datos: `phone_storea`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id` int(11) NOT NULL,
  `venta_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `modelo` varchar(200) NOT NULL,
  `marca` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id`, `venta_id`, `producto_id`, `cantidad`, `precio_unitario`, `subtotal`, `modelo`, `marca`) VALUES
(1, 1, 17, 1, 1200.00, 1200.00, 'Galaxy Z Flip 7', 'Samsung'),
(2, 2, 16, 1, 1499.00, 1499.00, 'iPhone 17 Pro Max', 'Apple'),
(3, 2, 15, 1, 1399.00, 1399.00, 'Galaxy S25 Ultra', 'Samsung'),
(4, 3, 6, 2, 349.99, 699.98, 'Note 13 Pro', 'Xiaomi'),
(5, 4, 14, 1, 549.00, 549.00, 'F7 Pro', 'Poco');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `phone`
--

CREATE TABLE `phone` (
  `id` int(11) NOT NULL,
  `modelo` varchar(200) NOT NULL,
  `marca` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `pantalla` varchar(100) DEFAULT NULL,
  `procesador` varchar(100) DEFAULT NULL,
  `ram` varchar(50) DEFAULT NULL,
  `almacenamiento` varchar(50) DEFAULT NULL,
  `camara` varchar(100) DEFAULT NULL,
  `bateria` varchar(50) DEFAULT NULL,
  `sistema_operativo` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `destacado` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `phone`
--

INSERT INTO `phone` (`id`, `modelo`, `marca`, `precio`, `imagen`, `stock`, `pantalla`, `procesador`, `ram`, `almacenamiento`, `camara`, `bateria`, `sistema_operativo`, `descripcion`, `destacado`, `fecha_creacion`) VALUES
(4, '12', 'OnePlus', 899.99, 'phone_690958ee6bbf0.jpg', 12, '6.82', 'Snapdragon 8 Gen 3', '16 GB', '512 GB', '50 MP + 64 MP + 48 MP', '5400 mAh', 'Android 14', 'OnePlus 12 con pantalla ProXDR y carga de 100W.', 0, '2025-11-02 14:14:39'),
(6, 'Note 13 Pro', 'Xiaomi', 349.99, 'phone_690958afa09ac.jfif', 23, '6.67', 'Snapdragon 7s Gen 2', '8 GB', '256 GB', '200 MP + 8 MP + 2 MP', '5100 mAh', 'Android 13', 'Excelente relación calidad-precio con cámara de 200MP.', 0, '2025-11-02 14:14:39'),
(8, 'GT7', 'Realme', 649.00, 'phone_690958658d00b.png', 18, '6.78', ' Snapdragon 8 Gen 3', '12 GB', '256 GB', '50 MP + 8 MP + 2 MP', '5500 mAh', 'Android 14', 'Realme GT7 con pantalla de 144Hz y carga rápida de 150W, ideal para gaming.', 0, '2025-11-03 18:06:30'),
(9, '15T Pro', 'Xiaomi', 899.00, 'phone_69095824cf1e8.png', 15, '6.73', 'Dimensity 9300+', '12 GB', '512 GB', '200 MP + 50 MP + 12 MP', '5000 mAh', 'Android 14', 'Xiaomi 15T Pro con cámara de 200MP y carga rápida de 120W.', 0, '2025-11-03 18:14:16'),
(10, '17', 'Xiaomi', 999.00, 'phone_6908f1acb3fb6.jfif', 20, '6.36', 'Snapdragon 8 Gen 4', '16 GB', '512 GB', '50 MP + 50 MP + 50 MP', '5000 mAh', 'Android 15', 'Xiaomi 17 con lentes Leica y tecnología de carga inalámbrica de 80W.', 0, '2025-11-03 18:16:15'),
(11, 'Magic8', 'Honor', 849.00, 'phone_6908f282e0b3a.jfif', 12, '6.8', 'Snapdragon 8 Gen 3', '12 GB', '256 GB', '50 MP + 50 MP + 32 MP', '5600 mAh', 'Android 14', 'Honor Magic8 con batería de larga duración y carga ultra rápida de 100W.', 0, '2025-11-03 18:20:50'),
(12, 'X200 Pro', 'Vivo', 1099.00, 'phone_6908f36b67358.jfif', 10, '6.78', 'Dimensity 9400', '16 GB', '512 GB', '50 MP + 50 MP + 200 MP', '5800 mAh', 'Android 15', 'Vivo X200 Pro con lentes ZEISS y zoom periscópico de alta calidad.', 0, '2025-11-03 18:24:43'),
(13, '17 Pro Max', 'Xiaomi', 1299.00, 'phone_6908f3fc4d085.jpeg', 8, '6.73', 'Snapdragon 8 Gen 4', '16 GB', '1 TB', '200 MP + 50 MP + 50 MP', '5500 mAh', 'Android 15', 'Xiaomi 17 Pro Max, el buque insignia con cámaras Leica y 1TB de almacenamiento.', 0, '2025-11-03 18:27:08'),
(14, 'F7 Pro', 'Poco', 549.00, 'phone_6908f4d4933cf.jfif', 24, '6.67', 'Snapdragon 8 Gen 2', '12 GB', '256 GB', '64 MP + 8 MP + 2 MP', '5160 mAh', 'Android 14', 'Poco F7 Pro, excelente relación calidad-precio con rendimiento gaming superior.', 0, '2025-11-03 18:30:44'),
(15, 'Galaxy S25 Ultra', 'Samsung', 1399.00, 'phone_6908f573b6458.jpeg', 10, '6.9', 'Snapdragon 8 Gen 4', '12 GB', '512 GB', '200 MP + 50 MP + 12 MP + 10 MP', '5500 mAh', 'Android 15', 'Samsung Galaxy S25 Ultra con S Pen integrado y zoom espacial de 200x.', 0, '2025-11-03 18:33:23'),
(16, 'iPhone 17 Pro Max', 'Apple', 1499.00, 'phone_690957e87f7d0.png', 9, '6.9', 'A19 Pro', '12 GB', '512 GB', '48 MP + 48 MP + 12 MP', '4800 mAh', 'iOS 19', 'iPhone 17 Pro Max con diseño en titanio de grado aeroespacial y chip A19 Pro.', 0, '2025-11-03 18:36:19'),
(17, 'Galaxy Z Flip 7', 'Samsung', 1200.00, 'phone_6908f6da69e56.jfif', 6, '6.7', ' Snapdragon 8 Gen 3', '8 GB', '256 GB', '50 MP + 12 MP', '3900 mAh', 'Android 15', 'Samsung Galaxy Z Flip 7, smartphone plegable compacto con pantalla externa mejorada.', 0, '2025-11-03 18:39:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones`
--

CREATE TABLE `sesiones` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_expiracion` datetime NOT NULL,
  `activa` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `rol` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `ultimo_acceso` datetime DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `contrasena`, `telefono`, `direccion`, `rol`, `fecha_registro`, `ultimo_acceso`, `activo`) VALUES
(1, 'Administrador', 'admin@phonestore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '00000000', NULL, 'admin', '2025-11-09 14:18:33', NULL, 1),
(4, 'pepe', 'pepe@a', '$2y$10$1CPq/3dovakhT/nU3/SNFuwcmjfl5gX657Hlt2NbSUSE8oiQsxxDq', '111222', NULL, 'usuario', '2025-11-09 23:48:00', '2025-11-11 12:27:34', 1),
(5, 'admin', 'admin@a', '$2y$10$2iMFjcSojpRGZWykXJfl7O7pz/VZ5QeeR0INDlr/M7vjuXZLSE2dC', '12312312', NULL, 'admin', '2025-11-10 00:09:48', '2025-11-11 13:23:00', 1),
(6, 'juan', 'juan@a', '$2y$10$gjw9mpYSoA/Aqno723Xaou/xjy4kCgWyybDpG7767oBneFoiurSEm', '121212', NULL, 'usuario', '2025-11-11 00:19:08', NULL, 1),
(7, 'maria', 'maria@a', '$2y$10$wlkju/sJPktXh4KC6Aa.G.R0xSmOGYFML3QXSNJ9IXww92fGVmYX6', '55533444', NULL, 'usuario', '2025-11-11 00:19:49', NULL, 1);

--
-- Disparadores `usuarios`
--
DELIMITER $$
CREATE TRIGGER `actualizar_ultimo_acceso` BEFORE UPDATE ON `usuarios` FOR EACH ROW BEGIN
    IF NEW.ultimo_acceso IS NOT NULL AND OLD.ultimo_acceso != NEW.ultimo_acceso THEN
        SET NEW.ultimo_acceso = NOW();
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `cantidad_productos` int(11) NOT NULL DEFAULT 0,
  `fecha_venta` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('completada','cancelada','pendiente') NOT NULL DEFAULT 'completada',
  `metodo_pago` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `usuario_id`, `total`, `cantidad_productos`, `fecha_venta`, `estado`, `metodo_pago`) VALUES
(1, 4, 1200.00, 1, '2025-11-09 23:49:51', 'completada', NULL),
(2, 4, 2898.00, 2, '2025-11-09 23:50:33', 'completada', NULL),
(3, 4, 699.98, 2, '2025-11-09 23:57:06', 'completada', NULL),
(4, 4, 549.00, 1, '2025-11-11 00:11:46', 'completada', NULL);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_productos_mas_vendidos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_productos_mas_vendidos` (
`id` int(11)
,`modelo` varchar(200)
,`marca` varchar(100)
,`precio` decimal(10,2)
,`total_vendido` decimal(32,0)
,`ingresos_generados` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_total_vendido`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_total_vendido` (
`total_ventas` bigint(21)
,`total_vendido` decimal(32,2)
,`productos_vendidos` decimal(32,0)
,`fecha` date
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vista_ventas_usuario`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vista_ventas_usuario` (
`usuario_id` int(11)
,`nombre` varchar(100)
,`correo` varchar(150)
,`total_compras` bigint(21)
,`total_gastado` decimal(32,2)
,`ultima_compra` timestamp
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_productos_mas_vendidos`
--
DROP TABLE IF EXISTS `vista_productos_mas_vendidos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_productos_mas_vendidos`  AS SELECT `p`.`id` AS `id`, `p`.`modelo` AS `modelo`, `p`.`marca` AS `marca`, `p`.`precio` AS `precio`, sum(`dv`.`cantidad`) AS `total_vendido`, sum(`dv`.`subtotal`) AS `ingresos_generados` FROM ((`phone` `p` join `detalle_ventas` `dv` on(`p`.`id` = `dv`.`producto_id`)) join `ventas` `v` on(`dv`.`venta_id` = `v`.`id`)) WHERE `v`.`estado` = 'completada' GROUP BY `p`.`id`, `p`.`modelo`, `p`.`marca`, `p`.`precio` ORDER BY sum(`dv`.`cantidad`) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_total_vendido`
--
DROP TABLE IF EXISTS `vista_total_vendido`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_total_vendido`  AS SELECT count(`v`.`id`) AS `total_ventas`, sum(`v`.`total`) AS `total_vendido`, sum(`v`.`cantidad_productos`) AS `productos_vendidos`, cast(`v`.`fecha_venta` as date) AS `fecha` FROM `ventas` AS `v` WHERE `v`.`estado` = 'completada' GROUP BY cast(`v`.`fecha_venta` as date) ORDER BY cast(`v`.`fecha_venta` as date) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vista_ventas_usuario`
--
DROP TABLE IF EXISTS `vista_ventas_usuario`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vista_ventas_usuario`  AS SELECT `u`.`id` AS `usuario_id`, `u`.`nombre` AS `nombre`, `u`.`correo` AS `correo`, count(`v`.`id`) AS `total_compras`, sum(`v`.`total`) AS `total_gastado`, max(`v`.`fecha_venta`) AS `ultima_compra` FROM (`usuarios` `u` left join `ventas` `v` on(`u`.`id` = `v`.`usuario_id` and `v`.`estado` = 'completada')) WHERE `u`.`rol` = 'usuario' GROUP BY `u`.`id`, `u`.`nombre`, `u`.`correo` ORDER BY sum(`v`.`total`) DESC ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_venta` (`venta_id`),
  ADD KEY `idx_producto` (`producto_id`);

--
-- Indices de la tabla `phone`
--
ALTER TABLE `phone`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_usuario_sesion` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `idx_correo` (`correo`),
  ADD KEY `idx_rol` (`rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_fecha` (`fecha_venta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `phone`
--
ALTER TABLE `phone`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`producto_id`) REFERENCES `phone` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD CONSTRAINT `fk_sesion_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_venta_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
