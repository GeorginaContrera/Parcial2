-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-10-2025 a las 03:03:49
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
-- Base de datos: `parcial2`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `componentes`
--

CREATE TABLE `componentes` (
  `idproducto` int(5) NOT NULL,
  `producto` varchar(50) NOT NULL,
  `descripcionproducto` varchar(50) NOT NULL,
  `estado` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `componentes`
--

INSERT INTO `componentes` (`idproducto`, `producto`, `descripcionproducto`, `estado`) VALUES
(5, 'Fundamentos de ciberseguridad', 'Amenazas, vulnerabilidades y riesgos ', 1),
(6, 'Seguridad de redes', 'Firewalls, sistemas de detección de intrusiones', 1),
(7, 'Hacking ético', 'técnicas de ataque y defensa', 1),
(8, 'Seguridad en la nube', 'Arquitecturas seguras y gestión de riesgos', 1),
(9, 'Seguridad de aplicaciones', 'Desarrollo seguro y OWASP', 1),
(10, 'Informática forense', 'Análisis de sistemas operativos y malware', 1),
(11, 'Seguridad de datos', 'Cifrado y protección de datos sensibles ', 1),
(12, 'pepe', 'holalaloli', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `email`) VALUES
(1, 'admin', '*6BB4837EB74329105EE4568DDA7DC67ED2CA2AD9', 'admin@ejemplo.com'),
(2, 'admin', '*6BB4837EB74329105EE4568DDA7DC67ED2CA2AD9', 'admin@ejemplo.com'),
(3, 'admin2', '$2y$10$aFA/9TgYEYuCs2WwMUuc5OH8kVi1VkvRlqxD1rtnZfjSXIRiz.doy', ''),
(4, 'prueba3', '$2y$10$e0FFRuejrvU4NPcEIyzeSOqorhVKIQMc/96DlVVzoKtleo/0ib0vG', 'prueba3333@ejemplo.com'),
(5, 'prueba4', '$2y$10$cs9rV0qPzK3C/NuozaKVI.1LCkEbZsK3VOVdXySQ/i6YKQesyrLZy', '');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `componentes`
--
ALTER TABLE `componentes`
  ADD PRIMARY KEY (`idproducto`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `componentes`
--
ALTER TABLE `componentes`
  MODIFY `idproducto` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
