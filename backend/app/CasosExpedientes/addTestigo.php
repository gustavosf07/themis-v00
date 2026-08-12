<?php 
/****************************************************************************************/
/* Pagina :AddTestigo.php																*/
/* Funcion: reliza el  alta fisica de un Testigo asociado a un expediente				*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../Include/funciones.php');
if(!isset($SERVIDOR))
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
/* Obtengo el ultimo numero de testigo */
logText($fileLog,"Accion  :[Buscando id secuencial de nro testigo en tabla parametros]\n");
$param=11;
getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
$nroTestigo=$valorNum;
$nroTestigo++;

/* obtengo el id del usuario logueado para poder crear el evento y asignarselo */
logText($fileLog, "Accion :[Buscando idPersonal en tabla usuario]\n");
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
logText($fileLog, "idPersonal:[". $idusuario ."]\n");

$apynom= strtoupper($_POST['apellido']).",". strtoupper($_POST['nombres']);
$tipoDoc=strtoupper($_POST['tipoDoc']);
$nroDoc=$_POST['documNro'];
$nacionalidad=strtoupper($_POST['nacionalidad']);
$estCivil=$_POST['idEstado'];

$domicilio=fcnEsNulo(strtoupper($_POST['domicilio']));
$localidad=fcnEsNulo(strtoupper($_POST['localidad']));
$codPostal=fcnEsNulo($_POST['codPostal']);
$provincia=fcnEsNulo($_POST['idProvincia']);
$telParticular=fcnEsNulo($_POST['telPartic']);
$telAdicional=fcnEsNulo($_POST['telAdic']); 
$FecNacimiento=fcnEsNulo( "'". $_POST['cliAnio']."-".$_POST['cliMes']."-".$_POST['cliDia']."'");
$email=fcnEsNulo($_POST['email']);
$observacion =fcnEsNulo(strtoupper($_POST['txtobserv']));

/* Armo la query para insertar el testigo asociado al expediente seleccionado */ 
$comando="Insert into EXP_Testigos Values(";
$valores="{$nroTestigo}, 1 ,'". $apynom ."' , '" . $tipoDoc ."' , ". $nroDoc ." , '". $nacionalidad ."' , " ;
$valores = $valores . $estCivil ." , '". $domicilio ."' , '".$localidad ."' , ".$codPostal ." , " .$provincia ." , '". $telParticular ."' , ifnull(";
$valores = $valores . "'".$telAdicional ."' , null) , ". $FecNacimiento ." , '". $email ."' , '".$observacion;
$valores = $valores ."' , sysdate() , sysdate() , " . $idusuario ." , " .$idusuario  .")" ;

$StrSqlInsTestigo = $comando . $valores;
 // echo $StrSqlInsTestigo ."<BR>"; 

/* Armo la query para asociar el expediente con el testigo */ 
$StrSqlInsExpTest="Insert into EXP_TestigoCaso( idExpediente , idTestigo, fecAlta) values (" .$_POST['idExpediente']." , ". $nroTestigo ." , sysdate() )" ;
// echo $StrSqlInsExpTest ."<BR>";

/* Query para actualizar el numero de testigo */
$StrSqlUpdTest="Update parametros set valorNum = " .$nroTestigo .",valorStr='".$nroTestigo."' where idParametro = " .$param ;

// echo $StrSqlUpdTest . "<BR>" ; 

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/".$DIRWORK."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
			mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);

			mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdTest,$link);
			if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar el secuencial de Testigo . Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}
			
			mysql_db_query($_SESSION['bddConnect'],$StrSqlInsTestigo,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo insertar el nuevo testigo .Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}			

			mysql_db_query($_SESSION['bddConnect'],$StrSqlInsExpTest,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo crear la relacion Testigo-Expediente. Error [".mysql_errno($link)."]:".mysql_error($link);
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

	$mensaje="Se dio de alta correctamente el testigo" ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
	$texto="Inicio";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			
			
?>