<?php 
/****************************************************************************************/
/* Pagina : consEmpresa.php															*/
/* Funcion: Consulta  la empresa para  eliminar o modificar 										*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por el cte selecionado y muestra el resultado en una tabla 	*/
/* 																						*/
/****************************************************************************************/
require('../Include/funciones.php');
if(!isset($fileLog))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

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
 
$StrSql = "SELECT * FROM CLI_Clientes where idCliente = ". $_POST['idCliente'];
//echo $StrSql;
?>
<html>
<html>
<head>
<title>Seleccionar Cliente</title>
<strong><font color="#0033CC" size="4">Empresa Selecionada: </font></strong><br>
<br>
<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php 
	//echo $StrSql ."<BR>";
	$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno($link) == 0)
		{
			echo "<TABLE>";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Nro</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Apellido </FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Domicilio</FONT></TD>";			
			//echo "<TD ><FONT  Class=\"mediumFonts\" >Codigo Postal</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Telefono</FONT></TD>";
		//	echo "<TD ><FONT  Class=\"mediumFonts\" >Tel.Adicional</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Email</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Observacion</FONT></TD>";
		//	echo "<TD ><FONT  Class=\"mediumFonts\" >Opcion</FONT></TD>";
			echo "</TR>";
			while($rcs = mysql_fetch_array($resultado))
			{
				if($i==0)
				{
					echo "<TR Class=\"filaTipo3\">";
					$i=1;
				}
			  	else
				{
				   	echo "<TR Class=\"filaTipo4\">"; 
					$i=0;
				}
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"accEmpresa.php?idCliente={$rcs['idCliente']}\">{$rcs['idCliente']}</a></Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['domicilio'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['telParticular'])."</center></FONT></TD>";								
				//echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['telAdicional'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['email'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['observacion'])     ."</center></FONT></TD>";				
				//echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcs['web'])."</center></FONT></TD>";								
			//	echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"delCliente.php?idCliente={$rcs['idCliente']}\">Eliminar</a></center></FONT></TD>";								
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
		}
		mysql_close($link);
	}
?>
<p><BR>
<BR><BR>
  <a href="../Clientes/lstEmpresa.php"><img src="../Imagenes/volver.gif" width="65" height="16" border="no"></a> 
</p>
</body>
</html>