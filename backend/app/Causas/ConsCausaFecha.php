<?php 
/****************************************************************************************/
/* Pagina : ConsCausaFecha.php															*/
/* Funcion: Consulta las Causa  por Fechas desde-hasta								*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 05/10/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por fecha y muestra el resultado en una tabla 		*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
if(!isset($fileLog))
	include('../Include/funciones.php');
	
$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	//echo $filelog;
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

$select="SELECT  a.idCausa, b.nroExp, c.ApyNom, c.idCliente ,a.etapaCausa, a.Observacion, 
		d.Descripcion as Fuero , d.idFuero, f.Descripcion as sitcliente, f.SitCliente, 
		e.Descripcion as TipProceso, e.TipoProceso, a.Observacion";
$from=" FROM Cau_Causas a, Exp_Expedientes b, Cli_Clientes c,Cau_Fueros d, Cau_TiposProceso e ,
		 Cli_SitCliente f  ";
$where=" WHERE a.idExpediente = b.idExpediente and b.idcliente=c.idcliente and 
		a.tipoProceso = e.tipoProceso and a.sitCliente = f.sitCliente";
$where = $where ." and a.idFuero = d.idFuero and " ; 
$StrSql = $select . $from .$where ; 

$fecDesde=$_POST['AnioDesde']."-".$_POST['MesDesde']."-".$_POST['DiaDesde'];
$fecHasta=$_POST['AnioHasta']."-".$_POST['MesHasta']."-".$_POST['DiaHasta'];

if(fcnTestFechas($fecHasta,$fecDesde,"0:0","0:0")!= 0)
{
	$msg="La fechas ingresadas no son correctas.Fecha Desde = [{$fecDesde}] , Fecha Hasta = [{$fecHasta}]";
	header("Location: http://".$SERVIDOR."/{$DIRWORK}/Error/ErrorMessg.php?mensaje={$msg}");
	exit;
}

$where1=" a.fecAlta > '". $fecDesde."' and a.fecAlta <= '" .$fecHasta ."' order by a.fecAlta";
$StrSql = $select ." ". $from ." ".$where . " ". $where1;
logText($fileLog,$StrSql);
?>
<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico12.jpg" width="39" height="39"> <font class="titulo"> 
<?php  echo $titulo;
	if ($accion >= 0 )
			echo "<HR>"; 
?></font> Consulta de la Causa por Fecha 
<?php   
	
	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}

		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno($link) == 0)
		{
			echo "<TABLE width=\"95%\">";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Causa N°</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente</FONT></TD>";			
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Fuero</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Situacion</FONT></TD>";
   			echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Proc.</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Observaciones</FONT></TD>";
			//echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";
			echo "</TR>";
			
			while($rcsCausa = mysql_fetch_array($resultado))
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
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actCausa.php?idCausa={$rcsCausa['idCausa']}\">{$rcsCausa['idCausa']}</a></Center></FONT></TD>";
   			    echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['Fuero'])     ."</center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['sitcliente'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['TipProceso'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['Observacion'])    ."</center></FONT></TD>";
			//	echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelCausa.php?idCausa={$rcsCausa['idCausa']}\">Eliminar</a></center></FONT></TD>";								
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link);
		}
		else
		{
			$mensajeError="Error:" . mysql_errno($link)." ".mysql_error($link)."\n";
			$mensaje="Error: No se pudo relizar la busqueda de la causa por las fechas ingresadas";
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensajeError);
			header("location: http://" .$SERVIDOR ."/".$DIRWORK."/MensajesErr.php?mensajes={$mensaje}&pagina={$pagina}&texto={$texto}");
			mysql_close($link);
			exit;
		}
?>
<BR>
<BR><BR>
<a href="accCausa.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>