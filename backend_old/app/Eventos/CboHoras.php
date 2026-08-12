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

if ($flag==1)
{
	$nombreHora="evHora";
	$nombreMinu="evMinuto";
}
else
{
	$nombreHora="alHora";
	$nombreMinu="alMinuto";
}		
echo "<HEAD>";
echo "	<LINK REL=\"stylesheet\" Type=\"text/css\" href=\"../Estilos/themis2.css\">";
echo "</HEAD>";
echo "<TABLE>";
echo "<TR><TD>";
	echo "<Select name={$nombreHora} class=\"cuadroTexto\">";
//		echo "<OPTION></OPTION>";
		
			for($i=0;$i<24;$i++) { 
				if( $i == $horaActual) {
					if($i<10) {
					   echo "<OPTION value='{$i}' SELECTED>0{$i}</OPTION>"; 
					}
					else {
					   echo "<OPTION value='{$i}' SELECTED>{$i}</OPTION>"; 
					}
				}
				else {
					if($i<10) {
					   echo "<OPTION value='{$i}' >0{$i}</OPTION>"; 
					}
					else {
					   echo "<OPTION value='{$i}' >{$i}</OPTION>"; 
					}
				}
			}
		echo "</SELECT>";
		echo "</TD><TD> ";
		echo "<SELECT name={$nombreMinu} class=\"cuadroTexto\">";
        //echo "<OPTION></OPTION>";
		
		for($i=0;$i<60;$i++)
		{
			if ( $i == $minActual) {
				if($i<10) {
			  		echo "<Option value=".$i." SELECTED>0".$i."</OPTION>"; 
				}
				else {
			  		echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
				}
			}
			else {
				if($i<10) {
			  		echo "<Option value=".$i." >0".$i."</OPTION>"; 
				}
				else {
			  		echo "<Option value=".$i.">".$i."</OPTION>"; 
				}
			}
		}
		echo "</SELECT>";
echo "</TD></TR>";
echo "</TABLE>";
?>
