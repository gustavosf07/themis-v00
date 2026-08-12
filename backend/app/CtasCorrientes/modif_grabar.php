<?php 
/***************************************************************************************/
/* Pagina : modif_grabar.php																	*/
/* Funcion: actualiza los datos del registro seleccionado					*/
/* Realizado por: Roxana Maturo														*/
/* Fecha : 04/10/03																				*/
/* Objetivo: Proyecto SGL - UNLM															*/
/* Comentario: modifica el registro seleccionado			*/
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
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/CtasCorrientes/ErrorMessg.php?mensaje={$msg}");
	exit;
}

/* obtengo el id del usuario logueado para poder actualizar el expediente */
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

$update="Update CLI_Creditos set ";
$c2="FechaAlta='".fcnSetFechas(2,$_POST['FechaAlta'])." ', ";
$c3="factRecibo='".strtoupper($_POST['factRecibo']) ."' , ";
$c4="cuotaCant='" .$_POST['cuotaCant']."' , ";
$c5="importe='".$_POST['importe']."' , " ;
$c6="cuotaValor='".$_POST['cuotaValor']."' , " ;
$c7="observacion='". strtoupper($_POST['observacion'])."', ";
$c8="fecUmod=sysdate(), ";
$c9="UsrUmod=". $idusuario;
$where=" where idCredito= " .$_POST['idCredito'];
$SqlUpd=$update . $c2 . $c3 . $c4 . $c5 . $c6 . $c7 .$c8 .$c9 . $where;



//echo $SqlUpd ."<BR>";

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

		mysql_db_query($_SESSION['bddConnect'],$SqlUpd,$link);
		if( mysql_errno($link)!= 0 )
		{
			$mensaje = "No se pudo actualizar el registro seleccionado . Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
			exit;
		}

	mysql_db_query($_SESSION['bddConnect'],"commit");
	mysql_close($link);
	$mensaje="Se Actualizo correctamente el registro seleccionado" ;
	$texto="Volver";
	$pagina="http://".$SERVIDOR ."/{$DIRWORK}/CtasCorrientes/lstCliente.php";
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

    ?>

<?php
mysql_free_result($Rec_ctacte);
?>
