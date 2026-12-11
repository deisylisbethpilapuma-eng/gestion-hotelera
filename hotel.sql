-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2026 a las 05:25:31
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
-- Base de datos: `hotel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `arqueos_caja`
--

CREATE TABLE `arqueos_caja` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `caja_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_apertura` datetime NOT NULL,
  `fecha_cierre` datetime DEFAULT NULL,
  `monto_apertura` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_ingresos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_egresos` decimal(10,2) NOT NULL DEFAULT 0.00,
  `monto_esperado_efectivo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `monto_declarado_efectivo` decimal(10,2) DEFAULT NULL,
  `diferencia` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado_cuadre` varchar(30) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'ABIERTO',
  `observacion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `arqueos_caja`
--

INSERT INTO `arqueos_caja` (`id`, `caja_id`, `user_id`, `fecha_apertura`, `fecha_cierre`, `monto_apertura`, `total_ingresos`, `total_egresos`, `monto_esperado_efectivo`, `monto_declarado_efectivo`, `diferencia`, `estado_cuadre`, `estado`, `observacion`, `created_at`, `updated_at`) VALUES
(2, 1, 1, '2026-11-27 03:17:10', '2026-11-27 03:17:50', 100.00, 0.00, 0.00, 100.00, 100.00, 0.00, 'CUADRADA', 'CERRADO', NULL, '2026-11-27 08:17:10', '2026-11-27 08:17:50'),
(3, 1, 1, '2026-11-27 03:18:05', NULL, 50.00, 30.00, 0.00, 80.00, NULL, 0.00, NULL, 'ABIERTO', NULL, '2026-11-27 08:18:05', '2026-11-27 08:48:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('hotel-os-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1795753532),
('hotel-os-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1795753532;', 1795753532);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajas`
--

CREATE TABLE `cajas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cajas`
--

