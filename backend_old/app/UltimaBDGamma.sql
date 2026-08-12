# phpMyAdmin SQL Dump
# version 2.5.3-rc2
# http://www.phpmyadmin.net
#
# Servidor: localhost
# Tiempo de generación: 15-11-2003 a las 00:59:33
# Versión del servidor: 3.23.47
# Versión de PHP: 4.1.1
# 
# Base de datos : `GAMMA`
# 

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_Causas`
#

USE gamma 

-- DROP TABLE IF EXISTS `CAU_Causas`;
CREATE TABLE `CAU_Causas` (
  `idCausa` int(11) NOT NULL default '0',
  `idExpediente` int(11) NOT NULL default '0',
  `etapaCausa` int(11) NOT NULL default '0',
  `refCausaExtraj` int(11) NOT NULL default '0',
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `Observacion` varchar(100) NOT NULL default '',
  `idFuero` int(11) NOT NULL default '0',
  `idTema` int(11) NOT NULL default '0',
  `sitCliente` int(11) NOT NULL default '0',
  `tipoProceso` int(11) NOT NULL default '0',
  UNIQUE KEY `idCausa` (`idCausa`)
) TYPE=InnoDB COMMENT='tabla de Causas';

#
# Volcar la base de datos para la tabla `CAU_Causas`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_Convenios`
#

