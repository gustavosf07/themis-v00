<?php 
/****************************************************************************************/
/* Pagina :DUadd.php																*/
/* Funcion: reliza el  alta fisica de un dato util				*/
/* Relizado por: Roxana Maturo														*/
/* Fecha :10/08/03																	*/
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
/* Obtengo el ultimo numero de empresa */
logText($fileLog,"Accion  :[Buscando id secuencial de nro Empresa en tabla parametros]\n");
$param=13;
getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
$nroEmpresa=$valorNum;
$nroEmpresa++;

/* obtengo el id del empresa logueado para poder crear el evento y asignarselo */
logText($fileLog, "Accion :[Buscando idPersonal en tabla usuario]\n");
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
logText($fileLog, "idPersonal:[". $idusuario ."]\n");

$a=$_POST['idTipoEmp'];
$b= strtoupper($_POST['nombre']);
$c=fcnEsNulo(strtoupper($_POST['domicilio']));
$d=fcnEsNulo(strtoupper($_POST['localidad']));
$e=fcnEsNulo($_POST['codPostal']);
$f=fcnEsNulo($_POST['idProvincia']);
$g=fcnEsNulo($_POST['telPartic']);
$h=fcnEsNulo($_POST['telAdic']);
$i=fcnEsNulo($_POST['email']);
$j=fcnEsNulo($_POST['web']);

/* Armo la query para insertar la empresa */ 
$insert="Insert into CLI_Empresas (idEmpresa,tipo,razonSocial,domicilio,localidad,codPostal,provincia,";
$insert=$insert ."telParticular,telAdicional,email,fecAlta,fecUmod,usrAlta,usrUmod,web) values";
$valores="(" . $nroEmpresa. ",".$a.", '". $b ."' ,'". $c ."','". $d ."','" .$e."','".$f."',";
$valores=$valores ."'".$g ."','".$h."','".$i."', sysdate() , sysdate(), ". $idusuario.",".$idusuario .",'".$j."')";
	
$SqlInsEmpresa= $insert .$valores;

//echo $SqlInsEmpresa ."<BR>"; 


/* Query para actualizar el numero de empresa */
 $StrSqlUpdTest="Update parametros set valorNum = " .$nroEmpresa .",valorStr='".$nroEmpresa."' where idParametro = " .$param ;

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
					$mensaje = "No se pudo actualizar el secuencial de Empresa . Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}
			
			mysql_db_query($_SESSION['bddConnect'],$SqlInsEmpresa,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo insertar la nueva empresa .Error [".mysql_errno($link)."]:".mysql_error($link);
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

	$mensaje="Se dio de alta correctamente la Empresa" ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/DatosUtiles/accDu.php?accion=1";
	$texto="Menu Principal Datos Utiles";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			
			
?>