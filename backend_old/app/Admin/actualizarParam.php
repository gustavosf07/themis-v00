<?php 
/****************************************************************************************/
/* Pagina : actualizaPara,.php														*/
/* Funcion: Actualiza los parametros de EnviMe en la registry 							*/
/* Relizado por:  Veronica Galati														*/
/* Fecha : 28/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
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
?>
<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="MediumFonts">

<?php 
//  $output = exec("c:\\apache\\htdocs\\{$DIRWORKS}\\ejec\\test.exe",$err);
  // echo $output;
//  echo "FIN";

// Obtengo los valores actuales de la Registry
$cmd = "c:\\apache\\htdocs\\{$DIRWORK}\\ejec\\grabarReg.exe ";

$logDir=str_replace("\\\\","\\",$mlogDir);

exec($cmd."LogDir ".$logDir);
//exec($cmd."LogPrintonScreen ".$monScreen);

exec($cmd."myDSN ".$mmyDSN);
exec($cmd."myHost ".$mmyHost);
exec($cmd."myPwd ".$mmyPwd);
exec($cmd."myUsr ".$mmyUsr);

exec($cmd."SmtpHost ".$msmtpHost);
exec($cmd."SmtpPort ".$msmtpPort);
exec($cmd."SmtpOrigen ".$msmtpOrigen);

?>
	<font color="#0000FF" class="titulo"><p align="center"><strong> Los paramentros se actualizaron correctamente</strong></p></font>	


</body>
</html>