-- DROP TABLE IF EXISTS `CAU_Convenios`;
CREATE TABLE `CAU_Convenios` (
  `idConvenio` int(11) NOT NULL default '0',
  `idCliente` int(11) NOT NULL default '0',
  `idExpediente` int(11) NOT NULL default '0',
  `idCausa` int(11) NOT NULL default '0',
  `fecAlta` date NOT NULL default '0000-00-00',
  `tipoPago` int(11) NOT NULL default '0',
  `observacion` varchar(100) NOT NULL default '',
  `fecAltaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `userUmod` int(11) NOT NULL default '0',
  UNIQUE KEY `idConvenio` (`idConvenio`)
) TYPE=InnoDB COMMENT='tabla de convenios';

#
# Volcar la base de datos para la tabla `CAU_Convenios`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_EtapasCausa`
#

-- DROP TABLE IF EXISTS `CAU_EtapasCausa`;
CREATE TABLE `CAU_EtapasCausa` (
  `etapaCausa` int(11) NOT NULL default '0',
  `Descripcion` varchar(15) NOT NULL default '',
  UNIQUE KEY `etapaCausa` (`etapaCausa`)
) TYPE=InnoDB COMMENT='Tabla Descriptora de etapas de una causa';

#
# Volcar la base de datos para la tabla `CAU_EtapasCausa`
#

INSERT INTO `CAU_EtapasCausa` (`etapaCausa`, `Descripcion`) VALUES (1, 'Extrajudicial'),
(2, 'Judicial');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_Fueros`
#

-- DROP TABLE IF EXISTS `CAU_Fueros`;
CREATE TABLE `CAU_Fueros` (
  `idFuero` int(11) NOT NULL default '0',
  `Descripcion` varchar(26) NOT NULL default '',
  UNIQUE KEY `idFuero` (`idFuero`)
) TYPE=InnoDB COMMENT='Tabla descriptora de Fueros';

#
# Volcar la base de datos para la tabla `CAU_Fueros`
#

INSERT INTO `CAU_Fueros` (`idFuero`, `Descripcion`) VALUES (1, 'Civil'),
(2, 'Comercial'),
(3, 'Laboral'),
(4, 'Contencioso Administrativo'),
(5, 'Penal');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_TemasFuero`
#

-- DROP TABLE IF EXISTS `CAU_TemasFuero`;
CREATE TABLE `CAU_TemasFuero` (
  `idFuero` int(11) NOT NULL default '0',
  `idTema` int(11) NOT NULL default '0',
  `descripcion` varchar(30) NOT NULL default '',
  `detalle` varchar(100) default NULL,
  PRIMARY KEY  (`idTema`,`idFuero`)
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `CAU_TemasFuero`
#

INSERT INTO `CAU_TemasFuero` (`idFuero`, `idTema`, `descripcion`, `detalle`) VALUES (1, 1, 'Familia', 'Adopción - Divorcio - Tenencia - Alimentos -'),
(2, 1, 'Daños y Perjuicios', 'a la propiedad - acc.peatonales - acc.Transito -'),
(3, 1, 'Concurso', 'Concordato - Quiebra'),
(4, 1, 'Mediacion', NULL),
(1, 2, 'Sociedades y Contratos', NULL),
(2, 2, 'Inscripcion de sociedades', 'Contratos Sociales'),
(1, 3, 'Despidos', 'Despidos sin causa'),
(2, 3, 'Accidentes Laborales', NULL),
(1, 4, 'Tribunal Penal Ordinario', 'Penal Economico - Correccional'),
(1, 5, 'Sucesiones', NULL);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_TipoTestigo`
#

-- DROP TABLE IF EXISTS `CAU_TipoTestigo`;
CREATE TABLE `CAU_TipoTestigo` (
  `tipoTestigo` int(11) NOT NULL default '0',
  `Descripcion` varchar(20) NOT NULL default '',
  UNIQUE KEY `tipoTestigo` (`tipoTestigo`)
) TYPE=InnoDB COMMENT='Tabla descriptora de tipo de testigo';

#
# Volcar la base de datos para la tabla `CAU_TipoTestigo`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CAU_TiposProceso`
#

-- DROP TABLE IF EXISTS `CAU_TiposProceso`;
CREATE TABLE `CAU_TiposProceso` (
  `TipoProceso` int(11) NOT NULL default '0',
  `Descripcion` varchar(15) NOT NULL default '',
  `plazoMax` int(11) NOT NULL default '0',
  PRIMARY KEY  (`TipoProceso`),
  UNIQUE KEY `PkTProceso` (`TipoProceso`)
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `CAU_TiposProceso`
#

INSERT INTO `CAU_TiposProceso` (`TipoProceso`, `Descripcion`, `plazoMax`) VALUES (1, 'Ordinario', 0),
(2, 'Ejecutivo', 0),
(3, 'Sumario', 0),
(4, 'Sumarisimo', 0),
(5, 'Voluntario', 0);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Categoria`
#

-- DROP TABLE IF EXISTS `CLI_Categoria`;
CREATE TABLE `CLI_Categoria` (
  `Indice` int(11) NOT NULL default '0',
  `Nombre` varchar(20) NOT NULL default '',
  `Precede` int(11) NOT NULL default '0',
  UNIQUE KEY `tipoCliente` (`Indice`)
) TYPE=InnoDB COMMENT='Tabla descriptora de tipo de clietnes';

#
# Volcar la base de datos para la tabla `CLI_Categoria`
#

INSERT INTO `CLI_Categoria` (`Indice`, `Nombre`, `Precede`) VALUES (1, 'Cliente', 1),
(2, 'Oponente', 2);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Clientes`
#

-- DROP TABLE IF EXISTS `CLI_Clientes`;
CREATE TABLE `CLI_Clientes` (
  `idCliente` int(11) NOT NULL default '0',
  `ApyNom` varchar(60) NOT NULL default '',
  `categoria` int(11) NOT NULL default '0',
  `tipoDoc` varchar(4) NOT NULL default '',
  `nroDoc` int(11) NOT NULL default '0',
  `nacionalidad` varchar(15) NOT NULL default '',
  `estaCivil` char(2) NOT NULL default '',
  `domicilio` varchar(30) default NULL,
  `localidad` varchar(20) default NULL,
  `codPostal` varchar(10) default NULL,
  `provincia` int(11) default NULL,
  `telParticular` varchar(12) default NULL,
  `telAdicional` varchar(12) default NULL,
  `fecNacimiento` date default NULL,
  `email` varchar(50) default NULL,
  `observacion` varchar(100) default NULL,
  `idEmpresa` int(11) default '0',
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `acceso` varchar(20) NOT NULL default 'libre',
  UNIQUE KEY `idCliente` (`idCliente`)
) TYPE=InnoDB COMMENT='Tabla de Clientes';

#
# Volcar la base de datos para la tabla `CLI_Clientes`
#

INSERT INTO `CLI_Clientes` (`idCliente`, `ApyNom`, `categoria`, `tipoDoc`, `nroDoc`, `nacionalidad`, `estaCivil`, `domicilio`, `localidad`, `codPostal`, `provincia`, `telParticular`, `telAdicional`, `fecNacimiento`, `email`, `observacion`, `idEmpresa`, `fecAlta`, `fecUmod`, `usrAlta`, `usrUmod`, `acceso`) VALUES (1, 'ALSOGARAY,JULIA EMILIA URTADO', 1, 'DNI', 12456657, 'ARG', '4', 'LIBERTADOR 1542 6º E', 'CAPITAL FEDERAL', '5253', 1, '45628535', '45253233', '1943-12-06', 'alsogaray@roba.com.ar', 'LLAMAR EN CUALQUIER MOMENTO...NO TRABAJA NUNCA...', 0, 20031101180753, 20031101180753, 3, 3, 'libre'),
(2, 'ARCOR S.A.,MARSICH MARIANO IDIONISIO', 1, 'DNI', 12354658, 'ARG', '1', 'PANAMERICANA 6532', 'PILAR', '4525', 1, '4448', '55638965', '1946-05-03', 'marsich@arcor.com.ar', 'LLAMAR LUEGO DE LAS 10HS.', 1, 20031113214941, 20031113214941, 3, 3, 'libre'),
(3, 'MARTINEZ,STELLA MARIS DEL PINO', 2, 'DNI', 10563895, 'ARG', '1', 'CALLAO 1250 7º E', 'CAPITAL FEDERAL', '1023', 1, '48148585', '48148555', '1945-03-03', 'martinez@stallaMaris.com.ar', 'NULL', 0, 20031101181015, 20031101181015, 3, 3, 'libre');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Creditos`
#

-- DROP TABLE IF EXISTS `CLI_Creditos`;
CREATE TABLE `CLI_Creditos` (
  `idCredito` int(11) NOT NULL default '0',
  `idConvenio` int(11) NOT NULL default '0',
  `FechaAlta` date NOT NULL default '0000-00-00',
  `cuotaValor` int(11) NOT NULL default '0',
  `cuotaCant` int(11) NOT NULL default '0',
  `importe` decimal(10,0) NOT NULL default '0',
  `factRecibo` text NOT NULL,
  `observacion` varchar(100) NOT NULL default '',
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  UNIQUE KEY `idCredito` (`idCredito`)
) TYPE=InnoDB COMMENT='Tabla descriptora de credito otorgados';

#
# Volcar la base de datos para la tabla `CLI_Creditos`
#

INSERT INTO `CLI_Creditos` (`idCredito`, `idConvenio`, `FechaAlta`, `cuotaValor`, `cuotaCant`, `importe`, `factRecibo`, `observacion`, `fecAlta`, `fecUmod`, `usrAlta`, `usrUmod`) VALUES (1, 1, '2003-02-01', 0, 4, '12500', 'A 0001-2001', 'PAGA CUANDO TERMINA UNA LICITACION CON EL DEL LIBRERIA PARA EL ESTADO', 20031101182853, 20031101182853, 3, 3),
(2, 1, '2003-03-01', 850, 1, '0', 'A 0002-50', 'NULL', 20031115001554, 20031115001554, 3, 3);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Cuotas`
#

-- DROP TABLE IF EXISTS `CLI_Cuotas`;
CREATE TABLE `CLI_Cuotas` (
  `idCredito` int(11) NOT NULL default '0',
  `nroCuota` int(11) NOT NULL default '0',
  `FecCobro` date NOT NULL default '0000-00-00',
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` double NOT NULL default '0',
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  UNIQUE KEY `PkCuotas` (`idCredito`,`nroCuota`)
) TYPE=InnoDB COMMENT='Tabla de cuotas';

#
# Volcar la base de datos para la tabla `CLI_Cuotas`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Documentos`
#

-- DROP TABLE IF EXISTS `CLI_Documentos`;
CREATE TABLE `CLI_Documentos` (
  `idTipoDoc` varchar(4) NOT NULL default '',
  `Descripcion` varchar(30) NOT NULL default '',
  UNIQUE KEY `idTipoDoc` (`idTipoDoc`)
) TYPE=InnoDB COMMENT='Tabla descriptora de tipos de documentos';

#
# Volcar la base de datos para la tabla `CLI_Documentos`
#

INSERT INTO `CLI_Documentos` (`idTipoDoc`, `Descripcion`) VALUES ('CIDF', 'Cedula Identidad Federal'),
('DNI', 'Doc.Nacional Identidad'),
('LENR', 'Libreta de Enrolamiento'),
('LCIV', 'Libreta Civica'),
('PASA', 'Pasaporte');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Empresas`
#

-- DROP TABLE IF EXISTS `CLI_Empresas`;
CREATE TABLE `CLI_Empresas` (
  `idEmpresa` int(11) NOT NULL default '0',
  `tipo` int(11) NOT NULL default '0',
  `razonSocial` varchar(60) NOT NULL default '',
  `domicilio` varchar(30) NOT NULL default '',
  `localidad` varchar(20) NOT NULL default '',
  `codPostal` varchar(10) NOT NULL default '',
  `provincia` int(11) NOT NULL default '0',
  `telParticular` varchar(10) NOT NULL default '',
  `telAdicional` varchar(10) NOT NULL default '',
  `email` varchar(50) NOT NULL default '',
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `web` varchar(50) NOT NULL default '',
  UNIQUE KEY `idEmpresa` (`idEmpresa`)
) TYPE=InnoDB COMMENT='Tabla de empresas CLientes';

#
# Volcar la base de datos para la tabla `CLI_Empresas`
#

INSERT INTO `CLI_Empresas` (`idEmpresa`, `tipo`, `razonSocial`, `domicilio`, `localidad`, `codPostal`, `provincia`, `telParticular`, `telAdicional`, `email`, `fecAlta`, `fecUmod`, `usrAlta`, `usrUmod`, `web`) VALUES (1, 6, 'ACE SEGUROS S.A.', 'AV.L.N.ALEM 855 P.19', 'Capital Federal', '1001', 1, '41144000', '0', 'aceseguros@ace-ina.com', 20030601203930, 20030601203930, 3, 3, 'http://www.acelimited.com'),
(2, 6, 'JUNCAL COMPAÑIA DE  AUTOS S.A.', 'LAVALLE 381 P.3', 'Capital Federal', '1047', 1, '43123042', '', 'juncal@ciaautos.com.ar	', 20030913142022, 20030913142022, 3, 3, ''),
(3, 6, 'MAPFRE ARGENTINA SEGUROS S.A.', 'LAVALLE 348 P.3', 'Capital Federal', '1047', 1, '43206700', '43206762', '', 20030601203930, 20030601203930, 3, 3, 'http://www.mapfre.com.ar'),
(4, 6, 'CAJA DE AHORRO Y SEGURO S.A.', 'FITZ ROY 957	', 'Capital Federal', '1414', 1, '48578118', '48578001', '', 20031025101107, 20031025101107, 3, 3, ''),
(5, 6, 'BOSTON COMPAÑIA ARGENTINA DE S', 'SUIPACHA 268 P.3,4 Y 10', 'Capital Federal', '1008', 1, '43245555', '43245556', 'bostonseguros@boston.com.ar', 20030601203930, 20030601203930, 3, 3, 'http://www.boston.com.ar'),
(6, 4, 'BANCO COMAFI S.A.', 'AV.PTE.R.SAENZ PEÑA 660', 'Capital Federal', '1035', 1, '43285555', '43289068', 'comafi@comafi.com.ar', 20031025100716, 20031025100716, 3, 3, ''),
(7, 4, 'BANCO DE LA NACION ARGENTINA', 'BME.MITRE 326	', 'Capital Federal', '1036', 1, '43476000', '43476000', 'telemarketing@bna.com.ar', 20031025101034, 20031025101034, 3, 3, ''),
(8, 4, 'BANCO DE LA PROVINCIA DE BSAS', 'SAN MARTIN 137	', 'Capital Federal', '1004', 1, '43470000', '43470000', '', 20031025100704, 20031025100704, 3, 3, ''),
(9, 4, 'BANCO HIPOTECARIO S.A.', 'RECONQUISTA 151', 'Capital Federal', '1003', 1, '43475000', '43477000', '', 20030913135031, 20030913135031, 3, 3, ''),
(10, 4, 'BANCO SUDAMERIS ARGENTINA S.A.', 'TTE.GRAL.J.D.PERON 500', 'Capital Federal', '1038', 1, '43235000', '43312793', 'publicidad@sudameris.com.ar', 20030601203930, 20030601203930, 3, 3, 'http://www.sudameris.com.ar'),
(11, 4, 'DEUTSCHE BANK S.A.', 'TUCUMAN 1 P.13 Y 14	', 'Capital Federal', '1049', 1, '45902800', '45902882', '', 20030601203930, 20030601203930, 3, 3, 'http://www.db.com'),
(12, 4, 'HSBC BANK ARGENTINA S.A.', 'AV.DE MAYO 701	', 'Capital Federal', '1084', 1, '43443333', '43443333', '', 20030601203930, 20030601203930, 3, 3, 'http://www.hsbc.com.ar'),
(13, 4, 'BANCO SOCIETE GENERALE S.A.', 'RECONQUISTA 330	', 'Capital Federal', '1003', 1, '43248000', '43248080', 'webmaster@bsg.com.ar', 20030601203930, 20030601203930, 3, 3, 'http://www.portalsociete.com'),
(14, 4, 'BANCO DE LA CIUDAD DE BUENOS A', 'FLORIDA 302 		', 'Capital Federal', '1005', 1, '43298600', '43298771', '', 20030601203930, 20030601203930, 3, 3, 'http://www.bancociudad.com.ar'),
(15, 4, 'BANCA NAZIONALE DEL LAVORO S.A', 'FLORIDA 40		', 'Capital Federal', '1005', 1, '43234400', '43234666', '', 20030601203930, 20030601203930, 3, 3, 'http://www.bnl.com.ar'),
(16, 3, 'ARAUCA BIT AFJP SA', 'AV.L.N.ALEM 1050  P.11	', 'Capital Federal', '1001', 1, '43139979', '43139979', 'webmaster.arauca@osde.com.ar', 20030913133319, 20030913133319, 3, 3, 'http://www.osde.com.ar'),
(17, 3, 'CONSOLIDAR AFJP S.A.', 'AV.INDEPENDENCIA 169		', 'Capital Federal', '1099', 1, '43481200', '43481200', 'consolidar@com.ar', 20030913135616, 20030913135616, 3, 3, 'http://www.consolidar.com.ar'),
(18, 3, 'FUTURA AFJP S.A.', 'AV. CORRIENTES 1982	', 'Capital Federal', '1045', 1, '49543400', '49543400', 'info@futura.com.ar', 20030913133518, 20030913133518, 3, 3, 'http://www.futura.com.ar'),
(19, 3, 'MAXIMA S.A. AFJP', 'CHACABUCO 151	', 'Capital Federal', '1069', 1, '43404700', '43404700', 'maxima@com.ar', 20030913134238, 20030913134238, 3, 3, 'http://www.maxima.com.ar'),
(20, 3, 'NACION AFJP S.A.', 'SAN MARTIN 913	', 'Capital Federal', '1004', 1, '45102000', '45102080', 'servicios@nacion-afjp.com.ar', 20031025100436, 20031025100436, 3, 3, 'http://www.nacion-afjp.com.ar'),
(21, 3, 'ORIGENES AFJP S.A.', 'AV.PASEO COLON 357	', 'Capital Federal', '1063', 1, '43403600', '43340303', 'vivi@origenes.com.ar', 20031025094859, 20031025094859, 3, 3, 'http://www.origenes.com.ar'),
(22, 3, 'SIEMBRA AFJP S.A.', 'AV.DE MAYO 654	', 'Capital Federal', '1084', 1, '43408888', '43444546', '', 20031025094914, 20031025094914, 3, 3, 'http://www.siembra.com.ar'),
(23, 0, 'ASEGURADORA DE RIESGOS DE TRAB', 'TTE.GRAL.J.D.PERON 2093', 'Capital Federal', '1040', 1, '49527979', '49540322', 'interaccion@interaccion.com.ar', 20031025101028, 20031025101028, 3, 3, ''),
(24, 0, 'ASOCIART S.A. ASEGURADORA DE R', 'AV.LEANDRO N.ALEM 621', 'Capital Federal', '1001', 1, '43177400', '43177400', 'informacion@asociart.com.ar', 20031025094921, 20031025094921, 3, 3, ''),
(25, 0, 'BOSTON COMPAÑIA ARGENTINA DE S', 'SUIPACHA 268 P.3, P.4 Y P.10', 'Capital Federal', '1008', 1, '43245555', '43245556', 'bostonseguros@boston.com.ar', 20031025100427, 20031025100427, 3, 3, ''),
(26, 0, 'COMPAÑIA ARGENTINA DE SEGUROS', 'FLORIDA 556 P.B. (AL FONDO)	', 'Capital Federal', '1005', 1, '43221100', '43259015', 'seguros@victoria.com.ar', 20030601203930, 20030601203930, 3, 3, 'http://www.victoria.com.ar'),
(27, 0, 'LA CAJA A.R.T. S.A.', 'FITZ ROY 957 E.P. 	', 'Capital Federal', '1414', 1, '48578118', '48578441', 'clientesart@lacaja.com.ar', 20030913134250, 20030913134250, 3, 3, ''),
(28, 0, 'HSBC LA BUENOS AIRES COMPAÑIA', 'AV. DE MAYO 701		', 'Capital Federal', '1084', 1, '43485600', '43340860', '', 20030913135733, 20030913135733, 3, 3, ''),
(29, 0, 'PROVINCIA A.R.T. S.A.', 'CARLOS PELLEGRINI 91 P1	', 'Capital Federal', '1009', 1, '48192800', '48192888', 'info@provart.com', 20031025094907, 20031025094907, 3, 3, ''),
(30, 0, 'QBE ASEGURADORA DE RIESGOS DEL', 'BOUCHARD 547 P.20		', 'Capital Federal', '1106', 1, '52815900', '52815999', 'Info@qbe.com.ar', 20030601203930, 20030601203930, 3, 3, 'http://www.qbe.com.ar'),
(31, 0, 'RESPONSABILIDAD PATRONAL A.R.T', 'MORENO 794 P.5		', 'Capital Federal', '1091', 1, '43427374', '43427374', 'informes@rpart.com.ar', 20031025004534, 20031025004534, 3, 3, ''),
(32, 2, 'AMERICAN EXPRESS ARGENTINA S.A', 'AV.CORDOBA 972		', 'Capital Federal', '1054', 1, '43103000', '43120713', 'american@express.com.ar', 20030913141255, 20030913141255, 3, 3, ''),
(33, 2, 'ARGENCARD S.A. (MASTERCARD)', 'PERU 143			', 'Capital Federal', '1067', 1, '43409800', '43406688', '', 20030913141309, 20030913141309, 3, 3, ''),
(34, 2, 'BANELCO S.A.', 'MEXICO 444			', 'Capital Federal', '1097', 1, '43455678', '43455678', '', 20031025101103, 20031025101103, 3, 3, ''),
(35, 2, 'VISA ARGENTINA S.A.', 'AV. CORRIENTES 1437		', 'Capital Federal', '1042', 1, '43793300', '43793300', 'visahome@visa.com.ar', 20030601203930, 20030601203930, 3, 3, 'http://www.visa.com.ar'),
(36, 2, 'RED LINK S.A.', 'SUIPACHA 815 P.1, 2 , 3, 4 Y 1', 'Capital Federal', '1008', 1, '43171400', '43171498', '', 20030601203930, 20030601203930, 3, 3, 'http://www.redlink.com.ar'),
(37, 2, 'DINERS CLUB ARGENTINA S.A.', 'PRIDILIANO PUEYRREDON 2989	', 'Martinez	', '1640', 1, '47082484', '47216821', '', 20030913142104, 20030913142104, 3, 3, ''),
(38, 1, 'SUP. POLICIA CIENTIFICA', 'AZOPARDO 670 P.3		', 'Capital Federal', '1107', 1, '43467023', '43467000', '', 20030601203930, 20030601203930, 3, 3, ''),
(39, 1, 'SUP. DE BIENESTAR', 'AV.INDEPENDENCIA 353 P.11	', 'Capital Federal', '1093', 1, '43610190', '0', '', 20030601203930, 20030601203930, 3, 3, ''),
(40, 1, 'SUP DE ASESORIA', 'MORENO 1550 P.2 OFISCALIA206	', 'Capital Federal', '1093', 1, '43705940', '', '', 20031025101057, 20031025101057, 3, 3, ''),
(41, 6, 'LA NUEVA BS.AS.', 'COCHABAMBA', 'CAPITAL', '1023', 2, '45216032', '', 'lanue@nose.com.ar', 20030913142133, 20030913142133, 3, 3, ''),
(42, 3, 'XCXZC', 'XZCXZC', 'NULL', 'NULL', 0, 'NULL', 'NULL', 'NULL', 20030830135716, 20030830135716, 3, 3, 'NULL'),
(44, 7, 'CÁM.NAC.deApel. En lo Civil', 'Lavalle12208°Piso', 'Capital Federal', '1048', 1, '48916003', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(43, 7, 'CÁM.NAC.deApel.enloCriminalyCo', 'Viamonte1147/53/554°Piso', 'Capital Federal', '1055', 1, '43704900', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(57, 7, 'CÁM.NAC.deApel.enloCriminalyCo', 'Viamonte1147/53/554°Piso', 'Capital Federal', '1055', 1, '43704900', '', '', 20031025100944, 20031025100944, 3, 3, ''),
(45, 7, 'CÁM.NAC.deApel. En lo Civily C', 'Talcahuano550P.B.', 'Capital Federal', '1013', 1, '48916004', '', '', 20031025101052, 20031025101052, 3, 3, ''),
(46, 7, 'CÁM.NAC.deApel. en lo,COMERCIA', 'Av.R.SáenzPeña12114°Piso', 'Capital Federal', '1035', 1, '48916005', '', '', 20030913141057, 20030913141057, 3, 3, ''),
(47, 7, 'CÁM.NAC.deCASACIÓNPENAL', 'Av.ComodoroPy20021°Piso', 'Capital Federal', '1104', 1, '48916006', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(48, 7, 'JUST.NAC.1°Inst. En lo Civil', 'Lavalle12204°Piso', 'Capital Federal', '1048', 1, '48916011', '', '', 20030913141322, 20030913141322, 3, 3, ''),
(49, 7, 'JUST.dePAZ:DPTO.JUDICIALSANMIG', 'Belgrano158', 'Buenos Aires', '1663', 1, '434027', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(50, 7, 'JUZ.FED.de 1° INST. de Paraná', '25deMayo256Paraná,EntreRíos', 'ENTRE RIOS', '3100', 1, '4312467', '', '', 20030913141104, 20030913141104, 3, 3, ''),
(51, 7, 'JUZ.FED.de 1° INST. de Santa R', 'BoulevarJulioApel.Roca153LaPam', 'LA PAMPA', '6300', 1, '433173', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(52, 7, 'TRIB.ORAL de MENORES de la CAP', 'ComodoroPy20027°Piso', 'Capital \nFederal', '1104', 1, '433458', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(53, 7, 'TRIB.ORAL en lo CRIMINAL de la', 'Lavalle11717°Piso', 'Capital Federal', '1048', 1, '433458', '', '', 20030913142112, 20030913142112, 3, 3, ''),
(54, 5, 'Fiscalía Ante J. N. en lo Crim', 'Comodoro Py 2002', 'Capital \nFederal', '1104', 1, '43142930', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(55, 5, 'Fiscalía Ante J. Nac. Crim. De', 'Cerrito 536 10° Piso', 'Capital \nFederal', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(56, 5, 'Fiscalía Ante Trib. Fed. Cont.', 'Cerrito 536 10° Piso', 'Capital Federal', '1104', 1, '43827773', '', '', 20030913141316, 20030913141316, 3, 3, ''),
(64, 5, 'Fiscalía Ante Trib. Oral en', 'Av.R.S.Peña 1190 Piso 4º', 'Capital Federal', '1104', 1, '43827773', '', '', 20031025101046, 20031025101046, 3, 3, ''),
(58, 5, 'Fiscalía en lo Cont. Adm. y Tr', 'Combate de los Pozos 155 3°', 'Capital Federal', '1104', 1, '43827773', '', '', 20030913140516, 20030913140516, 3, 3, ''),
(59, 5, 'Fiscalía en lo Cont.Adm.yTrib.', 'Combate de los Pozos 155 3°', 'Capital Federal', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(60, 5, 'Fiscalía 1° Instancia en lo Co', 'Combate de los Pozos 155 3°', 'Capital Federal', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(61, 5, 'Fiscalía 1° Instancia en lo C.', 'C. Pellegrini 291 1° Piso', 'Capital Federal', '1104', 1, '43827773', '', '', 20030913140134, 20030913140134, 3, 3, ''),
(62, 5, 'Fiscalía TRIBUNAL ORAL FEDERAL', 'Chiclana 402/08', 'Bahía Blanca', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(63, 5, 'Fiscalía TRIBUNAL ORAL FEDERAL', 'Chiclana 402/08', 'Formosa', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(65, 5, 'Fiscalía TRIBUNAL ORAL FEDERAL', 'Chiclana 402/08', 'Chubut', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(66, 8, 'Def. Púb. Men. e Incap.a T', 'Lavalle 1220 Piso 1', 'Capital Federal', '1104', 1, '43827773', '', '', 20030913140506, 20030913140506, 3, 3, ''),
(67, 8, 'Def. Púb. Men. e Incap. ante', 'Comodoro Py 2002 P.8', 'Capital Federal', '1104', 1, '43827773', '43482588', '', 20030913135838, 20030913135838, 3, 3, ''),
(68, 8, 'Def. Púb. Men. e Incap. de 1a.', 'Tucumán 1393 Piso 5', 'Capital Federal', '1104', 1, '43827773', '0', '', 20030601203930, 20030601203930, 3, 3, 'NULL'),
(69, 8, 'Def. Púb. Of. Adj. ante  T.O.C', 'Comodoro Py 2002 P.9', 'Capital Federal', '1104', 1, '43827773', '', '', 20030913135058, 20030913135058, 3, 3, ''),
(70, 8, 'Def. Púb. Of. Adj. ante T. O.', 'Comodoro Py 2002 P.9', 'Capital Federal', '1104', 1, '43827772', '', '', 20031114103224, 20031114103224, 3, 3, ''),
(71, 8, 'Def. Púb. Of. Trib. Fed. de 1a', 'Boulevard Oroño 940', 'Capital Federal', '1104', 1, '43827773', '', '', 20031025101039, 20031025101039, 3, 3, ''),
(72, 6, 'LA ROYLE', 'PACHECO DE MELO', 'NOLO SE', '52435', 1, '452452', '4564687', 'NOSE@COM.AR', 20030913142127, 20030913142127, 3, 3, ''),
(73, 6, 'ANSWER', 'ALSINA 800', 'CAPITAL FEDERAL', '1000', 1, '43198888', 'NULL', 'NULL', 20030920114559, 20030920114559, 3, 3, 'www.answeronline.com.ar'),
(74, 9, 'LIBRERIA RUBEN TAREANO', 'RAMOS MEJIA 1080', 'RAMOS MEJIA', '1564', 1, '415454', '12454', 'NULL', 20031025101113, 20031025101113, 3, 3, ''),
(75, 0, 'ASEGURADORA DE RIESGO', 'MONTEAGUDO 1040', 'CAPITAL FEDERAL', '4545', 1, '5445-4545', 'NULL', 'NULL', 20031109150349, 20031109150349, 3, 3, 'NULL');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_Estados`
#

-- DROP TABLE IF EXISTS `CLI_Estados`;
CREATE TABLE `CLI_Estados` (
  `idEstado` char(2) NOT NULL default '',
  `Descripcion` varchar(30) NOT NULL default '',
  UNIQUE KEY `idEstado` (`idEstado`)
) TYPE=InnoDB COMMENT='tabla descriptora de estados';

#
# Volcar la base de datos para la tabla `CLI_Estados`
#

INSERT INTO `CLI_Estados` (`idEstado`, `Descripcion`) VALUES ('1', 'Casado/a'),
('2', 'Divorciado/a'),
('3', 'Separado/a'),
('4', 'Soltero/a'),
('5', 'Viudo/a');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_FormasPago`
#

-- DROP TABLE IF EXISTS `CLI_FormasPago`;
CREATE TABLE `CLI_FormasPago` (
  `idFormaPago` int(11) NOT NULL default '0',
  `descripcion` varchar(20) NOT NULL default '',
  PRIMARY KEY  (`idFormaPago`),
  UNIQUE KEY `pkFPago` (`idFormaPago`)
) TYPE=InnoDB COMMENT='tabla de formas de pago';

#
# Volcar la base de datos para la tabla `CLI_FormasPago`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_HistClientes`
#

-- DROP TABLE IF EXISTS `CLI_HistClientes`;
CREATE TABLE `CLI_HistClientes` (
  `idCliente` int(11) NOT NULL default '0',
  `ApyNom` varchar(60) NOT NULL default '',
  `categoria` int(11) NOT NULL default '0',
  `tipoDoc` varchar(4) NOT NULL default '',
  `nroDoc` int(11) NOT NULL default '0',
  `nacionalidad` varchar(15) NOT NULL default '',
  `estaCivil` char(2) NOT NULL default '',
  `domicilio` varchar(30) default NULL,
  `localidad` varchar(20) default NULL,
  `codPostal` varchar(10) default NULL,
  `provincia` int(11) default NULL,
  `telParticular` varchar(12) default NULL,
  `telAdicional` varchar(12) default NULL,
  `fecNacimiento` date default NULL,
  `email` varchar(50) default NULL,
  `observacion` varchar(100) default NULL,
  `idEmpresa` int(11) default NULL,
  `fecBajaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrBaja` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  UNIQUE KEY `idCliente` (`idCliente`)
) TYPE=InnoDB COMMENT='Tabla de Clientes';

#
# Volcar la base de datos para la tabla `CLI_HistClientes`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_HistEmpresas`
#

-- DROP TABLE IF EXISTS `CLI_HistEmpresas`;
CREATE TABLE `CLI_HistEmpresas` (
  `idEmpresa` int(11) NOT NULL default '0',
  `tipo` int(11) NOT NULL default '0',
  `razonSocial` varchar(30) NOT NULL default '',
  `domicilio` varchar(30) NOT NULL default '',
  `localidad` varchar(20) NOT NULL default '',
  `codPostal` varchar(10) NOT NULL default '',
  `provincia` int(11) NOT NULL default '0',
  `telParticular` varchar(10) NOT NULL default '',
  `telAdicional` varchar(10) NOT NULL default '',
  `email` varchar(50) NOT NULL default '',
  `fecBajaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrBaja` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `web` varchar(50) NOT NULL default '',
  UNIQUE KEY `idEmpresa` (`idEmpresa`)
) TYPE=InnoDB COMMENT='Tabla de empresas ';

#
# Volcar la base de datos para la tabla `CLI_HistEmpresas`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_SitCliente`
#

-- DROP TABLE IF EXISTS `CLI_SitCliente`;
CREATE TABLE `CLI_SitCliente` (
  `sitCliente` int(11) NOT NULL default '0',
  `descripcion` varchar(20) NOT NULL default '',
  PRIMARY KEY  (`sitCliente`),
  UNIQUE KEY `pkSCliente` (`sitCliente`)
) TYPE=InnoDB COMMENT='tabla de situacion del cliente';

#
# Volcar la base de datos para la tabla `CLI_SitCliente`
#

INSERT INTO `CLI_SitCliente` (`sitCliente`, `descripcion`) VALUES (1, 'Victima'),
(2, 'Demandante'),
(3, 'Demandado'),
(4, 'Imputado'),
(5, 'Causante');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `CLI_TiposPago`
#

-- DROP TABLE IF EXISTS `CLI_TiposPago`;
CREATE TABLE `CLI_TiposPago` (
  `tipoPago` int(11) NOT NULL default '0',
  `descripcion` varchar(20) NOT NULL default '',
  UNIQUE KEY `pkTPago` (`tipoPago`)
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `CLI_TiposPago`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `DatosUtiles`
#

-- DROP TABLE IF EXISTS `DatosUtiles`;
CREATE TABLE `DatosUtiles` (
  `id_du` int(11) NOT NULL default '0',
  `descripcion` varchar(25) NOT NULL default ''
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `DatosUtiles`
#

INSERT INTO `DatosUtiles` (`id_du`, `descripcion`) VALUES (1, 'POLICIA FEDERAL'),
(2, 'TARJETAS DE CREDITO'),
(0, 'ART ASEGURADORA'),
(3, 'AFJP'),
(4, 'ENTIDADES FINANCIERAS'),
(6, 'SEGUROS'),
(5, 'FISCALIAS'),
(7, 'JUZGADOS'),
(8, 'DEFENSORIAS'),
(9, 'Varios');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `ESC_Escrito`
#

-- DROP TABLE IF EXISTS `ESC_Escrito`;
CREATE TABLE `ESC_Escrito` (
  `idEscrito` int(11) NOT NULL auto_increment,
  `idExpediente` int(11) NOT NULL default '0',
  `titulo` varchar(50) NOT NULL default '',
  `observacion` varchar(255) NOT NULL default '',
  `fecAlta` date NOT NULL default '0000-00-00',
  PRIMARY KEY  (`idEscrito`)
) TYPE=InnoDB AUTO_INCREMENT=3 ;

#
# Volcar la base de datos para la tabla `ESC_Escrito`
#

INSERT INTO `ESC_Escrito` (`idEscrito`, `idExpediente`, `titulo`, `observacion`, `fecAlta`) VALUES (1, 1, 'Inmueble', 'c:\\apache\\htdocs\\holaPreciosa!', '0000-00-00'),
(2, 1, 'QUE BUENA ONDA', 'QUE MAL QUE ESTOY', '2003-08-14');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EVE_DestinatAlarmas`
#

-- DROP TABLE IF EXISTS `EVE_DestinatAlarmas`;
CREATE TABLE `EVE_DestinatAlarmas` (
  `idAlarma` int(11) NOT NULL default '0',
  `idDestinatario` int(11) NOT NULL default '0',
  UNIQUE KEY `idAlarma` (`idAlarma`,`idDestinatario`)
) TYPE=InnoDB COMMENT='Relacion entre alarma a enviar y destinatario';

#
# Volcar la base de datos para la tabla `EVE_DestinatAlarmas`
#

INSERT INTO `EVE_DestinatAlarmas` (`idAlarma`, `idDestinatario`) VALUES (16, 3),
(17, 3),
(18, 3),
(90, 1),
(91, 1),
(92, 3),
(148, 1);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EVE_Destinatarios`
#

-- DROP TABLE IF EXISTS `EVE_Destinatarios`;
CREATE TABLE `EVE_Destinatarios` (
  `idDestinatario` int(11) NOT NULL default '0',
  `Apellido` varchar(20) NOT NULL default '',
  `Nombres` varchar(20) NOT NULL default '',
  `Tipo` char(2) NOT NULL default '',
  `Causa` int(11) default NULL,
  UNIQUE KEY `idDestinatario` (`idDestinatario`)
) TYPE=InnoDB COMMENT='Tabla de Destinatario de mensajes enviados por alarma';

#
# Volcar la base de datos para la tabla `EVE_Destinatarios`
#

INSERT INTO `EVE_Destinatarios` (`idDestinatario`, `Apellido`, `Nombres`, `Tipo`, `Causa`) VALUES (1, 'Diaz', 'Juan', 'IN', NULL),
(2, 'Galati', 'Veronica', 'IN', NULL),
(3, 'Maturo', 'Roxana', 'IN', NULL),
(4, 'San Felipe', 'Gustavo', 'IN', NULL);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EVE_Eventos`
#

-- DROP TABLE IF EXISTS `EVE_Eventos`;
CREATE TABLE `EVE_Eventos` (
  `idEvento` int(11) NOT NULL default '0',
  `descripcion` varchar(160) NOT NULL default '',
  `fecEvento` date NOT NULL default '0000-00-00',
  `horaEvento` time NOT NULL default '00:00:00',
  `idCausa` int(11) default NULL,
  `idAlarma` int(11) default NULL,
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `cant_alarmas` tinyint(4) default NULL,
  `frec_alarma` tinyint(4) default NULL,
  UNIQUE KEY `idEvento` (`idEvento`)
) TYPE=InnoDB COMMENT='Tabla de Eventos';

#
# Volcar la base de datos para la tabla `EVE_Eventos`
#


# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EVE_TipoDestino`
#

-- DROP TABLE IF EXISTS `EVE_TipoDestino`;
CREATE TABLE `EVE_TipoDestino` (
  `idDestinatario` int(11) NOT NULL default '0',
  `tipo` char(2) NOT NULL default '',
  `destino` varchar(50) NOT NULL default '',
  UNIQUE KEY `idDestinatario` (`idDestinatario`,`tipo`)
) TYPE=InnoDB COMMENT='Tabla descriptora de tipo de  destino por que se puede recib';

#
# Volcar la base de datos para la tabla `EVE_TipoDestino`
#

INSERT INTO `EVE_TipoDestino` (`idDestinatario`, `tipo`, `destino`) VALUES (1, 'C', '1151451909@emocion.net.ar'),
(1, 'M', 'jdiaz@smsda.com.ar'),
(2, 'M', 'vero_gal@yahoo.com'),
(3, 'C', '1150290538@emocion.net.ar'),
(3, 'M', 'roxana@staffservice.com.ar'),
(4, 'M', 'gustavo@san.felipe.net.ar'),
(5, 'M', 'vero_gal@yahoo.com');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EXP_Expedientes`
#

-- DROP TABLE IF EXISTS `EXP_Expedientes`;
CREATE TABLE `EXP_Expedientes` (
  `idExpediente` int(11) NOT NULL default '0',
  `caratula` varchar(80) default NULL,
  `idCliente` int(11) NOT NULL default '0',
  `fecSuceso` date default NULL,
  `relato` varchar(255) default NULL,
  `fecAltaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `nroExp` varchar(20) NOT NULL default '',
  `idAbogado` int(11) NOT NULL default '0',
  UNIQUE KEY `idExpediente` (`idExpediente`),
  KEY `idCliente` (`idCliente`)
) TYPE=InnoDB COMMENT='tabla de expedientes por caso';

#
# Volcar la base de datos para la tabla `EXP_Expedientes`
#

INSERT INTO `EXP_Expedientes` (`idExpediente`, `caratula`, `idCliente`, `fecSuceso`, `relato`, `fecAltaDia`, `fecUmod`, `usrAlta`, `usrUmod`, `nroExp`, `idAbogado`) VALUES (1, 'ROBO a la Nacion C/Menem y Asociado', 1, '1997-05-02', 'Ha recibido llamados de Menem estorcionando la mentira gratuita de la Srita.Alsogaray y perturbando su imagen señorial.', 20031114171755, 20031114171755, 3, 3, '1234/01', 3);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EXP_HistExpedientes`
#

-- DROP TABLE IF EXISTS `EXP_HistExpedientes`;
CREATE TABLE `EXP_HistExpedientes` (
  `idExpediente` int(11) NOT NULL default '0',
  `caratula` varchar(50) NOT NULL default '',
  `idCliente` int(11) NOT NULL default '0',
  `idFuero` int(11) NOT NULL default '0',
  `fecSuceso` date default NULL,
  `relato` varchar(255) default NULL,
  `tipoProceso` tinyint(4) NOT NULL default '0',
  `fecBajaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrBaja` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  UNIQUE KEY `idExpediente` (`idExpediente`),
  KEY `idCliente` (`idCliente`)
) TYPE=InnoDB COMMENT='tabla de historicos de expedientes por caso';

#
# Volcar la base de datos para la tabla `EXP_HistExpedientes`
#

INSERT INTO `EXP_HistExpedientes` (`idExpediente`, `caratula`, `idCliente`, `idFuero`, `fecSuceso`, `relato`, `tipoProceso`, `fecBajaDia`, `fecUmod`, `usrBaja`, `usrUmod`) VALUES (1, '', 1, 3, '2001-07-07', 'corregimos el testigo', 1, 20030816165027, 20030816165027, 3, 3),
(5, 'COPIA MASIVA DE CD C/UTN', 5, 2, '2000-06-07', 'DENUNCIA POR COPIA MASIVAS DE SOFTWARE PARA LA VENTA S/CHICOS DE PROYECTO.', 3, 20030816165248, 20030816165248, 3, 3),
(3, 'BOYERO VS ALGUIEN', 8, 1, '2000-06-05', 'sadfsadfdsafdsagfrewtreytuhjfiyutoitityuiuyti\r\npor $225000', 3, 20030816165508, 20030816165508, 3, 3),
(4, 'CHOQUE EN PANAMERICANA C/TRABA S/EGENIO', 4, 5, '2000-05-06', 'IBA A 20 KM. POR HORA Y EL TRABA SE ME CRUZO PARA ATRAPARME...\r\nAVISAR...', 1, 20030830150919, 20030830150919, 3, 3),
(7, 'DENUNCIA POR INUNDACION LAVARROPAS C/MATURO ROXANA', 8, 1, '2002-01-04', 'SE ME CAYO EL AGUA EN LA CAPOCHA CUANDO ESTABA LEYENDO\r\nEL DIARIO Y TAMBIEN SE ME CAYO TODO EL TECHO.\r\n', 1, 20030920122646, 20030920122646, 3, 3),
(8, 'INUNDACION POR LAVARROPAS C/MATURO', 8, 1, '2003-01-01', 'se me inundo toda la casa', 1, 20030920124103, 20030920124103, 3, 3),
(9, 'DSFSADF', 8, 2, '1995-03-02', 'sdf', 1, 20030920124730, 20030920124730, 3, 3),
(10, 'CVXC', 38, 0, '1993-02-02', '', 0, 20031026172807, 20031026172807, 3, 3),
(6, 'MALTRATO FAMILIAR C/HIJO DIMARCO', 30, 0, '2000-01-20', 'Lo corrio y lo tiro por la ventana al hijo.', 0, 20031030163809, 20031030163809, 3, 3),
(11, 'FGDGAAF', 34, 0, '0000-00-00', 'sdfsadf', 0, 20031030163907, 20031030163907, 3, 3);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EXP_HistTestigoCaso`
#

-- DROP TABLE IF EXISTS `EXP_HistTestigoCaso`;
CREATE TABLE `EXP_HistTestigoCaso` (
  `idExpediente` int(11) NOT NULL default '0',
  `idTestigo` int(11) NOT NULL default '0',
  `fecBaja` date NOT NULL default '0000-00-00',
  `observacion` varchar(200) NOT NULL default '',
  UNIQUE KEY `idExpediente` (`idExpediente`,`idTestigo`)
) TYPE=InnoDB COMMENT='Tabla descriptora de historico de testigo por caso';

#
# Volcar la base de datos para la tabla `EXP_HistTestigoCaso`
#

INSERT INTO `EXP_HistTestigoCaso` (`idExpediente`, `idTestigo`, `fecBaja`, `observacion`) VALUES (1, 1, '2003-08-16', ''),
(1, 2, '2003-08-16', ''),
(1, 3, '2003-08-16', ''),
(1, 4, '2003-08-16', ''),
(3, 2, '2003-08-16', ''),
(4, 3, '2003-08-30', '');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EXP_HistTestigos`
#

-- DROP TABLE IF EXISTS `EXP_HistTestigos`;
CREATE TABLE `EXP_HistTestigos` (
  `idTestigo` int(11) NOT NULL default '0',
  `tipoTestigo` int(11) NOT NULL default '0',
  `ApyNom` varchar(60) NOT NULL default '',
  `tipoDoc` varchar(4) NOT NULL default '0',
  `nroDoc` int(11) NOT NULL default '0',
  `nacionalidad` varchar(15) NOT NULL default '',
  `estaCivil` char(2) NOT NULL default '',
  `Domicilio` varchar(30) default NULL,
  `localidad` varchar(20) default NULL,
  `codPostal` varchar(10) default NULL,
  `provincia` int(11) default NULL,
  `telParticular` varchar(10) default NULL,
  `telAdicional` varchar(10) default NULL,
  `fecNacimiento` date default NULL,
  `email` varchar(50) default NULL,
  `observacion` varchar(100) default NULL,
  `fecBajaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrBaja` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0'
) TYPE=InnoDB COMMENT='Tabla de historico de testigos';

#
# Volcar la base de datos para la tabla `EXP_HistTestigos`
#

INSERT INTO `EXP_HistTestigos` (`idTestigo`, `tipoTestigo`, `ApyNom`, `tipoDoc`, `nroDoc`, `nacionalidad`, `estaCivil`, `Domicilio`, `localidad`, `codPostal`, `provincia`, `telParticular`, `telAdicional`, `fecNacimiento`, `email`, `observacion`, `fecBajaDia`, `fecUmod`, `usrBaja`, `usrUmod`) VALUES (1, 1, 'DONAMARIA,LEANDRO', '0', 23464797, 'ARG', '1', 'NULL', 'EL PALOMAR', '1684', 1, '47510303', NULL, '1973-11-08', 'ldonamaria_73@uol.com.ar', NULL, 20030816165027, 20030816165027, 3, 3),
(2, 1, 'GIMENEZ,ALBERTO', '0', 17456321, '', '3', 'LAS VIOLETAS SALTA', 'PALOMAR', '1082', 1, '47501212', NULL, '1963-05-05', 'gimenalb@algo.com.ar', NULL, 20030816165027, 20030816165027, 3, 3),
(2, 1, 'GIMENEZ,ALBERTO', '0', 17456321, '', '3', 'LAS VIOLETAS SALTA', 'PALOMAR', '1082', 1, '47501212', NULL, '1963-05-05', 'gimenalb@algo.com.ar', NULL, 20030816165508, 20030816165508, 3, 3),
(3, 1, 'TFDEYTRWYRWY,WTYWTRYTRW', '0', 1111111111, '', '3', 'SDFDSFDSAF', 'SDFDSFDSFDSF', '111111', 8, NULL, NULL, '0000-00-00', 'NULL', NULL, 20030830150919, 20030830150919, 3, 3);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EXP_TestigoCaso`
#

-- DROP TABLE IF EXISTS `EXP_TestigoCaso`;
CREATE TABLE `EXP_TestigoCaso` (
  `idExpediente` int(11) NOT NULL default '0',
  `idTestigo` int(11) NOT NULL default '0',
  `fecAlta` date NOT NULL default '0000-00-00',
  `observacion` varchar(200) NOT NULL default '',
  UNIQUE KEY `idExpediente` (`idExpediente`,`idTestigo`)
) TYPE=InnoDB COMMENT='Tabla descriptora de testigo por caso';

#
# Volcar la base de datos para la tabla `EXP_TestigoCaso`
#

INSERT INTO `EXP_TestigoCaso` (`idExpediente`, `idTestigo`, `fecAlta`, `observacion`) VALUES (11, 4, '2003-09-20', ''),
(11, 5, '2003-09-20', ''),
(16, 6, '2003-10-18', ''),
(5, 7, '2003-10-23', ''),
(7, 8, '2003-10-24', ''),
(3, 9, '2003-10-25', ''),
(7, 10, '2003-10-26', ''),
(4, 11, '2003-10-30', ''),
(1, 1, '2003-11-01', '');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `EXP_testigos`
#

-- DROP TABLE IF EXISTS `EXP_testigos`;
CREATE TABLE `EXP_testigos` (
  `idTestigo` int(11) NOT NULL default '0',
  `tipoTestigo` int(11) NOT NULL default '0',
  `ApyNom` varchar(60) NOT NULL default '',
  `tipoDoc` varchar(4) NOT NULL default '0',
  `nroDoc` int(11) NOT NULL default '0',
  `nacionalidad` varchar(15) NOT NULL default '',
  `estaCivil` char(2) NOT NULL default '',
  `Domicilio` varchar(30) default NULL,
  `localidad` varchar(20) default NULL,
  `codPostal` varchar(10) default NULL,
  `provincia` int(11) default NULL,
  `telParticular` varchar(10) default NULL,
  `telAdicional` varchar(10) default NULL,
  `fecNacimiento` date default NULL,
  `email` varchar(50) default NULL,
  `observacion` varchar(100) default NULL,
  `fecAltaDia` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0'
) TYPE=InnoDB COMMENT='Tabla de testigos';

#
# Volcar la base de datos para la tabla `EXP_testigos`
#

INSERT INTO `EXP_testigos` (`idTestigo`, `tipoTestigo`, `ApyNom`, `tipoDoc`, `nroDoc`, `nacionalidad`, `estaCivil`, `Domicilio`, `localidad`, `codPostal`, `provincia`, `telParticular`, `telAdicional`, `fecNacimiento`, `email`, `observacion`, `fecAltaDia`, `fecUmod`, `usrAlta`, `usrUmod`) VALUES (1, 1, 'ALSOGARAY,PADRE ENRIQUE', 'DNI', 2356587, '', '1', 'RANCHO DEL PINO Nº 14 BIS', 'PUEBLO CHICO', '1215', 10, '4525555', '45454545', '1946-03-02', 'nose@notiene.com.ar', 'NULL', 20031101182704, 20031101182704, 3, 3);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `JURIS_Jurisprudencia`
#

-- DROP TABLE IF EXISTS `JURIS_Jurisprudencia`;
CREATE TABLE `JURIS_Jurisprudencia` (
  `idJuris` int(11) NOT NULL default '0',
  `web` varchar(50) default NULL,
  `observacion` varchar(100) default NULL,
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  UNIQUE KEY `idJuris` (`idJuris`)
) TYPE=InnoDB COMMENT='Tabla de Jurisprudencia';

#
# Volcar la base de datos para la tabla `JURIS_Jurisprudencia`
#

INSERT INTO `JURIS_Jurisprudencia` (`idJuris`, `web`, `observacion`, `fecAlta`, `fecUmod`, `usrAlta`, `usrUmod`) VALUES (1, 'www.telecompersonal.com.ar', 'CIA. TELEFONICA', 20031016125457, 20031016125457, 3, 3),
(2, 'www.lanacion.com.ar', 'DIARIO NACION', 20031016125445, 20031016125445, 3, 3),
(3, 'www.csjn.gov.ar', 'CORTE SUPREMA DE JUSTICIA', 20031016125432, 20031016125432, 3, 3),
(4, 'www.anses.gov.ar', 'ANSSES', 20031030163718, 20031030163718, 3, 3);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `Pais`
#

-- DROP TABLE IF EXISTS `Pais`;
CREATE TABLE `Pais` (
  `idPais` varchar(15) NOT NULL default '',
  `Descripcion` varchar(15) NOT NULL default '',
  PRIMARY KEY  (`idPais`)
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `Pais`
#

INSERT INTO `Pais` (`idPais`, `Descripcion`) VALUES ('ARG', 'ARGENTINA'),
('BOL', 'BOLIVIA'),
('BRA', 'BRASIL'),
('CHI', 'CHILE'),
('COL', 'COLOMBIA'),
('PAR', 'PARAGUAY'),
('PER', 'PERU'),
('URU', 'URUGUAY'),
('VEN', 'VENEZUELA');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `Parametros`
#

-- DROP TABLE IF EXISTS `Parametros`;
CREATE TABLE `Parametros` (
  `idParametro` int(11) NOT NULL default '0',
  `Descripcion` varchar(100) NOT NULL default '',
  `ValorNum` int(11) NOT NULL default '0',
  `ValorStr` varchar(5) default NULL,
  UNIQUE KEY `idParametro` (`idParametro`)
) TYPE=InnoDB COMMENT='Tabla de Parametros Generales';

#
# Volcar la base de datos para la tabla `Parametros`
#

INSERT INTO `Parametros` (`idParametro`, `Descripcion`, `ValorNum`, `ValorStr`) VALUES (1, 'Generador Secuencial de Codigo de Eventos', 0, '0'),
(2, 'Generador Secuencial de Codigo de Alarmas', 18, '18'),
(3, 'Generador secuencial de idPersonal', 6, '6'),
(4, 'Generador secuencial de id de causas', 0, '0'),
(5, 'Generador Secuencial de  Numero de Expediente', 1, '1'),
(6, 'Generador Secuencial de id de Fuero', 5, '5'),
(7, 'Generador Secuencial de id de Tipo de Proceso', 4, '4'),
(8, 'Generador Secuencial de id Etapas de causa', 2, '2'),
(10, 'Generador Secuencial de id Situacion Cliente', 4, '4'),
(11, 'Generador Secuencial de id Testigos', 1, '1'),
(13, 'Generador Secuencial de id Empresa', 75, '75'),
(14, 'Generador Secuencial de id Credito', 2, '2'),
(15, 'Generador Secuencial de id Cliente', 3, '3'),
(16, 'Generador Secuencial de id Jurisprudencia', 4, '4');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `Provincias`
#

-- DROP TABLE IF EXISTS `Provincias`;
CREATE TABLE `Provincias` (
  `idProvincia` int(11) NOT NULL default '0',
  `Descripcion` varchar(20) NOT NULL default '',
  `Abreviatura` char(2) NOT NULL default '',
  UNIQUE KEY `idProvincia` (`idProvincia`)
) TYPE=InnoDB COMMENT='Tabla descriptora de Provincias';

#
# Volcar la base de datos para la tabla `Provincias`
#

INSERT INTO `Provincias` (`idProvincia`, `Descripcion`, `Abreviatura`) VALUES (1, 'Buenos Aires', 'BA'),
(2, 'Capital Federal', 'CF'),
(3, 'Catamarca', 'CA'),
(4, 'Chaco', 'CH'),
(5, 'Chubut', 'CT'),
(6, 'Cordoba', 'CO'),
(7, 'Corrientes', 'CR'),
(8, 'Entre Rios', 'ER'),
(9, 'Formosa', 'FO'),
(10, 'Jujuy', 'JU'),
(11, 'La Pampa', 'LP'),
(12, 'La Rioja', 'LR'),
(13, 'Mendoza', 'MZ'),
(14, 'Misiones', 'MI'),
(15, 'Neuquen', 'NE'),
(16, 'Rio Negro', 'RN'),
(17, 'Salta', 'SA'),
(18, 'San Juan', 'SJ'),
(19, 'San Luis', 'SL'),
(20, 'Santa Cruz', 'SC'),
(21, 'Santa Fe', 'SF'),
(22, 'Santiago Del Estero', 'SE'),
(23, 'Tierra del Fuego', 'TF'),
(24, 'Tucuman', 'TU');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `esc_tipoescrito`
#

-- DROP TABLE IF EXISTS `esc_tipoescrito`;
CREATE TABLE `esc_tipoescrito` (
  `idTipo` int(11) NOT NULL default '0',
  `Tipo_escrito` varchar(10) NOT NULL default '',
  `Descripcion` varchar(100) NOT NULL default '',
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) default NULL,
  `usrUmod` int(11) default NULL,
  `PaginaPhp` varchar(100) NOT NULL default '',
  `ArchivoPlano` varchar(100) NOT NULL default '',
  UNIQUE KEY `idTipo` (`idTipo`)
) TYPE=InnoDB COMMENT='tabla de Tipos de Escritos';

#
# Volcar la base de datos para la tabla `esc_tipoescrito`
#

INSERT INTO `esc_tipoescrito` (`idTipo`, `Tipo_escrito`, `Descripcion`, `fecAlta`, `fecUmod`, `usrAlta`, `usrUmod`, `PaginaPhp`, `ArchivoPlano`) VALUES (100, 'AC', 'Acumulacion', 20031011190841, 20031011165821, NULL, NULL, 'Acumulacion.php', 'Acumulacion.txt'),
(101, 'CA', 'Consciente acumulación', 20031014204037, 20031011165821, NULL, NULL, 'a', ''),
(102, 'L6', 'Pago Ley 6716', 20031014204037, 20031011165821, NULL, NULL, 'a', ''),
(103, 'PA', 'Pedido de acumulación de sucesiones', 20031014204038, 20031011165821, NULL, NULL, 'a', ''),
(104, 'PE', 'Poder especial', 20031014204038, 20031011165821, NULL, NULL, 'a', ''),
(105, 'PG', 'Poder General', 20031014204040, 20031011165821, NULL, NULL, 'a', ''),
(106, 'PQ', 'Pedido de Quiebra', 20031014203325, 20031011185155, NULL, NULL, 'pedidoQuiebra.php', 'pedidoQuiebra.txt'),
(107, 'CI', 'Contrato de Inmueble', 20031014202931, 00000000000000, NULL, NULL, 'contratoInmueble.php', 'comtratoInmueble.txt'),
(109, 'S', 'Inimacion', 20031014203051, 00000000000000, NULL, NULL, 'Intimacion.php', 'Intimacion.txt'),
(108, 'CH', 'Convenio de Honorarios', 20031014202941, 00000000000000, NULL, NULL, 'convenioHonorarios.php', 'contratoHonorarios.txt');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `eve_alarmas`
#

-- DROP TABLE IF EXISTS `eve_alarmas`;
CREATE TABLE `eve_alarmas` (
  `idAlarma` int(11) NOT NULL default '0',
  `Fecha` date NOT NULL default '0000-00-00',
  `Hora` time NOT NULL default '00:00:00',
  `Estado` char(2) NOT NULL default '',
  `descrip` varchar(100) default NULL,
  PRIMARY KEY  (`idAlarma`,`Fecha`,`Hora`),
  KEY `Fecha` (`Fecha`,`Hora`)
) TYPE=InnoDB COMMENT='Tabla general de alarmas';

#
# Volcar la base de datos para la tabla `eve_alarmas`
#

INSERT INTO `eve_alarmas` (`idAlarma`, `Fecha`, `Hora`, `Estado`, `descrip`) VALUES (16, '2003-11-14', '22:00:00', 'OK', ''),
(17, '2003-11-14', '22:00:00', 'OK', ''),
(18, '2003-11-14', '22:00:00', 'OK', '');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `eve_estados`
#

-- DROP TABLE IF EXISTS `eve_estados`;
CREATE TABLE `eve_estados` (
  `idEstado` char(2) NOT NULL default '',
  `descrip` varchar(20) NOT NULL default ''
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `eve_estados`
#

INSERT INTO `eve_estados` (`idEstado`, `descrip`) VALUES ('AC', 'Pendiente'),
('ER', 'Error'),
('OK', 'Enviado');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `usr_modulos`
#

-- DROP TABLE IF EXISTS `usr_modulos`;
CREATE TABLE `usr_modulos` (
  `idModulo` tinyint(4) NOT NULL default '0',
  `nombre` varchar(20) NOT NULL default '',
  `pagPrincipal` varchar(255) NOT NULL default ''
) TYPE=InnoDB;

#
# Volcar la base de datos para la tabla `usr_modulos`
#

INSERT INTO `usr_modulos` (`idModulo`, `nombre`, `pagPrincipal`) VALUES (99, 'Administrar', 'Admin/administrar.htm'),
(1, 'Clientes', 'Clientes/Clientes.htm'),
(2, 'Expedientes', 'CasosExpedientes/CasosExpedientes.htm'),
(3, 'Causas', 'Causas/Causas.htm'),
(4, 'Cuentas Corrientes', 'CtasCorrientes/ctasctes.htm'),
(5, 'Convenios', 'Convenios/convenios.htm'),
(6, 'Datos Utiles', 'DatosUtiles/DatosUtiles.htm'),
(7, 'Escritos', 'Escritos/Escritos.htm'),
(8, 'Jurisprudencia', 'Jurisprudencia/Jurisprudencia.htm'),
(9, 'Agenda', 'Agenda/AgendaOpc.htm');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `usr_perfil`
#

-- DROP TABLE IF EXISTS `usr_perfil`;
CREATE TABLE `usr_perfil` (
  `tipoPersonal` tinyint(11) NOT NULL default '0',
  `idModulo` tinyint(4) NOT NULL default '0'
) TYPE=InnoDB COMMENT='Modulos que posee Acceso';

#
# Volcar la base de datos para la tabla `usr_perfil`
#

INSERT INTO `usr_perfil` (`tipoPersonal`, `idModulo`) VALUES (9, 99),
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(2, 2);

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `usr_personal`
#

-- DROP TABLE IF EXISTS `usr_personal`;
CREATE TABLE `usr_personal` (
  `idPersonal` int(11) NOT NULL default '0',
  `tipoPersonal` int(11) NOT NULL default '0',
  `ApyNom` varchar(60) NOT NULL default '',
  `idUser` varchar(10) NOT NULL default '',
  `domicilio` varchar(30) default NULL,
  `localidad` varchar(15) default NULL,
  `codPostal` varchar(10) default NULL,
  `Provincia` int(11) default NULL,
  `telParticular` varchar(10) default NULL,
  `telAdicional` varchar(10) default NULL,
  `fecNacimiento` date default NULL,
  `email` varchar(50) default NULL,
  `observacion` varchar(100) default NULL,
  `fecAlta` timestamp(14) NOT NULL,
  `fecUmod` timestamp(14) NOT NULL,
  `usrAlta` int(11) NOT NULL default '0',
  `usrUmod` int(11) NOT NULL default '0',
  `tomo` varchar(10) NOT NULL default '',
  `folio` varchar(10) NOT NULL default '',
  UNIQUE KEY `idUser` (`idUser`),
  UNIQUE KEY `idPersonal` (`idPersonal`)
) TYPE=InnoDB COMMENT='tabla de Personal interno (usuarios)';

#
# Volcar la base de datos para la tabla `usr_personal`
#

INSERT INTO `usr_personal` (`idPersonal`, `tipoPersonal`, `ApyNom`, `idUser`, `domicilio`, `localidad`, `codPostal`, `Provincia`, `telParticular`, `telAdicional`, `fecNacimiento`, `email`, `observacion`, `fecAlta`, `fecUmod`, `usrAlta`, `usrUmod`, `tomo`, `folio`) VALUES (4, 1, 'JUAN RAMON DIAZ', 'juan', 'Defensa 584', 'San justo', '1561', 1, '44546454', '45564544', NULL, '', NULL, 20031113223143, 20030603104232, 0, 0, '10', '14'),
(3, 1, 'ROXANA MATURO', 'roxana', 'Cordoba 5426', 'Palomar', '1475', 1, '45698584', '1524588224', NULL, '', NULL, 20031113223059, 20030603104135, 0, 0, '20', '12'),
(2, 2, 'VERONICA GALATI', 'veronica', 'Bolivar 578', 'Ramos Mejia', '1715', 1, '45871254', '15658452', NULL, '', NULL, 20031113223026, 20030603104010, 0, 0, '30', '16'),
(9, 9, 'Administrador', 'root', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 20031101131557, 20031101131557, 9, 0, '0', '0'),
(0, 1, 'Gustavo San Felipe', 'gustavo', 'San Luis', 'San Justo', '4545', 1, '1654564', '45645646', NULL, '', NULL, 20031114111716, 00000000000000, 0, 0, '10', '5');

# --------------------------------------------------------

#
# Estructura de tabla para la tabla `usr_tipopersonal`
#

-- DROP TABLE IF EXISTS `usr_tipopersonal`;
CREATE TABLE `usr_tipopersonal` (
  `tipoPersonal` int(11) NOT NULL default '0',
  `descripcion` varchar(20) NOT NULL default '',
  UNIQUE KEY `tipoPersonal` (`tipoPersonal`)
) TYPE=InnoDB COMMENT='tabla descriptora de tipo de personla';

#
# Volcar la base de datos para la tabla `usr_tipopersonal`
#

INSERT INTO `usr_tipopersonal` (`tipoPersonal`, `descripcion`) VALUES (1, 'Abogado'),
(2, 'Secretaria'),
(3, 'Contador'),
(4, 'Procurador'),
(9, 'Administrador');
