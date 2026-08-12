<?php 
/****************************************************************************************/
/* Pagina : causaSeguimiento.php															*/
/* Funcion: Listado de Caratulas				 										*/
/* Relizado por:Roxana Maturo														*/
/* Fecha : 14/11/03																*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra un puldown con lss Caratulas  y envia la query    				*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
if(!isset($fileLog))
	include('../Include/funciones.php');
	
$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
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
	$pagina="http://{$SERVIDOR}/{${$DIRWORK}}/index.htm";	
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/". $DIRWORK."/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}

 if(!isset($cmdEnviar)) 
 {
?>

<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>

<img src="../Imagenes/ico70.jpg" width="36" height="39" border="no"> <font class="titulo"> 
<?php  echo "Seguimiento de la Causa";
	if ($accion >= 0 )
			echo "<HR>"; 
?>

	<form action="ConsSeguimiento.php?idExpediente=<?php  echo $idExpediente; ?>&titulo=<?php  echo "Seguimiento de la Causa" ?>" method="post" name="frmSeguimoiento">
	<table>
		<tr>	
			
      <td><img src="../Imagenes/Caratula.gif" border="no"></td><td><?php  include ('../Include/CboExpedientes.php'); ?></td>
			<td><input type="submit" name="cmdEnviar" value="Consultar"></td>
		</tr>
	</table>
	</form>
<?php 
}?> 