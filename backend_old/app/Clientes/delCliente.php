<?php 
/******************************************************************************************************/
/* Pagina : DelCliente.php																						*/
/* Funcion: Elimina el Cliente selecionada de la base de datos													*/
/* Relizado por: Roxana Maturo																				*/
/* Fecha :30/08/03																									*/
/* Objetivo: Proyecto SGL - UNLM																				*/
/* Comentario:  realiza un movimiento de registro: el cte  seleccionado se			*/
/* traslada a la tablas exp_histCliente,	*/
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

$StrSqlClientes="Insert into Cli_HistClientes (idCliente,ApyNom,categoria,tipoDoc,nroDoc,nacionalidad,estaCivil,domicilio,localidad,codPostal,provincia,telParticular,telAdicional,fecNacimiento,email,idEmpresa,fecBajaDia,fecUmod,usrBaja,usrUmod )";
$StrSqlClientes=$StrSqlClientes."Select idCliente,ApyNom,categoria,tipoDoc,nroDoc,nacionalidad,estaCivil,domicilio,localidad,codPostal,provincia,telParticular,telAdicional,fecNacimiento,email,idEmpresa,now(),now(),idPersonal,idPersonal";
$StrSqlClientes=$StrSqlClientes." From CLI_Clientes, usr_personal  Where idCliente = ".$idCliente ." and idUser='".$_SESSION['usuario']."' ";



//echo $StrSqlClientes;
/* Query para borrar de la tabla Cli_Clientes*/

$StrSqlDelClientes="Delete From Cli_Clientes Where idCliente = ".$idCliente;

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);

	mysql_db_query($_SESSION['bddConnect'],$StrSqlClientes,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Actualizar el historico de Clientes. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/Clientes/lstCliente.php";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],$StrSqlDelClientes,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Eliminar el Cliente. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/Clientes/ConsCliente.php";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],"Commit",$link);
	mysql_close($link);
	$mensaje="Se Elimino Correctamente el Cliente seleccionado " ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/Clientes/ConsCliente.php";
	$texto="Inicio";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

?>