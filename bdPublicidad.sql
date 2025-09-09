-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: mysql-ronald.alwaysdata.net
-- Generation Time: Jan 07, 2025 at 03:06 PM
-- Server version: 10.11.9-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ronald_directorio3`
--

-- --------------------------------------------------------

--
-- Table structure for table `calificaciones`
--

CREATE TABLE `calificaciones` (
  `id` int(11) NOT NULL,
  `estrellas` tinyint(1) DEFAULT NULL CHECK (`estrellas` between 1 and 5),
  `usuario_id` int(11) DEFAULT NULL,
  `publicidad_id` int(11) DEFAULT NULL,
  `fecha_calificacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Gastronomía'),
(2, 'Jurídico'),
(3, 'Finanzas'),
(4, 'Salud'),
(5, 'Empresas'),
(6, 'Tecnología'),
(7, 'Educación'),
(8, 'Turismo'),
(9, 'Construcción'),
(10, 'Transporte'),
(11, 'Moda'),
(12, 'Belleza y Estética'),
(13, 'Deportes'),
(14, 'Hogar y Jardinería'),
(15, 'Animales y Mascotas'),
(16, 'Hotel y Alojamiento'),
(17, 'Arte y Entretenimiento'),
(18, 'Automotriz'),
(19, 'Comunicación y Medios'),
(20, 'Eventos y Planificación'),
(21, 'Consultoría'),
(22, 'Marketing y Publicidad'),
(23, 'Logística y Almacenamiento'),
(24, 'Servicios Públicos'),
(25, 'Bienestar y Fitness'),
(26, 'Educación y Formación'),
(27, 'Seguridad y Vigilancia'),
(28, 'Inmobiliaria');

-- --------------------------------------------------------

--
-- Table structure for table `comprobantes_pagos`
--

CREATE TABLE `comprobantes_pagos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `imagen_comprobante` varchar(255) NOT NULL,
  `fecha_envio` datetime DEFAULT current_timestamp(),
  `estado` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comprobantes_pagos`
--

