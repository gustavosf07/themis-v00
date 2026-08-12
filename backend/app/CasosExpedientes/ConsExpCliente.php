<?php 
/****************************************************************************************/
/* Pagina : ConsExpClientes.php															*/
/* Funcion: Consulta los expedientes por cliente 										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 25/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta por cliente  y muestra el resultado en una tabla 	*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
if(!isset($fileLog))
	include('../Include/funciones.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	echo $fileLog;
	$msglog="\nIntento de acceso al sitio\n";
	$msglog=$msglog."****************************\n";
	$msglog=$msglog."Fecha  :[" . date('d/m/Y',time())."]\n";
	$msglog=$msglog."Hora   :[" . date('H:i',time())."]\n";
	$msglog=$msglog."Pagina :[{$PHP_SELF}]\n";
	$msglog=$msglog."Mensaje:[Intento de acceso incorrecto a la pagina]\n";
	logText($fileLog,$msglog);
	$mensaje="Para ver la informacion de la pagina debe ingresar al sistema";
	$pagina="http://".$SERVIDOR."/".$DIRWORK."/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/".$DIRWORK."/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

$select = "SELECT a.idExpediente,a.nroExp, b.ApyNom, a.fecSuceso , a.relato";
$from="FROM EXP_Expedientes a, CLI_Clientes b ";
$where="WHERE a.idCliente = b.idCliente and a.idCliente =";
$StrSql = $select ." ". $from ." ".$where ;

?>

<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico12.jpg" width="39" height="39"> <font class="titulo">

<?php  echo "Consultar Expediente";
	if ($accion >= 0 )
			echo "<HR>";
?>
</font> <img src="../Imagenes/ConsExpCliente.gif" border="no">
<?php 
	$StrSql = $StrSql . $_POST['idCliente'];
    logText($fileLog,"Query:[".$StrSql."]");

    $Conn = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);

	if(!$Conn)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/".$DIRWORK."/Include/MensajesErr.php?mensajes={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}


		$res=mysql_db_query($_SESSION['bddConnect'], $StrSql,$Conn);

		if (mysql_errno($Conn) == 0)
		{
			echo "<TABLE width=\"95%\">";
			echo "<TR Class=\"filaTipoHead\">";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Expediente</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Carpeta N°</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Cliente</FONT></TD>";
		   	echo "<TD ><FONT  Class=\"mediumFonts\" >Fec.Suceso</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Suceso</FONT></TD>";
			echo "<TD ><FONT  Class=\"mediumFonts\" >Eliminar</FONT></TD>";
			echo "</TR>";

			$i=0;
			if(mysql_num_rows($res) > 0 )
			{
				while($rcsExpediente = mysql_fetch_array($res))
				{
					if($i==0)
					{
						echo "<TR Class=\"filaTipo1\">";$i=1;
					}
			  		else
					{
				   		echo "<TR Class=\"filaTipo2\">";$i=0;
					}

					echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"actExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">". strtoupper($rcsExpediente['nroExp'])."</a></Center></FONT></TD>";
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>". $rcsExpediente['idExpediente']."</Center></FONT></TD>";
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['ApyNom'])    ."</Center></FONT></TD>";
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".fcnSetFechas(1,strtoupper($rcsExpediente['fecSuceso'])) ."</center></FONT></TD>";
					echo "<TD><FONT  Class=\"SmallFonts\" ><Center>".strtoupper($rcsExpediente['relato'])    ."</center></FONT></TD>";
					echo "<TD ><FONT Class=\"SmallFonts\" ><Center><a href=\"DelExpediente.php?idExpediente={$rcsExpediente['idExpediente']}\">Eliminar</a></center></FONT></TD>";
					echo "</TR>";
				}
			}
			echo "</TABLE>";
            echo "<FONT  Class=\"SmallFonts\" >". mysql_num_rows($res) . " registros encontrados</Font>";
       		mysql_close($Conn);
		}
		else
		{
			$mensajeError="Error:" . mysql_errno($Conn)." ".mysql_error($Conn)."\n";
			$mensaje="Error: No se pudo relizar la busqueda de expediente por el cliente ingresado";
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensajeError);
			header("location: http://" .$SERVIDOR ."/".$DIRWORK."/MensajesErr.php?mensajes={$mensaje}&pagina={$pagina}&texto={$texto}");
			mysql_close($Conn);
			exit;
		}
	
?>
<BR>
<BR><BR>
<a href="accCasExp.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a>
</body>
</html>