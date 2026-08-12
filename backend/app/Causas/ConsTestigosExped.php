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

$StrSqlExped =" select idExpediente, nroExp, b.idCliente, caratula, fecAltaDia , b.ApyNom
 			    from   EXP_Expedientes a, CLI_Clientes b 
			    where  a.idCliente = b.idCliente and idExpediente = " . $_POST['idExpediente'];

$s2="Select idCliente, ApyNom, nroDoc , domicilio , localidad, codPostal, telParticular, telAdicional ,email";
$f2=" From CLI_Clientes ";
$w2=" Where idCliente = ";
$StrSqlClien= $s2 . $f2 .$w2;

$s3="Select a.idTestigo, tipoTestigo,a. ApyNom,a.nroDoc,a.Domicilio,a.localidad, a.telParticular,
	a.telAdicional,a.email";
$f3=" From Exp_Testigos a, Exp_TestigoCaso b, Exp_Expedientes c, Cli_Clientes d";
$w3=" Where a.idTestigo= b.idTestigo and b.idExpediente=c.idExpediente and c.idCliente=d.idCliente and 
	  d.idCliente =";
$StrSqlTesti=$s3 . $f3 .$w3;


	$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="accCausa.php?accion=3";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	
	$StrSqlIDClie = "Select idCliente from EXP_Expedientes where idExpediente = ".  $_POST['idExpediente'];
 	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado0=mysql_db_query($_SESSION['bddConnect'], $StrSqlIDClie ,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error; no se pudo recuperar el id de Cliente " .mysql_errno($link) ." ". mysql_error($link);
		$pagina="accCausa.php?accion=3";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	$rcsIdCliente = mysql_fetch_array($resultado0);
	$cliente= $rcsIdCliente['idCliente'];

	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado1=mysql_db_query($_SESSION['bddConnect'], $StrSqlExped,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de Testigos" .mysql_errno($link) ." ". mysql_error($link);
		$pagina="accCausa.php?accion=3";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

    $StrSqlClien = $StrSqlClien . $cliente; 
	
    $resultado2=mysql_db_query($_SESSION['bddConnect'], $StrSqlClien,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de clientes" .mysql_errno($link) ." ". mysql_error($link) ."\\n ".  $StrSqlClien;
		$pagina="accCausa.php?accion=3";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}	
	
	$StrSqlTesti = $StrSqlTesti . $cliente;
	$resultado3=mysql_db_query($_SESSION['bddConnect'], $StrSqlTesti,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de expediente" .mysql_errno($link) ." ".  mysql_error($link);
		$pagina="accCausa.php?accion=3";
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
<p><img src="../Imagenes/ico42.jpg" width="43" height="39"> <font class="titulo"> 
  <?php  echo $titulo;
	if ($accion >= 0 )
			echo "<HR>"; 
?></font> <img src="../Imagenes/ConsTestigExped.gif" border="no"> <br>
  <strong><font color="#0000FF" size="4">Testigo: </font></strong><font color="#0000FF" size="4"></font>
<TABLE>
				<TR Class="filaTipoHead">
				<TD ><FONT  Class="mediumFonts" >Testigo N°</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Tipo Testigo</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Apellido, Nombres</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Doc. N°</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Domicilio</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Localidad</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Tel.Partic.</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Tel.Adic.</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Email</FONT></TD>
	 			</TR>
				<?php  
					while($rcsTestigo = mysql_fetch_array($resultado3))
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
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['localidad'])    ."</Center></FONT></TD>";				
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['telParticular'])."</Center></FONT></TD>";				
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsTestigo['telAdicional']) ."</Center></FONT></TD>";																													
						echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsTestigo['email']    	  ."</Center></FONT></TD>";									
						echo "</TR>";
					}
					?>
					</TABLE>
					<FONT  Class="SmallFonts" ><?php  echo mysql_num_rows($resultado3) ?> registros encontrados</Font>
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td><img src="../Imagenes/hand.up.gif"><em><strong>Presione Nro de Testigo 
      para modificar datos</strong></em></td>
  </tr>
</table>

<font color="#339933" size="4"><strong>Datos del Expediente:</strong></font> 
<TABLE>
			<TR Class="filaTipoHead">
			<TD ><FONT  Class="mediumFonts" >Expediente</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Carpeta</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Apellido, Nombres</FONT></TD>
			<TD ><FONT  Class="mediumFonts" >Caratula</FONT></TD>			
			<!-- TD ><FONT  Class="mediumFonts" >Fecha Alta</FONT></TD-->
			</TR>
<?php  			
			while($rcsExpediente = mysql_fetch_array($resultado1))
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
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['nroExp'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['ApyNom'])    ."</Center></FONT></TD>";				
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['caratula'])     ."</center></FONT></TD>";				
				//echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".fcnSetFechas(1,strtoupper(date("mm/dd/yyyy",$rcsExpediente['fecAltaDia']))) ."</center></FONT></TD>";								
				echo "</TR>";
			}
?>			
			</TABLE>
			<FONT  Class="SmallFonts" ><?php  echo mysql_num_rows($resultado1) ;?> registros encontrados</Font>



<br><font color="#339933" size="4"><strong>Datos del Cliente:</strong></font> 
 <TABLE>
			 <TR Class="filaTipoHead">
			 <TD ><FONT  Class="mediumFonts" >Cliente N°</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Apellido, Nombres</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Doc. N°</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Domicilio</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Localidad</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Tel.Partic.</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Tel.Adic.</FONT></TD>
			 <TD ><FONT  Class="mediumFonts" >Email</FONT></TD>
 			 </TR>
<?php  				
				while($rcsCliente = mysql_fetch_array($resultado2))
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
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['domicilio'])    ."</Center></FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['localidad'])    ."</Center></FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['telParticular'])."</Center></FONT></TD>";				
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". strtoupper($rcsCliente['telAdicional']) ."</Center></FONT></TD>";																													
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsCliente['email']    	  ."</Center></FONT></TD>";									
					echo "</TR>";
				}
?>				
				</TABLE>
				<FONT  Class="SmallFonts" ><?php   echo mysql_num_rows($resultado2) ?>  registros encontrados</Font>
				
				<BR>
			<?php  	  mysql_close($link); ?>
	<BR><BR><BR>
	<a href="accCausa.php?accion=3"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>
