-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:33065
-- Tiempo de generación: 16-09-2025 a las 06:10:33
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
-- Base de datos: `clinica-enfermedades`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enfermedad`
--

CREATE TABLE `enfermedad` (
  `id_enfermedad` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(500) NOT NULL,
  `codigoCIE` varchar(15) NOT NULL,
  `sintomas` varchar(500) NOT NULL,
  `tratamiento` varchar(500) NOT NULL,
  `id_sis_afec` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `enfermedad`
--

INSERT INTO `enfermedad` (`id_enfermedad`, `nombre`, `descripcion`, `codigoCIE`, `sintomas`, `tratamiento`, `id_sis_afec`) VALUES
(1, 'Infarto agudo de miocardio', 'Obstruccion de arteria coronaria con necrosis del musculo cardiaco', 'I21', 'Dolor torácico, sudor frío, dificultad respiratoria', 'Atención urgente, angioplastia, anticoagulantes', 1),
(2, 'Hipertension arterial', 'Aumento cronico de la presion sanguinea en las arterias', 'I10', 'Presión arterial alta, cefalea, mareos', 'Dieta baja en sal, ejercicio, antihipertensivos', 1),
(3, 'Insuficiencia cardiaca', 'Incapacidad del corazon para bombear sangre adecuadamente', 'I50', 'Fatiga, edema, dificultad respiratoria', 'Diuréticos, control de líquidos, fármacos inotrópicos', 1),
(4, 'Arritmia cardiaca', 'Alteracion en el ritmo normal del corazon', 'I49', 'Latidos irregulares, palpitaciones, mareos', 'Antiarrítmicos, marcapasos según caso', 1),
(5, 'Asma', 'Enfermedad cronica con inflamacion de vias respiratorias', 'J45', 'Sibilancias, tos, dificultad para respirar', 'Broncodilatadores, corticoides inhalados', 2),
(6, 'Bronquitis cronica', 'Inflamacion de los bronquios con tos y produccion de moco', 'J42', 'Tos crónica con moco, dificultad respiratoria', 'Broncodilatadores, evitar irritantes', 2),
(7, 'Neumonia', 'Infeccion de los pulmones causada por bacterias o virus', 'J18', 'Fiebre, tos, dolor torácico, flema', 'Antibióticos si es bacteriana, reposo, hidratación', 2),
(8, 'EPOC', 'Enfermedad pulmonar obstructiva cronica con dificultad respiratoria', 'J44', 'Disnea crónica, tos con expectoración', 'Broncodilatadores, oxigenoterapia, dejar de fumar', 2),
(9, 'Gastritis', 'Inflamacion de la mucosa del estomago', 'K29', 'Dolor abdominal, náuseas, ardor estomacal', 'Antiácidos, inhibidores de bomba de protones', 3),
(10, 'Ulcera gastrica', 'Lesion en la mucosa del estomago causada por acido', 'K25', 'Dolor abdominal, vómitos, ardor', 'Inhibidores de bomba de protones, erradicación de H. pylori', 3),
(11, 'Hepatitis viral', 'Inflamacion del higado por virus', 'B15', 'Fatiga, ictericia, dolor abdominal', 'Reposo, antivirales si se requiere', 3),
(12, 'Apendicitis aguda', 'Inflamacion del apendice vermiforme', 'K35', 'Dolor en fosa iliaca derecha, fiebre, náuseas', 'Apendicectomía quirúrgica', 3),
(13, 'Epilepsia', 'Trastorno neurologico con crisis convulsivas recurrentes', 'G40', 'Crisis convulsivas recurrentes', 'Antiepilépticos, control de factores desencadenantes', 4),
(14, 'Migraña', 'Dolor de cabeza recurrente con sintomas neurologicos', 'G43', 'Dolor de cabeza pulsátil, náuseas, fotofobia', 'Analgésicos, triptanes, prevención con fármacos', 4),
(15, 'Enfermedad de Parkinson', 'Trastorno neurodegenerativo que afecta el movimiento', 'G20', 'Temblor, rigidez muscular, lentitud de movimientos', 'Levodopa, terapia física', 4),
(16, 'Alzheimer', 'Enfermedad neurodegenerativa que causa demencia progresiva', 'G30', 'Pérdida de memoria progresiva, desorientación', 'Inhibidores de acetilcolinesterasa, apoyo cognitivo', 4),
(17, 'Hipotiroidismo', 'Deficiencia en la produccion de hormonas tiroideas', 'E03', 'Cansancio, piel seca, aumento de peso', 'Hormona tiroidea sintética', 5),
(18, 'Hipertiroidismo', 'Exceso de hormonas tiroideas', 'E05', 'Pérdida de peso, palpitaciones, temblores', 'Antitiroideos, yodo radiactivo o cirugía', 5),
(19, 'Diabetes tipo 1', 'Enfermedad autoinmune con deficit de insulina', 'E10', 'Sed excesiva, poliuria, pérdida de peso', 'Insulina, dieta balanceada', 5),
(20, 'Diabetes tipo 2', 'Alteracion metabolica con resistencia a la insulina', 'E11', 'Sed excesiva, visión borrosa, fatiga', 'Antidiabéticos orales, dieta y ejercicio', 5),
(21, 'Artritis reumatoide', 'Enfermedad autoinmune que afecta las articulaciones', 'M06', 'Dolor articular, rigidez, inflamación', 'Antiinflamatorios, inmunosupresores', 6),
(22, 'Osteoartritis', 'Desgaste del cartilago de las articulaciones', 'M15', 'Dolor articular, rigidez matutina', 'Analgesia, fisioterapia, control de peso', 6),
(23, 'Osteoporosis', 'Disminucion de la densidad osea con riesgo de fracturas', 'M81', 'Huesos frágiles, fracturas frecuentes', 'Calcio, vitamina D, bifosfonatos', 6),
(24, 'Lumbalgia cronica', 'Dolor persistente en la zona baja de la espalda', 'M54', 'Dolor lumbar persistente', 'Analgesia, fisioterapia, ejercicios de fortalecimiento', 6),
(25, 'VIH', 'Infeccion por virus de inmunodeficiencia humana', 'B20', 'Fiebre, pérdida de peso, infecciones recurrentes', 'Antirretrovirales de por vida', 7),
(26, 'Lupus eritematoso sistemico', 'Enfermedad autoinmune que afecta multiples organos', 'M32', 'Cansancio, dolor articular, erupción cutánea', 'Inmunosupresores, corticosteroides', 7),
(27, 'Esclerodermia', 'Enfermedad autoinmune con endurecimiento de piel y organos', 'M34', 'Engrosamiento y endurecimiento de la piel', 'Inmunosupresores, fisioterapia', 7),
(28, 'Arteritis de celulas gigantes', 'Inflamacion de arterias grandes en cabeza y cuello', 'M31', 'Dolor de cabeza, sensibilidad en cuero cabelludo', 'Corticosteroides a dosis altas', 7),
(29, 'Infeccion urinaria', 'Infeccion bacteriana en las vias urinarias', 'N39', 'Dolor o ardor al orinar, fiebre', 'Antibióticos, hidratación abundante', 8),
(30, 'Insuficiencia renal cronica', 'Perdida progresiva de la funcion renal', 'N18', 'Fatiga, edema, hipertensión', 'Diálisis, control de presión arterial', 8),
(31, 'Calculos renales', 'Formacion de piedras en los ri?ones o vias urinarias', 'N20', 'Dolor lumbar intenso, hematuria', 'Litotricia, hidratación, analgésicos', 8),
(32, 'Sindrome nefrotico', 'Conjunto de sintomas por da?o renal severo', 'N04', 'Edema, proteinuria, orina espumosa', 'Corticoides, control de presión arterial', 8),
(33, 'Endometriosis', 'Crecimiento de tejido endometrial fuera del utero', 'N80', 'Dolor pélvico, menstruaciones dolorosas', 'Analgesia, anticonceptivos hormonales', 9),
(34, 'Cancer de prostata', 'Tumor maligno en la prostata', 'C61', 'Dificultad para orinar, dolor pélvico', 'Cirugía, radioterapia o quimioterapia', 9),
(35, 'Cancer de mama', 'Tumor maligno en tejido mamario', 'C50', 'Masa en mama, cambios en la piel', 'Cirugía, quimioterapia, radioterapia', 9),
(36, 'Disfuncion erectil', 'Incapacidad persistente de lograr o mantener una ereccion', 'N48', 'Dificultad para mantener erección', 'Inhibidores de PDE5, terapia psicológica', 9),
(37, 'Dermatitis atopica', 'Enfermedad inflamatoria cronica de la piel', 'L20', 'Picazón, enrojecimiento, piel seca', 'Cremas emolientes, corticoides tópicos', 10),
(38, 'Psoriasis', 'Enfermedad cronica de la piel con placas escamosas', 'L40', 'Placas rojas con descamación', 'Corticoides tópicos, fototerapia', 10),
(39, 'Acne vulgar', 'Trastorno inflamatorio de foliculos pilosos y glandulas sebaceas', 'L70', 'Pápulas y pústulas faciales', 'Retinoides tópicos, antibióticos', 10),
(40, 'Herpes zoster', 'Infeccion viral de nervios y piel con vesiculas dolorosas', 'B02', 'Vesículas dolorosas, erupción en banda', 'Antivirales, analgésicos', 10),
(41, 'Catarata', 'Opacidad del cristalino que provoca perdida de vision', 'H25', 'Visión borrosa, opacidad del cristalino', 'Cirugía de reemplazo de cristalino', 11),
(42, 'Glaucoma', 'Aumento de presion intraocular que da?a el nervio optico', 'H40', 'Pérdida de visión periférica, dolor ocular', 'Colirios hipotensores, cirugía', 11),
(43, 'Otitis media', 'Infeccion del oido medio frecuente en ni?os', 'H66', 'Dolor de oído, fiebre, secreción', 'Antibióticos, analgésicos', 11),
(44, 'Hipoacusia', 'Perdida parcial o total de la audicion', 'H91', 'Pérdida parcial o total de audición', 'Audífonos, implante coclear según caso', 11),
(45, 'Anemia ferropenica', 'Deficiencia de hierro que reduce produccion de hemoglobina', 'D50', 'Fatiga, palidez, debilidad', 'Suplementos de hierro, dieta rica en hierro', 12),
(46, 'Leucemia mieloide aguda', 'Cancer de celulas sanguineas de progresion rapida', 'C92', 'Fiebre, sangrado, infecciones frecuentes', 'Quimioterapia intensiva', 12),
(47, 'Linfoma de Hodgkin', 'Cancer del sistema linfatico', 'C81', 'Ganglios linfáticos inflamados, fiebre', 'Quimioterapia, radioterapia', 12),
(48, 'Anemia falciforme', 'Trastorno genetico con globulos rojos deformes', 'D57', 'Dolor óseo, anemia, crisis dolorosas', 'Hidratación, analgésicos, transfusiones', 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `enfermedad_origen`
--

CREATE TABLE `enfermedad_origen` (
  `id_enf_ori` int(11) NOT NULL,
  `id_enfermedad` int(11) NOT NULL,
  `id_origen` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `enfermedad_origen`
--

INSERT INTO `enfermedad_origen` (`id_enf_ori`, `id_enfermedad`, `id_origen`) VALUES
(1, 1, 2),
(2, 1, 4),
(3, 1, 5),
(4, 2, 1),
(5, 2, 4),
(6, 2, 5),
(7, 3, 1),
(8, 3, 5),
(9, 4, 1),
(10, 4, 4),
(11, 4, 5),
(12, 5, 2),
(13, 5, 4),
(14, 5, 7),
(15, 6, 2),
(16, 6, 4),
(17, 7, 2),
(18, 7, 4),
(19, 8, 4),
(20, 8, 5),
(21, 9, 4),
(22, 9, 3),
(23, 10, 4),
(24, 10, 3),
(25, 11, 2),
(26, 12, 2),
(27, 13, 1),
(28, 13, 7),
(29, 13, 8),
(30, 14, 1),
(31, 14, 4),
(32, 14, 8),
(33, 15, 1),
(34, 15, 5),
(35, 16, 1),
(36, 16, 5),
(37, 17, 1),
(38, 17, 7),
(39, 18, 1),
(40, 18, 7),
(41, 19, 1),
(42, 19, 7),
(43, 20, 1),
(44, 20, 4),
(45, 21, 7),
(46, 21, 1),
(47, 22, 5),
(48, 23, 1),
(49, 23, 3),
(50, 23, 5),
(51, 24, 4),
(52, 24, 6),
(53, 25, 2),
(54, 26, 7),
(55, 26, 1),
(56, 27, 7),
(57, 27, 1),
(58, 28, 7),
(59, 28, 1),
(60, 29, 2),
(61, 29, 4),
(62, 30, 1),
(63, 30, 5),
(64, 31, 1),
(65, 31, 3),
(66, 31, 4),
(67, 32, 1),
(68, 32, 7),
(69, 33, 1),
(70, 33, 7),
(71, 34, 1),
(72, 34, 4),
(73, 35, 1),
(74, 35, 4),
(75, 36, 4),
(76, 36, 6),
(77, 37, 7),
(78, 37, 4),
(79, 38, 7),
(80, 38, 1),
(81, 39, 4),
(82, 39, 3),
(83, 40, 2),
(84, 40, 4),
(85, 41, 5),
(86, 41, 4),
(87, 42, 1),
(88, 42, 5),
(89, 43, 2),
(90, 44, 1),
(91, 44, 4),
(92, 45, 3),
(93, 45, 1),
(94, 46, 1),
(95, 46, 8),
(96, 47, 1),
(97, 47, 8),
(98, 48, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `id_estado` int(11) NOT NULL,
  `estado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`id_estado`, `estado`) VALUES
