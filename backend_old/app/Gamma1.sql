USE GAMMA
GO

CREATE TABLE CAU_Causas 
(
  idCausa int NOT NULL default '0',
  idExpediente INT NOT NULL default '0',
  etapaCausa int NOT NULL default '0',
  refCausaExtraj int NOT NULL default '0',
  fecAlta timestamp NOT NULL,
  
  usrAlta int NOT NULL default '0',
  usrUmod int NOT NULL default '0',
  Observacion varchar(100) NOT NULL default '',
  idFuero int NOT NULL default '0',
  idTema int NOT NULL default '0',
  sitCliente INT NOT NULL default '0',
  tipoProceso INT NOT NULL default '0',
  UNIQUE   (idCausa)
) 




CREATE TABLE CAU_Convenios 
(
  idConvenio INT NOT NULL default '0',
  idCliente INT NOT NULL default '0',
  idExpediente INT NOT NULL default '0',
  idCausa INT NOT NULL default '0',
  fecAlta datetime  NOT NULL ,
  tipoPago INT NOT NULL default '0',
  observacion varchar(100) NOT NULL default '',
  fecAltaDia timestamp NOT NULL,
  usrAlta INT NOT NULL default '0',
  userUmod INT NOT NULL default '0',
  UNIQUE   (idConvenio)
) 


CREATE TABLE CAU_EtapasCausa 
(
  etapaCausa INT NOT NULL default '0',
  Descripcion varchar(15) NOT NULL default '',
  UNIQUE  (etapaCausa)
) 

CREATE TABLE CAU_Fueros (
  idFuero INT NOT NULL default '0',
  Descripcion varchar(26) NOT NULL default '',
  UNIQUE  (idFuero)
) 




CREATE TABLE CAU_TemasFuero (
  idFuero INT NOT NULL default '0',
  idTema INT NOT NULL default '0',
  descripcion varchar(30) NOT NULL default '',
  detalle varchar(100) default NULL,
  PRIMARY  KEY (idTema,idFuero)
) 



CREATE TABLE CAU_TipoTestigo (
  tipoTestigo INT NOT NULL default '0',
  Descripcion varchar(20) NOT NULL default '',
  UNIQUE (tipoTestigo)
) 


CREATE TABLE CAU_TiposProceso (
  TipoProceso INT NOT NULL default '0',
  Descripcion varchar(15) NOT NULL default '',
  plazoMax INT NOT NULL default '0',
  PRIMARY KEY  (TipoProceso),
  UNIQUE   (TipoProceso)
) 
CREATE TABLE CLI_Categoria (
  Indice INT NOT NULL default '0',
  Nombre varchar(20) NOT NULL default '',
  Precede INT NOT NULL default '0',
  UNIQUE  (Indice)
) 


CREATE TABLE CLI_Clientes (
  idCliente INT NOT NULL default '0',
  ApyNom varchar(60) NOT NULL default '',
  categoria INT NOT NULL default '0',
  tipoDoc varchar(4) NOT NULL default '',
  nroDoc INT NOT NULL default '0',
  nacionalidad varchar(15) NOT NULL default '',
  estaCivil char(2) NOT NULL default '',
  domicilio varchar(30) default NULL,
  localidad varchar(20) default NULL,
  codPostal varchar(10) default NULL,
  provincia INT default NULL,
  telParticular varchar(12) default NULL,
  telAdicional varchar(12) default NULL,
  fecNacimiento datetime  default NULL,
  email varchar(50) default NULL,
  observacion varchar(100) default NULL,
  idEmpresa INT default '0',
  fecAlta timestamp NOT NULL,
 
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  acceso varchar(20) NOT NULL default 'libre',
  UNIQUE  (idCliente)
) 
CREATE TABLE CLI_Creditos (
  idCredito INT NOT NULL default '0',
  idConvenio INT NOT NULL default '0',
  FechaAlta datetime NOT NULL ,
  cuotaValor INT NOT NULL default '0',
  cuotaCant INT NOT NULL default '0',
  importe decimal(10,0) NOT NULL default '0',
  factRecibo text NOT NULL,
  observacion varchar(100) NOT NULL default '',
  fecAlta timestamp NOT NULL,
  
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  UNIQUE   (idCredito)
) 
CREATE TABLE CLI_Cuotas (
  idCredito INT NOT NULL default '0',
  nroCuota INT NOT NULL default '0',
  FecCobro datetime NOT NULL ,
  fecAlta timestamp NOT NULL,
  fecUmod BIGINT NOT NULL default '0',
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  UNIQUE  (idCredito,nroCuota)
) 


