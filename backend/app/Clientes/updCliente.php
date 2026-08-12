<?php 
/***************************************************************************************/
/* Pagina : updCliente.php																	*/
/* Funcion: actualiza los datos del cliente seleccionado 					*/
/* Realizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																				*/
/* Objetivo: Proyecto SGL - UNLM															*/
/* Comentario: Ejecuta la modificacion Cliente			*/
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
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Clientes/ErrorMessg.php?mensaje={$msg}");
	exit;
}

/* obtengo el id del usuario logueado para poder actualizar el expediente */
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

//nombre relacionados a actArt
$update="Update CLI_Clientes set ";
$c1="ApyNom='". strtoupper($_POST['apellido'].",".$_POST['nombres']) ." ',";
$c2="tipoDoc='" . $_POST['tipoDoc'] ."' , ";
$c3="nroDoc=". $_POST['documNro'] ." , ";
$c4="Nacionalidad='" . $_POST['tipoPais']."' , ";
$c5="estaCivil='".$_POST['idEstado']."' , " ;
$c6="domicilio='" . fcnEsNulo($_POST['domicilio'])."', ";
$c7="localidad='". fcnEsNulo($_POST['localidad'])."' , ";
$c8="codPostal='".fcnEsNulo($_POST['codPostal'])."' , ";
$c9="provincia=".$_POST['idProvincia']." , ";
$c10="telParticular='". $_POST['telPartic']."' , ";
$c11="telAdicional='".fcnEsNulo(strtoupper($_POST['telAdic']))."' , ";
$c12="email='". $_POST['email']."' , ";
$c13="observacion='". strtoupper($_POST['obs'])."', ";
$c14="fecUmod=sysdate(), UsrUmod=". $idusuario;
$where=" where idCliente= " .$_POST['idCliente'];
$SqlUpdCte=$update .$c1 . $c2 . $c3 . $c4 . $c5 . $c6 . $c7 . $c8 . $c9 . $c10. $c11 .$c12 .$c13 .$c14 .$where;


//echo $SqlUpdCte ."<BR>";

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

		mysql_db_query($_SESSION['bddConnect'],$SqlUpdCte,$link);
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
	$mensaje="Se Actualizo correctamente el Cliente...." ;
	$texto="Volver";
	$pagina="http://" .$SERVIDOR ."/{$DIRWORK}/Clientes/lstCliente.php";
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

    ?>