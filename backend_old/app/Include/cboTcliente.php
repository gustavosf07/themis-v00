<?php 
/****************************************************************************************/
/* Modulo: cboTcliente.php																*/
/* Funcion : arma y muestra un combobox(pulldown) con los tipos de cliente			*/
/* Program.: Roxana Maturo															*/
/* Fecha   : 10/08/03																	*/
/****************************************************************************************/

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

$link=mysql_connect($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if(!$link)
{
	$mensaje="Error no se pudo establecer la conexion a la Base de Datos";
	$pagina="javascript:history.back();";
	$texto="Volver";
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}
else
{
	$StrSql="Select indice, Nombre from CLI_Categoria";
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0)
	{
		echo "<SELECT name=tipoCli class=\"cuadroTexto\">";
		echo "<Option value=\"null\">Seleccionar</Option>";
		while($rs=mysql_fetch_array($resultado))
		{
		  if(!isset($flgUpdEstados)) 
		  	echo "<OPTION value={$rs['indice']} Class=\"SmallFonts\" >" . $rs['Nombre']."</OPTION>" ;	  			  
		  else 
		  	if($rs['indice']==$estado)
				  echo "<OPTION value={$rs['indice']} Class=\"SmallFonts\" SELECTED>" . $rs['Nombre']."</OPTION>" ;
			else		 		  
				echo "<OPTION value={$rs['indice']} Class=\"SmallFonts\" >" . $rs['Nombre']."</OPTION>" ;	  			  
		}
		echo "</SELECT>";
	}
	else
	{
		$mensaje="Error(".mysql_errno($link) ."):". mysql_error($link);
		$pagina="javascript:history.back();";
		$texto="Volver";
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	}
	mysql_close($link);
}

?>