CREATE TABLE CLI_Documentos (
  idTipoDoc varchar(4) NOT NULL default '',
  Descripcion varchar(30) NOT NULL default '',
  UNIQUE  (idTipoDoc)
)
CREATE TABLE CLI_Empresas (
  idEmpresa INT NOT NULL default '0',
  tipo INT NOT NULL default '0',
  razonSocial varchar(60) NOT NULL default '',
  domicilio varchar(30) NOT NULL default '',
  localidad varchar(20) NOT NULL default '',
  codPostal varchar(10) NOT NULL default '',
  provincia INT NOT NULL default '0',
  telParticular varchar(10) NOT NULL default '',
  telAdicional varchar(10) NOT NULL default '',
  email varchar(50) NOT NULL default '',
  fecAlta timestamp NOT NULL,
 
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  web varchar(50) NOT NULL default '',
  UNIQUE   (idEmpresa)
)
CREATE TABLE CLI_Estados (
  idEstado char(2) NOT NULL default '',
  Descripcion varchar(30) NOT NULL default '',
  UNIQUE   (idEstado)
) 


CREATE TABLE CLI_FormasPago (
  idFormaPago INT NOT NULL default '0',
  descripcion varchar(20) NOT NULL default '',
  PRIMARY KEY  (idFormaPago),
  UNIQUE(idFormaPago)
) 


CREATE TABLE CLI_HistClientes (
  idCliente INT NOT NULL default '0',
  ApyNom varchar(60) NOT NULL default '',
  categoria INT NOT NULL default '0',
  tipoDoc varchar(4) NOT NULL default '',
  nroDoc INT NOT NULL default '0',
  nacionalidad varchar(15) NOT NULL default '',
  estaCivil char(2) NOT NULL default '',
  domicilio varchar(30) default NULL,
  localidad varchar(20) default NULL,
  codPostal varchar(10) default NULL,
  provincia INT default NULL,
  telParticular varchar(12) default NULL,
  telAdicional varchar(12) default NULL,
  fecNacimiento datetime default NULL,
  email varchar(50) default NULL,
  observacion varchar(100) default NULL,
  idEmpresa INT default NULL,
  fecBajaDia timestamp NOT NULL,
 
  usrBaja INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  UNIQUE  (idCliente)
) 




CREATE TABLE CLI_HistEmpresas (
  idEmpresa INT NOT NULL default '0',
  tipo INT NOT NULL default '0',
  razonSocial varchar(30) NOT NULL default '',
  domicilio varchar(30) NOT NULL default '',
  localidad varchar(20) NOT NULL default '',
  codPostal varchar(10) NOT NULL default '',
  provincia INT NOT NULL default '0',
  telParticular varchar(10) NOT NULL default '',
  telAdicional varchar(10) NOT NULL default '',
  email varchar(50) NOT NULL default '',
  fecBajaDia timestamp NOT NULL,
 
  usrBaja INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  web varchar(50) NOT NULL default '',
  UNIQUE  (idEmpresa)
) 


CREATE TABLE CLI_SitCliente (
  sitCliente INT NOT NULL default '0',
  descripcion varchar(20) NOT NULL default '',
  PRIMARY KEY  (sitCliente),
  UNIQUE  (sitCliente)
) 


CREATE TABLE CLI_TiposPago (
  tipoPago INT NOT NULL default '0',
  descripcion varchar(20) NOT NULL default '',
  UNIQUE (tipoPago)
) 


CREATE TABLE DatosUtiles (
  id_du INT NOT NULL default '0',
  descripcion varchar(25) NOT NULL default ''
)

