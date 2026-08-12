<?php 
/****************************************************************************************/
/* Pagina : accEmpresa.php															*/
/* Funcion: Consulta empresa										*/
/* Relizado por:Roxana Maturo														*/
/* Fecha : 14/10/03																	*/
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
$from=" From CLI_Clientes";
$where=" Where idCliente = ";
$StrSql = $select . $from .$where .$idCliente;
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
				$mensaje="No hay registros para el idCliente enviado";
				$pagina="javascript:history.back();";
				$texto="Volver";
				logText($fileLog,$mensaje);
				header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
				exit;
		}
	else
		{
			$idCliente = $rc['idCliente'];
			$apellido = strtok($rc['ApyNom'],",");
			$nombres = strtok(",");
			$tipoDoc = $rc['tipoDoc'];
			$NroDoc = $rc['nroDoc'];
			$nacionalidad = $rc['nacionalidad'];
			$estado = $rc['estaCivil'];
			$domicilio = $rc['domicilio'];
			$localidad = $rc['localidad'];
			$provincia = $rc['provincia'];
			$codPostal = $rc['codPostal'];
			$telParticular = $rc['telParticular'];
			$telAdicional = $rc['telAdicional'];
			$email = $rc['email'];
			$obs = $rc['observacion'];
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
Modificar Datos de la Empresa</font> 
<form action="updEmpresa.php" method="post">
		<table>
			<tr><td class="filaTipo4">Cliente Nª:  </td><TD><input  name="idCliente" type="text" value="<?php  echo $idCliente ;?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
			<tr>
      <td class="filaTipo3">Denominaci&oacute;n:</td>
<td><input name="apellido" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $apellido; ?>"></td></tr>
			<tr>
      <td class="filaTipo4">Nombre Socio:</td>
<td><input name="nombres" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $nombres; ?>"></td></tr>
			<tr><TD class="filaTipo3">Tipo Documento y Número*</TD><TD><?php require_once('../Include/cboTDoc.php'); ?>
        <input name="documNro" type="text" size="11" maxlength="11" class="cuadrotexto" value="<?php  echo $NroDoc; ?>"></TD> </TR>
   			<tr><td class="filaTipo4">Nacionalidad:</td><td><?php  require_once('../Include/CboPais.php'); ?></td></tr>
   			<tr><td class="filaTipo3">Estado Civil:</td><td><?php  $flgUpdEstados=true;  include('../include/cboEcivil.php'); ?></td></tr>
      		<tr><td height="30" class="filaTipo4">Domicilio:</td><td><input name="domicilio" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $domicilio;?>"></td></tr>
			<tr><td class="filaTipo3">Localidad:</td><td><input name="localidad" type="text" size="20" maxlength="20" class="cuadrotexto" value="<?php  echo $localidad;?>"></td></tr>
			<tr><td class="filaTipo4">Codigo Postal:</td><td><input name="codPostal" type="text" size="10" maxlength="10" class="cuadroTexto" value="<?php  echo $codPostal; ?>"></td></tr>
   			<tr><td class="filaTipo3">Provincia</td><td><?php require_once('../Include/CboProvincias.php'); ?></td>  </tr>
			<!-- <tr><td class="filaTipo3">Provincia</td><td><?php //php  echo $provincia; ?></td>  </tr>-->
			<tr><td class="filaTipo4">Telefono:</td><td><input name="telPartic" type="text" size="12" maxlength="12" class="cuadrotexto" value="<?php  echo $telParticular?>"></td></tr>
			<tr><td class="filaTipo3">Telef.Adic.:</td><td><input name="telAdic" type="text" size="12" maxlength="12" class="cuadrotexto" value="<?php  echo $telAdicional; ?>"></td></tr>
			<tr><td class="filaTipo4">Email:</td><td><input name="email" type="text" size="50" maxlength="50" class="cuadroTexto" value="<?php  echo $email; ?>"></td></tr>
            <TR><TD valign="top" class="filaTipo3">Observación:</TD>
			<TD><textarea name="obs" cols="50" rows="5" class="cuadrotexto"><?php  echo $obs; ?></textarea></TD></TR>

        </table>


		<input type="submit" value="Enviar">
</form>
<BR><BR><BR>
<a href="lstEmpresa.php"><img src="../Imagenes/volver.gif" width="65" height="16" border="no"></a> 
</body>
</html>