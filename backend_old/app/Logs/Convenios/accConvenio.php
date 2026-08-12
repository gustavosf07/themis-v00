<?php 
/****************************************************************************************/
/* Pagina :accConvenio.php																	*/
/* Funcion: Convenio														*/
/* Relizado por: Juan Diaz / Veronica Galati														*/
/* Fecha : 18/10/03																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: Se recibe un parametro desde la pagina convenio.htm				*/
/*		Parametro Valor 1=visitar											*/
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
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";	
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}

switch($accion)
{
	case 0: $titulo="Crear Convenio";break;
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
				case  0: include('../Convenios/ConvenioCompletar.php');break;
				default: break;				
			}
		?>
</body>
</html>