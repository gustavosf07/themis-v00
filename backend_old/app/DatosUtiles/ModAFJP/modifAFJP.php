<?php 
/****************************************************************************************/
/* Pagina : modifAFJP.php															*/
/* Funcion: Consulta LA AFJP										*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 17/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta AFJP PARA SU MODIFICACION 		*/
/* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

include('../../Include/funciones.php');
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

$StrSql = "SELECT idEmpresa, razonSocial, domicilio,localidad, telParticular, email,web
          FROM CLI_empresas where tipo=3 ";
?>
<html>
<head>
	<link href="../../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../../imagenes/ico12.jpg" width="39" height="39"> <font class="titulo"> Modificar Datos AFJP 
</font>
<?php   
	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno == 0)
		{
			echo "<TABLE width=\"95%\">";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Empresa N•</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Razon Social</FONT></TD>";			
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Domicilio</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Telefono</FONT></TD>";
   			echo "<TD ><FONT  Class=\"mediumFonts\" >Email</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";
			echo "</TR>";
			echo "<tr> Seleccionar la N• para modificar: </Tr>";

			while($rc = mysql_fetch_array($resultado))
			{
				if($i==0)
				{
					echo "<TR Class=\"filaTipo3\">";$i=1;
				}
			  	else
				{
				   	echo "<TR Class=\"filaTipo4\">";$i=0;
				}
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actAFJP.php?idEmpresa={$rc['idEmpresa']}\">{$rc['idEmpresa']}</a></Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rc['razonSocial'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rc['domicilio'])     ."</center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rc['telParticular'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rc['email'])."</center></FONT></TD>";								
				echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"../DelEmpresa.php?idEmpresa={$rc['idEmpresa']}\">Eliminar</a></center></FONT></TD>";								
	
				echo "</TR>";
			}
	
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link);
		}
	}
	
?>
<BR><BR><BR>
<a href="../../DatosUtiles/DUmodificar.php"><img src="../../Imagenes/volver.gif" border="no"></a> 
</body>
</html>