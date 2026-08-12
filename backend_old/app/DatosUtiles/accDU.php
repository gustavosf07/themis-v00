<?php 
/****************************************************************************************/
/* Pagina :acc.php																	*/
/* Funcion:Define que accion se ha seleccionado realizar con datos utiles				*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Se recibe un parametro desde la pagina datosutiles.htm				*/
/*		Parametro Valor 1=listar											*/
/*						2=agregar								*/
/*						3=modificar									*/
/*									*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
	include('../Include/funciones.php');
	

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	echo $filelog;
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

switch($accion)
{
	case 0: $titulo="Listar";break;
	case 1: $titulo="Agregar";break;
	case 2: $titulo="Modificar";break;
	default: $titulo="";break;
}
?>
<html>
<head>
</head>
<body>
		<?php 
			switch($accion)
			{
				case  0: include('DUlistar.php');break;
				case  1: include('DUagregar.php');break;				
				case  2: include('DUmodificar.php');break;
				default: break;				
			}
		?>
</body>
</html>