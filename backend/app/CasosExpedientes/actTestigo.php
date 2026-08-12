<?php 
/******************************************************************************************/
/* Pagina : actTestigo.php																			*/
/* Funcion: Muestra los datos del testigo seleccionado para actualizarlo			*/
/* Relizado por: Gustavo San Felipe																*/
/* Fecha : 30/07/2003																					*/
/* Objetivo: Proyecto SGL - UNLM																*/
/* Comentario: Muestra la informacion del  testigo y permite modificarlo			*/
/* 																												*/
/******************************************************************************************/
if(!isset($SERVIDOR))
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
$select="select tipoTestigo, ApyNom,tipoDoc,NroDoc,Nacionalidad,estaCivil,Domicilio,localidad,CodPostal,Provincia, telParticular,telAdicional,fecNacimiento,email,observacion ";
$from=" From EXP_testigos";
$where=" Where idTestigo = ". $idTestigo;

$StrSqlUpdTest= $select . $from .$where;
// echo $StrSqlUpdTest;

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

		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlUpdTest,$link);
		$rctTestigo=mysql_fetch_array($resultado);
		if(mysql_errno($link)!=0)
		{
			$mensaje="Error:(". mysql_errno($link)."):". mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
			exit;
		}
		else
		{
			$tipoTestigo=$rctTestigo['tipoTestigo'];
			$apellido=strtok($rctTestigo['ApyNom'],",");
			$nombres=strtok(",");
			$tipoDoc=$rctTestigo['tipoDoc'];
			$NroDoc=$rctTestigo['NroDoc'];
			$nacionalidad=$rctTestigo['Nacionalidad'];
			$estado=$rctTestigo['estaCivil'];
			$Domicilio=$rctTestigo['Domicilio'];
			$localidad=$rctTestigo['localidad'];
			$codPostal=$rctTestigo['CodPostal'];
			$provincia=$rctTestigo['Provincia'];
			$telParticular=$rctTestigo['telParticular'];
			$telAdicional=$rctTestigo['telAdicional'];
			$fecNacimiento=$rctTestigo['fecNacimiento'];
			$email=$rctTestigo['email'];
			$observacion=$rctTestigo['observacion'];
		}
		mysql_close($link);


?>
<html>
<head>
<title>Themis- Actualizacion de Datos de Testigos</title>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico33.jpg" width="39" height="39" border="no"> <font class="titulo">Actualizar Datos de Testigos</font><HR>
<BR>
<form action="updTestigo.php" method="post" name="frm1">
<table width="90%">
  <TR>
  	  <TD width="33%" class="filaTipo1">Testigo</TD>
	  <TD width="67%">
        <input type="text" name="idTestigo" value="<?php echo $idTestigo; ?>" size="4" maxlength="4" readonly="true" class="filaTipoHead"></TD>
  </TR>
  <tr> 
    <td class="filaTipo2"><label>Apellido (*)</label></td>
    <td><input name="apellido" type="text" size="20" maxlength="20" class="cuadrotexto" value="<?php  echo $apellido; ?>"></td>
  </tr>
  <TR>
      <TD class="filaTipo1">Nombres (*)</TD>
  <TD><input name="nombres" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $nombres; ?>"></TD>
  </TR>
<TR>
  		
      <TD class="filaTipo1">Fecha Nacimiento:</TD>
		<TD><input name="fecNacimiento" type="text" value="<?php  echo fcnSetFechas(1,$fecNacimiento);?>" size="10" maxlength="10" class="cuadroTexto"></TD>
  </TR>


  <TR>
  	  <TD class="filaTipo2">Tipo Documento y Número (*)</TD>
	<TD><?php require_once('../Include/cboTDoc.php'); ?> <input name="documNro" type="text" size="10" maxlength="10" class="cuadrotexto" value="<?php  echo $NroDoc; ?>"></TD>
  </TR>
  <TR>
  	  <TD class="filaTipo1">Estado Civil :</TD>
	<TD><?php  $flgUpdEstados=true;  include('../include/cboEcivil.php'); ?></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo2">Nacionalidad :</TD>
		<TD><?php include('../include/cboPais.php'); ?></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo1">Domicilio:</TD>
		<TD><input name="domicilio" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $Domicilio;?>"></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo2">Localidad:</TD>
		<TD><input name="localidad" type="text" size="30" maxlength="30" class="cuadrotexto" value="<?php  echo $localidad; ?>"></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo1">Codigo Postal:</TD>
		<TD><input name="codPostal" type="text" size="10" maxlength="10" class="cuadroTexto" value="<?php  echo $codPostal; ?>"></TD>
  </TR>
  <TR>
  		<TD class="filaTipo2">Provincia</TD>
		<TD><?php include('../include/CboProvincias.php'); ?> </TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo1">Telefono Particular:</TD>
		<TD><input name="telPartic" type="text" size="10" maxlength="10" class="cuadrotexto" value="<?php  echo $telParticular?>"></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo2">Telefono Adicional:</TD>
		<TD><input name="telAdic" type="text" size="10" maxlength="10" class="cuadrotexto" value="<?php  echo $telAdicional; ?>"></TD>
  </TR>
  
  <TR>
  		<TD class="filaTipo2">Email</TD>
		<TD><input name="email" type="text" size="50" maxlength="50" class="cuadroTexto" value="<?php  echo $email; ?>"></TD>
  </TR>
  <TR>
  		<TD valign="top" class="filaTipo1">Observación</TD>
		<TD><textarea name="txtobserv" cols="50" rows="5" class="cuadrotexto"><?php  echo $observacion; ?></textarea></TD>
  </TR>
</table>

<center>
<table>
<TR>
	<TD align="center"><input name="btnAgregar" type="submit" value="Agregar" class="smallFonts"></TD>
	<TD align="center"><input name="btnCancelar" type="reset" value="Cancelar" class="smallFonts"></TD>
</TR>
</table>
</center>
(*) Datos requeridos
</form>
<BR>
<a href="CasosExpedientes.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>
