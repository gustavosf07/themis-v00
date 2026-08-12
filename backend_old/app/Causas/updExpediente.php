<?php 
/***************************************************************************************/
/* Pagina : updExpediente.php																	*/
/* Funcion: actualiza los datos del expedientes seleccionado 					*/
/* Realizado por: Gustavo San Felipe														*/
/* Fecha : 30/07/2003																				*/
/* Objetivo: Proyecto SGL - UNLM															*/
/* Comentario: Ejecuta la modificacion del expediente 								*/
/* 																											*/
/***************************************************************************************/
require('../Include/funciones.php');
if(!isset($fileLog))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

session_start();
if(!isset($_SESSION['PHPSESSID']))
{
	$msg="Debe haber iniciada una sesion para poder ver la informacion de la pagina";
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/CasosExpediente/ErrorMessg.php?mensaje={$msg}");
	exit;
}

/* obtengo el id del usuario logueado para poder actualizar el expediente */
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

$update="Update EXP_Expedientes Set ";
$c1="idCliente=" .$_POST['idCliente'] .", ";
$c2="sitCliente=".$_POST['sitCliente'].", ";
$c3="idFuero=".$_POST['idFuero'].", ";
$c4="fecSuceso='".fcnSetFechas(2,$_POST['fecSuceso'])."', ";
$c5="relato='".$_POST['relato']."' , ";
$c6="fecUmod= sysdate() , ";
$c7="UsrUmod=".$idusuario ;
$where=" where idExpediente=".$_POST['idExpediente'];

$StrSqlUpdExp= $update . $c1 .$c2 .$c3 .$c4 .$c5 .$c6 .$c7 .$where;
// echo $StrSqlUpdExp ."<BR>";

	$link=mysql_connect($_SESSION['host'],$_SESSION['usuario'],$_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

		mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
			
		mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdExp,$link);
		if( mysql_errno($link)!= 0 )
		{
			$mensaje = "No se pudo actualizar el  Expediente . Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
			exit;
		}

	mysql_db_query($_SESSION['bddConnect'],"commit");
	mysql_close($link);
	$mensaje="Se Actualizo correctamente el Expediente" ;
	$texto="Volver";
	$pagina="http://".$SERVIDOR ."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			
?>