INSERT INTO `comprobantes_pagos` (`id`, `usuario_id`, `plan_id`, `imagen_comprobante`, `fecha_envio`, `estado`, `observaciones`) VALUES
(1, 2, 3, 'comprobante_pago_05.jpg', '2025-01-05 15:20:00', 'aprobado', 'Pago recibido y aprobado.'),
(2, 4, 2, 'uploads/comprobantes/comprobante_677d2ee0776557.31705346.jpg', '2025-01-07 14:40:48', 'pendiente', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `historial_planes`
--

CREATE TABLE `historial_planes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `historial_planes`
--

INSERT INTO `historial_planes` (`id`, `usuario_id`, `plan_id`, `fecha_inicio`, `fecha_fin`, `fecha_registro`) VALUES
(1, 3, 1, '2025-01-06', '2025-02-05', '2025-01-06 21:29:21');

-- --------------------------------------------------------

--
-- Table structure for table `imagenes_carrusel`
--

CREATE TABLE `imagenes_carrusel` (
  `id` int(11) NOT NULL,
  `publicidad_id` int(11) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `orden` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `imagenes_carrusel`
--

INSERT INTO `imagenes_carrusel` (`id`, `publicidad_id`, `imagen_url`, `orden`) VALUES
(7, 1, 'uploads/adicionales/677bbd113bf03_ic_bebida1.jpg', 0),
(8, 1, 'uploads/adicionales/677bbd113c57b_ic_bebida2.jpg', 0),
(9, 1, 'uploads/adicionales/677bbd113c6f6_ic_bebida3.jpg', 0),
(10, 2, 'uploads/adicionales/677bbd73bfea9_ic_plato1.jpg', 0),
(11, 2, 'uploads/adicionales/677bbd73c012a_ic_plato2.jpg', 0),
(12, 2, 'uploads/adicionales/677bbd73c0711_ic_plato3.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `mensajes_contacto`
--

CREATE TABLE `mensajes_contacto` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `numero_telefono` varchar(15) DEFAULT NULL,
  `mensaje` text NOT NULL,
  `fecha_envio` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','recepcionado') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mensajes_contacto`
--

INSERT INTO `mensajes_contacto` (`id`, `nombre_completo`, `email`, `numero_telefono`, `mensaje`, `fecha_envio`, `estado`) VALUES
(1, 'Juan Pérez', 'juan.perez@example.com', '555-1234', 'Estoy interesado en sus servicios.', '2025-01-01 14:00:00', 'pendiente'),
(2, 'Pedro Fernández', 'pedro.fernandez@example.com', '555-9876', '¿Cómo puedo realizar un pedido?', '2025-01-05 17:20:00', 'pendiente');

-- --------------------------------------------------------

--
-- Table structure for table `planes`
--

CREATE TABLE `planes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `costo` decimal(10,2) DEFAULT 0.00,
  `duracion` int(11) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `limite_publicaciones` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `planes`
--

INSERT INTO `planes` (`id`, `nombre`, `descripcion`, `costo`, `duracion`, `fecha_creacion`, `limite_publicaciones`) VALUES
(1, 'Plan Gratis', 'Ideal para probar la plataforma sin costo. Acceso limitado a funciones básicas. Permite publicar 1 servicio.', 0.00, 30, '2024-12-06 02:17:18', 1),
(2, 'Plan Básico', 'Ideal para emprendedores. Acceso a características esenciales para hacer crecer tu negocio. Permite publicar hasta 3 servicios.', 10.00, 30, '2024-12-06 02:17:18', 3),
(3, 'Plan Premium', 'Funciones avanzadas para equipos. Todo lo necesario para maximizar tu presencia en la plataforma. Permite publicar hasta 6 servicios.', 20.00, 30, '2024-12-06 02:17:18', 6);

-- --------------------------------------------------------

--
-- Table structure for table `publicidades`
--

CREATE TABLE `publicidades` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono_1` varchar(20) DEFAULT NULL,
  `telefono_2` varchar(20) DEFAULT NULL,
  `horarios_atencion` varchar(500) DEFAULT NULL,
  `whatsapp` text DEFAULT NULL,
  `email_contacto` varchar(100) DEFAULT NULL,
  `sitio_web` varchar(255) DEFAULT NULL,
  `link_whatsapp` varchar(255) DEFAULT NULL,
  `link_facebook` varchar(255) DEFAULT NULL,
  `link_instagram` varchar(255) DEFAULT NULL,
  `link_youtube` varchar(255) DEFAULT NULL,
  `link_tiktok` varchar(255) DEFAULT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `categoria_id` int(11) DEFAULT NULL,
  `es_destacado` tinyint(1) DEFAULT 0,
  `fecha_publicacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `usuario_id` int(11) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `imagen_destacada` varchar(255) DEFAULT NULL,
  `imagen_logotipo` varchar(255) DEFAULT NULL,
  `imagen_portada` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `publicidades`
--

INSERT INTO `publicidades` (`id`, `titulo`, `descripcion`, `direccion`, `telefono_1`, `telefono_2`, `horarios_atencion`, `whatsapp`, `email_contacto`, `sitio_web`, `link_whatsapp`, `link_facebook`, `link_instagram`, `link_youtube`, `link_tiktok`, `link_video`, `categoria_id`, `es_destacado`, `fecha_publicacion`, `usuario_id`, `estado`, `imagen_destacada`, `imagen_logotipo`, `imagen_portada`) VALUES
(1, 'Sin Límite Publicidad', 'asme una insercion a mi tabla planes, tal como esta qui esto:INSERT INTO `planes` VALUES (1,&#039;Plan Gratis&#039;,&#039;Ideal para probar la plataforma sin costo. Acceso limitado a funciones básicas. Permite publicar 1 servicio.&#039;,10.00,3,&#039;2024-12-05 22:17:18&#039;,1),(2,&#039;Plan Básico&#039;,&#039;Ideal para emprendedores. Acceso a características esenciales para hacer crecer tu negocio. Permite publicar hasta 3 servicios.&#039;,10.00,1,&#039;2024-12-05 22:17:18&#039;,3),(3,&#039;Plan Premium&#039;,&#039;Funciones avanzadas para equipos. Todo lo necesario para maximizar tu presencia en la plataforma. Permite publicar hasta 6 servicios.&#039;,20.00,30,&#039;2024-12-05 22:17:18&#039;,6);', 'Villa Mexico Pucara-Grande', '44798846', '67485345', 'Lunes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Martes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Miércoles: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Jueves: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Viernes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Sábado: 8:30 AM a 12:30 PM|Domingo: Cerrado', '[\"+591 70344062\"]', 'Carosa@gmail.com', 'https://sinlimiteahora.com/', 'https://api.whatsapp.com/send?phone=59170344002', 'https://www.facebook.com/revistaahora.cbba/', 'https://www.instagram.com/revistaahoracbba/?hl=es-la', 'https://www.youtube.com/watch?v=HlL-RIzigxI&amp;list=RDHlL-RIzigxI', 'https://www.tiktok.com/@ahorahistoriadebolivio', 'https://youtu.be/fVeGYX6GWMU', 14, 1, '2025-01-02 00:09:29', 2, 1, 'uploads/destacadas/677bbd113ba81_un folleto comercial para vender un producto.png', 'uploads/logotipos/677bbd113b9b2_instagram.png', 'uploads/portadas/677bbd113b83a_fotografia.jpg'),
(2, 'Carrousel', 'asssssssssssssssd', 'Villa Mexico Pucara-Grande', '67485345', '', 'Lunes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Martes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Miércoles: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Jueves: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Viernes: 8:30 AM a 12:30 PM - 2:30 PM a 6:30 PM|Sábado: 8:30 AM a 12:30 PM|Domingo: Cerrado', '[\"+591 70344062\"]', 'mauricio123@gmail.com', 'https://sinlimiteahora.com/', 'https://api.whatsapp.com/send?phone=59170344002', 'https://www.facebook.com/revistaahora.cbba/', 'https://www.instagram.com/revistaahoracbba/?hl=es-la', 'https://www.youtube.com/watch?v=HlL-RIzigxI&amp;list=RDHlL-RIzigxI', 'https://www.tiktok.com/@ahorahistoriadebolivio', 'https://youtu.be/fVeGYX6GWMU', 13, 1, '2025-01-05 22:20:55', 2, 1, 'uploads/destacadas/677bbd73bfa22_un folleto comercial para vender un producto.png', 'uploads/logotipos/677bbd73bfa13_happy-waitress-giving-coffee-customers-while-serving-them-coffee-shop.jpg', 'uploads/portadas/677bbd73bf9e1_portadasss.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `solicitudes_cambio_plan`
--

CREATE TABLE `solicitudes_cambio_plan` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `estado_solicitud` enum('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  `comprobante` varchar(255) NOT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_respuesta` datetime DEFAULT NULL,
  `comentario_respuesta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `solicitudes_cambio_plan`
--

INSERT INTO `solicitudes_cambio_plan` (`id`, `usuario_id`, `plan_id`, `estado_solicitud`, `comprobante`, `fecha_solicitud`, `fecha_respuesta`, `comentario_respuesta`) VALUES
(2, 2, 3, 'aprobado', 'comprobante_05.jpg', '2025-01-05 15:20:00', '2025-01-01 19:26:34', 'Solicitud aprobada y plan actualizado.');

-- --------------------------------------------------------

--
-- Table structure for table `tarjetas_digitales`
--

CREATE TABLE `tarjetas_digitales` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `cargo` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `whatsapp` text DEFAULT NULL,
  `telefono_1` varchar(15) NOT NULL,
  `telefono_2` varchar(15) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `email_contacto` varchar(255) DEFAULT NULL,
  `link_whatsapp` varchar(255) DEFAULT NULL,
  `link_facebook` varchar(255) DEFAULT NULL,
  `link_instagram` varchar(255) DEFAULT NULL,
  `sitio_web` varchar(255) DEFAULT NULL,
  `imagen_logotipo` varchar(255) DEFAULT NULL,
  `imagen_perfil` varchar(255) DEFAULT NULL,
  `imagen_qr` varchar(255) DEFAULT NULL,
  `publicaciones_realizadas` int(11) DEFAULT 0,
  `usuario_id` int(11) NOT NULL,
  `fecha_publicacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tarjetas_digitales`
--

INSERT INTO `tarjetas_digitales` (`id`, `nombre_completo`, `cargo`, `descripcion`, `whatsapp`, `telefono_1`, `telefono_2`, `direccion`, `email_contacto`, `link_whatsapp`, `link_facebook`, `link_instagram`, `sitio_web`, `imagen_logotipo`, `imagen_perfil`, `imagen_qr`, `publicaciones_realizadas`, `usuario_id`, `fecha_publicacion`) VALUES
(1, 'Lic. Amadeus Caprilo', 'Gerente Comercial ', 'Gerente Comercial de la Revista Ahora', '[\"+591 72345678\"]', '78234565', '', 'Villa Granada', 'ericktamayo222@gmail.com', 'https://api.whatsapp.com/send?phone=59170344002', 'https://www.facebook.com/revistaahora.cbba/', 'https://www.instagram.com/revistaahoracbba/?hl=es-la', 'https://sinlimiteahora.com/', 'uploads/logotipos/677bb4b0d1472_IMG-20250106-WA0002.jpg', 'uploads/perfiles/677bb4b0d14a4_IMG-20250106-WA0000.jpg', 'uploads/qr/677bb4b0d15a9_IMG-20250106-WA0001.jpg', 1, 2, '2025-01-06 10:58:36');

-- --------------------------------------------------------

--
-- Table structure for table `tarjeta_ubicaciones`
--

CREATE TABLE `tarjeta_ubicaciones` (
  `id` int(11) NOT NULL,
  `tarjeta_id` int(11) NOT NULL,
  `enlace_google_maps` varchar(255) NOT NULL,
  `latitud` decimal(10,8) DEFAULT NULL,
  `longitud` decimal(11,8) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tarjeta_ubicaciones`
--

INSERT INTO `tarjeta_ubicaciones` (`id`, `tarjeta_id`, `enlace_google_maps`, `latitud`, `longitud`, `fecha_registro`) VALUES
(1, 1, 'https://www.google.com/maps/place/Terminal+de+Buses+Cochabamba/@-17.4006253,-66.1589456,17z/data=!4m6!3m5!1s0x93e37351d0179213:0x50a7df4da5cd9d77!8m2!3d-17.4025841!4d-66.1576278!16s%2Fg%2F11n6jj7r1n?entry=ttu&g_ep=EgoyMDI0MTIxMS4wIKXMDSoASAFQAw%3D%3D', -17.40062530, -66.15894560, '2025-01-06 10:47:12');

-- --------------------------------------------------------

--
-- Table structure for table `ubicaciones`
--

CREATE TABLE `ubicaciones` (
  `id` int(11) NOT NULL,
  `publicidad_id` int(11) NOT NULL,
  `enlace_google_maps` varchar(255) NOT NULL,
  `latitud` decimal(10,7) NOT NULL,
  `longitud` decimal(10,7) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ubicaciones`
--

INSERT INTO `ubicaciones` (`id`, `publicidad_id`, `enlace_google_maps`, `latitud`, `longitud`, `fecha_registro`) VALUES
(2, 2, 'https://www.google.com/maps/@-17.3909655,-66.1688973,14z?entry=ttu&g_ep=EgoyMDI0MTIxMS4wIKXMDSoASAFQAw%3D%3D', -17.3909655, -66.1688973, '2025-01-05 22:20:55'),
(3, 1, 'https://www.google.com/maps/place/Terminal+de+Buses+Cochabamba/@-17.4006253,-66.1589456,17z/data=!4m6!3m5!1s0x93e37351d0179213:0x50a7df4da5cd9d77!8m2!3d-17.4025841!4d-66.1576278!16s%2Fg%2F11n6jj7r1n?entry=ttu&g_ep=EgoyMDI0MTIxMS4wIKXMDSoASAFQAw%3D%3D', -17.4006253, -66.1589456, '2025-01-06 04:45:24');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `numero_contacto` varchar(15) DEFAULT NULL,
  `rol` enum('administrador','usuario') DEFAULT 'usuario',
  `estado` enum('activo','inactivo','pendiente') DEFAULT 'activo',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `plan_id` int(11) DEFAULT NULL,
  `publicaciones_realizadas` int(11) DEFAULT 0,
  `fecha_vencimiento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre_completo`, `nombre_usuario`, `contrasena`, `email`, `numero_contacto`, `rol`, `estado`, `fecha_registro`, `plan_id`, `publicaciones_realizadas`, `fecha_vencimiento`) VALUES
(1, 'Ronald Colque', 'Ronald', '$2y$10$k1O6uniiUkeHdUrKb8zbbO/eE2WNxkZwYm1FHz4s8Z3THTWQdaS2W', 'Ronald123@gmail.com', '+5911234548', 'administrador', 'activo', '2024-12-14 18:09:14', 3, 0, '2026-01-31 23:59:59'),
(2, 'Ramos Valderrama', 'Ramos', '$2y$10$lbM2aGrva4WfoKLtJ3.Nde4rDOEYjaRDwNuvCH3J85X/062JK1Aum', 'ronaldhuancacolque@gmail.com', '+591123484', 'usuario', 'activo', '2024-12-23 19:17:13', 1, 2, '2025-02-05 00:00:00'),
(3, 'Marian Condori Ali', 'marian123', '$2y$12$sOux/S5JgLcK2viIS39uh.cOyePRLy8PO92JpXadVImq8V/Kk.T0C', 'day.albi05@gmail.com', '+59163952760', 'usuario', 'activo', '2025-01-06 21:29:21', 1, 0, '2025-02-05 22:29:21'),
(4, 'Karina Vermejo', 'Kari', '$2y$12$y8wqr1eJOs5lx1cNhEqLwO636yLxJlRhItcKpWLy.m3Xyn/g9qJV6', 'karinasusicoyo@gmail.com', '+5912563984', 'usuario', 'inactivo', '2025-01-07 13:40:48', 2, 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `publicidad_id` (`publicidad_id`);

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comprobantes_pagos`
--
ALTER TABLE `comprobantes_pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `historial_planes`
--
ALTER TABLE `historial_planes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `imagenes_carrusel`
--
ALTER TABLE `imagenes_carrusel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `publicidad_id` (`publicidad_id`);

--
-- Indexes for table `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `planes`
--
ALTER TABLE `planes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `publicidades`
--
ALTER TABLE `publicidades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `solicitudes_cambio_plan`
--
ALTER TABLE `solicitudes_cambio_plan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `plan_id` (`plan_id`);

--
-- Indexes for table `tarjetas_digitales`
--
ALTER TABLE `tarjetas_digitales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indexes for table `tarjeta_ubicaciones`
--
ALTER TABLE `tarjeta_ubicaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tarjeta_id` (`tarjeta_id`);

--
-- Indexes for table `ubicaciones`
--
ALTER TABLE `ubicaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `publicidad_id` (`publicidad_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD KEY `plan_id` (`plan_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `calificaciones`
--
ALTER TABLE `calificaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `comprobantes_pagos`
--
ALTER TABLE `comprobantes_pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `historial_planes`
--
ALTER TABLE `historial_planes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `imagenes_carrusel`
--
ALTER TABLE `imagenes_carrusel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `planes`
--
ALTER TABLE `planes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `publicidades`
--
ALTER TABLE `publicidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `solicitudes_cambio_plan`
--
ALTER TABLE `solicitudes_cambio_plan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tarjetas_digitales`
--
ALTER TABLE `tarjetas_digitales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tarjeta_ubicaciones`
--
ALTER TABLE `tarjeta_ubicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ubicaciones`
--
ALTER TABLE `ubicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `calificaciones`
--
ALTER TABLE `calificaciones`
  ADD CONSTRAINT `calificaciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `calificaciones_ibfk_2` FOREIGN KEY (`publicidad_id`) REFERENCES `publicidades` (`id`);

--
-- Constraints for table `comprobantes_pagos`
--
ALTER TABLE `comprobantes_pagos`
  ADD CONSTRAINT `comprobantes_pagos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comprobantes_pagos_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id`);

--
-- Constraints for table `historial_planes`
--
ALTER TABLE `historial_planes`
  ADD CONSTRAINT `historial_planes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `historial_planes_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id`);

--
-- Constraints for table `imagenes_carrusel`
--
ALTER TABLE `imagenes_carrusel`
  ADD CONSTRAINT `imagenes_carrusel_ibfk_1` FOREIGN KEY (`publicidad_id`) REFERENCES `publicidades` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `publicidades`
--
ALTER TABLE `publicidades`
  ADD CONSTRAINT `publicidades_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `publicidades_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `solicitudes_cambio_plan`
--
ALTER TABLE `solicitudes_cambio_plan`
  ADD CONSTRAINT `solicitudes_cambio_plan_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `solicitudes_cambio_plan_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id`);

--
-- Constraints for table `tarjetas_digitales`
--
ALTER TABLE `tarjetas_digitales`
  ADD CONSTRAINT `tarjetas_digitales_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tarjeta_ubicaciones`
--
ALTER TABLE `tarjeta_ubicaciones`
  ADD CONSTRAINT `tarjeta_ubicaciones_ibfk_1` FOREIGN KEY (`tarjeta_id`) REFERENCES `tarjetas_digitales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ubicaciones`
--
ALTER TABLE `ubicaciones`
  ADD CONSTRAINT `ubicaciones_ibfk_1` FOREIGN KEY (`publicidad_id`) REFERENCES `publicidades` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `planes` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
