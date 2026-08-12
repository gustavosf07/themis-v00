<?php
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

echo "<SELECT name=veces class=\"cuadroTexto\">";
echo "<OPTION value=1>1</OPTION>";
	for($i=2;$i<=5;$i++)
	{
		  if($i == $SelVeces)
			  echo "<Option value=".$i." class=\"cuadroTexto\" SELECTED>".$i."</OPTION>"; 
		  else
			  echo "<Option value=".$i." class=\"cuadroTexto\">".$i."</OPTION>"; 
	}
	echo "</SELECT>";
?>
