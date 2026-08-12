<?php 
if(isset($fileLog))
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
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";	
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}
	$flag=3;
	echo "<Input type=checkbox name=flgNewAlarma><Font face=tahoma color=Blue size=2> Activar Alarma</FONT><BR>"; 
	echo "<Table border=0>";
	echo "<TR><TD class=\"colresaltada2\">Fecha Alarma</TD><TD>";
	include('../Include/Cbofecha.php');
	echo "</TD></TR>";
	echo "<TR><TD class=\"colresaltada2\">Hora Alarma &nbsp;</TD><TD>";
	include('../Include/CboHoras.php');
	echo "</TD></TR>";
	echo "<TR><TD class=\"colresaltada2\">Frecuencia</TD><TD>&nbsp;";
	include('../Include/CboFrecuencia.php');
	echo "</TD></TR>";
	echo "<TR><TD class=\"colresaltada2\">Destinatario</TD><TD>&nbsp;";
	include('./destinatarios.php');
	echo "</TD></TR>";
	echo "</TABLE>";
?>