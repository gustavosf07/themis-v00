<?php 
/****************************************************************************************/
/* Pagina : lstFechas.php																*/
/* Funcion: Mostrar las Fechas desde hasta para consultar expedientes					*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 27/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra un puldown con las fechas desde-hasta y envia a ejecutar la query*/
/* 																						*/
/****************************************************************************************/
require('../Include/funciones.php');
if(!isset($fileLog))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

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

 if(!isset($cmdEnviar)) 
 {
?>
	<form action="ConsCausaFecha.php?titulo=<?php  echo $titulo ?>" method="post" name="frmConCausaFecha">
	<table>
		<tr>	
			<td valign="top">Fecha Desde</td><td><?php  $flag=5; include ('../Include/CboFecha.php'); ?></td>
		</tr>						
		<tr>
			<td valign="top">Fecha Hasta</td><td><?php  $flag=6; include ('../Include/CboFecha.php'); ?></td>			
		</tr>
		<tr>
			<td><input type="submit" name="cmdEnviar" value="Consultar"></td>
		</tr>
	</table>
	</form>
<?php 
 }
?>