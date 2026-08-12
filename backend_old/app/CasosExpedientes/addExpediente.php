<?php 
/******************************************************************************************/
/* Pagina : addExpediente.php																		*/
/* Funcion: Realiza el alta de un expediente en la base de datos					*/
/* Relizado por: Gustavo San Felipe																*/
/* Fecha : 28/04/2003																					*/
/* Objetivo: Proyecto SGL - UNLM																*/
/* Comentario:  recibe los parametros cargados desde CasExpAgregar.php	*/
/* 																												*/
/******************************************************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	// echo $filelog;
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

/* Obtengo el ultimo numero de expediente */
logText($fileLog,"Accion  :[Buscando id secuencial de nro evento en tabla parametros]\n");
$param=5;
getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
$nroExpediente=$valorNum;
$nroExpediente++;

/* armo la cadena sql para actualizar el numero de expediente en la tabla de parametros */
$StrSqlUpdExp="Update parametros Set valorNum=".$nroExpediente.",valorStr='{$nroExpediente}' Where idParametro = ". $param;
 logText($fileLog ,"Comando :[". $StrSqlUpdExp ."]\n");

/* obtengo el id del usuario logueado para poder crear el evento y asignarselo */
logText($fileLog, "Accion :[Buscando idPersonal en tabla usuario]\n");
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
logText($fileLog, "idPersonal:[". $idusuario ."]\n");

$fechSucesoExp=$_POST["expSucesoAnio"]."-".$_POST["expSucesoMes"]."-".$_POST["expSucesoDia"];

$caratula = strtoupper($_POST['caratula']) ;

$StrSqlInsExp="Insert into EXP_Expedientes values(". $nroExpediente." , '". $caratula ."' , ". $_POST['idCliente'];
$StrSqlInsExp=$StrSqlInsExp ." , '". $fechSucesoExp ."' , '".$_POST['txtDescripExped'];
$StrSqlInsExp=$StrSqlInsExp ."' , sysdate() , sysdate() , " . $idusuario ." , " . $idusuario .", '" . $_POST['nroExp']."', ". $_POST['usuario'].")";
logText($fileLog,"Query:".$StrSqlInsExp);

//echo $StrSqlInsExp ;

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/" .$DIRWORK ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
			mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
			mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdExp,$link);
			if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar el secuencial de Expediente . Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}

			mysql_db_query($_SESSION['bddConnect'],$StrSqlInsExp,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo insertar el nuevo expediente . Error [".mysql_errno($link)."]:".mysql_error($link);
					//$mensaje=$StrSqlInsExp;
					logText($fileLog,"Comando:".$StrSqlInsExp);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}

			mysql_db_query($_SESSION['bddConnect'],"commit");
			mysql_close($link);

	}
	$mensaje="Se dio de alta correctamente el Expediente" ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=0";
	$texto="Inicio";
	logText($fileLog, $mensaje);
  	include("../Include/MensajesOk.php");
 //	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
?>