<?php 
/****************************************************************************************/
/* Pagina : delEvento.php																*/
/* Funcion: Ejecuta el borrado del evento seleccionado				 					*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 03/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																 			*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
require('../Include/FuncionesBdd.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	$msglog="\nIntento de acceso al sitio\n";
	$msglog=$msglog."****************************\n";
	$msglog=$msglog."Fecha  :[" . date('d/m/Y',time())."]\n";
	$msglog=$msglog."Hora   :[" . date('H:i',time())."]\n";
	$msglog=$msglog."Pagina :[{$PHP_SELF}]\n";
	$msglog=$msglog."Mensaje:[Intento de acceso incorrecto a la pagina]\n";
	logText($fileLog,$msglog);
	$mensaje="Para ver la informacion de la pagina debe ingresar al sistema";
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

/************************************************************************************************************************************************/
/* Recupero los datos del evento */
$StrSqlDatEvento="Select descripcion,fecEvento,HoraEvento,idCausa,idAlarma from eve_eventos where idEvento = " . $idEvento;
$StrSqlDelEvento="Delete from eve_eventos where idEvento = " . $idEvento ;
$StrSqlDelAlarma="Delete from eve_alarmas where idAlarma = " ;
$StrSqlDelDestin="Delete from eve_destinatAlarmas where idAlarma = " ;

/*
$statConn=fcn_conectar($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password'],$link);
if($statConn!= 0 )
{
*/

$link = mysql_connect($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if (!$link )
{
		$mensaje="Error (". mysql_errno($link) ."): no se pudo establecer la conexion a la base de datos.";
		$pagina="javascript:history.back();";
		$texto="Volver";
		include("../Include/MensajesERR.php");
		exit;
}

	mysql_select_db ($_SESSION['bddConnect'], $link);
	mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);

	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlDatEvento,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error (". mysql_errno($link) ."): no se pudo establecer la conexion a la base de datos.";
		$pagina="javascript:history.back();";
		$texto="Volver";
		include("../Include/MensajesERR.php");
		exit;
	}

	$curEvento=mysql_fetch_array($resultado);
	$StrSqlDelAlarma = $StrSqlDelAlarma . $curEvento['idAlarma'];
	$StrSqlDelDestin = $StrSqlDelDestin . $curEvento['idAlarma'];

	/* Si el evento no tiene alarma creada lo siguiente pasa por alto */
	if(!empty($curEvento['idAlarma']))
	{
		/* Elimino la alarma */
		mysql_db_query($_SESSION['bddConnect'],$StrSqlDelAlarma,$link) ;
		if(mysql_errno($link)!=0)
		{
			$mensaje="No se pudo Eliminar la alarma . Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			mysql_db_query($_SESSION['bddConnect'],"rollback",$link);
			mysql_close();
			include("../Include/MensajesERR.php");
			exit;

		}
		/* Elimino la asociacion alarma - destinatario */
		mysql_db_query($_SESSION['bddConnect'],$StrSqlDelDestin,$link);
		if(mysql_errno()!=0)
		{
			$mensaje="No se pudo Eliminar la asociacion destinatario-alarma. Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			mysql_db_query($_SESSION['bddConnect'],"rollback",$link);
			mysql_close();
			include("../Include/MensajesERR.php");
			exit;
		}
	}

	/* Elimino el evento */
	mysql_db_query($_SESSION['bddConnect'],$StrSqlDelEvento,$link);
	if(mysql_errno() != 0 )
	{
			$mensaje="No se pudo Eliminar el evento. Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			mysql_db_query($_SESSION['bddConnect'],"rollback",$link);
			mysql_close();
			include("../Include/MensajesERR.php");
			exit;
	}


	mysql_db_query($_SESSION['bddConnect'],"commit",$link);
//	fcn_desconectar($link);
		mysql_close($link);
	$mensaje="Se elimino correctamente el evento";
	$pagina="javascript:history.back();";
	$texto="Volver";
	logText($fileLog, "Final :[{$mensaje}]\n");

	include("../Include/MensajesOk.php");
?>
