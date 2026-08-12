<?php 
/****************************************************************************************/
/* Pagina : lstExpedientes.php															*/
/* Funcion: Listado de expedientes				 										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 25/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra un puldown con los Expedientes y envia la query    				*/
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
	<form action="ConsTestigosExped.php?titulo=<?php  echo $titulo ?>" method="post" name="frmConsTestExp">
  <font color="#000099" size="4"><strong>Seleccione la Car&aacute;tula para saber 
  el Cliente y Testigo asociado: </strong> </font> 
  <table>
		<tr>	
			
      <td><img src="../Imagenes/Expediente2.gif" border="no"></td><td><?php  include ('../Include/CboExpedientesTestigo.php'); ?></td>
			<td><input type="submit" name="cmdEnviar" value="Consultar"></td>
		</tr>
	</table>
	</form>
<?php 
 }
?>