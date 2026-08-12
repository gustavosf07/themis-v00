<?php 
/****************************************************************************************/
/* Pagina : ConsExpCaratula.php															*/
/* Funcion: Consulta los expedientes por Caratula										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 27/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por usuario y muestra el resultado en una tabla 		*/
/* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

include('../Include/funciones.php');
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
	header("Location: http://".$SERVIDOR ."/".$DIRWORK."/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}

$select = "SELECT a.idExpediente,a.nroExp, b.ApyNom,a.fecSuceso , a.relato"; 
$from="FROM EXP_Expedientes a, CLI_Clientes b";
$where="WHERE  a.idCliente = b.idCliente  and a.idExpediente = ";
$StrSql = $select ." ". $from ." ".$where ;
?>
<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico12.jpg" width="39" height="39"> <font class="titulo"> <?php  echo $titulo;
	if ($accion >= 0 )
			echo "<HR>"; 
?></font>
<?php   
	$StrSql = $StrSql . $_POST['idExpediente'];
	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/".$DIRWORK."/Include/MensajesERR.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}

		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno == 0)
		{
			echo "<TABLE width=\"95%\">";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Exped. N°</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Carpeta. N°</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente</FONT></TD>";			
  			echo "<TD ><FONT  Class=\"mediumFonts\" >Fec.Suceso</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Suceso</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";
			echo "</TR>";
			
			while($rcsExpediente = mysql_fetch_array($resultado))
			{
				if($i==0)
				{
					echo "<TR Class=\"filaTipo1\">";$i=1;
				}
			  	else
				{
				   	echo "<TR Class=\"filaTipo2\">";$i=0;
				}
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">{$rcsExpediente['nroExp']}</a></Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['idExpediente'])    ."</Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".fcnSetFechas(1,strtoupper($rcsExpediente['fecSuceso'])) ."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['relato'])    ."</center></FONT></TD>";								
				echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">Eliminar</a></center></FONT></TD>";								
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link);
		}
		else
			{
					$mensajeError="Error:" . mysql_errno($Conn)." ".mysql_error($Conn)."\n";
					$mensaje="Error: No se pudo relizar la busqueda de expediente por el usuario seleccionado";
					$pagina="javascript:history.back();";
					$texto="Volver";
					logText($fileLog,$mensajeError);
					header("location: http://" .$SERVIDOR ."/".$DIRWORK."/MensajesErr.php?mensajes={$mensaje}&pagina={$pagina}&texto={$texto}");
					mysql_close($Conn);
					exit;
			}

?>
<BR><BR><BR>
<a href="accCasExp.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>