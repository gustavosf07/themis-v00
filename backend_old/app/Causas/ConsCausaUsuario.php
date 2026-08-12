<?php 
/****************************************************************************************/
/* Pagina : ConsCausaUsuario.php															*/
/* Funcion: Consulta los expedientes por Usuario 										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 27/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por usuario y muestra el resultado en una tabla 		*/
/* 																						*/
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

$select="SELECT  a.idCausa, b.nroExp, c.ApyNom, c.idCliente ,a.etapaCausa, a.Observacion,
		 d.Descripcion as Fuero , d.idFuero, f.Descripcion as sitCliente, f.SitCliente,
		 e.Descripcion as TipProceso, e.TipoProceso, a.Observacion";
$from=" FROM Cau_Causas a, Exp_Expedientes b, Cli_Clientes c,Cau_Fueros d, Cau_TiposProceso e , 
		Cli_SitCliente f, USR_Personal g ";
$where=" WHERE a.idExpediente = b.idExpediente and b.idcliente=c.idcliente and
		 a.tipoProceso = e.tipoProceso and a.sitCliente = f.sitCliente";
$where = $where ." and a.idFuero = d.idFuero and a.usrAlta= g.idPersonal and a.usrAlta = " ; 
$StrSql = $select . $from .$where .$idCausa; 

	$StrSql = $StrSql . $_POST['usuario'];
	$StrSqlUsr="Select ApyNom from USR_Personal where idPersonal =". $_POST['usuario'];
	
	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	$rst=mysql_db_query($_SESSION['bddConnect'],$StrSqlUsr,$link);
	if(mysql_errno($link)!=0)
	{
		$mensaje="Error: No se encontro el usuario.";
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1;";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		mysql_close($link);
		exit;
	}

	$user=mysql_fetch_array($rst);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
	if (mysql_errno($link) != 0)
	{
			$mensajeError="Error:" . mysql_errno($link)." ".mysql_error($link)."\n";
			$mensaje="Error: No se pudo relizar la busqueda de la causa por el fuero ingresado";
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensajeError);
			header("location: http://" .$SERVIDOR ."/".$DIRWORK."/MensajesErr.php?mensajes={$mensaje}&pagina={$pagina}&texto={$texto}");
			mysql_close($link);
			exit;
	}

?>
<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico12.jpg" width="39" height="39"> <font class="titulo"> 
<?php  echo $_POST['titulo'];
	if ($accion >= 0 )
			echo "<HR>"; 
?> </font> <strong><font color="#3300CC" size="4">Consulta de Causa por Abogado </font></strong> 
<?php  
		echo "<BR>";
		echo "<BR>Abogado/a:".strtoupper($user['ApyNom']);
		echo "<BR>";
		echo "<TABLE width=\"95%\">";
		echo "<TR Class=\"filaTipoHead\">";
		echo "<TD ><FONT  Class=\"mediumFonts\" >Causa N°</FONT></TD>";
	   	echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente</FONT></TD>";			
	   	echo "<TD ><FONT  Class=\"mediumFonts\" >Fuero</FONT></TD>";
		echo "<TD ><FONT  Class=\"mediumFonts\" >Situacion</FONT></TD>";
   		echo "<TD ><FONT  Class=\"mediumFonts\" >Tipo Proc.</FONT></TD>";
		echo "<TD ><FONT  Class=\"mediumFonts\" >Observaciones</FONT></TD>";
		echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";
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
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['sitCliente'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['TipProceso'])."</center></FONT></TD>";								
				echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsCausa['Observacion'])    ."</center></FONT></TD>";
				echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelCausa.php?idCausa={$rcsCausa['idCausa']}\">Eliminar</a></center></FONT></TD>";								
				echo "</TR>";
			}
			echo "</TABLE>";			
			echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($resultado) . " registros encontrados</Font>";
			mysql_close($link);
?>
<BR>
<BR><BR>
<a href="accCausa.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>