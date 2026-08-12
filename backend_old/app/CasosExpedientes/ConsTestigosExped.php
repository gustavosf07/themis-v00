<?php 
/****************************************************************************************/
/* Pagina : ConsTestigosExped.php 														*/
/* Funcion: Consulta los Testigos por numero de Expediente								*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por expediente  y muestra el resultado en una tabla 	*/
/* muestra informacion del expediente, del cliente y de los testigos					*/
/****************************************************************************************/
require('../Include/Cfg.php');
if(!isset($fileLog))
	include('../Include/funciones.php');
	
$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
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

$s1="Select a.idExpediente,a.idCliente, b.ApyNom,c.Descripcion as SitCliente, d.Descripcion as Fuero, e.Descripcion as TipoProceso, date_format(a.fecAltaDia,\"%Y-%m-%e\") as fecAltaDia ";
$f1="From EXP_Expedientes a, Cli_Clientes b, CLI_SitCliente c, Cau_Fueros d, Cau_TiposProceso e ";
$w1="Where a.sitCliente=c.sitCliente and a.idFuero=d.idFuero and a.TipoProceso= e.TipoProceso  and a.idCliente = b.idCliente and ";
$w1 = $w1 ." a.idExpediente = " . $_POST['idExpediente'];
$StrSqlExped=$s1 . $f1 .$w1;

$s2="Select idCliente,ApyNom, nroDoc , Domicilio , Localidad, CodPostal,TelParticular, TelAdicional,email";
$f2=" From CLI_Clientes";
$w2=" Where idCliente = ";
$StrSqlClien= $s2 . $f2 .$w2;

$s3="Select a.idTestigo, tipoTestigo,a. ApyNom,a.nroDoc,a.Domicilio,a.Localidad, a.TelParticular,a.TelAdicional,a.Email";
$f3=" From Exp_Testigos a, Exp_TestigoCaso b, Exp_Expedientes c, Cli_Clientes d";
$w3=" Where a.idTestigo= b.idTestigo and b.idExpediente=c.idExpediente and c.idCliente=d.idCliente and d.idCLiente =";
$StrSqlTesti=$s3 . $f3 .$w3;

?>
<html>
<head>
<title>Untitled Document</title>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico42.jpg" width="43" height="39"> <font class="titulo"> <?php  echo $titulo;
	if ($accion >= 0 )
			echo "<HR>"; 
