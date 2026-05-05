-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 07-04-2026 a las 04:01:11
-- Versión del servidor: 8.0.43
-- Versión de PHP: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `facturacion_electronica`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `audit`
--

CREATE TABLE `audit` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `audit`
--

INSERT INTO `audit` (`id`, `user_id`, `action`, `entity`, `entity_id`, `ip_address`, `old_values`, `new_values`, `created_at`) VALUES
(1, NULL, 'ACTUALIZAR', 'CLIENTE', '1', '::1', '{\"id\": 1, \"name\": \"CLIENTE VARIOS\", \"type\": \"DNI\", \"email\": null, \"phone\": null, \"status\": \"Activo\", \"address\": null, \"created_at\": \"2026-03-16 02:05:00\", \"document_number\": \"00000000\"}', '{\"name\": \"CLIENTE VARIOS EDITADO\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"00000000\"}', '2026-03-18 21:56:01'),
(2, NULL, 'CREAR', 'CLIENTE', '3', '::1', NULL, '{\"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 00:16:53'),
(3, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 00:25:48'),
(4, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Inactivo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 00:25:55'),
(5, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Inactivo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 00:26:01'),
(6, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"Wilmer Coscol\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 00:27:51'),
(7, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 00:45:00'),
(8, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:22:44'),
(9, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:23:05'),
(10, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:23:23'),
(11, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:23:36'),
(12, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:10'),
(13, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:23'),
(14, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:31'),
(15, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:34'),
(16, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:49'),
(17, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:51'),
(18, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:54'),
(19, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:56'),
(20, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-19 01:24:59'),
(21, NULL, 'CREAR', 'Producto', '5', '::1', NULL, '{\"sku\": \"SKU-VERIF-01\", \"cost\": 0, \"name\": \"PROD-VERIF-01\", \"barcode\": \"\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"stock_min\": 1, \"is_visible\": true, \"category_id\": \"3\", \"description\": \"\", \"price_regular\": \"015.00\", \"stock_initial\": \"025\", \"subcategory_id\": \"\"}', '2026-03-19 02:25:45'),
(22, NULL, 'CREAR', 'Producto', '6', '::1', NULL, '{\"sku\": \"SKU-FIXED-01\", \"cost\": 0, \"name\": \"FIXED-PROD-01\", \"barcode\": \"\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"stock_min\": 1, \"is_visible\": true, \"category_id\": 3, \"description\": \"\", \"price_regular\": \"020\", \"stock_initial\": \"010\", \"subcategory_id\": \"\"}', '2026-03-19 02:45:11'),
(23, NULL, 'CREAR', 'Producto', '7', '::1', NULL, '{\"sku\": \"SKU-5957\", \"name\": \"MOUSE\", \"prices\": {\"4\": {\"cost\": \"80\", \"offer\": 0, \"stock\": \"120\", \"regular\": \"60\", \"in_offer\": false, \"min_stock\": \"5\"}}, \"barcode\": \"7758539999668\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_principal\": null, \"image_secundaria\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:23:50'),
(24, NULL, 'CREAR', 'Producto', '8', '::1', NULL, '{\"sku\": \"SKU-4257\", \"name\": \"parlantes de computadora\", \"prices\": {\"4\": {\"cost\": \"350\", \"offer\": 0, \"stock\": \"150\", \"regular\": \"350\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7759447355384\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"1\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_principal\": null, \"image_secundaria\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:26:39'),
(25, NULL, 'CREAR', 'Producto', '9', '::1', NULL, '{\"sku\": \"SKU-9403\", \"name\": \"PANTALLA DE COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450\", \"offer\": 0, \"stock\": \"200\", \"regular\": \"450\", \"in_offer\": false, \"min_stock\": \"5\"}}, \"barcode\": \"7756043151048\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_principal\": null, \"image_secundaria\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:29:45'),
(26, NULL, 'CREAR', 'Producto', '10', '::1', NULL, '{\"sku\": \"SKU-9624\", \"name\": \"pantalla de computadora\", \"prices\": {\"4\": {\"cost\": \"480\", \"offer\": 0, \"stock\": \"200\", \"regular\": \"450\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7750412233188\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_principal\": null, \"image_secundaria\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:33:20'),
(27, NULL, 'CREAR', 'Producto', '11', '::1', NULL, '{\"sku\": \"SKU-8535\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"480\", \"offer\": 0, \"stock\": \"80\", \"regular\": \"150\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7751598110895\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:39:43'),
(28, NULL, 'CREAR', 'Producto', '12', '::1', NULL, '{\"sku\": \"SKU-9909\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"580\", \"offer\": 0, \"stock\": \"200\", \"regular\": \"500\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7758485452370\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:47:54'),
(29, NULL, 'CREAR', 'Producto', '13', '::1', NULL, '{\"sku\": \"SKU-8652\", \"name\": \"PANTALLA PARA PC\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"150\", \"offer\": 0, \"stock\": \"10\", \"regular\": \"150\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7755632768356\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"6\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"1\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:52:13'),
(30, NULL, 'CREAR', 'Producto', '14', '::1', NULL, '{\"sku\": \"SKU-3487\", \"name\": \"fghf\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"500\", \"offer\": 0, \"stock\": \"5\", \"regular\": \"500\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"7759904402372\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:54:00'),
(31, NULL, 'CREAR', 'Producto', '15', '::1', NULL, '{\"sku\": \"SKU-9263\", \"name\": \"PANTALLA DE COMPUTADORA\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"480\", \"offer\": 0, \"stock\": \"500\", \"regular\": \"480\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7759935087948\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"6\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"1\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": null, \"is_complementary\": \"false\"}', '2026-03-19 16:59:35'),
(32, NULL, 'CREAR', 'Producto', '16', '::1', NULL, '{\"sku\": \"SKU-3565\", \"name\": \"PANTALLA DE COMPUTADORA\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1773939825_69bc2c7185965.jfif\", \"prices\": {\"4\": {\"cost\": \"480\", \"offer\": 0, \"stock\": \"50\", \"regular\": \"480\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7754977528008\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": \"/Facturacion_Electronica/public/uploads/products/secondary_1773939825_69bc2c7185cb2.jfif\", \"is_complementary\": \"false\"}', '2026-03-19 17:03:45'),
(33, NULL, 'CREAR', 'Producto', '17', '::1', NULL, '{\"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1773940972_69bc30ec2381b.jfif\", \"prices\": {\"4\": {\"cost\": \"450\", \"offer\": 0, \"stock\": \"5\", \"regular\": \"150\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": \"/Facturacion_Electronica/public/uploads/products/secondary_1773940972_69bc30ec24285.jfif\", \"is_complementary\": \"false\"}', '2026-03-19 17:22:52'),
(34, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-19 17:46:55'),
(35, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-19 18:34:06'),
(36, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-19 18:41:18'),
(37, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-19 18:41:43'),
(38, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-19 18:41:56'),
(39, NULL, 'CREAR', 'Producto', '18', '::1', NULL, '{\"sku\": \"SKU-2998-CLONE-1773945970\", \"name\": \"PANTALLA PARA COMPUTADORA (Copia)\", \"unit\": \"NIU\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1773940972_69bc30ec2381b.jfif\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"status\": \"Activo\", \"barcode\": null, \"brand_id\": 3, \"tax_rate\": \"18.00\", \"min_stock\": 1, \"created_at\": \"2026-03-19 12:22:52\", \"is_visible\": 1, \"sale_price\": \"150.00\", \"category_id\": 3, \"description\": \"\", \"is_featured\": 1, \"tax_type_id\": \"10\", \"category_name\": \"Accesorios\", \"purchase_price\": \"450.00\", \"image_secondary\": \"/Facturacion_Electronica/public/uploads/products/secondary_1773940972_69bc30ec24285.jfif\", \"is_complementary\": 1}', '2026-03-19 18:46:10'),
(40, NULL, 'CREAR', 'Producto', '19', '::1', NULL, '{\"sku\": \"SKU-6082\", \"name\": \"TECLADO GAMER\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1773946512_69bc46903d394.jfif\", \"prices\": {\"4\": {\"cost\": \"80\", \"offer\": 0, \"stock\": \"180\", \"regular\": \"80\", \"in_offer\": false, \"min_stock\": \"2\"}}, \"barcode\": \"7758439208069\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"false\"}', '2026-03-19 18:55:12'),
(41, NULL, 'ELIMINAR', 'Producto', '18', '::1', '{\"id\": 18, \"sku\": \"SKU-2998-CLONE-1773945970\", \"name\": \"PANTALLA PARA COMPUTADORA (Copia)\", \"unit\": \"NIU\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1773940972_69bc30ec2381b.jfif\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"status\": \"Activo\", \"barcode\": null, \"brand_id\": 3, \"tax_rate\": \"18.00\", \"min_stock\": 1, \"created_at\": \"2026-03-19 13:46:10\", \"is_visible\": 1, \"sale_price\": \"150.00\", \"category_id\": 3, \"description\": \"\", \"is_featured\": 1, \"tax_type_id\": \"10\", \"category_name\": \"Accesorios\", \"purchase_price\": \"450.00\", \"image_secondary\": \"/Facturacion_Electronica/public/uploads/products/secondary_1773940972_69bc30ec24285.jfif\", \"is_complementary\": 1}', NULL, '2026-03-19 18:55:30'),
(42, NULL, 'ACTUALIZAR', 'Producto', '19', '::1', NULL, '{\"id\": \"19\", \"sku\": \"SKU-6082\", \"name\": \"TECLADO GAMER\", \"prices\": {\"4\": {\"cost\": \"80.00\", \"offer\": \"0.00\", \"stock\": 180, \"regular\": \"80.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7758439208069\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"image_secondary\": \"/Facturacion_Electronica/public/uploads/products/secondary_1773946571_69bc46cba6640.jfif\", \"is_complementary\": \"true\"}', '2026-03-19 18:56:11'),
(43, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 03:36:24'),
(44, NULL, 'ACTUALIZAR', 'Producto', '19', '::1', NULL, '{\"id\": \"19\", \"sku\": \"SKU-6082\", \"name\": \"TECLADO GAMER\", \"prices\": {\"4\": {\"cost\": \"80.00\", \"offer\": \"0.00\", \"stock\": 180, \"regular\": \"80.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7758439208069\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"3\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 05:07:51'),
(45, NULL, 'ACTUALIZAR', 'Producto', '17', '::1', NULL, '{\"id\": \"17\", \"sku\": \"SKU-2998\", \"name\": \"PANTALLA PARA COMPUTADORA\", \"prices\": {\"4\": {\"cost\": \"450.00\", \"offer\": \"0.00\", \"stock\": 5, \"regular\": \"150.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"7757675442366\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"3\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 05:13:24'),
(46, NULL, 'CREAR', 'Producto', '20', '::1', NULL, '{\"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL\", \"prices\": {\"4\": {\"cost\": \"10\", \"offer\": 0, \"stock\": \"2\", \"regular\": \"10\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"737186395629\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"1\", \"is_complementary\": \"false\"}', '2026-03-22 08:12:15'),
(47, NULL, 'ACTUALIZAR', 'Producto', '20', '::1', NULL, '{\"id\": \"20\", \"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL\", \"prices\": {\"4\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": 2, \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"0737186395629\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 08:12:55'),
(48, NULL, 'ACTUALIZAR', 'Producto', '20', '::1', NULL, '{\"id\": \"20\", \"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL 70 °\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1774167529_69bfa5e9deaf2.webp\", \"prices\": {\"4\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": \"-1\", \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"0737186395629\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 08:18:49'),
(49, NULL, 'ACTUALIZAR', 'Producto', '20', '::1', NULL, '{\"id\": \"20\", \"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL 70 °\", \"prices\": {\"4\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": \"20\", \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"0737186395629\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 08:59:15'),
(50, NULL, 'ACTUALIZAR', 'Producto', '20', '::1', NULL, '{\"id\": \"20\", \"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL 70 °\", \"prices\": {\"4\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": \"2\", \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"0737186395629\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 09:00:51'),
(51, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-22 15:55:51'),
(52, NULL, 'ACTUALIZAR', 'CLIENTE', '3', '::1', '{\"id\": 3, \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"created_at\": \"2026-03-18 19:16:53\", \"document_number\": \"43977207\"}', '{\"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"wilmercoscol@gmail.com\", \"phone\": \"941270766\", \"status\": \"Activo\", \"address\": \"Jr santa cruz 365\", \"document_number\": \"43977207\"}', '2026-03-22 15:55:56'),
(53, NULL, 'ACTUALIZAR', 'Producto', '20', '::1', NULL, '{\"id\": \"20\", \"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL 70 °\", \"prices\": {\"4\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": 2, \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}}, \"barcode\": \"0737186395629\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18.00\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"true\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"true\"}', '2026-03-22 15:56:06'),
(54, NULL, 'CREAR', 'Producto', '21', '::1', NULL, '{\"sku\": \"SKU-2307\", \"name\": \"ALMENDRA\", \"prices\": {\"4\": {\"cost\": \"5\", \"offer\": 0, \"stock\": \"30\", \"regular\": \"5\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"7759606163140\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"12\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"7\", \"is_complementary\": \"false\"}', '2026-03-22 16:41:00'),
(55, NULL, 'CREAR', 'Producto', '22', '::1', NULL, '{\"sku\": \"SKU-2497\", \"name\": \"GRAPAS 26/6\", \"prices\": {\"4\": {\"cost\": \"30\", \"offer\": 0, \"stock\": \"50\", \"regular\": \"30\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"7750082416093\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18\", \"is_visible\": \"true\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"false\", \"tax_type_id\": \"10\", \"subcategory_id\": \"1\", \"is_complementary\": \"false\"}', '2026-03-22 16:49:04'),
(56, NULL, 'CREAR', 'CLIENTE', '4', '::1', NULL, '{\"name\": \"Test 1\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"11111111\"}', '2026-03-23 01:18:57'),
(57, NULL, 'CREAR', 'CLIENTE', '5', '::1', NULL, '{\"name\": \"WILMER COSCOL LLATASTest 2\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"4397720722222222\"}', '2026-03-23 01:20:23'),
(58, NULL, 'CREAR', 'CLIENTE', '6', '::1', NULL, '{\"name\": \"Test 3\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"33333333\"}', '2026-03-23 01:20:42'),
(59, NULL, 'CREAR', 'CLIENTE', '7', '::1', NULL, '{\"name\": \"jghjhgjh\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"pppppppppppppppppp\"}', '2026-03-23 01:21:48'),
(60, NULL, 'CREAR', 'CLIENTE', '8', '::1', NULL, '{\"name\": \"fdgfdgfd\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"dfgdfgdfgfd\"}', '2026-03-23 01:21:55'),
(61, NULL, 'CREAR', 'Producto', '23', '::1', NULL, '{\"sku\": \"TEST-001\", \"name\": \"TEST PRODUCT\", \"prices\": {\"4\": {\"cost\": 0, \"offer\": 0, \"stock\": 0, \"regular\": 0, \"in_offer\": false, \"min_stock\": 1}, \"5\": {\"cost\": 0, \"offer\": 0, \"stock\": \"010\", \"regular\": \"0100\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"\", \"tax_rate\": \"18\", \"is_visible\": \"1\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"0\", \"tax_type_id\": \"10\", \"subcategory_id\": \"\", \"is_complementary\": \"0\"}', '2026-03-27 19:51:04'),
(62, NULL, 'ACTUALIZAR', 'CLIENTE', '8', '::1', '{\"id\": 8, \"name\": \"fdgfdgfd\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"created_at\": \"2026-03-22 20:21:55\", \"document_number\": \"dfgdfgdfgfd\"}', '{\"name\": \"fdgfdgfd\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"dfgdfgdfgfd\"}', '2026-03-30 02:09:43'),
(63, NULL, 'CREAR', 'Producto', '24', '::1', NULL, '{\"sku\": \"SKU-1107\", \"name\": \"DEMO\", \"prices\": {\"4\": {\"cost\": 0, \"offer\": 0, \"stock\": 0, \"regular\": 0, \"in_offer\": false, \"min_stock\": 1}, \"5\": {\"cost\": 0, \"offer\": 0, \"stock\": 0, \"regular\": 0, \"in_offer\": false, \"min_stock\": 1}, \"7\": {\"cost\": \"10\", \"offer\": 0, \"stock\": \"50\", \"regular\": \"10\", \"in_offer\": false, \"min_stock\": 1}}, \"barcode\": \"7757597715855\", \"has_tax\": \"1\", \"unit_id\": \"NIU\", \"brand_id\": \"12\", \"tax_rate\": \"18\", \"is_visible\": \"1\", \"category_id\": \"8\", \"description\": \"\", \"is_featured\": \"0\", \"tax_type_id\": \"10\", \"subcategory_id\": \"1\", \"is_complementary\": \"0\"}', '2026-04-01 16:24:16'),
(64, NULL, 'ELIMINAR', 'Producto', '24', '::1', '{\"id\": 24, \"sku\": \"SKU-1107\", \"name\": \"DEMO\", \"unit\": \"NIU\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"0.00\", \"offer\": \"0.00\", \"stock\": 0, \"regular\": \"0.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}, \"5\": {\"cost\": \"0.00\", \"offer\": \"0.00\", \"stock\": 0, \"regular\": \"0.00\", \"in_offer\": false, \"branch_name\": \"EL CHIMBOTANO E.I.R.L\"}, \"7\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": 50, \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"NUEVO CHIMBOTE S.A.C\"}}, \"status\": \"Activo\", \"barcode\": \"7757597715855\", \"brand_id\": 12, \"tax_rate\": \"18.00\", \"min_stock\": 1, \"brand_name\": \"demostracion\", \"created_at\": \"2026-04-01 11:24:16\", \"is_visible\": 1, \"sale_price\": \"0.00\", \"category_id\": 8, \"description\": \"\", \"is_featured\": 0, \"tax_type_id\": \"10\", \"category_name\": \"dfgd\", \"purchase_price\": \"0.00\", \"image_secondary\": null, \"is_complementary\": 0}', NULL, '2026-04-01 16:24:39'),
(65, NULL, 'ACTUALIZAR', 'Producto', '20', '::1', NULL, '{\"id\": \"20\", \"sku\": \"SKU-1026\", \"name\": \"ALCOHOL MEDICINAL 70 ° - EDITADO\", \"unit\": \"NIU\", \"image\": \"/Facturacion_Electronica/public/uploads/products/principal_1774167529_69bfa5e9deaf2.webp\", \"prices\": {\"4\": {\"cost\": \"10.00\", \"offer\": \"0.00\", \"stock\": 4308, \"regular\": \"10.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}, \"5\": {\"cost\": \"0.00\", \"offer\": \"0.00\", \"stock\": 13, \"regular\": \"0.00\", \"in_offer\": false, \"branch_name\": \"EL CHIMBOTANO E.I.R.L\"}, \"7\": {\"cost\": 0, \"offer\": 0, \"stock\": 0, \"regular\": 0, \"in_offer\": false, \"min_stock\": 1}}, \"status\": \"Activo\", \"barcode\": \"0737186395629\", \"brand_id\": \"12\", \"tax_rate\": \"18.00\", \"min_stock\": \"1\", \"brand_name\": null, \"created_at\": \"2026-03-22 03:12:15\", \"is_visible\": \"1\", \"sale_price\": \"10.00\", \"category_id\": \"8\", \"description\": null, \"is_featured\": \"1\", \"tax_type_id\": \"10\", \"category_name\": \"dfgd\", \"purchase_price\": \"10.00\", \"image_secondary\": null, \"is_complementary\": \"1\"}', '2026-04-01 16:26:41'),
(66, NULL, 'ACTUALIZAR', 'Producto', '22', '::1', NULL, '{\"id\": \"22\", \"sku\": \"SKU-2497\", \"name\": \"GRAPAS 26/6\", \"unit\": \"NIU\", \"image\": null, \"prices\": {\"4\": {\"cost\": \"30.00\", \"offer\": \"0.00\", \"stock\": 50, \"regular\": \"30.00\", \"in_offer\": false, \"branch_name\": \"Chimbote S.A.C\"}, \"5\": {\"cost\": 0, \"offer\": 0, \"stock\": 0, \"regular\": 0, \"in_offer\": false, \"min_stock\": 1}, \"7\": {\"cost\": 0, \"offer\": 0, \"stock\": 0, \"regular\": 0, \"in_offer\": false, \"min_stock\": 1}}, \"status\": \"Activo\", \"barcode\": \"7750082416093\", \"brand_id\": null, \"tax_rate\": \"18.00\", \"min_stock\": \"1\", \"brand_name\": null, \"created_at\": \"2026-03-22 11:49:04\", \"is_visible\": \"1\", \"sale_price\": \"30.00\", \"category_id\": \"8\", \"description\": null, \"is_featured\": \"1\", \"tax_type_id\": \"10\", \"category_name\": \"dfgd\", \"purchase_price\": \"30.00\", \"image_secondary\": null, \"is_complementary\": \"1\"}', '2026-04-01 16:29:19'),
(67, NULL, 'CREAR', 'CLIENTE', '13', '::1', NULL, '{\"id\": \"13\", \"name\": \"ERROR TEST\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"12345678\"}', '2026-04-06 19:16:55'),
(68, NULL, 'CREAR', 'CLIENTE', '18', '::1', NULL, '{\"id\": \"18\", \"name\": \"WILMER COSCOL LLATAS\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"43977209\"}', '2026-04-06 19:22:47'),
(69, NULL, 'CREAR', 'CLIENTE', '23', '::1', NULL, '{\"id\": \"23\", \"name\": \"KATHERINE OLIVERA ROJAS\", \"type\": \"DNI\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"43977208\"}', '2026-04-06 23:29:58'),
(70, NULL, 'CREAR', 'CLIENTE', '32', '::1', NULL, '{\"id\": \"32\", \"name\": \"COSCOL LLATAS WILMER\", \"type\": \"RUC\", \"email\": \"\", \"phone\": \"\", \"status\": \"Activo\", \"address\": \"\", \"document_number\": \"10439772072\"}', '2026-04-06 23:59:39'),
(71, NULL, 'CREAR', 'Venta', '1', '::1', NULL, '{\"total\": 80, \"items_count\": 1, \"voucher_number\": \"N/A\"}', '2026-04-07 02:57:36'),
(72, NULL, 'CREAR', 'Venta', '2', '::1', NULL, '{\"total\": 240, \"items_count\": 3, \"voucher_number\": \"N/A\"}', '2026-04-07 03:23:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `module` varchar(50) DEFAULT NULL,
  `description` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `branches`
--

CREATE TABLE `branches` (
  `id` int NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `schedule` varchar(255) DEFAULT NULL,
  `vende_online` tinyint(1) DEFAULT '1',
  `tiene_pos` tinyint(1) DEFAULT '0',
  `status` varchar(50) DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `branches`
--

INSERT INTO `branches` (`id`, `type`, `name`, `city`, `address`, `phone`, `whatsapp`, `schedule`, `vende_online`, `tiene_pos`, `status`, `created_at`) VALUES
(4, 'Tienda', 'Chimbote S.A.C', 'Chimbote', 'Av Pardo 365', '961455555', '965555555', '', 1, 1, 'Activo', '2026-03-17 08:00:38'),
(5, 'Tienda', 'EL CHIMBOTANO E.I.R.L', 'SANTA', 'AV SANTA', '999999999', '999999999', '', 0, 1, 'Activo', '2026-03-26 07:46:05'),
(7, 'Tienda', 'NUEVO CHIMBOTE S.A.C', 'SANTA', 'AV PARDO', '999999999', '999999999', '', 1, 0, 'Activo', '2026-03-28 12:40:46');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `brands`
--

CREATE TABLE `brands` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `description` text,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `website`, `logo`, `status`, `created_at`) VALUES
(2, 'Logitech', 'logitech', NULL, NULL, NULL, 'Activo', '2026-03-16 07:05:00'),
(3, 'Genérico', 'generico', '', '', NULL, 'Activo', '2026-03-16 07:05:00'),
(8, 'Test Image Upload', 'test-image-upload', '', '', NULL, 'Inactivo', '2026-03-22 01:13:51'),
(9, 'Test Brand', 'test-brand', '', '', '/Facturacion_Electronica/public/uploads/brands/1774153095_69bf6d87c85f2.png', 'Activo', '2026-03-22 01:18:18'),
(12, 'demostracion', 'demostracion', 'oll', '', '/Facturacion_Electronica/public/uploads/brands/1774143317_69bf475510b0d.png', 'Activo', '2026-03-22 01:27:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `business_schedules`
--

CREATE TABLE `business_schedules` (
  `id` int NOT NULL,
  `day` varchar(20) NOT NULL,
  `open_time` time DEFAULT NULL,
  `close_time` time DEFAULT NULL,
  `is_closed` tinyint(1) DEFAULT '0',
  `status` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajas`
--

CREATE TABLE `cajas` (
  `id` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `branch_id` int NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `cajas`
--

INSERT INTO `cajas` (`id`, `nombre`, `branch_id`, `estado`, `created_at`) VALUES
(1, 'Caja Chimbote S.A.C', 4, 'Activo', '2026-04-03 16:15:18'),
(2, 'Caja EL CHIMBOTANO E.I.R.L', 5, 'Activo', '2026-04-03 16:15:18'),
(3, 'Caja 1', 7, 'Activo', '2026-04-03 16:15:18'),
(4, 'Caja 2', 7, 'Activo', '2026-04-04 01:29:57'),
(5, 'Caja 3', 7, 'Activo', '2026-04-04 01:30:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_movimientos`
--

CREATE TABLE `caja_movimientos` (
  `id` int NOT NULL,
  `sesion_id` int NOT NULL,
  `tipo` enum('Ingreso','Egreso') NOT NULL,
  `monto` decimal(12,2) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL DEFAULT 'Efectivo',
  `concepto` varchar(255) NOT NULL,
  `referencia_venta_id` int DEFAULT NULL,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `caja_movimientos`
--

INSERT INTO `caja_movimientos` (`id`, `sesion_id`, `tipo`, `monto`, `metodo_pago`, `concepto`, `referencia_venta_id`, `fecha`) VALUES
(1, 14, 'Ingreso', 150.00, 'Efectivo', 'll', NULL, '2026-04-04 01:07:45'),
(3, 14, 'Egreso', 800.00, 'Efectivo', 'hgfh', NULL, '2026-04-04 01:08:00'),
(4, 14, 'Egreso', 800.00, 'Efectivo', 'hgfh', NULL, '2026-04-04 01:08:01'),
(5, 16, 'Ingreso', 10.00, 'Efectivo', 'gfg', NULL, '2026-04-04 05:25:42'),
(7, 16, 'Ingreso', 10.00, 'Efectivo', 'ol', NULL, '2026-04-04 05:26:03'),
(9, 16, 'Egreso', 50.00, 'Efectivo', 'delivery', NULL, '2026-04-04 05:28:36'),
(11, 18, 'Ingreso', 150.00, 'Efectivo', 'debe', NULL, '2026-04-04 05:33:59'),
(12, 18, 'Ingreso', 150.00, 'Transferencia', 'g', NULL, '2026-04-04 05:34:33'),
(13, 18, 'Ingreso', 10.00, 'Tarjeta', 'hfh', NULL, '2026-04-04 05:34:44'),
(14, 18, 'Ingreso', 150.00, 'Tarjeta', 'debe', NULL, '2026-04-04 05:35:02'),
(15, 20, 'Ingreso', 150.00, 'Transferencia', 'pago wilder', NULL, '2026-04-04 05:51:40'),
(16, 20, 'Ingreso', 80.00, 'Yape', 'pago señor wilmer', NULL, '2026-04-04 05:55:04'),
(17, 20, 'Ingreso', 80.00, 'Plim', 'gasolina moto', NULL, '2026-04-04 05:55:18'),
(18, 20, 'Egreso', 100.00, 'Yape', 'concepto de pago personal', NULL, '2026-04-04 05:55:31'),
(19, 21, 'Ingreso', 80.00, 'Efectivo', 'pago personal', NULL, '2026-04-04 05:57:37'),
(20, 21, 'Egreso', 180.00, 'Efectivo', 'fff', NULL, '2026-04-04 05:59:24'),
(21, 22, 'Ingreso', 150.00, 'Efectivo', 'ola', NULL, '2026-04-04 06:00:17'),
(22, 27, 'Ingreso', 80.00, 'Efectivo', 'Venta POS', 1, '2026-04-07 02:57:36'),
(23, 27, 'Ingreso', 240.00, 'Efectivo', 'Venta POS', 2, '2026-04-07 03:23:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `caja_sesiones`
--

CREATE TABLE `caja_sesiones` (
  `id` int NOT NULL,
  `caja_id` int NOT NULL,
  `user_id` int NOT NULL,
  `monto_apertura` decimal(12,2) NOT NULL,
  `monto_cierre_software` decimal(12,2) DEFAULT '0.00',
  `monto_cierre_fisico` decimal(12,2) DEFAULT '0.00',
  `diferencia` decimal(12,2) DEFAULT '0.00',
  `fecha_apertura` datetime NOT NULL,
  `fecha_cierre` datetime DEFAULT NULL,
  `estado_abierta` tinyint(1) DEFAULT '1',
  `notas` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `caja_sesiones`
--

INSERT INTO `caja_sesiones` (`id`, `caja_id`, `user_id`, `monto_apertura`, `monto_cierre_software`, `monto_cierre_fisico`, `diferencia`, `fecha_apertura`, `fecha_cierre`, `estado_abierta`, `notas`) VALUES
(1, 3, 14, 100.00, 100.00, 100.00, 0.00, '2026-04-03 18:37:06', '2026-04-03 18:37:56', 0, ''),
(2, 3, 14, 10.00, 10.00, 100.00, 90.00, '2026-04-03 18:38:23', '2026-04-03 19:08:15', 0, ''),
(3, 3, 14, 0.00, 0.00, 10.00, 10.00, '2026-04-03 19:08:25', '2026-04-03 19:18:13', 0, ''),
(4, 3, 14, 100.00, 100.00, 100.00, 0.00, '2026-04-03 19:18:23', '2026-04-03 19:21:33', 0, '100'),
(5, 3, 14, 0.00, 0.00, 100.00, 100.00, '2026-04-03 19:21:35', '2026-04-03 19:21:54', 0, 'jghj'),
(6, 3, 14, 0.00, 0.00, 0.00, 0.00, '2026-04-03 19:25:31', '2026-04-03 19:26:11', 0, ''),
(7, 3, 14, 1000.00, 1000.00, 100.00, -900.00, '2026-04-03 19:26:33', '2026-04-03 19:26:38', 0, ''),
(8, 3, 14, 0.00, 0.00, 100.00, 100.00, '2026-04-03 19:26:40', '2026-04-03 19:26:49', 0, ''),
(9, 3, 14, 100.00, 100.00, 100.00, 0.00, '2026-04-03 19:31:21', '2026-04-03 19:43:27', 0, ''),
(10, 3, 14, 100.00, 100.00, 100.00, 0.00, '2026-04-03 19:46:31', '2026-04-03 19:47:58', 0, ''),
(11, 3, 14, 0.00, 0.00, 100.00, 100.00, '2026-04-03 19:49:10', '2026-04-03 19:50:02', 0, ''),
(12, 3, 14, 150.00, 150.00, 150.00, 0.00, '2026-04-03 19:50:19', '2026-04-03 20:01:55', 0, ''),
(13, 3, 14, 5020.00, 5020.00, 1100.00, -3920.00, '2026-04-03 20:02:11', '2026-04-03 20:07:04', 0, ''),
(14, 3, 14, 80.00, -1220.00, 120.00, 1340.00, '2026-04-03 20:07:30', '2026-04-03 20:08:19', 0, 'popo'),
(15, 3, 20, 100.00, 0.00, 0.00, 0.00, '2026-04-03 22:33:51', NULL, 1, NULL),
(16, 3, 14, 10.00, -20.00, 820.00, 840.00, '2026-04-04 00:05:10', '2026-04-04 00:33:28', 0, 'debe'),
(17, 3, 11, 100.00, 0.00, 0.00, 0.00, '2026-04-04 00:18:08', NULL, 1, NULL),
(18, 3, 14, 10.00, 160.00, 150.00, -10.00, '2026-04-04 00:33:40', '2026-04-04 00:39:08', 0, ''),
(19, 3, 14, 120.00, 120.00, 10.00, -110.00, '2026-04-04 00:48:37', '2026-04-04 00:50:35', 0, ''),
(20, 3, 14, 100.00, 100.00, 50.00, -50.00, '2026-04-04 00:50:42', '2026-04-04 00:56:56', 0, ''),
(21, 3, 14, 150.00, 50.00, 10.00, -40.00, '2026-04-04 00:57:16', '2026-04-04 00:59:58', 0, ''),
(22, 3, 14, 50.00, 200.00, 1500.00, 1300.00, '2026-04-04 01:00:03', '2026-04-04 01:25:27', 0, ''),
(23, 3, 14, 10.00, 10.00, 10.00, 0.00, '2026-04-04 02:24:21', '2026-04-04 02:24:27', 0, 'gjg'),
(24, 5, 20, 102.00, 102.00, 102.00, 0.00, '2026-04-04 11:21:13', '2026-04-04 11:21:29', 0, 'Cierre automático por cambio de terminal'),
(25, 3, 14, 100.00, 100.00, 100.00, 0.00, '2026-04-04 12:56:26', '2026-04-04 14:33:57', 0, 'fghf'),
(26, 3, 14, 100.00, 100.00, 100.00, 0.00, '2026-04-04 14:46:35', '2026-04-04 15:31:08', 0, 'hfh'),
(27, 3, 14, 100.00, 0.00, 0.00, 0.00, '2026-04-05 12:12:08', NULL, 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `description` text,
  `parent_id` int DEFAULT NULL,
  `status` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `parent_id`, `status`, `created_at`) VALUES
(1, 'Hardware', 'hardware', '', 8, 'Activo', '2026-03-16 07:04:59'),
(2, 'Software', 'software', '', 9, 'Activo', '2026-03-16 07:04:59'),
(3, 'Accesorios', 'accesorios', '', 9, 'Activo', '2026-03-16 07:04:59'),
(7, 'sdsad', 'dsfsdf', '', 8, 'Activo', '2026-03-21 15:55:49'),
(8, 'dfgd', '', '', NULL, 'Activo', '2026-03-21 16:07:57'),
(9, 'ESRER', 'esrer', '', 1, 'Activo', '2026-03-21 23:29:09'),
(10, 'AUDIFONOS', 'audifonos', '', 3, 'Activo', '2026-03-21 23:31:06'),
(11, 'uyiuyiuyi', 'uyiuyiuyi', '', 8, 'Activo', '2026-03-22 00:28:55'),
(12, 'DTYG', 'DTYGFHFGH', 'FGHGFH', NULL, 'Activo', '2026-04-01 16:38:54');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `company_config`
--

CREATE TABLE `company_config` (
  `id` int NOT NULL DEFAULT '1',
  `company_name` varchar(255) DEFAULT NULL,
  `commercial_name` varchar(255) DEFAULT NULL,
  `ruc` varchar(11) DEFAULT NULL,
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `igv_rate` decimal(5,2) DEFAULT '18.00',
  `currency_symbol` varchar(10) DEFAULT 'S/',
  `currency_name` varchar(50) DEFAULT 'Soles',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `company_config`
--

INSERT INTO `company_config` (`id`, `company_name`, `commercial_name`, `ruc`, `address`, `phone`, `email`, `logo`, `website`, `igv_rate`, `currency_symbol`, `currency_name`, `updated_at`) VALUES
(1, 'COSCOL LLATAS WILMER', 'COSCOL LLATAS WILMER', '10439772072', 'Calle Las Flores 456', '94127270766', 'WCLL16@HOTMAIL.COM', '/Facturacion_Electronica/public/uploads/logo/logo_1773800454.png', '', 18.00, 'S/', 'Soles', '2026-03-23 02:32:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `customers`
--

CREATE TABLE `customers` (
  `id` int NOT NULL,
  `type` enum('DNI','RUC') DEFAULT 'DNI',
  `document_number` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `status` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `customers`
--

INSERT INTO `customers` (`id`, `type`, `document_number`, `name`, `email`, `phone`, `address`, `status`, `created_at`) VALUES
(1, 'DNI', '00000000', 'CLIENTE VARIOS EDITADO', '', '', '', 'Activo', '2026-03-16 07:05:00'),
(3, 'DNI', '43977207', 'WILMER COSCOL LLATAS', '', '', '', 'Activo', '2026-03-19 00:16:53'),
(4, 'DNI', '11111111', 'Test 1', '', '', '', 'Activo', '2026-03-23 01:18:57'),
(6, 'DNI', '33333333', 'Test 3', '', '', '', 'Activo', '2026-03-23 01:20:42'),
(7, 'DNI', 'pppppppppppppppppp', 'jghjhgjh', '', '', '', 'Activo', '2026-03-23 01:21:48'),
(8, 'DNI', 'dfgdfgdfgfd', 'fdgfdgfd', '', '', '', 'Activo', '2026-03-23 01:21:55'),
(13, 'DNI', '12345678', 'ERROR TEST', '', '', '', 'Activo', '2026-04-06 19:16:55'),
(18, 'DNI', '43977209', 'KATHERINE OLIVERA ROJAS', '', '', '', 'Activo', '2026-04-06 19:22:47'),
(23, 'DNI', '43977208', 'YONY NORBER QUISPE RAMIREZ', '', '', '', 'Activo', '2026-04-06 23:29:58'),
(32, 'RUC', '10439772072', 'COSCOL LLATAS WILMER', '', '', '', 'Activo', '2026-04-06 23:59:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `expenses`
--

CREATE TABLE `expenses` (
  `id` int NOT NULL,
  `branch_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventory_adjustments`
--

CREATE TABLE `inventory_adjustments` (
  `id` int NOT NULL,
  `number` varchar(20) NOT NULL,
  `type` varchar(50) NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inventory_adjustments`
--

INSERT INTO `inventory_adjustments` (`id`, `number`, `type`, `branch_id`, `user_id`, `reason`, `notes`, `created_at`) VALUES
(1, 'AJ-000001', 'Conteo Físico', 4, 1, 'Test de inserción automatizada', 'Generado por el asistente Antigravity para verificación.', '2026-03-27 15:33:21'),
(2, 'AJ-000002', 'Conteo Físico', 5, 1, 'Inventario de prueba automatizada', '', '2026-03-27 15:51:48'),
(3, 'AJ-000003', 'Conteo Físico', 5, 1, 'Inventario de prueba automatizada', '', '2026-03-27 15:51:54'),
(4, 'AJ-000004', 'Conteo Físico', 5, 1, 'Inventario de prueba automatizada', '', '2026-03-27 15:51:59'),
(5, 'AJ-000005', 'Conteo Físico', 5, 1, 'Inventario de prueba automatizada', '', '2026-03-27 15:52:12'),
(6, 'AJ-000006', 'Conteo Físico', 5, 1, 'Inventario de prueba automatizada', '', '2026-03-27 15:52:19'),
(7, 'AJ-000007', 'Merma', 5, 14, 'dffsdfdsf', '', '2026-03-27 17:29:20'),
(8, 'AJ-000008', 'Robo/pérdida', 4, 14, 'FGFDG', '', '2026-03-27 18:31:06'),
(9, 'AJ-000009', 'Corrección de sistema', 4, 14, 'XGFDG', '', '2026-03-27 18:31:44'),
(10, 'AJ-000010', 'Merma', 5, 14, 'SEDFEREWREWREWRWEREWR', '', '2026-03-27 18:32:35'),
(11, 'AJ-000011', 'Merma', 5, 14, 'dfgdsf', 'dsfsdfds', '2026-03-28 04:04:14'),
(12, 'AJ-000012', 'Merma', 4, 14, 'htytr', 'esto es demo', '2026-03-28 04:12:05'),
(13, 'AJ-000013', 'Merma', 5, 14, 'ESTO ES UNA DEMOSTRACION DEL SISTEMA', 'ESTO DEBE SALDO', '2026-03-28 06:07:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventory_adjustment_details`
--

CREATE TABLE `inventory_adjustment_details` (
  `id` int NOT NULL,
  `adjustment_id` int NOT NULL,
  `product_id` int NOT NULL,
  `stock_system` int NOT NULL,
  `stock_physical` int NOT NULL,
  `difference` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inventory_adjustment_details`
--

INSERT INTO `inventory_adjustment_details` (`id`, `adjustment_id`, `product_id`, `stock_system`, `stock_physical`, `difference`) VALUES
(1, 1, 17, 6, 16, 10),
(2, 2, 20, -1, 10, 11),
(3, 3, 20, -1, 10, 11),
(4, 4, 20, -1, 10, 11),
(5, 5, 20, -1, 10, 11),
(6, 6, 20, -1, 10, 11),
(7, 7, 20, 10, 10, 0),
(8, 8, 20, 4308, 4308, 0),
(9, 9, 20, 4308, 4308, 0),
(10, 10, 20, 10, 10, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventory_movements`
--

CREATE TABLE `inventory_movements` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `type` enum('IN','OUT','TRANSFER') NOT NULL,
  `qty` int NOT NULL,
  `stock_before` int DEFAULT '0',
  `stock_after` int DEFAULT '0',
  `reason` varchar(255) DEFAULT NULL,
  `reason_description` varchar(255) DEFAULT NULL,
  `notes` text,
  `unit_cost` decimal(10,2) DEFAULT NULL,
  `reference_id` int DEFAULT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inventory_movements`
--

INSERT INTO `inventory_movements` (`id`, `product_id`, `branch_id`, `user_id`, `type`, `qty`, `stock_before`, `stock_after`, `reason`, `reason_description`, `notes`, `unit_cost`, `reference_id`, `reference_type`, `created_at`) VALUES
(17, 20, 4, 14, 'IN', 1, 0, 0, 'Compra', 'demo', 'uno', 10.00, NULL, NULL, '2026-03-22 17:34:03'),
(18, 20, 4, 1, 'IN', 5, 0, 0, 'Compra', 'Descripcion prueba 2', 'Notas prueba 2', 12.50, NULL, NULL, '2026-03-22 17:35:52'),
(21, 20, 4, 1, 'IN', 1, 0, 0, 'Compra', 'dePrueba alerta premium', '', 10.00, NULL, NULL, '2026-03-22 17:47:56'),
(22, 20, 4, 14, 'IN', 52, 0, 0, 'Compra', 'fdgffdgf', 'fdgfd', 10.00, NULL, NULL, '2026-03-22 18:25:45'),
(23, 20, 4, 14, 'IN', 1, 4289, 4290, 'Compra', 'ES DEMO', 'ES DEMO', 10.00, NULL, NULL, '2026-03-23 03:15:37'),
(24, 20, 4, 14, 'IN', 1, 4290, 4291, 'Compra', 'DEMO', 'DEMO', 10.00, NULL, NULL, '2026-03-24 00:59:31'),
(25, 20, 4, 14, 'IN', 5, 4291, 4296, 'Compra', 'DEMOSTRACION', 'DEMOSTRACION', 10.00, NULL, NULL, '2026-03-24 01:05:45'),
(26, 20, 4, 14, 'IN', 11, 4296, 4307, 'Compra', 'TEST PAGINATION', '', 10.00, NULL, NULL, '2026-03-24 03:09:51'),
(27, 19, 4, 14, 'IN', 1, 212, 213, 'Transfer #3', NULL, NULL, NULL, NULL, NULL, '2026-03-26 04:28:38'),
(28, 17, 5, 14, 'OUT', 1, 0, -1, 'Transfer #2', NULL, NULL, NULL, NULL, NULL, '2026-03-26 04:31:41'),
(29, 17, 4, 14, 'IN', 1, 5, 6, 'Transfer #2', NULL, NULL, NULL, NULL, NULL, '2026-03-26 04:31:41'),
(30, 20, 5, 14, 'OUT', 1, 0, -1, 'Transfer #1', NULL, NULL, NULL, NULL, NULL, '2026-03-26 04:33:03'),
(31, 20, 4, 14, 'IN', 1, 4307, 4308, 'Transfer #1', NULL, NULL, NULL, NULL, NULL, '2026-03-26 04:33:03'),
(32, 17, 4, 1, 'IN', 10, 6, 16, 'Conteo Físico', 'Ajuste de inventario AJ-000001', NULL, NULL, 1, 'ADJUSTMENT', '2026-03-27 15:33:21'),
(33, 20, 5, 1, 'IN', 11, -1, 10, 'Conteo Físico', 'Ajuste de inventario AJ-000002', NULL, NULL, 2, 'ADJUSTMENT', '2026-03-27 15:51:48'),
(34, 20, 5, 1, 'IN', 11, -1, 10, 'Conteo Físico', 'Ajuste de inventario AJ-000003', NULL, NULL, 3, 'ADJUSTMENT', '2026-03-27 15:51:54'),
(35, 20, 5, 1, 'IN', 11, -1, 10, 'Conteo Físico', 'Ajuste de inventario AJ-000004', NULL, NULL, 4, 'ADJUSTMENT', '2026-03-27 15:51:59'),
(36, 20, 5, 1, 'IN', 11, -1, 10, 'Conteo Físico', 'Ajuste de inventario AJ-000005', NULL, NULL, 5, 'ADJUSTMENT', '2026-03-27 15:52:12'),
(37, 20, 5, 1, 'IN', 11, -1, 10, 'Conteo Físico', 'Ajuste de inventario AJ-000006', NULL, NULL, 6, 'ADJUSTMENT', '2026-03-27 15:52:19'),
(38, 20, 5, 14, 'OUT', 0, 10, 10, 'Merma', 'Ajuste de inventario AJ-000007', NULL, NULL, 7, 'ADJUSTMENT', '2026-03-27 17:29:20'),
(39, 20, 4, 14, 'OUT', 0, 4308, 4308, 'Robo/pérdida', 'Ajuste de inventario AJ-000008', NULL, NULL, 8, 'ADJUSTMENT', '2026-03-27 18:31:06'),
(40, 20, 4, 14, 'OUT', 0, 4308, 4308, 'Corrección de sistema', 'Ajuste de inventario AJ-000009', NULL, NULL, 9, 'ADJUSTMENT', '2026-03-27 18:31:44'),
(41, 20, 5, 14, 'OUT', 0, 10, 10, 'Merma', 'Ajuste de inventario AJ-000010', NULL, NULL, 10, 'ADJUSTMENT', '2026-03-27 18:32:35'),
(42, 19, 5, 14, 'IN', 1, 0, 1, 'Compra', '', '', 80.00, NULL, NULL, '2026-03-27 20:58:21'),
(46, 19, 7, 14, 'IN', 1, 0, 1, 'Compra', 'DEMO 1', 'DEMO 1', 80.00, NULL, NULL, '2026-03-29 04:23:47'),
(47, 20, 5, 14, 'IN', 1, 10, 11, 'FHFGHG', 'AJUSTE RÁPIDO', NULL, NULL, NULL, NULL, '2026-03-29 23:25:06'),
(48, 20, 5, 14, 'IN', 1, 11, 12, '', 'AJUSTE RÁPIDO', NULL, NULL, NULL, NULL, '2026-03-29 23:25:14'),
(49, 20, 5, 14, 'IN', 1, 12, 13, 'DEMO', 'AJUSTE RÁPIDO', NULL, NULL, NULL, NULL, '2026-03-30 01:33:27'),
(50, 20, 7, 14, 'IN', 1, 0, 1, '', 'AJUSTE RÁPIDO', NULL, NULL, NULL, NULL, '2026-04-01 16:37:42'),
(51, 20, 7, 14, 'IN', 10, 1, 11, 'Compra', '', '', 0.00, NULL, NULL, '2026-04-01 17:06:13'),
(52, 19, 7, 14, 'IN', 1, 1, 2, 'Compra', '', '', 0.00, NULL, NULL, '2026-04-01 17:16:12'),
(53, 19, 7, 14, 'IN', 1, 2, 3, 'Compra', 'FGGH', 'GFJHG', 1.00, NULL, NULL, '2026-04-01 18:32:50'),
(54, 17, 7, 14, 'IN', 1, 0, 1, 'Compra', '', '', 0.00, NULL, NULL, '2026-04-01 18:34:18'),
(55, 17, 7, 14, 'IN', 1, 1, 2, 'Compra', '', '', 0.00, NULL, NULL, '2026-04-01 18:36:41'),
(56, 19, 7, 14, 'IN', 1, 3, 4, 'Compra', 'GHFGH', 'GFHFG', 10.00, NULL, NULL, '2026-04-01 18:38:28'),
(57, 17, 7, 14, 'IN', 8, 2, 10, 'Compra', '', '', 10.00, NULL, NULL, '2026-04-01 18:45:15'),
(58, 19, 7, 14, 'IN', 1, 4, 5, 'Devolución de cliente', 'SADSA', 'SADA', 0.00, NULL, NULL, '2026-04-01 19:03:30'),
(59, 19, 7, 14, 'IN', 1, 5, 6, 'Compra', 'DGDFG', 'DFGDFGFDG', 0.00, NULL, NULL, '2026-04-04 18:23:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventory_transfers`
--

CREATE TABLE `inventory_transfers` (
  `id` int NOT NULL,
  `from_branch_id` int NOT NULL,
  `to_branch_id` int NOT NULL,
  `user_id` int NOT NULL,
  `status` enum('Pendiente','Completado','Cancelado') DEFAULT 'Pendiente',
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inventory_transfers`
--

INSERT INTO `inventory_transfers` (`id`, `from_branch_id`, `to_branch_id`, `user_id`, `status`, `notes`, `created_at`) VALUES
(1, 5, 4, 14, 'Completado', '', '2026-03-26 03:26:39'),
(2, 5, 4, 14, 'Completado', '', '2026-03-26 03:36:45'),
(3, 5, 4, 14, 'Completado', '', '2026-03-26 03:51:41'),
(4, 7, 5, 14, 'Pendiente', '', '2026-04-01 19:22:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventory_transfer_details`
--

CREATE TABLE `inventory_transfer_details` (
  `id` int NOT NULL,
  `transfer_id` int NOT NULL,
  `product_id` int NOT NULL,
  `qty` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `inventory_transfer_details`
--

INSERT INTO `inventory_transfer_details` (`id`, `transfer_id`, `product_id`, `qty`) VALUES
(1, 1, 20, 1),
(2, 2, 17, 1),
(3, 3, 19, 1),
(4, 4, 19, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `customer_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `branch_id` int DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `delivery_type` enum('Store Pickup','Delivery') DEFAULT 'Store Pickup',
  `shipping_zone_id` int DEFAULT NULL,
  `status` enum('Pendiente','En proceso','Pagado','Entregado','Cancelado') DEFAULT 'Pendiente',
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `order_details`
--

CREATE TABLE `order_details` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `qty` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL,
  `status` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `payment_methods`
--

INSERT INTO `payment_methods` (`id`, `name`, `status`) VALUES
(1, 'Efectivo', 'Activo'),
(2, 'Yape', 'Activo'),
(3, 'Plin', 'Activo'),
(4, 'Transferencia', 'Activo'),
(5, 'Tarjeta', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `description` text,
  `purchase_price` decimal(10,2) DEFAULT '0.00',
  `sale_price` decimal(10,2) DEFAULT '0.00',
  `min_stock` int DEFAULT '1',
  `category_id` int DEFAULT NULL,
  `brand_id` int DEFAULT NULL,
  `unit` varchar(10) DEFAULT 'NIU',
  `tax_type_id` varchar(10) DEFAULT '10',
  `tax_rate` decimal(10,2) DEFAULT '18.00',
  `is_visible` tinyint(1) DEFAULT '1',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_complementary` tinyint(1) DEFAULT '0',
  `image` varchar(255) DEFAULT NULL,
  `image_secondary` varchar(255) DEFAULT NULL,
  `status` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `barcode`, `description`, `purchase_price`, `sale_price`, `min_stock`, `category_id`, `brand_id`, `unit`, `tax_type_id`, `tax_rate`, `is_visible`, `is_featured`, `is_complementary`, `image`, `image_secondary`, `status`, `created_at`) VALUES
(17, 'PANTALLA PARA COMPUTADORA', 'SKU-2998', '7757675442366', '', 450.00, 150.00, 1, 8, 3, 'NIU', '10', 18.00, 1, 1, 1, '/Facturacion_Electronica/public/uploads/products/principal_1773940972_69bc30ec2381b.jfif', '/Facturacion_Electronica/public/uploads/products/secondary_1773940972_69bc30ec24285.jfif', 'Activo', '2026-03-19 17:22:52'),
(19, 'TECLADO GAMER', 'SKU-6082', '7758439208069', '', 80.00, 80.00, 1, 3, 3, 'NIU', '10', 18.00, 1, 1, 1, '/Facturacion_Electronica/public/uploads/products/principal_1773946512_69bc46903d394.jfif', '/Facturacion_Electronica/public/uploads/products/secondary_1773946571_69bc46cba6640.jfif', 'Activo', '2026-03-19 18:55:12'),
(20, 'ALCOHOL MEDICINAL 70 ° - EDITADO', 'SKU-1026', '0737186395629', NULL, 10.00, 10.00, 1, 8, 12, 'NIU', '10', 18.00, 1, 1, 1, '/Facturacion_Electronica/public/uploads/products/principal_1774167529_69bfa5e9deaf2.webp', NULL, 'Activo', '2026-03-22 08:12:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `product_complements`
--

CREATE TABLE `product_complements` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `complement_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `product_complements`
--

INSERT INTO `product_complements` (`id`, `product_id`, `complement_id`, `created_at`) VALUES
(7, 20, 19, '2026-04-01 16:15:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `product_stock`
--

CREATE TABLE `product_stock` (
  `product_id` int NOT NULL,
  `branch_id` int NOT NULL,
  `stock` int DEFAULT '0',
  `price_regular` decimal(10,2) DEFAULT '0.00',
  `price_offer` decimal(10,2) DEFAULT '0.00',
  `in_offer` tinyint(1) DEFAULT '0',
  `cost` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `product_stock`
--

INSERT INTO `product_stock` (`product_id`, `branch_id`, `stock`, `price_regular`, `price_offer`, `in_offer`, `cost`) VALUES
(17, 4, 16, 150.00, 0.00, 0, 450.00),
(17, 5, -1, 0.00, 0.00, 0, 0.00),
(17, 7, 9, 0.00, 0.00, 0, 0.00),
(19, 4, 213, 80.00, 0.00, 0, 80.00),
(19, 5, 1, 0.00, 0.00, 0, 0.00),
(19, 7, 4, 0.00, 0.00, 0, 0.00),
(20, 4, 4308, 10.00, 0.00, 0, 10.00),
(20, 5, 13, 0.00, 0.00, 0, 0.00),
(20, 7, 10, 0.00, 0.00, 0, 0.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `purchases`
--

CREATE TABLE `purchases` (
  `id` int NOT NULL,
  `supplier_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `branch_id` int DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `invoice_number` varchar(50) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `reference_doc` varchar(100) DEFAULT NULL,
  `notes` text,
  `status` enum('Borrador','Pendiente','Parcial','Completado','Anulado') DEFAULT 'Pendiente',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `purchases`
--

INSERT INTO `purchases` (`id`, `supplier_id`, `user_id`, `branch_id`, `total`, `invoice_number`, `date`, `reference_doc`, `notes`, `status`, `created_at`) VALUES
(1, 1, 11, 4, 1500.50, 'OC-2026-001', '2026-03-24', NULL, NULL, 'Completado', '2026-03-25 01:46:33'),
(2, 3, 11, 4, 582.00, 'OC-2026-002', '2026-03-25', NULL, NULL, 'Pendiente', '2026-03-25 01:46:33'),
(3, 2, 11, 4, 850.50, 'OC-2026-003', '2026-03-25', NULL, NULL, 'Borrador', '2026-03-25 01:46:33'),
(4, 1, 11, 4, 5400.20, 'OC-2026-004', '2026-03-26', NULL, NULL, 'Parcial', '2026-03-25 01:46:33'),
(5, 2, 1, 4, 94.40, 'OC-000005', '2026-03-25', NULL, NULL, 'Completado', '2026-03-25 22:29:22'),
(6, 1, 1, 4, 94.40, 'OC-000006', '2026-03-25', NULL, NULL, 'Completado', '2026-03-25 22:31:05'),
(7, 1, 1, 4, 94.40, 'OC-000007', '2026-03-25', NULL, NULL, 'Completado', '2026-03-25 22:35:16'),
(8, 1, 1, 4, 94.40, 'OC-000008', '2026-03-25', NULL, NULL, 'Completado', '2026-03-25 22:39:27'),
(9, 1, 1, 4, 118.00, 'OC-000009', '2026-03-25', NULL, NULL, 'Completado', '2026-03-25 23:27:16'),
(10, 1, 1, 4, 94.40, 'OC-000010', '2026-03-26', NULL, NULL, 'Completado', '2026-03-26 00:20:40'),
(11, 1, 1, 4, 283.20, 'OC-000011', '2026-03-26', 'ORDEN-TEST-123', 'ESTA ES UNA NOTA DE PRUEBA PARA VERIFICAR PERSISTENCIA.', 'Completado', '2026-03-26 01:11:55'),
(12, 2, 14, 4, 342.20, 'OC-000012', '2026-03-26', 'DEMO', 'DEMO 2156', 'Completado', '2026-03-26 02:04:28'),
(13, 1, 14, 5, 59.00, 'OC-000013', '2026-03-26', '', '', 'Completado', '2026-03-26 18:13:24'),
(14, 1, 14, 5, 94.40, 'OC-000014', '2026-03-26', 'OLA', 'OLA', 'Completado', '2026-03-26 18:16:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `purchase_details`
--

CREATE TABLE `purchase_details` (
  `id` int NOT NULL,
  `purchase_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `qty` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `purchase_details`
--

INSERT INTO `purchase_details` (`id`, `purchase_id`, `product_id`, `qty`, `price`, `subtotal`) VALUES
(10, 1, 17, 1, 1000.00, 1000.00),
(11, 1, 19, 2, 250.25, 500.50),
(12, 2, 20, 10, 58.20, 582.00),
(13, 3, NULL, 5, 170.10, 850.50),
(14, 4, 17, 5, 1000.00, 5000.00),
(15, 4, 19, 2, 200.10, 400.20),
(16, 5, 19, 1, 80.00, 80.00),
(18, 7, 19, 1, 80.00, 80.00),
(19, 8, 19, 1, 80.00, 80.00),
(29, 10, 19, 1, 80.00, 80.00),
(32, 9, 19, 2, 50.00, 100.00),
(33, 6, 19, 1, 80.00, 80.00),
(46, 11, 17, 1, 150.00, 150.00),
(47, 11, 19, 1, 80.00, 80.00),
(48, 11, 20, 1, 10.00, 10.00),
(52, 13, 20, 5, 10.00, 50.00),
(53, 12, 19, 3, 80.00, 240.00),
(54, 12, 20, 5, 10.00, 50.00),
(55, 14, 19, 1, 80.00, 80.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `quotations`
--

CREATE TABLE `quotations` (
  `id` int NOT NULL,
  `customer_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `valid_until` date DEFAULT NULL,
  `status` enum('Abierto','Vencido','Convertido') DEFAULT 'Abierto',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sales`
--

CREATE TABLE `sales` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  `branch_id` int DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_method_id` int DEFAULT NULL,
  `voucher_type` enum('BOLETA','FACTURA','NOTA DE VENTA') DEFAULT 'BOLETA',
  `voucher_number` varchar(20) DEFAULT NULL,
  `status` enum('Completado','Anulado','Pendiente') DEFAULT 'Completado',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `customer_id`, `branch_id`, `total`, `payment_method_id`, `voucher_type`, `voucher_number`, `status`, `created_at`) VALUES
(1, 14, NULL, 7, 80.00, NULL, 'BOLETA', 'V001-000001', 'Completado', '2026-04-07 02:57:36'),
(2, 14, NULL, 7, 240.00, NULL, 'BOLETA', 'V001-000002', 'Completado', '2026-04-07 03:23:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sale_details`
--

CREATE TABLE `sale_details` (
  `id` int NOT NULL,
  `sale_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `qty` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `sale_details`
--

INSERT INTO `sale_details` (`id`, `sale_id`, `product_id`, `qty`, `price`, `subtotal`) VALUES
(1, 1, 19, 1, 80.00, 80.00),
(2, 2, 19, 1, 80.00, 80.00),
(3, 2, 17, 1, 150.00, 150.00),
(4, 2, 20, 1, 10.00, 10.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `shipping_schedules`
--

CREATE TABLE `shipping_schedules` (
  `id` int NOT NULL,
  `branch_id` int NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `shipping_schedules`
--

INSERT INTO `shipping_schedules` (`id`, `branch_id`, `start_time`, `end_time`, `is_active`, `created_at`) VALUES
(16, 5, '10:00:00', '12:00:00', 1, '2026-03-26 05:21:58'),
(17, 7, '10:10:00', '10:50:00', 1, '2026-04-01 04:27:25'),
(18, 5, '10:10:00', '10:50:00', 1, '2026-04-04 17:23:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `shipping_zones`
--

CREATE TABLE `shipping_zones` (
  `id` int NOT NULL,
  `branch_id` int DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) DEFAULT '0.00',
  `status` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `shipping_zones`
--

INSERT INTO `shipping_zones` (`id`, `branch_id`, `name`, `description`, `price`, `status`) VALUES
(4, 4, 'BELLAVISTA', '', 150.00, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int NOT NULL,
  `ruc` varchar(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `comercial_name` varchar(255) DEFAULT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `credit_days` int DEFAULT '0',
  `status` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `suppliers`
--

INSERT INTO `suppliers` (`id`, `ruc`, `name`, `comercial_name`, `contact_name`, `contact_phone`, `email`, `phone`, `address`, `credit_days`, `status`, `created_at`) VALUES
(1, '20123456781', 'DISTRIBUIDORA ALIMENTOS S.A.C.', '', 'JUAN PÉREZ', '', 'VENTAS@ALIMENTOS.PE', '987654321', 'AV. CENTRAL 123, LIMA', 0, 'Activo', '2026-03-25 01:46:33'),
(2, '20876543210', 'Tech Peru Solutions E.I.R.L.', NULL, 'Maria Garcia', NULL, 'contacto@techperu.com', '912345678', 'Calle Las Begonias 456, San Isidro', 0, 'Activo', '2026-03-25 01:46:33'),
(3, '20554433221', 'Global Logistics Group', NULL, 'Carlos Ruiz', NULL, 'cruiz@global.logistics.com', '955667788', 'Av. Argentina 789, Callao', 0, 'Activo', '2026-03-25 01:46:33'),
(4, '20186206852', 'UNIDAD EJECUTORA 0743 REGIÓN ANCASH SALUD LA CALETA', 'HOSPITAL LA CALETA', '', '', 'WCLL16@HOTMAIL.COM', '941270766', 'MLC. GRAU NRO. SN URB. LA CALETA ANCASH SANTA CHIMBOTE', 0, 'Activo', '2026-03-29 03:08:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `ruc` varchar(11) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `role` enum('Super Admin','Gerente','Vendedor') DEFAULT 'Vendedor',
  `branch` varchar(100) DEFAULT 'Principal',
  `caja_id` int DEFAULT NULL,
  `status` enum('Activo','Inactivo') DEFAULT 'Activo',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `ruc`, `company_name`, `phone`, `password`, `reset_token`, `reset_expires`, `role`, `branch`, `caja_id`, `status`, `created_at`) VALUES
(1, 'Admin', 'Sistemas', 'admin@intifact.com', NULL, NULL, NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 'Super Admin', 'Principal', NULL, 'Activo', '2026-03-16 07:04:59'),
(10, 'Juan', 'Perez', 'pervertidoe60@gmail.com', '12333333333', 'Perrito caliten', NULL, '$2y$10$59DRjoZ.egeCEomH9jb8cucPue0nbkBFbl/uNMD0beQRqK.UuY/9G', NULL, NULL, 'Vendedor', 'Principal', NULL, 'Activo', '2026-03-16 16:53:20'),
(11, '1', '1', '1', NULL, NULL, '1', '$2y$10$wT2z2blXfylPxw7y1iGQjOlyGX8HR4ZS3SNibqfo2dCkv44f4.iPW', NULL, NULL, 'Vendedor', 'Sin sucursal específica', NULL, 'Activo', '2026-03-16 17:21:18'),
(12, 'Pedro', 'Alcantara', 'pedro@hotmail.com', NULL, NULL, '555555555', '$2y$10$gIez.7bA7Rr36wKIfnJWnegi8jBr7s1aN94QYNzqnTTjgmtYU4ecG', NULL, NULL, 'Vendedor', 'Sin sucursal específica', NULL, 'Activo', '2026-03-16 18:42:13'),
(14, 'WILMER', 'COSCOL LLATAS', 'WILMERCOSCOL@GMAIL.COM', '10439772072', 'Mi empresa s.a.c', '941270766', '$2y$10$S9zxqGH9d5MoLZCIRTNY3.UWN4w8bJTQu5C4aJCgDz5zJNKQRAXQ6', NULL, NULL, 'Super Admin', '7', NULL, 'Activo', '2026-03-16 23:00:56'),
(15, 'Super', 'Admin', 'superadmin@intifact.com', NULL, NULL, '', '$2y$10$Ax.LKfW8BTQOo6eeeLa0N.MUwMp9.JQ74epkXGdL.YzMlKbMBPxO6', NULL, NULL, 'Super Admin', 'Principal', NULL, 'Activo', '2026-03-16 23:04:51'),
(16, '', 'Marmol', 'marlon@gmail.com', NULL, NULL, '555555555', '$2y$10$S3ItFF5QMbvtCae3ug/4RuFn8xAfJ2b1Jso1o9/c4NbEU0LAhHqI.', NULL, NULL, 'Super Admin', 'None', NULL, 'Activo', '2026-03-17 01:24:01'),
(17, 'ADMIN', 'ROOTUSER', 'NEWADMIN@GMAIL.COM', '20123456789', 'Admin business', '', '$2y$10$/z2CREpT7rT2WRDaur04H.oW8UjV5hFFVJkyQlJUXv3HAinTLwTB6', NULL, NULL, 'Vendedor', 'Principal', NULL, 'Activo', '2026-03-18 21:51:00'),
(18, 'TEST USER', 'USER', 'ROOTTEST@TEST.COM', NULL, NULL, '', '$2y$10$Bb0Cy82cwYTYvSPjYwpzKuxxKAmezMRjX2.li7XRVRR5.9g5XNXDu', NULL, NULL, 'Vendedor', 'None', NULL, 'Activo', '2026-03-27 19:54:11'),
(19, 'TEST', 'USER', 'TEST_USER_2024@FACTURIX.COM', NULL, NULL, '900111222', '$2y$10$EPTjLoTVsLBRk33Cno4oNOQcM2Wq5HPVVSAKPXuiJCfQDjHRp3mdu', NULL, NULL, 'Vendedor', '7', NULL, 'Activo', '2026-03-29 03:03:56'),
(20, 'KATERINE', 'OLIVERA ROJAS', 'OLIVERA@HOTMAIL.COM', NULL, NULL, '123456111', '$2y$10$gYrYDjCYHrI3fZjbq9mYS.sNNg1lkrH0.rOyP7j9Ow6GRyCzmC49K', NULL, NULL, 'Vendedor', '7', 3, 'Activo', '2026-04-04 02:51:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_permissions`
--

CREATE TABLE `user_permissions` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `module` varchar(50) NOT NULL,
  `p_view` tinyint(1) DEFAULT '0',
  `p_create` tinyint(1) DEFAULT '0',
  `p_edit` tinyint(1) DEFAULT '0',
  `p_delete` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `user_id`, `module`, `p_view`, `p_create`, `p_edit`, `p_delete`) VALUES
(1, 11, 'dashboard', 1, 0, 0, 0),
(2, 11, 'productos', 1, 0, 0, 0),
(3, 11, 'pedidos', 0, 0, 0, 0),
(4, 11, 'inventario', 0, 0, 0, 0),
(5, 11, 'clientes', 1, 0, 0, 0),
(6, 11, 'pos', 1, 1, 0, 0),
(7, 11, 'facturacion', 0, 0, 0, 0),
(8, 11, 'reportes', 0, 0, 0, 0),
(9, 11, 'configuracion', 0, 0, 0, 0),
(10, 11, 'usuarios', 0, 0, 0, 0),
(11, 12, 'dashboard', 1, 0, 0, 0),
(12, 12, 'productos', 1, 0, 0, 0),
(13, 12, 'pedidos', 0, 0, 0, 0),
(14, 12, 'inventario', 0, 0, 0, 0),
(15, 12, 'clientes', 1, 0, 0, 0),
(16, 12, 'pos', 1, 1, 0, 0),
(17, 12, 'facturacion', 0, 0, 0, 0),
(18, 12, 'reportes', 0, 0, 0, 0),
(19, 12, 'configuracion', 0, 0, 0, 0),
(20, 12, 'usuarios', 0, 0, 0, 0),
(173, 15, 'dashboard', 1, 1, 1, 1),
(174, 15, 'productos', 1, 1, 1, 1),
(175, 15, 'pedidos', 1, 1, 1, 1),
(176, 15, 'inventario', 1, 1, 1, 1),
(177, 15, 'clientes', 1, 1, 1, 1),
(178, 15, 'pos', 1, 1, 1, 1),
(179, 15, 'facturacion', 1, 1, 1, 1),
(180, 15, 'reportes', 1, 1, 1, 1),
(181, 15, 'configuracion', 1, 1, 1, 1),
(182, 15, 'usuarios', 1, 1, 1, 1),
(282, 16, 'dashboard', 1, 1, 1, 1),
(283, 16, 'productos', 1, 1, 1, 1),
(284, 16, 'pedidos', 1, 1, 1, 1),
(285, 16, 'inventario', 1, 1, 1, 1),
(286, 16, 'clientes', 1, 1, 1, 1),
(287, 16, 'pos', 1, 1, 1, 1),
(288, 16, 'facturacion', 1, 1, 1, 1),
(289, 16, 'reportes', 1, 1, 1, 1),
(290, 16, 'configuracion', 1, 1, 1, 1),
(291, 16, 'usuarios', 1, 1, 1, 1),
(292, 16, 'auditoria', 1, 1, 1, 1),
(304, 17, 'configuracion', 0, 1, 0, 0),
(305, 18, 'dashboard', 1, 0, 0, 0),
(306, 18, 'productos', 1, 0, 0, 0),
(307, 18, 'pedidos', 0, 0, 0, 0),
(308, 18, 'inventario', 0, 0, 0, 0),
(309, 18, 'clientes', 1, 0, 0, 0),
(310, 18, 'pos', 1, 1, 0, 0),
(311, 18, 'facturacion', 0, 0, 0, 0),
(312, 18, 'reportes', 0, 0, 0, 0),
(313, 18, 'configuracion', 0, 0, 0, 0),
(314, 18, 'usuarios', 0, 0, 0, 0),
(315, 18, 'auditoria', 0, 0, 0, 0),
(327, 14, 'dashboard', 1, 1, 1, 1),
(328, 14, 'productos', 1, 1, 1, 1),
(329, 14, 'pedidos', 1, 1, 1, 1),
(330, 14, 'inventario', 1, 1, 1, 1),
(331, 14, 'clientes', 1, 1, 1, 1),
(332, 14, 'pos', 1, 1, 1, 1),
(333, 14, 'facturacion', 1, 1, 1, 1),
(334, 14, 'reportes', 1, 1, 1, 1),
(335, 14, 'configuracion', 1, 1, 1, 1),
(336, 14, 'usuarios', 1, 1, 1, 1),
(337, 14, 'auditoria', 1, 1, 1, 1),
(357, 19, 'dashboard', 1, 0, 0, 0),
(358, 19, 'productos', 1, 0, 0, 0),
(359, 19, 'clientes', 1, 0, 0, 0),
(360, 19, 'pos', 1, 1, 0, 0),
(385, 20, 'dashboard', 1, 0, 0, 0),
(386, 20, 'productos', 1, 0, 0, 0),
(387, 20, 'clientes', 1, 0, 0, 0),
(388, 20, 'pos', 1, 1, 0, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `voucher_series`
--

CREATE TABLE `voucher_series` (
  `id` int NOT NULL,
  `branch_id` int DEFAULT NULL,
  `voucher_type` enum('BOLETA','FACTURA','NOTA DE VENTA','NOTA DE CRÉDITO','NOTA DE DÉBITO') NOT NULL,
  `series` varchar(10) NOT NULL,
  `current_number` int DEFAULT '0',
  `is_default` tinyint(1) DEFAULT '0',
  `status` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `voucher_series`
--

INSERT INTO `voucher_series` (`id`, `branch_id`, `voucher_type`, `series`, `current_number`, `is_default`, `status`) VALUES
(5, 7, 'BOLETA', 'B001', 10, 0, 'Activo'),
(6, 7, 'FACTURA', 'F001', 0, 0, 'Activo'),
(7, 5, 'BOLETA', 'B001', 0, 1, 'Activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `audit`
--
ALTER TABLE `audit`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `business_schedules`
--
ALTER TABLE `business_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cajas`
--
ALTER TABLE `cajas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indices de la tabla `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sesion_id` (`sesion_id`),
  ADD KEY `referencia_venta_id` (`referencia_venta_id`);

--
-- Indices de la tabla `caja_sesiones`
--
ALTER TABLE `caja_sesiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `caja_id` (`caja_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indices de la tabla `company_config`
--
ALTER TABLE `company_config`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `document_number` (`document_number`);

--
-- Indices de la tabla `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `inventory_adjustments`
--
ALTER TABLE `inventory_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `number` (`number`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `inventory_adjustment_details`
--
ALTER TABLE `inventory_adjustment_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `adjustment_id` (`adjustment_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `inventory_movements`
--
ALTER TABLE `inventory_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `inventory_transfers`
--
ALTER TABLE `inventory_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `from_branch_id` (`from_branch_id`),
  ADD KEY `to_branch_id` (`to_branch_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `inventory_transfer_details`
--
ALTER TABLE `inventory_transfer_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transfer_id` (`transfer_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `shipping_zone_id` (`shipping_zone_id`);

--
-- Indices de la tabla `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indices de la tabla `product_complements`
--
ALTER TABLE `product_complements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_complement` (`product_id`,`complement_id`),
  ADD KEY `complement_id` (`complement_id`);

--
-- Indices de la tabla `product_stock`
--
ALTER TABLE `product_stock`
  ADD PRIMARY KEY (`product_id`,`branch_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indices de la tabla `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_id` (`supplier_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indices de la tabla `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_id` (`purchase_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `branch_id` (`branch_id`),
  ADD KEY `payment_method_id` (`payment_method_id`);

--
-- Indices de la tabla `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indices de la tabla `shipping_schedules`
--
ALTER TABLE `shipping_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indices de la tabla `shipping_zones`
--
ALTER TABLE `shipping_zones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_shipping_zones_branch` (`branch_id`);

--
-- Indices de la tabla `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ruc` (`ruc`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indices de la tabla `voucher_series`
--
ALTER TABLE `voucher_series`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `audit`
--
ALTER TABLE `audit`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT de la tabla `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `business_schedules`
--
ALTER TABLE `business_schedules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cajas`
--
ALTER TABLE `cajas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `caja_sesiones`
--
ALTER TABLE `caja_sesiones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inventory_adjustments`
--
ALTER TABLE `inventory_adjustments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `inventory_adjustment_details`
--
ALTER TABLE `inventory_adjustment_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `inventory_movements`
--
ALTER TABLE `inventory_movements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT de la tabla `inventory_transfers`
--
ALTER TABLE `inventory_transfers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `inventory_transfer_details`
--
ALTER TABLE `inventory_transfer_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `product_complements`
--
ALTER TABLE `product_complements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `purchase_details`
--
ALTER TABLE `purchase_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT de la tabla `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `shipping_schedules`
--
ALTER TABLE `shipping_schedules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `shipping_zones`
--
ALTER TABLE `shipping_zones`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `user_permissions`
--
ALTER TABLE `user_permissions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=389;

--
-- AUTO_INCREMENT de la tabla `voucher_series`
--
ALTER TABLE `voucher_series`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  ADD CONSTRAINT `caja_movimientos_ibfk_1` FOREIGN KEY (`sesion_id`) REFERENCES `caja_sesiones` (`id`),
  ADD CONSTRAINT `caja_movimientos_ibfk_2` FOREIGN KEY (`referencia_venta_id`) REFERENCES `sales` (`id`);

--
-- Filtros para la tabla `caja_sesiones`
--
ALTER TABLE `caja_sesiones`
  ADD CONSTRAINT `caja_sesiones_ibfk_1` FOREIGN KEY (`caja_id`) REFERENCES `cajas` (`id`),
  ADD CONSTRAINT `caja_sesiones_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Filtros para la tabla `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `expenses_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `inventory_adjustments`
--
ALTER TABLE `inventory_adjustments`
  ADD CONSTRAINT `inventory_adjustments_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_adjustments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventory_adjustment_details`
--
ALTER TABLE `inventory_adjustment_details`
  ADD CONSTRAINT `inventory_adjustment_details_ibfk_1` FOREIGN KEY (`adjustment_id`) REFERENCES `inventory_adjustments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_adjustment_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventory_movements`
--
ALTER TABLE `inventory_movements`
  ADD CONSTRAINT `inventory_movements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_movements_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_movements_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventory_transfers`
--
ALTER TABLE `inventory_transfers`
  ADD CONSTRAINT `inventory_transfers_ibfk_1` FOREIGN KEY (`from_branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_transfers_ibfk_2` FOREIGN KEY (`to_branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_transfers_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inventory_transfer_details`
--
ALTER TABLE `inventory_transfer_details`
  ADD CONSTRAINT `inventory_transfer_details_ibfk_1` FOREIGN KEY (`transfer_id`) REFERENCES `inventory_transfers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_transfer_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_ibfk_4` FOREIGN KEY (`shipping_zone_id`) REFERENCES `shipping_zones` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `product_complements`
--
ALTER TABLE `product_complements`
  ADD CONSTRAINT `product_complements_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_complements_ibfk_2` FOREIGN KEY (`complement_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `product_stock`
--
ALTER TABLE `product_stock`
  ADD CONSTRAINT `product_stock_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_stock_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `purchases_ibfk_3` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD CONSTRAINT `purchase_details_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `quotations_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_ibfk_3` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `sales_ibfk_4` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `sale_details`
--
ALTER TABLE `sale_details`
  ADD CONSTRAINT `sale_details_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `shipping_schedules`
--
ALTER TABLE `shipping_schedules`
  ADD CONSTRAINT `shipping_schedules_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `shipping_zones`
--
ALTER TABLE `shipping_zones`
  ADD CONSTRAINT `fk_shipping_zones_branch` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD CONSTRAINT `user_permissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `voucher_series`
--
ALTER TABLE `voucher_series`
  ADD CONSTRAINT `voucher_series_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
