<?php 
/****************************************************************************************/
/* Pagina :CasExp.php																	*/
/* Funcion:Define que accion se ha seleccionado realizar con un expediente				*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 21/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Se recibe un parametro desde la pagina CasosExpedientes.htm				*/
/*		Parametro Valor 1= Alta de expediente											*/
/*						2= Modificacion de un expediente								*/
/*						3= Eliminacion de un expediente									*/
/*						4= Consulta de un expediente									*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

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
	header("Location: http://".$SERVIDOR ."/". $DIRWORK."/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

switch($accion)
{
	case 0: $titulo="Agregar Expediente";break;
	case 1: $titulo="Consultar Expediente";break;
	case 2: $titulo="Agregar Testigo";break;
	case 3: $titulo="Consultar Testigos";break;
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
				case  0: include('CasExpAgregar.php');break;
				case  1: include('CasExpConsultar.php');break;
				//case  2: include('CasExpAddTestigo.php');break;
				//case  3: include('CasExpConsTestigos.php');break;
				default: break;
			}
		?>
</body>
</html>