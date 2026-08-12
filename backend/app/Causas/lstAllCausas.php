<?php 
/****************************************************************************************/
/* Pagina : lstAllExpedientes.php															*/
/* Funcion: Consulta todos los expedientes 												*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 27/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra un listado con  todos los eventos						  		*/
/* 																						*/
/****************************************************************************************/

if(!isset($fileLog))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}
require('../Include/funciones.php');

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

$s1="Select a.idExpediente, a.nroExp, a.idCliente, b.ApyNom,c.Descripcion as SitCliente, d.Descripcion as Fuero, e.Descripcion as TipoProceso, date_format(a.fecAltaDia,\"%Y-%m-%e\") as fecAltaDia ";
$f1="From EXP_Expedientes a, Cli_Clientes b, CLI_SitCliente c, Cau_Fueros d, Cau_TiposProceso e ";
$w1="Where a.sitCliente=c.sitCliente and a.idFuero=d.idFuero and a.TipoProceso= e.TipoProceso  and a.idCliente = b.idCliente"; //  and ";
// $w1 = $w1 ." a.idExpediente = " . $_POST['idExpediente'];
$StrSqlExped=$s1 . $f1 .$w1;
?>
<html>
<head>
<title>Untitled Document</title>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php 
	//echo $StrSqlExped ."<BR>";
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
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlExped,$link);
		if (mysql_errno($link) == 0)
		{
			echo "<TABLE>";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Exped. N°</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Carpeta. N°</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente N°</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Apellido, Nombres</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Fuero</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Sit.Cliente</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Proceso</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Fecha Alta</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";
			echo "</TR>";
			while($rcsExpediente = mysql_fetch_array($resultado))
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
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">{$rcsExpediente['nroExp']}</a></Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['idExpediente'])    ."</Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['idCliente'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['Fuero'])     ."</center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['SitCliente'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['TipoProceso'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".fcnSetFechas(1,strtoupper($rcsExpediente['fecAltaDia'])) ."</center></FONT></TD>";								
				echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">Eliminar</a></center></FONT></TD>";
				echo "</TR>";
				$cliente= $rcsExpediente['idCliente'];
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
		}
		mysql_close($link);
	}
?>
<BR><BR><BR>
</body>
</html>