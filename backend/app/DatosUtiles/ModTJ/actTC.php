<?php 
/****************************************************************************************/
/* Pagina : actPF.php															*/
/* Funcion: Consulta POLICI FEDERAL										*/
/* Relizado por:Roxana Maturo														*/
/* Fecha : 17/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Ejecuta la consulta POR POLICIA* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}
include('../../Include/funciones.php');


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

$select = "SELECT idEmpresa, razonSocial, domicilio, localidad, codPostal, provincia, telParticular, telAdicional, email, web ";
$from=" From CLI_empresas";
$where=" Where idEmpresa = ";
$StrSql = $select . $from .$where .$idEmpresa;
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
				$mensaje="No hay registros para el idEmpresa enviado";
				$pagina="javascript:history.back();";
				$texto="Volver";
				logText($fileLog,$mensaje);
				header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
				exit;
		}
	else
		{
			$idEmpresa=$rc['idEmpresa'];
			$razonSocial=$rc['razonSocial'];
			$domicilio=$rc['domicilio'];
			$localidad=$rc['localidad'];
			$provincia=$rc['provincia'];
			$codPostal=$rc['codPostal'];
			$telParticular=$rc['telParticular'];
			$telAdicional=$rc['telAdicional'];
			$email=$rc['email'];
			$web=$rc['web'];
		}
		mysql_close($link);
	}
?>

<html>
<head>
<link href="../../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../../Imagenes/ico12.jpg" width="39" height="39"> <font class="titulo"> Modificar Datos Tarjetas de Credito
</font>

<form action="../../DatosUtiles/ModTJ/updTC.php" method="post">
		<table>
			<tr><td>Empresa Nª:  </td><TD><input  name="idEmpresa" type="text" value="<?php  echo $idEmpresa ;?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
			<tr><td>Razon Social:</td><td><input name="nombres" type="text" size="40" maxlength="30" class="cuadrotexto" value="<?php  echo $razonSocial; ?>"></td></tr>
			<tr>
      		<td height="26">Domicilio:</td><td><input name="domicilio" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $domicilio;?>"></td></tr>
			<tr><td>Localidad:</td><td><input name="localidad" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $localidad; ?>"></td></tr>
			<tr><td>Codigo Postal:</td><td><input name="codPostal" type="text" size="10" maxlength="10" class="cuadroTexto" value="<?php  echo $codPostal; ?>"></td></tr>
  			<tr> <td>Provincia<td><?php include('../../include/CboProvincias.php'); ?></td>  </tr>
			<tr><td>Telefono:</td><td><input name="telPartic" type="text" size="10" maxlength="10" class="cuadrotexto" value="<?php  echo $telParticular?>"></td></tr>
			<tr><td>FAX:</td><td><input name="telAdic" type="text" size="10" maxlength="10" class="cuadrotexto" value="<?php  echo $telAdicional; ?>"></td></tr>
			<tr><td>Email:</td><td><input name="email" type="text" size="50" maxlength="50" class="cuadroTexto" value="<?php  echo $email; ?>"></td></tr>
			<tr><td>Web:</td><td><input name="wev" type="text" size="50" maxlength="50" class="cuadroTexto" value="<?php  echo $web; ?>"></td></tr>
		</table>


		<input type="submit" value="Enviar">
</form>
<BR><BR><BR>
<a href="../../DatosUtiles/DUmodificar.php"><img src="../../Imagenes/volver.gif" border="no"></a>
</body>
</html>