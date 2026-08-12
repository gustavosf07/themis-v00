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

$idCliente = $_POST['idCliente'] ; 

$StrSql="select distinct a.idTestigo, a.TipoTestigo, a.ApyNom, a.Domicilio, 
		 				 a.localidad, a.telParticular,b.idExpediente 
		 from EXP_testigos a , EXP_Expedientes b , EXP_TestigoCaso c ,CLI_Clientes d
		 where a.idTestigo = c.idTestigo and c.idExpediente = b.idExpediente 
			   and b.idCliente=" . $idCliente;

$StrSqlCli="select ApyNom from CLI_Clientes where idCliente = ". $idCliente ;

	$link1 = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link1)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	$resultadoCli=mysql_db_query($_SESSION['bddConnect'], $StrSqlCli,$link1);
	if(mysql_errno($link1) != 0)
	{
		$mensaje="Error al buscar Apellido y nombre del cliente [{$idCliente}]";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje  . " " . $StrSqlCli);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	
	$rctClie=mysql_fetch_array($resultadoCli);
	$cliente=$rctClie['ApyNom'];
	
	mysql_select_db ($_SESSION['bddConnect'], $link1);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link1);
	if (mysql_errno($link1) != 0)
	{
				$mensaje="{$PHP_SELF}:Error al ejecutar la query. " .mysql_errno($link1) ." ".  mysql_error($link1);
				$pagina="javascript:history.back();";
				$texto="Volver";
				logText($fileLog,$mensaje);
				header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
				exit;
			}				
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
?> </font> <img src="../Imagenes/ConsTestigClie.gif" border="no"> <br><Font face=Tahoma size=2><BR>
</FONT><Font size=2><font color="#000099" size="4"><strong>Cliente:</strong></font></FONT><Font face=Tahoma size=2><font color="#000099" size="4"><strong><font color="#669966" size="2"> 
</font><font color="#669966"><?php  echo strtoupper($cliente)?> </font></strong></font></FONT> 
<br><br>

<font color="#000099" size="4" face="Times New Roman, Times, serif"><strong>Testigos:</strong></font> 
<TABLE>
			<TR Class="filaTipoHead">
			<TD ><FONT  Class="mediumFonts" >Testigo ID.</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Expediente #</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Tipo Testigo</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Apellido,Nombres</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Direccion</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Localidad</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Telefono</FONT></TD>
			
			</TR>

<?php  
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
			//	echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelTestigo.php?idTestigo={$rcsTestigo['idTestigo']}\">Eliminar</a></center></FONT></TD>";
				echo "</TR>";
			}
?>
			</TABLE>
			<FONT  Class="SmallFonts"><?php  echo  mysql_num_rows($resultado); ?> registros encontrados</Font>
   		 <?php  mysql_close($link1) ?>
<BR>
<BR><BR>
<a href="accCausa.php?accion=3"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>
