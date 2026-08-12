<?php 
/***************************************************************************************/
/* Pagina : updJuris.php																	*/
/* Funcion: actualiza los datos de la web elegida					*/
/* Realizado por: Roxana Maturo														*/
/* Fecha : 16/10/03																				*/
/* Objetivo: Proyecto SGL - UNLM															*/
/* Comentario: 			*/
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

//nombre relacionados a actArt
$update="Update JURIS_Jurisprudencia set ";
$c12="web='". $_POST['web']."' , ";
$c13="observacion='". strtoupper($_POST['observacion'])."', ";
$c14="fecUmod=sysdate(), UsrUmod=". $idusuario;
$where=" where idJuris= " .$_POST['idJuris'];
$SqlUpdJuris=$update .$c12 .$c13 .$c14 .$where;


//echo $SqlUpdJuris ."<BR>";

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

		mysql_db_query($_SESSION['bddConnect'],$SqlUpdJuris,$link);
		if( mysql_errno($link)!= 0 )
		{
			$mensaje = "No se pudo actualizar el Cliente . Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
			exit;
		}

	mysql_db_query($_SESSION['bddConnect'],"commit");
	mysql_close($link);
	$mensaje="Se Actualizo correctamente la web seleccionada" ;
	$texto="Volver";
	$pagina="http://".$SERVIDOR ."/{$DIRWORK}/Jurisprudencia/jurisVisitar.php";
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

    ?>