CREATE TABLE ESC_Escrito (
  idEscrito INT NOT NULL default '0',
  idExpediente INT NOT NULL default '0',
  titulo varchar(50) NOT NULL default '',
  observacion varchar(255) NOT NULL default '',
  fecAlta datetime NOT NULL ,
  PRIMARY KEY  (idEscrito)
) 


CREATE TABLE EVE_DestinatAlarmas (
  idAlarma INT NOT NULL default '0',
  idDestinatario INT NOT NULL default '0',
  UNIQUE  (idAlarma,idDestinatario)
)


CREATE TABLE EVE_Destinatarios (
  idDestinatario INT NOT NULL default '0',
  Apellido varchar(20) NOT NULL default '',
  Nombres varchar(20) NOT NULL default '',
  Tipo char(2) NOT NULL default '',
  Causa INT default NULL,
  UNIQUE  (idDestinatario)
) 


CREATE TABLE EVE_Eventos (
  idEvento INT NOT NULL default '0',
  descripcion varchar(160) NOT NULL default '',
  fecEvento datetime NOT NULL  ,
  horaEvento datetime NOT NULL  ,
  idCausa INT default NULL,
  idAlarma INT default NULL,
  fecAlta timestamp NOT NULL,
  
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  cant_alarmas tinyint default NULL,
  frec_alarma tinyint default NULL,
  UNIQUE (idEvento)
)


CREATE TABLE EVE_TipoDestino (
  idDestinatario INT NOT NULL default '0',
  tipo char(2) NOT NULL default '',
  destino varchar(50) NOT NULL default '',
  UNIQUE (idDestinatario,tipo)
) 


CREATE TABLE EXP_Expedientes (
  idExpediente INT NOT NULL default '0',
  caratula varchar(80) default NULL,
  idCliente INT NOT NULL default '0',
  fecSuceso datetime,
  relato varchar(255) default NULL,
  fecAltaDia timestamp NOT NULL,

  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  nroExp varchar(20) NOT NULL default '',
  idAbogado INT NOT NULL default '0',
  UNIQUE(idExpediente)
   
) 



CREATE TABLE EXP_HistExpedientes (
  idExpediente INT NOT NULL default '0',
  caratula varchar(50) NOT NULL default '',
  idCliente INT NOT NULL default '0',
  idFuero INT NOT NULL default '0',
  fecSuceso datetime default NULL,
  relato varchar(255) default NULL,
  tipoProceso tinyint NOT NULL default '0',
  fecBajaDia timestamp NOT NULL,
  
  usrBaja INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  UNIQUE (idExpediente),
  PRIMARY KEY (idCliente)
)


CREATE TABLE EXP_HistTestigoCaso (
  idExpediente INT NOT NULL default '0',
  idTestigo INT NOT NULL default '0',
  fecBaja datetime NOT NULL default '0000-00-00',
  observacion varchar(200) NOT NULL default '',
  UNIQUE  (idExpediente,idTestigo)
) 


CREATE TABLE EXP_HistTestigos (
  idTestigo INT NOT NULL default '0',
  tipoTestigo INT NOT NULL default '0',
  ApyNom varchar(60) NOT NULL default '',
  tipoDoc varchar(4) NOT NULL default '0',
  nroDoc INT NOT NULL default '0',
  nacionalidad varchar(15) NOT NULL default '',
  estaCivil char(2) NOT NULL default '',
  Domicilio varchar(30) default NULL,
  localidad varchar(20) default NULL,
  codPostal varchar(10) default NULL,
  provincia INT default NULL,
  telParticular varchar(10) default NULL,
  telAdicional varchar(10) default NULL,
  fecNacimiento datetime default NULL,
  email varchar(50) default NULL,
  observacion varchar(100) default NULL,
  fecBajaDia timestamp NOT NULL,
  
  usrBaja INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0'
) 

CREATE TABLE EXP_TestigoCaso (
  idExpediente INT NOT NULL default '0',
  idTestigo INT NOT NULL default '0',
  fecAlta datetime NOT NULL default '0000-00-00',
  observacion varchar(200) NOT NULL default '',
  UNIQUE  (idExpediente,idTestigo)
) 


