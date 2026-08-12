<?php 
/****************************************************************************************/
/* Pagina :accCausas.php																	*/
/* Funcion:Define que accion se ha seleccionado realizar con una causa				*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 21/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Se recibe un parametro desde la pagina Causas.htm				*/
/*		Parametro Valor 1= Alta de causa											*/
/*						2= Modificacion 								*/
/*						3= Eliminacion 									*/
/*						4= Consulta 									*/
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
	header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}

switch($accion)
{
	case 0: $titulo="Agregar Causa";break;
	case 1: $titulo="Consultar Causa";break;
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
				case  0: include('CausaAgregar.php');break;
				case  1: include('CausaConsultar.php');break;				
				case  2: include('CausaAddTestigo.php');break;
				case  3: include('CausaConsTestigos.php');break;
				case 4: include('CausaSeguimiento.php');break;			
				default: break;				
			}
		?>
</body>
</html>