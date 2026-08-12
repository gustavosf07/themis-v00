<?php 
/****************************************************************************************/
/* Pagina : ConsExpFecha.php															*/
/* Funcion: Consulta los expedientes por Fechas desde-hasta								*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 27/07/2003																	*/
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

$select = "SELECT a.idExpediente,a.nroExp, b.ApyNom, c.Descripcion as Fuero, .d.Descripcion as SitCliente, e.Descripcion as TipProceso,a.fecSuceso , a.relato"; 
$from="FROM EXP_Expedientes a, CLI_Clientes b, CAU_Fueros c, CLI_SitCLiente d, Cau_TiposProceso e , Usr_Personal f";
$where="WHERE a.sitCliente = d.sitCliente and a.idCliente = b.idCliente  and";
$where = $where . " a.tipoProceso = e.TipoProceso and a.idFuero = c.idFuero and a.usrAlta= f.idPersonal and" ; 


$fecDesde=$_POST['AnioDesde']."-".$_POST['MesDesde']."-".$_POST['DiaDesde'];
$fecHasta=$_POST['AnioHasta']."-".$_POST['MesHasta']."-".$_POST['DiaHasta'];

if(fcnTestFechas($fecHasta,$fecDesde,"0:0","0:0")!= 0)
{
	$msg="La fechas ingresadas no son correctas.Fecha Desde = [{$fecDesde}] , Fecha Hasta = [{$fecHasta}]";
	header("Location: http://".$SERVIDOR."/{$DIRWORK}/Error/ErrorMessg.php?mensaje={$msg}");
	exit;
}

$where1="fecSuceso > '".$fecDesde."' and fecSuceso <= '" .$fecHasta ."' order by fecSuceso";
$StrSql = $select ." ". $from ." ".$where . " ". $where1;
// $StrSql = $StrSql . $_POST['usuario'];
// echo "<BR>".$StrSql ."<BR>" ; 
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
<img src="../Imagenes/ConsExpFechas.gif" border="no">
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
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno($link) == 0)
		{
			echo "<TABLE width=\"95%\">";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Exped. N°</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Carpeta. N°</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente</FONT></TD>";			
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Fuero</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Situacion</FONT></TD>";
   			echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Proc.</FONT></TD>";
  			echo "<TD ><FONT  Class=\"mediumFonts\" >Fec.Suceso</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Suceso</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Usuario</FONT></TD>";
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
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['Fuero'])     ."</center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['SitCliente'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['TipProceso'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".fcnSetFechas(1,strtoupper($rcsExpediente['fecSuceso'])) ."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['relato'])    ."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['Usuario'])    ."</center></FONT></TD>";												
				echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">Eliminar</a></center></FONT></TD>";				
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link);
		}
	}
	
?>
<BR><BR><BR>
<a href="accCasExp.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>