?></font> 
<img src="../Imagenes/ConsTestigExped.gif" border="no">
<?php 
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
			echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente N°</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Apellido, Nombres</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Fuero</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Sit.Cliente</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Proceso</FONT></TD>";			
			echo "<TD ><FONT  Class=\"mediumFonts\" >Fecha Alta</FONT></TD>";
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
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>{$rcsExpediente['idExpediente']}</Center></FONT></TD>";
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['idCliente'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['Fuero'])     ."</center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['SitCliente'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['TipoProceso'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".fcnSetFechas(1,strtoupper($rcsExpediente['fecAltaDia'])) ."</center></FONT></TD>";								
				echo "</TR>";
				$cliente= $rcsExpediente['idCliente'];
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			
			$StrSqlClien = $StrSqlClien . $cliente;					
			echo "<BR><BR>";
			$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlClien,$link);
			if (mysql_errno($link) == 0)
			{
				echo "<TABLE>";
				echo "<TR Class=\"filaTipoHead\">";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente N°</FONT></TD>";			
				echo "<TD ><FONT  Class=\"mediumFonts\" >Apellido, Nombres</FONT></TD>";			
				echo "<TD ><FONT  Class=\"mediumFonts\" >Doc. N°</FONT></TD>";			
				echo "<TD ><FONT  Class=\"mediumFonts\" >Domicilio</FONT></TD>";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Localidad</FONT></TD>";			
				echo "<TD ><FONT  Class=\"mediumFonts\" >Tel.Partic.</FONT></TD>";			
				echo "<TD ><FONT  Class=\"mediumFonts\" >Tel.Adic.</FONT></TD>";			
				echo "<TD ><FONT  Class=\"mediumFonts\" >Email</FONT></TD>";															
 				echo "</TR>";
				
				while($rcsCliente = mysql_fetch_array($resultado))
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
					
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsCliente['idCliente'] 				  ."</Center></FONT></TD>";
					echo "<TD><FONT  Class=\"SmallFonts\" >". strtoupper($rcsCliente['ApyNom'])       ."</FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['nroDoc'])       ."</Center></FONT></TD>";
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['Domicilio'])    ."</Center></FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['Localidad'])    ."</Center></FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['telParticular'])."</Center></FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['telAdicional']) ."</Center></FONT></TD>";																													
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsCliente['email']    	  ."</Center></FONT></TD>";									
					echo "</TR>";
				}
				echo "</TABLE>";			
				echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";

				$StrSqlTesti = $StrSqlTesti . $cliente;				
				echo "<BR><BR>";				
				$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlTesti,$link);
				if (mysql_errno($link) == 0)
				{
					echo "<TABLE>";
					echo "<TR Class=\"filaTipoHead\">";
					echo "<TD ><FONT  Class=\"mediumFonts\" >Testigo N°</FONT></TD>";			
					echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Testigo</FONT></TD>";								
					echo "<TD ><FONT  Class=\"mediumFonts\" >Apellido, Nombres</FONT></TD>";			
					echo "<TD ><FONT  Class=\"mediumFonts\" >Doc. N°</FONT></TD>";			
					echo "<TD ><FONT  Class=\"mediumFonts\" >Domicilio</FONT></TD>";
					echo "<TD ><FONT  Class=\"mediumFonts\" >Localidad</FONT></TD>";			
					echo "<TD ><FONT  Class=\"mediumFonts\" >Tel.Partic.</FONT></TD>";			
					echo "<TD ><FONT  Class=\"mediumFonts\" >Tel.Adic.</FONT></TD>";			
					echo "<TD ><FONT  Class=\"mediumFonts\" >Email</FONT></TD>";															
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
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actTestigo.php?idTestigo=" . $rcsTestigo['idTestigo']."\">{$rcsTestigo['idTestigo']}</a></Center></FONT></TD>";
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['tipoTestigo'])       ."</Center></FONT></TD>";										
						echo "<TD><FONT  Class=\"SmallFonts\" >". strtoupper($rcsTestigo['ApyNom'])       ."</FONT></TD>";				
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['nroDoc'])       ."</Center></FONT></TD>";
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['Domicilio'])    ."</Center></FONT></TD>";				
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['Localidad'])    ."</Center></FONT></TD>";				
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['TelParticular'])."</Center></FONT></TD>";				
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['TelAdicional']) ."</Center></FONT></TD>";																													
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsTestigo['Email']    	  ."</Center></FONT></TD>";									
						echo "</TR>";
					}
					echo "</TABLE>";			
					echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
				}
				else
					{	
						$mensaje="Error al ejecutar la consulta de Testigos" .mysql_errno($link) ." ". mysql_error($link);
						$pagina="javascript:history.back();";
						$texto="Volver";
						logText($fileLog,$mensaje);
						header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
					}
			}
			else
				{	
					$mensaje="Error al ejecutar la consulta de clientes" .mysql_errno($link) ." ". mysql_error($link);
					$pagina="javascript:history.back();";
					$texto="Volver";
					logText($fileLog,$mensaje);
					header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
				}
		}
		else
			{	
				$mensaje="Error al ejecutar la consulta de expediente" .mysql_errno($link) ." ".  mysql_error($link);
				$pagina="javascript:history.back();";
				$texto="Volver";
				logText($fileLog,$mensaje);
				header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
			}
	  mysql_close($link);			
	}
?>
<BR><BR><BR>
<a href="accCasExp.php?accion=3"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>
