-- Base de datos: `rrhh_venezuela`
--

CREATE DATABASE IF NOT EXISTS rrhh_venezuela DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE rrhh_venezuela;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'Contraseña hasheada',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