INSERT INTO `cajas` (`id`, `nombre`, `descripcion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'CAJA 1', 'Caja principal de recepción', 1, '2026-11-27 08:14:50', '2026-11-27 08:14:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_habitacion`
--

CREATE TABLE `categorias_habitacion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `precio_noche` decimal(10,2) NOT NULL DEFAULT 0.00,
  `capacidad` tinyint(3) UNSIGNED NOT NULL DEFAULT 2,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias_habitacion`
--

INSERT INTO `categorias_habitacion` (`id`, `nombre`, `descripcion`, `precio_noche`, `capacidad`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'MATRIMONIAL', 'Habitación matrimonial estándar', 30.00, 2, 1, '2026-11-27 07:07:05', '2026-11-27 07:07:05'),
(2, 'DOBLE', 'Habitación con dos camas', 50.00, 2, 1, '2026-11-27 07:07:05', '2026-11-27 07:07:05'),
(3, 'SUITE', 'Habitación suite ejecutiva', 90.00, 4, 1, '2026-11-27 07:07:05', '2026-11-27 07:07:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_documento` varchar(20) NOT NULL DEFAULT 'DNI',
  `numero_documento` varchar(20) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `departamento` varchar(80) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `tipo_documento`, `numero_documento`, `nombre`, `direccion`, `telefono`, `departamento`, `created_at`, `updated_at`) VALUES
(1, 'DNI', '00000000', 'CLIENTES VARIOS', '-', NULL, 'Ayacucho', '2026-11-27 06:26:56', '2026-11-27 06:26:56'),
(3, 'DNI', '76543211', 'DANIEL ASDF', 'avn calloña sin numero gogo', NULL, 'Loreto', '2026-11-27 06:31:42', '2026-11-27 06:31:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobantes`
--

CREATE TABLE `comprobantes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(20) NOT NULL DEFAULT 'BOLETA',
  `serie` varchar(10) NOT NULL,
  `correlativo` int(10) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `recepcion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_emision` date NOT NULL,
  `moneda` varchar(5) NOT NULL DEFAULT 'PEN',
  `metodo_pago` varchar(80) NOT NULL DEFAULT 'Efectivo',
  `afectar_caja` tinyint(1) NOT NULL DEFAULT 0,
  `op_gravadas` decimal(10,2) NOT NULL DEFAULT 0.00,
  `igv` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `estado` varchar(20) NOT NULL DEFAULT 'EMITIDO',
  `observacion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `comprobantes`
--

INSERT INTO `comprobantes` (`id`, `tipo_comprobante`, `serie`, `correlativo`, `cliente_id`, `recepcion_id`, `user_id`, `fecha_emision`, `moneda`, `metodo_pago`, `afectar_caja`, `op_gravadas`, `igv`, `total`, `estado`, `observacion`, `created_at`, `updated_at`) VALUES
(4, 'BOLETA', 'B001', 1, 1, 2, 1, '2026-11-27', 'PEN', 'Efectivo', 0, 25.42, 4.58, 30.00, 'EMITIDO', NULL, '2026-11-27 09:20:28', '2026-11-27 09:20:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comprobante_detalles`
--

CREATE TABLE `comprobante_detalles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `comprobante_id` bigint(20) UNSIGNED NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL DEFAULT 1.00,
  `precio_unitario` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `comprobante_detalles`
--

INSERT INTO `comprobante_detalles` (`id`, `comprobante_id`, `descripcion`, `cantidad`, `precio_unitario`, `subtotal`, `created_at`, `updated_at`) VALUES
(6, 4, 'Servicio de Hospedaje - Habitación 303', 1.00, 30.00, 30.00, '2026-11-27 09:20:28', '2026-11-27 09:20:28');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitaciones`
--

CREATE TABLE `habitaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `piso_id` bigint(20) UNSIGNED NOT NULL,
  `categoria_habitacion_id` bigint(20) UNSIGNED NOT NULL,
  `numero` varchar(30) NOT NULL,
  `detalle` varchar(255) DEFAULT NULL,
  `precio_noche` decimal(10,2) DEFAULT NULL,
  `estado` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `notas_estado` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `habitaciones`
--

INSERT INTO `habitaciones` (`id`, `piso_id`, `categoria_habitacion_id`, `numero`, `detalle`, `precio_noche`, `estado`, `notas_estado`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '303', 'TV 65P', 30.00, 1, NULL, '2026-11-27 07:07:05', '2026-11-27 08:48:32'),
(2, 1, 1, '304', 'Habitación 304', 30.00, 1, NULL, '2026-11-27 07:07:05', '2026-11-27 08:11:47'),
(3, 2, 2, '201', 'Balcón y TV Smart', 50.00, 1, NULL, '2026-11-27 07:07:05', '2026-11-27 07:07:05'),
(4, 2, 3, '202', 'Jacuzzi y Aire Acondicionado', 90.00, 1, NULL, '2026-11-27 07:07:05', '2026-11-27 07:07:05'),
(5, 3, 1, '678', 'WI-FI-BAÑO', 100.00, 1, NULL, '2026-11-27 07:19:16', '2026-11-27 07:19:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(5, '2026_11_26_000001_create_clientes_table', 2),
(6, '2026_11_26_000002_create_pisos_table', 3),
(7, '2026_11_26_000003_create_categorias_habitacion_table', 3),
(8, '2026_11_26_000004_create_habitaciones_table', 3),
(9, '2026_11_26_000005_create_recepciones_table', 3),
(10, '2026_11_26_000006_create_recepcion_pagos_table', 3),
(11, '2026_11_26_000007_create_reservas_table', 4),
(12, '2026_11_26_000008_create_cajas_table', 5),
(13, '2026_11_26_000009_create_arqueos_caja_table', 5),
(14, '2026_11_26_000010_create_movimientos_caja_table', 5),
(15, '2026_11_26_000011_create_tipos_pago_table', 6),
(16, '2026_11_26_000012_create_comprobantes_table', 7),
(17, '2026_11_26_000013_create_comprobante_detalles_table', 7),
(18, '2026_11_26_000014_rename_estado_sunat_on_comprobantes_table', 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos_caja`
--

CREATE TABLE `movimientos_caja` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `arqueo_caja_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL DEFAULT 'Efectivo',
  `concepto` varchar(255) NOT NULL,
  `monto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `referencia_tipo` varchar(50) DEFAULT NULL,
  `referencia_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `movimientos_caja`
--

INSERT INTO `movimientos_caja` (`id`, `arqueo_caja_id`, `user_id`, `tipo`, `metodo_pago`, `concepto`, `monto`, `referencia_tipo`, `referencia_id`, `created_at`, `updated_at`) VALUES
(2, 3, 1, 'INGRESO', 'Efectivo', 'Check-Out Saldo Hab. 303 (Recepción #2)', 30.00, 'recepcion', 2, '2026-11-27 08:48:19', '2026-11-27 08:48:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pisos`
--

CREATE TABLE `pisos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pisos`
--

INSERT INTO `pisos` (`id`, `nombre`, `descripcion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'PISO 1', 'Primer nivel del hotel', 1, '2026-11-27 07:07:05', '2026-11-27 07:07:05'),
(2, 'PISO 2', 'Segundo nivel del hotel', 1, '2026-11-27 07:07:05', '2026-11-27 07:07:05'),
(3, 'PISO 4', NULL, 1, '2026-11-27 07:10:17', '2026-11-27 07:10:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recepciones`
--

CREATE TABLE `recepciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `habitacion_id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `fecha_entrada` date NOT NULL,
  `hora_entrada` time NOT NULL,
  `fecha_salida` date NOT NULL,
  `hora_salida` time NOT NULL,
  `tipo_tarifa` varchar(50) NOT NULL DEFAULT 'Por Noche',
  `precio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `adelanto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `saldo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `es_cortesia` tinyint(1) NOT NULL DEFAULT 0,
  `observacion` text DEFAULT NULL,
  `estado` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `fecha_checkout_real` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `recepciones`
--

INSERT INTO `recepciones` (`id`, `habitacion_id`, `cliente_id`, `user_id`, `fecha_entrada`, `hora_entrada`, `fecha_salida`, `hora_salida`, `tipo_tarifa`, `precio`, `adelanto`, `saldo`, `es_cortesia`, `observacion`, `estado`, `fecha_checkout_real`, `created_at`, `updated_at`) VALUES
(2, 1, 1, 1, '2026-11-27', '14:00:00', '2026-11-28', '12:00:00', 'Por Noche', 30.00, 30.00, 0.00, 0, 'Desde Reserva #1', 1, '2026-11-27 08:48:19', '2026-11-27 07:42:53', '2026-11-27 08:48:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recepcion_pagos`
--

CREATE TABLE `recepcion_pagos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `recepcion_id` bigint(20) UNSIGNED NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `monto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `referencia` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `recepcion_pagos`
--

INSERT INTO `recepcion_pagos` (`id`, `recepcion_id`, `metodo_pago`, `monto`, `referencia`, `created_at`, `updated_at`) VALUES
(3, 2, 'Efectivo', 30.00, 'Pago en Check-Out', '2026-11-27 08:48:19', '2026-11-27 08:48:19');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `habitacion_id` bigint(20) UNSIGNED NOT NULL,
  `cliente_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `recepcion_id` bigint(20) UNSIGNED DEFAULT NULL,
  `fecha_entrada` date NOT NULL,
  `hora_entrada` time NOT NULL,
  `fecha_salida` date NOT NULL,
  `hora_salida` time NOT NULL,
  `inicio_programado` datetime NOT NULL,
  `fin_programado` datetime NOT NULL,
  `tipo_tarifa` varchar(50) NOT NULL DEFAULT 'Por Noche',
  `precio_estimado` decimal(10,2) NOT NULL DEFAULT 0.00,
  `adelanto` decimal(10,2) NOT NULL DEFAULT 0.00,
  `color` varchar(20) DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'CONFIRMADA',
  `observacion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `habitacion_id`, `cliente_id`, `user_id`, `recepcion_id`, `fecha_entrada`, `hora_entrada`, `fecha_salida`, `hora_salida`, `inicio_programado`, `fin_programado`, `tipo_tarifa`, `precio_estimado`, `adelanto`, `color`, `estado`, `observacion`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 2, '2026-11-27', '14:00:00', '2026-11-28', '12:00:00', '2026-11-27 14:00:00', '2026-11-28 12:00:00', 'Por Noche', 30.00, 0.00, '#fef3c7', 'CHECKIN', NULL, '2026-11-27 07:42:46', '2026-11-27 07:42:53'),
(2, 5, 1, 1, NULL, '2026-11-08', '14:00:00', '2026-11-09', '12:00:00', '2026-11-08 14:00:00', '2026-11-09 12:00:00', 'Por Noche', 100.00, 0.00, '#fef3c7', 'CONFIRMADA', NULL, '2026-11-27 07:44:00', '2026-11-27 07:44:00'),
(3, 1, 1, 1, NULL, '2026-11-26', '14:00:00', '2026-11-27', '12:00:00', '2026-11-26 14:00:00', '2026-11-27 12:00:00', 'Por Noche', 30.00, 0.00, '#fef3c7', 'CONFIRMADA', NULL, '2026-11-27 07:46:09', '2026-11-27 07:46:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('2ljKgJ5tZSGZUKeuMWB2RoboUSQl8kw3KZW4KRCO', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidWpldFJZckVTdmRiQTV3aU9pQlVMY2xZTUVtdFpmcHpEcm00bjJRWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb21wcm9iYW50ZXMiO3M6NToicm91dGUiO3M6MjQ6ImFkbWluLmNvbXByb2JhbnRlcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795753246),
('2sKzl3Ajkf3GwTEaYGtcPtJEz15jDbKvk9XdwRpu', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiUkJmT1hTS1N5cEZjbUduWlFuekxnVGxkeERXQXZHbTF5OFlwaEN2VyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jbGllbnRlcyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uY2xpZW50ZXMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIwZjQ2ODYxYWY1NWEzNDAwZmU1ZGRkOTI2NDUwNTQ1OWViY2ViZGMxMmZmNzBkNWIzNjZiMGJjYmU1N2NmNmNmIjtzOjE4OiJhZG1pbmx0ZV9kYXJrX21vZGUiO2I6MDt9', 1795753503),
('2XFl55ScsXe4F4zGPM0xhU1hgTbyum68RHS9lEpg', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibW5QUml2emw3Z3BURXhUT3pTbmhtOGJhZzFhYnlyc2RmMnh1aGJLWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb21wcm9iYW50ZXMiO3M6NToicm91dGUiO3M6MjQ6ImFkbWluLmNvbXByb2JhbnRlcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795752782),
('5TYhQWFscrDUVTqZh9fTTWxXNyJcha5bSMXo6a0e', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNTNKRkVqMjRXdElOYW9ZYkkzM1hoeWtJeHR1WG90bmk0M0U3Mm5UaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jbGllbnRlcyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uY2xpZW50ZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJlYjA5YTg1M2IxMTNhMjg0MTIzYTgxMjEwODAwMjllNzUwNDg4ZTUzYWYyOWI5ZDE0NWJlYjg1M2I0YWVlYmY4Ijt9', 1795750715),
('6eWq6CatUM9VT88CENmUDl8ToMrvG5LRztUgMPIT', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiaWVwc1U2VmxnaFhERndObjR1dlJTSHJMMndxa1RXZkVIQ05TREo4ZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZWNlcGNpb24iO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlY2VwY2lvbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795751899),
('aSFrwKoFNc4FVKIBUvaJQAD5peDygnjS2LRJtclY', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZFNFcEJJOHJrNk9XMER4RWs0TEpEelZTT2ZMYUhqT21sbE13dzN4NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZWNlcGNpb24iO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlY2VwY2lvbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795752065),
('BRFwH2wjfzlzP37oFcR7QmlIFuiGDZoWTu99EkTg', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiV2w5aHh4MnQ4R0JxemxneHgyMDF6ODFIempkWUJYcHNWOG1IaDNQaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZWNlcGNpb24iO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlY2VwY2lvbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795750087),
('c3PpOH88oQBeO2PjMmfjwK9aiv04ycVsqT5PgywI', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibFFDM3N6ME52dmk4bm1vMjRRNjRwazhPYklYT3ZqZHhxZ0ZWZ0ZwUCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb250cm9sLWNhamFzIjtzOjU6InJvdXRlIjtzOjI1OiJhZG1pbi5jb250cm9sX2NhamFzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMzhlNTJjZTg3MTdkZGRlODExMTg2YzMxMmMxMDRmZDJjNWM0MDdhOWQ1Yjk4NzhkM2ZlZjJjZTQzMWUxYzZkZCI7fQ==', 1795749351),
('cNRtWDwQHuDc1WdU7aclnEl1dEHjFWEoUlI8kLqG', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRU1EcU01QWFMMFJCQmdNS1NGSU9HeVlhYlBzU3FLb2VHQzhqVmhXSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZWNlcGNpb24iO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlY2VwY2lvbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjBmNDY4NjFhZjU1YTM0MDBmZTVkZGQ5MjY0NTA1NDU5ZWJjZWJkYzEyZmY3MGQ1YjM2NmIwYmNiZTU3Y2Y2Y2YiO30=', 1795746143),
('EGJV5zhNbF787fLI9UflZYZKXoFSVVZNUvCm6Bjm', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQm55dTVDZXJkN2FvQVRteGVMelI4QUtkQ1ZmaWE1SUtjZDdNaExKVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb250cm9sLWNhamFzIjtzOjU6InJvdXRlIjtzOjI1OiJhZG1pbi5jb250cm9sX2NhamFzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795751067),
('HBAqRTQQddVTKEOX99QMMKtGswbeHxdjLxjvOZUn', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoidjZrVUhGNjdPY25aUmVjMTNPOFhzS0VxbGJ6TVN4SzNBUXlTb01McCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS90aXBvcy1wYWdvIjtzOjU6InJvdXRlIjtzOjIyOiJhZG1pbi50aXBvc19wYWdvLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795751637),
('HuGeHo1hywmxHrR4MyoFZnwscTMRBd7Wpf0yk6BX', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYllqdmFCWndEdEh1Z2d0TnJTNUF5YXBEd0Q1TURpdHQ3TVJGbVVGZyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9ob21lIjtzOjU6InJvdXRlIjtzOjEwOiJhZG1pbi5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795752974),
('Id11PRAjePTilGy8OPpLJNZmHlU5YE9T73JxGlrl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRkZucDBZcGxYZFBrd1p1TGlxZjZyNWxhbUR4NDkzeW0yeDJucDJhUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZWNlcGNpb24iO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlY2VwY2lvbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795751419),
('livohboXWBneM9hauueG60Kg7V9gMxqNbt5IxZZa', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQVhSb29qSTBtQ3AwbG1uQzFOOE9TT2dVcWpqb29KYWkyZUV6NDhLNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZWNlcGNpb24iO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlY2VwY2lvbi5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795750357),
('MZf1Y6BVi5QCmgnQg9ck9oP5sJJ2ZpdYlstzLz3H', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRXhMOER5dkt4eW1BUnA0OGZDbWF5cGpodlloVHlSVDd3dzJSMk5WRSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9ob21lIjtzOjU6InJvdXRlIjtzOjEwOiJhZG1pbi5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795753473),
('nn51twfWKRcddubt1Iqo2AjUD5IIFsLK69nMIrnp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoieW1oZWs2VlBZcGMxTmlrSGVac3RQa1hPVDhXSnVqR01qT3RONmdMaiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb21wcm9iYW50ZXMiO3M6NToicm91dGUiO3M6MjQ6ImFkbWluLmNvbXByb2JhbnRlcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImViMDlhODUzYjExM2EyODQxMjNhODEyMTA4MDAyOWU3NTA0ODhlNTNhZjI5YjlkMTQ1YmViODUzYjRhZWViZjgiO30=', 1795752463),
('oFRN10eucUN82m0MIg514WnSbO804K3tzcyQ1ujR', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRXNLZ0dVeUtGdTkwQWxNc2lCWVJpZ3BwbEdoOXhlUW9xVEtMY2FaUSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb21wcm9iYW50ZXMvY3JlYXRlP3JlY2VwY2lvbl9pZD0yIjtzOjU6InJvdXRlIjtzOjI1OiJhZG1pbi5jb21wcm9iYW50ZXMuY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795753122),
('pGiX4LheINueAWMp3Psw9j0OQ8vaiUuBfKQdaBKy', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ1Qwbk1tdG1sOEV1cFhLZjlvMVJyTTdZVTRTMnBRcks4eE9obmE5NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZXNlcnZhcy8xL2VkaXQiO3M6NToicm91dGUiO3M6MTk6ImFkbWluLnJlc2VydmFzLmVkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIwZjQ2ODYxYWY1NWEzNDAwZmU1ZGRkOTI2NDUwNTQ1OWViY2ViZGMxMmZmNzBkNWIzNjZiMGJjYmU1N2NmNmNmIjt9', 1795747116),
('V6WpSaL3WouX84jxnrE6MtdONzitaz0qMCwvkQxZ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoic1dFMGl3M1NCUklNSlhFcFMzWjB6MHRqZmY5THdJWElXYndMWUVrMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jYWxlbmRhcmlvP2J1c2Nhcj0mY2F0ZWdvcmlhX2lkPSZtZXM9MjAyNi0xMSZwaXNvX2lkPSI7czo1OiJyb3V0ZSI7czoxNjoiYWRtaW4uY2FsZW5kYXJpbyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjBmNDY4NjFhZjU1YTM0MDBmZTVkZGQ5MjY0NTA1NDU5ZWJjZWJkYzEyZmY3MGQ1YjM2NmIwYmNiZTU3Y2Y2Y2YiO30=', 1795748524),
('vcx4aHBVYLnwQwSAxFuuOO1n5WZuSuse5RAfMDbe', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYWR1ZW1sZnp2eDJsUklMMlVqYnNvOGl1MFhQWXI2ZmpybG1DODV1QSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS90aXBvcy1wYWdvIjtzOjU6InJvdXRlIjtzOjIyOiJhZG1pbi50aXBvc19wYWdvLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795749763),
('vOL0LPFehp6J2w4Hoc7T4EFhcD6f01cQZceGP3NO', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiYWtOdjJRMkxCZlpwejlGYWlNZHF0bGcyb1hrRmNnM1k3c29tNWxyNyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9yZXNlcnZhcy9jcmVhdGUiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnJlc2VydmFzLmNyZWF0ZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjBmNDY4NjFhZjU1YTM0MDBmZTVkZGQ5MjY0NTA1NDU5ZWJjZWJkYzEyZmY3MGQ1YjM2NmIwYmNiZTU3Y2Y2Y2YiO30=', 1795748965),
('xvN9s6zlLedUhbj3IaUri5jD0wLoPPQZNziYLmbk', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiaUFvMFRFYWNLSkN1ZWtUSHBObEdqODBEeVliUWQzWlF2RXNUam9nQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9ob21lIjtzOjU6InJvdXRlIjtzOjEwOiJhZG1pbi5ob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZWIwOWE4NTNiMTEzYTI4NDEyM2E4MTIxMDgwMDI5ZTc1MDQ4OGU1M2FmMjliOWQxNDViZWI4NTNiNGFlZWJmOCI7fQ==', 1795753435),
('zgk1jahgUwJqYlmVaWFRcycaX4HUd3nGo6qHowrs', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; es-ES) WindowsPowerShell/5.1.26100.9818', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoid3drZHNpV2xWU0ppYTB2UGc1V1R2NTdocnhnUGluQldORUR4SlVvNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODA5OS9jb250cm9sLWNhamFzLz0xIjtzOjU6InJvdXRlIjtzOjI0OiJhZG1pbi5jb250cm9sX2NhamFzLnNob3ciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiIzOGU1MmNlODcxN2RkZGU4MTExODZjMzEyYzEwNGZkMmM1YzQwN2E5ZDViOTg3OGQzZmVmMmNlNDMxZTFjNmRkIjt9', 1795749300);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_pago`
--

CREATE TABLE `tipos_pago` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `categoria` varchar(40) NOT NULL DEFAULT 'BILLETERA',
  `titular` varchar(150) DEFAULT NULL,
  `numero_cuenta` varchar(80) DEFAULT NULL,
  `banco` varchar(80) DEFAULT NULL,
  `instrucciones` varchar(255) DEFAULT NULL,
  `qr_ruta` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tipos_pago`
--

INSERT INTO `tipos_pago` (`id`, `nombre`, `categoria`, `titular`, `numero_cuenta`, `banco`, `instrucciones`, `qr_ruta`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Efectivo', 'EFECTIVO', NULL, NULL, 'Caja Física', 'Pago directo en efectivo en recepción', NULL, 1, '2026-11-27 08:22:27', '2026-11-27 08:22:27'),
(3, 'Plin', 'BILLETERA', NULL, NULL, 'Interbank / BBVA / Scotiabank', 'Transferencia inmediata vía Plin', NULL, 1, '2026-11-27 08:22:27', '2026-11-27 08:22:27'),
(7, 'Pago Mixto', 'MIXTO', NULL, NULL, 'Múltiples Métodos', 'Combinación de dos o más métodos (ej. Efectivo + Plin / Yape)', NULL, 1, '2026-11-27 08:44:16', '2026-11-27 08:44:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador Hotel', 'admin@hotel.com', '2026-11-27 08:22:27', '$2y$12$ws6Z52w01AylBYrE892JY.9d/kqx0OyzDTAXV3A76olKLyqMh/Nsa', NULL, '2026-11-27 06:14:36', '2026-11-27 08:22:27');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `arqueos_caja`
--
ALTER TABLE `arqueos_caja`
  ADD PRIMARY KEY (`id`),
  ADD KEY `arqueos_caja_user_id_foreign` (`user_id`),
  ADD KEY `arqueos_caja_caja_id_estado_index` (`caja_id`,`estado`);

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `cajas`
--
ALTER TABLE `cajas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cajas_nombre_unique` (`nombre`);

--
-- Indices de la tabla `categorias_habitacion`
--
ALTER TABLE `categorias_habitacion`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorias_habitacion_nombre_unique` (`nombre`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clientes_numero_documento_unique` (`numero_documento`);

--
-- Indices de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `comprobantes_numero_unico` (`tipo_comprobante`,`serie`,`correlativo`),
  ADD KEY `comprobantes_cliente_id_foreign` (`cliente_id`),
  ADD KEY `comprobantes_recepcion_id_foreign` (`recepcion_id`),
  ADD KEY `comprobantes_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `comprobante_detalles`
--
ALTER TABLE `comprobante_detalles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comprobante_detalles_comprobante_id_foreign` (`comprobante_id`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `habitaciones_numero_unique` (`numero`),
  ADD KEY `habitaciones_piso_id_foreign` (`piso_id`),
  ADD KEY `habitaciones_categoria_habitacion_id_foreign` (`categoria_habitacion_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos_caja`
--
ALTER TABLE `movimientos_caja`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movimientos_caja_arqueo_caja_id_foreign` (`arqueo_caja_id`),
  ADD KEY `movimientos_caja_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `pisos`
--
ALTER TABLE `pisos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pisos_nombre_unique` (`nombre`);

--
-- Indices de la tabla `recepciones`
--
ALTER TABLE `recepciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recepciones_habitacion_id_foreign` (`habitacion_id`),
  ADD KEY `recepciones_cliente_id_foreign` (`cliente_id`),
  ADD KEY `recepciones_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `recepcion_pagos`
--
ALTER TABLE `recepcion_pagos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `recepcion_pagos_recepcion_id_foreign` (`recepcion_id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservas_cliente_id_foreign` (`cliente_id`),
  ADD KEY `reservas_user_id_foreign` (`user_id`),
  ADD KEY `reservas_recepcion_id_foreign` (`recepcion_id`),
  ADD KEY `reservas_hab_rango_idx` (`habitacion_id`,`inicio_programado`,`fin_programado`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `tipos_pago`
--
ALTER TABLE `tipos_pago`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tipos_pago_nombre_unique` (`nombre`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `arqueos_caja`
--
ALTER TABLE `arqueos_caja`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `cajas`
--
ALTER TABLE `cajas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `categorias_habitacion`
--
ALTER TABLE `categorias_habitacion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `comprobante_detalles`
--
ALTER TABLE `comprobante_detalles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `movimientos_caja`
--
ALTER TABLE `movimientos_caja`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pisos`
--
ALTER TABLE `pisos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `recepciones`
--
ALTER TABLE `recepciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `recepcion_pagos`
--
ALTER TABLE `recepcion_pagos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tipos_pago`
--
ALTER TABLE `tipos_pago`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `arqueos_caja`
--
ALTER TABLE `arqueos_caja`
  ADD CONSTRAINT `arqueos_caja_caja_id_foreign` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id`),
  ADD CONSTRAINT `arqueos_caja_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `comprobantes`
--
ALTER TABLE `comprobantes`
  ADD CONSTRAINT `comprobantes_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `comprobantes_recepcion_id_foreign` FOREIGN KEY (`recepcion_id`) REFERENCES `recepciones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `comprobantes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `comprobante_detalles`
--
ALTER TABLE `comprobante_detalles`
  ADD CONSTRAINT `comprobante_detalles_comprobante_id_foreign` FOREIGN KEY (`comprobante_id`) REFERENCES `comprobantes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD CONSTRAINT `habitaciones_categoria_habitacion_id_foreign` FOREIGN KEY (`categoria_habitacion_id`) REFERENCES `categorias_habitacion` (`id`),
  ADD CONSTRAINT `habitaciones_piso_id_foreign` FOREIGN KEY (`piso_id`) REFERENCES `pisos` (`id`);

--
-- Filtros para la tabla `movimientos_caja`
--
ALTER TABLE `movimientos_caja`
  ADD CONSTRAINT `movimientos_caja_arqueo_caja_id_foreign` FOREIGN KEY (`arqueo_caja_id`) REFERENCES `arqueos_caja` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movimientos_caja_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `recepciones`
--
ALTER TABLE `recepciones`
  ADD CONSTRAINT `recepciones_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `recepciones_habitacion_id_foreign` FOREIGN KEY (`habitacion_id`) REFERENCES `habitaciones` (`id`),
  ADD CONSTRAINT `recepciones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `recepcion_pagos`
--
ALTER TABLE `recepcion_pagos`
  ADD CONSTRAINT `recepcion_pagos_recepcion_id_foreign` FOREIGN KEY (`recepcion_id`) REFERENCES `recepciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `reservas_habitacion_id_foreign` FOREIGN KEY (`habitacion_id`) REFERENCES `habitaciones` (`id`),
  ADD CONSTRAINT `reservas_recepcion_id_foreign` FOREIGN KEY (`recepcion_id`) REFERENCES `recepciones` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `reservas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
