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

echo "<SELECT name=frecuencia class=\"cuadroTexto\">";
echo "<OPTION></OPTION>";

	for($i=5;$i<60;$i+=5)
	{
		if($i<10)
		{
		  if($i == $SelFrec)
			  echo "<Option value=".$i." class=\"cuadroTexto\" SELECTED>0".$i."</OPTION>"; 
		  else
  			  echo "<Option value=".$i." class=\"cuadroTexto\">0".$i."</OPTION>"; 
		}
		else {
		  if($i == $SelFrec)
			  echo "<Option value=".$i." class=\"cuadroTexto\" SELECTED>".$i."</OPTION>"; 
		  else
	  		  echo "<Option value=".$i." class=\"cuadroTexto\">".$i."</OPTION>"; 
		}
	}
	echo "</SELECT>";
?>