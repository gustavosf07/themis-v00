<?php 
/****************************************************************************************/
/* Modulo: cboTdoc.php									*/
/* Funcion : arma y muestra un combobox(pulldown) con los tipos de documento		*/
/* Program.: Gustavo San Felipe								*/
/* Fecha   : 10/04/2003									*/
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

mysql_select_db ($_SESSION['bddConnect'], $link);

$StrSql="Select idTipoDoc,Descripcion from CLI_Documentos";
$resultado = mysql_db_query ($_SESSION['bddConnect'],$StrSql);

if (mysql_errno($link) == 0 )
{
	echo "<LINK REL=\"stylesheet\" Type=\"text/css\" HREF=\"//localhost/{$DIRWORK}/estilos/themis2.css\">";

	echo "<SELECT name=tipoDoc CLASS=\"CuadroTexto\" >";
	echo "<OPTION value=0>Seleccionar</OPTION>";
	while($row=mysql_fetch_array($resultado))
	{
		if(!isset($tipoDoc))
				echo "<OPTION value={$row[idTipoDoc]}>{$row[Descripcion]}</OPTION>";
		else
				{
					if($tipoDoc == $row['idTipoDoc'])
							echo "<OPTION value={$row[idTipoDoc]} SELECTED>{$row[Descripcion]}</OPTION>";
					else
						   echo "<OPTION value={$row[idTipoDoc]}>{$row[Descripcion]}</OPTION>";
				}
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
?>