CREATE TABLE EXP_testigos (
  idTestigo INT NOT NULL default '0',
  tipoTestigo INT NOT NULL default '0',
  ApyNom varchar(60) NOT NULL default '',
  tipoDoc varchar(4) NOT NULL default '0',
  nroDoc INT NOT NULL default '0',
  nacionalidad varchar(15) NOT NULL default '',
  estaCivil char(2) NOT NULL default '',
  Domicilio varchar(30) default NULL,
  localidad varchar(20) default NULL,
  codPostal varchar(10) default NULL,
  provincia INT default NULL,
  telParticular varchar(10) default NULL,
  telAdicional varchar(10) default NULL,
  fecNacimiento datetime default NULL,
  email varchar(50) default NULL,
  observacion varchar(100) default NULL,
  fecAltaDia timestamp NOT NULL,
 
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0'
)
CREATE TABLE JURIS_Jurisprudencia (
  idJuris INT NOT NULL default '0',
  web varchar(50) default NULL,
  observacion varchar(100) default NULL,
  fecAlta timestamp NOT NULL,

  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  UNIQUE  (idJuris)
) 


CREATE TABLE Pais (
  idPais varchar(15) NOT NULL default '',
  Descripcion varchar(15) NOT NULL default '',
  PRIMARY KEY  (idPais)
) 


CREATE TABLE Parametros (
  idParametro INT NOT NULL default '0',
  Descripcion varchar(100) NOT NULL default '',
  ValorNum INT NOT NULL default '0',
  ValorStr varchar(5) default NULL,
  UNIQUE  (idParametro)
) 

CREATE TABLE Provincias (
  idProvincia INT NOT NULL default '0',
  Descripcion varchar(20) NOT NULL default '',
  Abreviatura char(2) NOT NULL default '',
  UNIQUE  (idProvincia)
) 


CREATE TABLE esc_tipoescrito (
  idTipo INT NOT NULL default '0',
  Tipo_escrito varchar(10) NOT NULL default '',
  Descripcion varchar(100) NOT NULL default '',
  fecAlta timestamp NOT NULL,
 
  usrAlta INT default NULL,
  usrUmod INT default NULL,
  PaginaPhp varchar(100) NOT NULL default '',
  ArchivoPlano varchar(100) NOT NULL default '',
  UNIQUE (idTipo)
) 


CREATE TABLE eve_alarmas (
  idAlarma INT NOT NULL default '0',
  Fecha datetime NOT NULL ,
  Hora datetime NOT NULL ,
  Estado char(2) NOT NULL default '',
  descrip varchar(100) default NULL,
  PRIMARY KEY  (idAlarma,Fecha,Hora),
  
) 


CREATE TABLE eve_estados (
  idEstado char(2) NOT NULL default '',
  descrip varchar(20) NOT NULL default ''
) 
CREATE TABLE usr_modulos (
  idModulo tinyint NOT NULL default '0',
  nombre varchar(20) NOT NULL default '',
  pagPrincipal varchar(255) NOT NULL default ''
) 
CREATE TABLE usr_perfil (
  tipoPersonal tinyINT NOT NULL default '0',
  idModulo tinyint NOT NULL default '0'
)
CREATE TABLE usr_personal (
  idPersonal INT NOT NULL default '0',
  tipoPersonal INT NOT NULL default '0',
  ApyNom varchar(60) NOT NULL default '',
  idUser varchar(10) NOT NULL default '',
  domicilio varchar(30) default NULL,
  localidad varchar(15) default NULL,
  codPostal varchar(10) default NULL,
  Provincia INT default NULL,
  telParticular varchar(10) default NULL,
  telAdicional varchar(10) default NULL,
  fecNacimiento datetime default NULL,
  email varchar(50) default NULL,
  observacion varchar(100) default NULL,
  fecAlta timestamp NOT NULL,
 
  usrAlta INT NOT NULL default '0',
  usrUmod INT NOT NULL default '0',
  tomo varchar(10) NOT NULL default '',
  folio varchar(10) NOT NULL default '',
  UNIQUE  (idUser),
  UNIQUE (idPersonal)
) 


CREATE TABLE usr_tipopersonal (
  tipoPersonal INT NOT NULL default '0',
  descripcion varchar(20) NOT NULL default '',
  UNIQUE  (tipoPersonal)
)
GO 