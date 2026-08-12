<?php 
/****************************************************************************************/
/* Pagina :CasExpAddTestigo.php															*/
/* Funcion: Ingreso de datos para dar de alta un Testigo para un expediente				*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: */
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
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

?>

<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>

<body>
<img src="../Imagenes/ico103.jpg" width="34" height="38" border="no"> <font class="titulo"> 
<?php  echo "Agregar Testigo";
			if ($accion >=0 )
				echo "<HR>"; 
		?></font> 
<form action="validarTestigo.php" method="post" name="frm1">
<table width="90%">
  <TR>
  	  <TD width="50%" class="filaTipo1">Expediente(*)</TD>
	  <TD width="50%"> 
        <?php include('../Include/cboExpedientes.php'); ?></TD>
  </TR>
  <tr> 
    <td class="filaTipo2"><label>Apellido (*):</label></td>
    <td><input name="apellido" type="text" class="cuadrotexto" size="25" maxlength="25" value="<?php  echo $recup_apellido; ?>"></td>
  </tr>
  <TR>
      <TD class="filaTipo1">Nombres (*):</TD>
  <TD><input name="nombres" type="text" class="cuadrotexto" size="35" maxlength="35" value="<?php  echo $recup_nombre; ?>"></TD>
  </TR>
 <TR>
  		
      <TD class="filaTipo1">Fecha Nacimiento:</TD>
		<TD><?php  $flag=2; require_once('../Include/cboFecha.php'); ?></TD>
  </TR> 
  <TR>
  	  <TD class="filaTipo2">Tipo y Número Documento (*):</TD>
	<TD><?php require_once('../Include/cboTDoc.php'); ?> 
        <input name="documNro" type="text" class="cuadrotexto" size="11" maxlength="11" value="<?php  echo $recup_documento; ?>" ></TD>
  </TR>
  <TR>
  	  <TD class="filaTipo1">Estado Civil:</TD>
	<TD><?php require_once('../Include/cboEcivil.php'); ?></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo2">Nacionalidad:</TD>
		<!-- <TD><input name="nacionalidad" type="text" size="15" maxlength="15" class="cuadrotexto"></TD>-->
		<TD><?php require_once('../Include/CboPais.php'); ?></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo1">Domicilio (*):</TD>
		<TD><input name="domicilio" type="text" size="30" maxlength="30" class="cuadrotexto"  value="<?php  echo $recup_domicilio; ?>" ></TD>
  </TR>
  <TR>
  		
      <TD height="21" class="filaTipo2">Localidad:</TD>
		<TD><input name="localidad" type="text" size="30" maxlength="30" class="cuadrotexto"></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo1">Codigo Postal:</TD>
		<TD><input name="codPostal" type="text" size="10" maxlength="10" class="cuadroTexto"></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo2">Provincia:</TD>
		<TD><?php require_once('../Include/CboProvincias.php'); ?> </TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo1">Telefono Particular:</TD>
		<TD><input name="telPartic" type="text" class="cuadrotexto" size="10" maxlength="10"></TD>
  </TR>
  <TR>
  		
      <TD class="filaTipo2">Telefono Adicional:</TD>
		<TD><input name="telAdic" type="text" class="cuadrotexto" size="10" maxlength="10"></TD>
  </TR>
  
  <TR>
  		
      <TD class="filaTipo2">Email:</TD>
		<TD><input name="email" type="text" class="cuadroTexto" size="50" maxlength="50"></TD>
  </TR>
  <TR>
  		
      <TD valign="top" class="filaTipo1">Observación:</TD>
		<TD><textarea name="txtobserv" cols="50" rows="5" class="cuadrotexto"></textarea></TD>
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
(*) Datos requeridos.
</form>
<a href="Causas.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a> 
</body>
</html>
