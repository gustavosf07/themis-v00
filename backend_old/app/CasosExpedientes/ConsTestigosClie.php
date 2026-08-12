<?php 
/****************************************************************************************/
/* Pagina : ConsTestigosClie.php 														*/
/* Funcion: Consulta los Testigos por cliente   										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por cliente  y muestra el resultado en una tabla 	*/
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
	// echo $filelog;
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

$select="select a.idTestigo,b.idExpediente, a.TipoTestigo, a.ApyNom,a.domicilio, a.localidad, a.telParticular";
$from=" from EXP_Testigos a, EXP_Expedientes b , EXP_TestigoCaso c  ";
$where=" where a.idTestigo = c.idTestigo and c.idExpediente = b.idExpediente  and b.idCliente =";

$StrSql=$select . $from .$where .$_POST['idCliente'];
$StrSqlCli="select ApyNom from CLI_clientes where idCliente = ". $_POST['idCliente'];
//logText($fileLog,"idCliente=[".$_POST['idCliente']."]");
//logText($fileLog,$StrSqlCli);
?>
<html>
<head>
<title>Untitled Document</title>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico42.jpg" width="43" height="39"> <font class="titulo"> 
<?php  echo $titulo;
	if ($accion >= 0 )
			echo "<HR>"; 
?>
</font> <img src="../Imagenes/ConsTestigClie.gif" border="no"> 
<?php 

	$link1 = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link1)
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
		$resultadoCli=mysql_db_query($_SESSION['bddConnect'], $StrSqlCli,$link1);
		if(mysql_errno($link1) != 0)
		{
			$mensaje="Error al buscar Apellido y nombre del cliente";
			$pagina="javascript:history.back();";
			$texto="Volver";
			//logText($fileLog,$mensaje);
			header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
			exit;
		}
		$rctClie=mysql_fetch_array($resultadoCli);
		$cliente=$rctClie['ApyNom'];
		// logText($fileLog,$StrSqlCli);
	}
		//logText($fileLog,$StrSql);
		mysql_select_db ($_SESSION['bddConnect'], $link1);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link1);
		if (mysql_errno($link1) == 0)
		{
			echo "<Font face=Tahoma size=2><BR> Cliente:".strtoupper($cliente)."</FONT>";
			echo "<TABLE>";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Testigo ID.</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Expediente #</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Testigo</FONT></TD>";	
			echo "<TD ><FONT  Class=\"mediumFonts\" >Apellido,Nombres</FONT></TD>";						
			echo "<TD ><FONT  Class=\"mediumFonts\" >Direccion</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Localidad</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Telefono</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";			
			echo "</TR>";
			while($rcsTestigo = mysql_fetch_array($resultado))
			{
				if($i==0)
				{
					echo "<TR Class=\"filaTipo1\">";
					$i=1;
				}
			  	else
				{
				   	echo "<TR Class=\"filaTipo2\">"; 
					$i=0;
				}
				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actTestigo.php?idTestigo={$rcsTestigo['idTestigo']} \">{$rcsTestigo['idTestigo']}</a></Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsTestigo['idExpediente'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsTestigo['TipoTestigo'])    ."</Center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsTestigo['ApyNom'])    ."</Center></FONT></TD>";												
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsTestigo['Domicilio'])    ."</Center></FONT></TD>";												
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsTestigo['localidad'])    ."</Center></FONT></TD>";												
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsTestigo['telParticular'])    ."</Center></FONT></TD>";												
				echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelTestigo.php?idTestigo={$rcsTestigo['idTestigo']}\">Eliminar</a></center></FONT></TD>";
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link1);
		}
		else
			{
				$mensaje="{$PHP_SELF}:Error al ejecutar la query. " .mysql_errno($link1) ." ".  mysql_error($link1);
				$pagina="javascript:history.back();";
				$texto="Volver";
				logText($fileLog,$mensaje);
				header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
			}				
?>
<BR>
<BR><BR>
<a href="accCasExp.php?accion=3"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>

</html>
