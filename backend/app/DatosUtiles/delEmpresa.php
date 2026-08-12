<?php 
/******************************************************************************************************/
/* Pagina : DelEmpresa.php																						*/
/* Funcion: Elimina la empresa selecionada de la base de datos													*/
/* Relizado por: Roxana Maturo																				*/
/* Fecha :30/08/03																									*/
/* Objetivo: Proyecto SGL - UNLM																				*/
/* Comentario:  realiza un movimiento de registro: la empresa  seleccionado se			*/
/* traslada a la tablas exp_histEmpresa,	*/
/* 												*/
/*******************************************************************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	echo $filelog;
	$msglog="\nIntento de acceso al sitio\n";
	$msglog=$msglog."****************************\n";
	$msglog=$msglog."Fecha  :[" . date('d/m/Y',time())."]\n";
	$msglog=$msglog."Hora   :[" . date('H:i',time())."]\n";
	$msglog=$msglog."Pagina :[{$PHP_SELF}]\n";
	$msglog=$msglog."Mensaje:[Intento de acceso incorrecto a la pagina]\n";
	logText($fileLog,$msglog);
	$mensaje="Para ver la informacion de la pagina debe ingresar al sistema";
	$pagina="http://{$SERVIDOR}/{$DIRWORK}/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}



$StrSqlEmpresa="Insert into Cli_HistEmpresas(idEmpresa,tipo,razonSocial,domicilio,localidad,codPostal,provincia,telParticular,telAdicional,email,web,fecBajaDia,fecUmod,usrBaja,usrUmod)";
$StrSqlEmpresa=$StrSqlEmpresa."Select idEmpresa,tipo,razonSocial,domicilio,localidad,codPostal,provincia,telParticular,telAdicional,email,web,now(),now(),idPersonal,idPersonal";
$StrSqlEmpresa=$StrSqlEmpresa."From Cli_Empresas, usr_personal  Where idEmpresa = ".$idEmpresa ." and idUser='".$_SESSION['usuario']."'";

/* Query para borrar de la tabla Cli_Empresa*/

$StrSqlDelEmpresa="Delete From Cli_Empresas Where idEmpresa = ".$idEmpresa;

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
/*
	mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);

	mysql_db_query($_SESSION['bddConnect'],$StrSqlEmpresa,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Actualizar el historico de EMPRESA. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/DatosUtiles/DUmodificar.php";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
*/
	mysql_db_query($_SESSION['bddConnect'],$StrSqlDelEmpresa,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Eliminar el Expediente. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/DatosUtiles/DUmodificar.php";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],"Commit",$link);
	mysql_close($link);
	$mensaje="Se Elimino Correctamente la Empresa seleccionada " ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/DatosUtiles/DUmodificar.php";
	$texto="Inicio";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

?>