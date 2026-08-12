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
	header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}


$StrSql ="SELECT CAU_Causas.idCausa, EXP_Expedientes.nroExp, CLI_Clientes.ApyNom, 
		CAU_Fueros.Descripcion as Fuero ,CLI_SitCliente.descripcion as sitcliente,  
		CAU_TiposProceso.Descripcion as TipProceso,CAU_Causas.idFuero, 
		CAU_Causas.tipoProceso,CAU_Fueros.Descripcion as Fuero , CAU_Causas.Observacion,
		CLI_Clientes.idCliente, EXP_Expedientes.idCliente, CAU_Causas.idExpediente, 
		EXP_Expedientes.idExpediente, CAU_TiposProceso.Descripcion 
		FROM CAU_Causas, CAU_Fueros, CAU_TiposProceso, CLI_Clientes, EXP_Expedientes, CLI_SitCliente
		WHERE CAU_Causas.sitCliente= CLI_SitCliente.sitCliente AND
		CAU_Causas.idFuero=CAU_Fueros.idFuero AND 
		CAU_Causas.tipoProceso=CAU_TiposProceso.TipoProceso AND 
		CLI_Clientes.idCliente=EXP_Expedientes.idCliente AND 
		CAU_Causas.idExpediente= EXP_Expedientes.idExpediente AND 
		EXP_Expedientes.idExpediente= " .$_POST['idExpediente'];
		
logText($fileLog , $StrSql);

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
	//$StrSql = $StrSql . $_POST['idExpediente'];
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
			echo "<TD ><FONT  Class=\"mediumFonts\" >Causa</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Expediente</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente</FONT></TD>";			
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Fuero</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Situacion</FONT></TD>";
   			echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Proc.</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Observación</FONT></TD>";
			//echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";			
			echo "</TR>";
			
			while($rcsCausa= mysql_fetch_array($resultado))
			{
				if($i==0)
				{
					echo "<TR Class=\"filaTipo1\">";$i=1;
				}
			  	else
				{
				   	echo "<TR Class=\"filaTipo2\">";$i=0;
				}
				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actCausa.php?idCausa={$rcsCausa['idCausa']}\">". strtoupper($rcsCausa['idCausa'])."</a></Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsCausa['nroExp']."</Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['Fuero'])     ."</center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['sitcliente'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['TipProceso'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['Observacion'])    ."</center></FONT></TD>";								
				//echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelCausa.php?idCausa={$rcsCausa['idCausa']}\">Eliminar</a></center></FONT></TD>";				
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link);
		}
	}
	
?>
<BR><BR><BR>
<a href="accCausa.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>