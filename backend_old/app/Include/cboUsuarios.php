<?php 
/****************************************************************************************/
/* Modulo: cboUsuarios.php																*/
/* Funcion : arma y muestra un combobox(pulldown) con los usuarios						*/
/* Program.: Gustavo San Felipe															*/
/* Fecha   : 27/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																			*/
/* 																						*/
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

$StrSql="Select idPersonal, ApyNom from USR_Personal where tipoPersonal=1 order by ApyNom";
$resultado = mysql_db_query ($_SESSION['bddConnect'],$StrSql);

if (mysql_errno($link) == 0 )
{
	echo "<SELECT name=usuario CLASS=\"cuadroTexto\" >";
	echo "<Option value=\"null\">Seleccione un Abogado</Option>";
	while($row=mysql_fetch_array($resultado))
	{
	 if(!isset($flgCboUsuario)) 
	  	echo "<OPTION value={$row[idPersonal]} Class=\"SmallFonts\" >" . strtoupper($row[ApyNom])."</OPTION>" ;	  			  
	 else 
		  	if ($row['idPersonal']==$usr)
				  echo "<OPTION value={$row[idPersonal]} Class=\"SmallFonts\" SELECTED>" . strtoupper($row[ApyNom])."</OPTION>" ;
			else		 		  
				echo "<OPTION value={$row[idPersonal]} Class=\"SmallFonts\" >" . strtoupper($row[ApyNom])."</OPTION>" ;	  			  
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
