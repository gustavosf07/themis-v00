<?php 
/****************************************************************************************/
/* Pagina : modifJuris.php															*/
/* Funcion: modifica la web seleccionada										*/
/* Relizado por:Roxana Maturo														*/
/* Fecha : 16/10/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta POR Cliente/* 																						*/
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

$select = "SELECT * ";
$from=" From Juris_Jurisprudencia";
$where=" Where idJuris = ";
$StrSql = $select . $from .$where .$idJuris;
//logTex($fileLog,$StrSql."\n");


	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(mysql_errno($link)!= 0)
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
		if(mysql_errno($link)!=0)
		{
			$mensaje="Error:(". mysql_errno($link)."):". mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
			exit;
		}
		$rc = mysql_fetch_array($resultado);
		if(empty($rc))
		{
				$mensaje="No hay registros para el idJurisprudencia enviado";
				$pagina="javascript:history.back();";
				$texto="Volver";
				logText($fileLog,$mensaje);
				header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
				exit;
		}
	else
		{
			$idCliente = $rc['idJuris'];
			$web = $rc['web'];
			$observacion = $rc['observacion'];
		}
		mysql_close($link);
		
	}
?>

<html>
<head>
<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico12.jpg" width="39" height="39"> <font class="titulo"> 
Modificar Datos de la Web</font> 
<form action="../jurisprudencia/updJuris.php" method="post">
		<table>
			<tr><td class="filaTipo4">Cliente Nª:  </td><TD><input  name="idJuris" type="text" value="<?php  echo $idJuris ;?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
			<tr><td class="filaTipo4">Web:</td><td><input name="web" type="text" size="50" maxlength="50" class="cuadroTexto" value="<?php  echo $web; ?>"></td></tr>
            <TR><TD valign="top" class="filaTipo3">Observación:</TD>
			<TD><textarea name="observacion" cols="50" rows="5" class="cuadrotexto"><?php  echo $observacion; ?></textarea></TD></TR>

        </table>


		<input type="submit" value="Enviar">
</form>
<BR><BR><BR>
<a href="JurisVisitar.php"><img src="../Imagenes/volver.gif" border="no"></a>
</body>
</html>