(1, 'Activa'),
(2, 'En tratamiento'),
(3, 'Resuelta'),
(4, 'Cronica controlada'),
(5, 'Cronica descontrolada'),
(6, 'Sospechada'),
(7, 'En remision'),
(8, 'Recurrente'),
(9, 'Secuela');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evolucion`
--

CREATE TABLE `evolucion` (
  `id_evolucion` int(11) NOT NULL,
  `tipo_evolucion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evolucion`
--

INSERT INTO `evolucion` (`id_evolucion`, `tipo_evolucion`) VALUES
(1, 'Aguda'),
(2, 'Cronica'),
(3, 'Recurrente'),
(4, 'Subaguda'),
(5, 'Latente'),
(6, 'Remitente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `origen`
--

CREATE TABLE `origen` (
  `id_origen` int(11) NOT NULL,
  `tipo_origen` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `origen`
--

INSERT INTO `origen` (`id_origen`, `tipo_origen`) VALUES
(1, 'Genetica'),
(2, 'Infecciosa'),
(3, 'Nutricional'),
(4, 'Ambiental'),
(5, 'Degenerativa'),
(6, 'Traumatica'),
(7, 'Autoinmune'),
(8, 'Idiopatica');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `doc` int(12) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `sexo` varchar(20) NOT NULL,
  `telefono` varchar(250) NOT NULL,
  `direccion` varchar(250) NOT NULL,
  `email` varchar(150) NOT NULL,
  `foto` varchar(100) NOT NULL,
  `contrasena` varchar(500) NOT NULL,
  `fech_naci` date NOT NULL,
  `fech_registro` date NOT NULL DEFAULT current_timestamp(),
  `id_rol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`doc`, `nombre`, `sexo`, `telefono`, `direccion`, `email`, `foto`, `contrasena`, `fech_naci`, `fech_registro`, `id_rol`) VALUES
