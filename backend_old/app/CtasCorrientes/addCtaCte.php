<?php 
/****************************************************************************************/
/* Pagina :addCtaCte.php																*/
/* Funcion: reliza el  alta fisica en CtaCte				*/
/* Relizado por: Roxana Maturo														*/
/* Fecha :21/09/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

	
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
/* Obtengo el ultimo numero de credito */
logText($fileLog,"Accion  :[Buscando id secuencial de nro Credito en tabla parametros]\n");
$param=14;
getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
$nroCredito=$valorNum;
$nroCredito++;

/* obtengo el id del credito logueado para poder crear el evento y asignarselo */
logText($fileLog, "Accion :[Buscando idPersonal en tabla usuario]\n");
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
logText($fileLog, "idPersonal:[". $idusuario ."]\n");

$b= ($_POST['id']); //por el momento hasta que lo obtengo de convenio
$c=$_POST['letra']." ".fcnEsNulo($_POST['factRecibo']);
$g=$_POST["evAnio"]."-".$_POST["evMes"]."-".$_POST["evDia"];
//$g=fcnEsNulo($_POST['fecha']);
$d=fcnEsNulo($_POST['cuotaCant']);
$e=fcnEsNulo($_POST['importe']);
$f=fcnEsNulo(strtoupper($_POST['observacion']));

/* Armo la query para insertar la empresa */ 
$insert="Insert into CLI_Creditos (idCredito, idConvenio,cuotaCant,importe,";
$insert=$insert ."factRecibo,fechaAlta,observacion,fecAlta,fecUmod,usrAlta,usrUmod) values";
$valores="(" . $nroCredito. ",".$b.", '". $d ."' ,'". $e ."','". $c ."','". $g ."','". $f ."'";
$valores=$valores .", sysdate() , sysdate(), ". $idusuario.",".$idusuario .")";
	
$SqlInsCtaCte= $insert .$valores;

//echo $SqlInsCtaCte ."<BR>"; 


/* Query para actualizar el numero de ctacte */
 $StrSqlUpdTest="Update parametros set valorNum = " .$nroCredito .",valorStr='".$nroCredito."' where idParametro = " .$param ;

// echo $StrSqlUpdTest . "<BR>" ; 

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno($link) != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
			mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
			mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdTest,$link);
			if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar el secuencial de Credito . Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}
			
			mysql_db_query($_SESSION['bddConnect'],$SqlInsCtaCte,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo insertar el alta de credito .Error [".mysql_errno($link)."]:".mysql_error($link);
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

	$mensaje="Se dio de alta correctamente el alta en Cuentas Ctes." ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/CtasCorrientes/formCtaCte.php";
	$texto="Menu Principal Datos Utiles";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			
			
?>