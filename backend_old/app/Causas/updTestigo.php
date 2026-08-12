<?php 
/***************************************************************************************/
/* Pagina : updTestigo.php																		*/
/* Funcion: actualiza los datos del  testigo seleccionado 							*/
/* Realizado por: Gustavo San Felipe														*/
/* Fecha : 30/07/2003																				*/
/* Objetivo: Proyecto SGL - UNLM															*/
/* Comentario: Ejecuta la modificacion de los datos del testigo 					*/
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
	//echo $filelog;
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

/* obtengo el id del usuario logueado para poder actualizar el expediente */
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
echo $_POST['Domicilio'];

$update="Update EXP_Testigos set ";
$c1="tipoTestigo=1, ";
$c2="ApyNom='". strtoupper($_POST['apellido'].",".$_POST['nombres']) ." ', ";
$c3="tipoDoc='" . $_POST['tipoDoc'] ."' , ";
$c4="nroDoc=". $_POST['documNro'] ." , ";
$c5="Nacionalidad='" . $_POST['tipoPais']."' , ";
$c6="estaCivil=".$_POST['idEstado']." , " ;
$c7="Domicilio='".strtoupper($domicilio)."', ";
$c8="Localidad='". fcnEsNulo($_POST['localidad'])."' , ";
$c9="codPostal=".fcnEsNulo($_POST['codPostal'])." , ";
$c10="provincia=".$_POST['idProvincia']." , ";
$c11="telParticular='". fcnEsNulo($_POST['telPartic'])."' , ";
$c12="telAdicional='".fcnEsNulo($_POST['telAdic'])."' , ";
$c13="fecNacimiento='".fcnSetFechas(2,$_POST['fecNacimiento'])."', ";
$c14="email='". $_POST['email']."' , ";
$c15="observacion='". strtoupper($_POST['txtobserv'])."', ";
$c16="fecUmod=sysdate(), UsrUmod=". $idusuario;
$where=" where idTestigo= " .$_POST['idTestigo'];
logText (fileLog, "Domicilio:". $_POST['Domicilio']);
$SqlSqlUpdTest=$update . $c1 . $c2 . $c3 . $c4 . $c5 . $c6 . $c7 . $c8 . $c9 . $c10 . $c11 . $c12 . $c13 . $c14 . $c15 . $c16 . $where;
//echo $SqlSqlUpdTest;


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
			
		mysql_db_query($_SESSION['bddConnect'],$SqlSqlUpdTest,$link);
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
	$mensaje="Se Actualizo correctamente el Testigo" ;
	$texto="Volver";
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=3";
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			

?>