(111, 'pedro pablo', 'Masculino', '3112', 'calle 14 # 2-42', 'pepito@gmeil.com', 'controller/image/fotos/68c8cb7c5a62d_icono_mascotas.png', '$2y$10$AR8TT..arWPwvcKjpRjnLODoIJ7cgw4y8A7d0bADkJN/WhChxZjPK', '2025-09-05', '2025-09-15', 2),
(1111, 'dierna', 'Masculino', '4444', 'calle 14 # 2-42', 'pepito@gmeil.com', 'controller/image/fotos/68c8cc3387664_icono_mascotas.png', '$2y$10$wuHc7mRCmzhMIrKhwiVR8OlQqjczwJ1nvoAmsOSwGqh9h4LvE16ki', '2025-09-05', '2025-09-15', 2),
(93285269, 'eduardeat', 'masculino', '111234', 'calle 14 # 2-42', 'pepito@gmeil.com', 'controller/image/fotos/68c839379f2d9_icono_mascotas.png', '$2y$10$3yvdwDm71hK5TSZkYZNDauBgfckd8xvSsDq7wqVt.4Ca1xfNkZJva', '2025-09-11', '2025-09-15', 2),
(1104698901, 'Jose Luis', 'Masculino', '3118623', 'carrera 50 143 - 39', 'jose@gmail.com', 'controller/image/fotos/68c78c84ab6f7_medicamento.png', '$2y$10$e84u9AmEApe8vlDatNjdMuCcjOwaLpsx1t2ebAILzI2ZIX0ZWAhki', '2006-09-14', '2025-09-14', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente_enfermedad`
--

CREATE TABLE `paciente_enfermedad` (
  `id_pac_enf` int(11) NOT NULL,
  `doc_paciente` int(11) NOT NULL,
  `id_enfermedad` int(11) NOT NULL,
  `id_propagacion` int(11) NOT NULL,
  `id_enf_ori` int(11) NOT NULL,
  `id_evolucion` int(11) NOT NULL,
  `id_severidad` int(11) NOT NULL,
  `fecha_diag` date NOT NULL,
  `id_estado` int(11) NOT NULL,
  `observaciones` varchar(500) NOT NULL,
  `fech_registro` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `paciente_enfermedad`
--

INSERT INTO `paciente_enfermedad` (`id_pac_enf`, `doc_paciente`, `id_enfermedad`, `id_propagacion`, `id_enf_ori`, `id_evolucion`, `id_severidad`, `fecha_diag`, `id_estado`, `observaciones`, `fech_registro`) VALUES
(2, 1104698901, 3, 2, 8, 2, 2, '2025-09-12', 3, 'hola', '2025-09-15'),
(3, 1111, 1, 2, 1, 2, 2, '2025-09-04', 3, 'Mantener Reposo', '2025-09-15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `propagacion`
--

CREATE TABLE `propagacion` (
  `id_propagacion` int(11) NOT NULL,
  `tipo_propagacion` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `propagacion`
--

INSERT INTO `propagacion` (`id_propagacion`, `tipo_propagacion`) VALUES
(1, 'Contagiosa'),
(2, 'No contagiosa'),
(3, 'Vectorial'),
(4, 'Alimentaria'),
(5, 'Agua Contaminada'),
(6, 'Vertical'),
(7, 'Zoonótica'),
(8, 'Sexual');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `rol`) VALUES
(1, 'Administrador'),
(2, 'Paciente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `severidad`
--

CREATE TABLE `severidad` (
  `id_severidad` int(11) NOT NULL,
  `severidad` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `severidad`
--

INSERT INTO `severidad` (`id_severidad`, `severidad`) VALUES
(1, 'Leve'),
(2, 'Moderada'),
(3, 'Grave'),
(4, 'Cronica'),
(5, 'Mortal');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sistema_afectado`
--

CREATE TABLE `sistema_afectado` (
  `id_sis_afec` int(11) NOT NULL,
  `sistema_afec` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sistema_afectado`
--

INSERT INTO `sistema_afectado` (`id_sis_afec`, `sistema_afec`) VALUES
(1, 'Cardiovascular'),
(2, 'Respiratorio'),
(3, 'Digestivo'),
(4, 'Nervioso'),
(5, 'Endocrino'),
(6, 'Musculoesqueletico'),
(7, 'Inmunologico / Linfatico'),
(8, 'Urinario / Renal'),
(9, 'Reproductor'),
(10, 'Tegumentario / Piel'),
(11, 'Sensorial'),
(12, 'Hematologico');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `enfermedad`
--
ALTER TABLE `enfermedad`
  ADD PRIMARY KEY (`id_enfermedad`),
  ADD KEY `id_sis_afec` (`id_sis_afec`);

--
-- Indices de la tabla `enfermedad_origen`
--
ALTER TABLE `enfermedad_origen`
  ADD PRIMARY KEY (`id_enf_ori`),
  ADD KEY `id_enfermedad` (`id_enfermedad`),
  ADD KEY `id_origen` (`id_origen`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`id_estado`);

--
-- Indices de la tabla `evolucion`
--
ALTER TABLE `evolucion`
  ADD PRIMARY KEY (`id_evolucion`);

--
-- Indices de la tabla `origen`
--
ALTER TABLE `origen`
  ADD PRIMARY KEY (`id_origen`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`doc`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `paciente_enfermedad`
--
ALTER TABLE `paciente_enfermedad`
  ADD PRIMARY KEY (`id_pac_enf`),
  ADD KEY `id_enfermedad` (`id_enfermedad`),
  ADD KEY `doc_paciente` (`doc_paciente`),
  ADD KEY `id_enf_ori` (`id_enf_ori`),
  ADD KEY `id_estado` (`id_estado`),
  ADD KEY `id_evolucion` (`id_evolucion`),
  ADD KEY `id_propagacion` (`id_propagacion`),
  ADD KEY `id_severidad` (`id_severidad`);

--
-- Indices de la tabla `propagacion`
--
ALTER TABLE `propagacion`
  ADD PRIMARY KEY (`id_propagacion`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `severidad`
--
ALTER TABLE `severidad`
  ADD PRIMARY KEY (`id_severidad`);

--
-- Indices de la tabla `sistema_afectado`
--
ALTER TABLE `sistema_afectado`
  ADD PRIMARY KEY (`id_sis_afec`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `enfermedad`
--
ALTER TABLE `enfermedad`
  MODIFY `id_enfermedad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT de la tabla `enfermedad_origen`
--
ALTER TABLE `enfermedad_origen`
  MODIFY `id_enf_ori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `id_estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `evolucion`
--
ALTER TABLE `evolucion`
  MODIFY `id_evolucion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2223;

--
-- AUTO_INCREMENT de la tabla `origen`
--
ALTER TABLE `origen`
  MODIFY `id_origen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `doc` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1104698902;

--
-- AUTO_INCREMENT de la tabla `paciente_enfermedad`
--
ALTER TABLE `paciente_enfermedad`
  MODIFY `id_pac_enf` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `propagacion`
--
ALTER TABLE `propagacion`
  MODIFY `id_propagacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `severidad`
--
ALTER TABLE `severidad`
  MODIFY `id_severidad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `sistema_afectado`
--
ALTER TABLE `sistema_afectado`
  MODIFY `id_sis_afec` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `enfermedad`
--
ALTER TABLE `enfermedad`
  ADD CONSTRAINT `enfermedad_ibfk_1` FOREIGN KEY (`id_sis_afec`) REFERENCES `sistema_afectado` (`id_sis_afec`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `enfermedad_origen`
--
ALTER TABLE `enfermedad_origen`
  ADD CONSTRAINT `enfermedad_origen_ibfk_1` FOREIGN KEY (`id_enfermedad`) REFERENCES `enfermedad` (`id_enfermedad`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `enfermedad_origen_ibfk_2` FOREIGN KEY (`id_origen`) REFERENCES `origen` (`id_origen`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD CONSTRAINT `pacientes_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `paciente_enfermedad`
--
ALTER TABLE `paciente_enfermedad`
  ADD CONSTRAINT `paciente_enfermedad_ibfk_1` FOREIGN KEY (`id_enfermedad`) REFERENCES `enfermedad` (`id_enfermedad`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `paciente_enfermedad_ibfk_2` FOREIGN KEY (`doc_paciente`) REFERENCES `pacientes` (`doc`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `paciente_enfermedad_ibfk_3` FOREIGN KEY (`id_enf_ori`) REFERENCES `enfermedad_origen` (`id_enf_ori`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `paciente_enfermedad_ibfk_4` FOREIGN KEY (`id_estado`) REFERENCES `estado` (`id_estado`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `paciente_enfermedad_ibfk_5` FOREIGN KEY (`id_evolucion`) REFERENCES `evolucion` (`id_evolucion`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `paciente_enfermedad_ibfk_6` FOREIGN KEY (`id_propagacion`) REFERENCES `propagacion` (`id_propagacion`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `paciente_enfermedad_ibfk_7` FOREIGN KEY (`id_severidad`) REFERENCES `severidad` (`id_severidad`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
