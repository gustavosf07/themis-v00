<?php 
/****************************************************************************************/
/* Pagina :DUAagregar.php															*/
/* Funcion: Ingreso de datos en la base datos utiles en el sistema				*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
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
<link href="../Estilos/infjur.css" rel="stylesheet" type="text/css">
</head>

<body>
<h1 align="left"><img src="../Imagenes/ico103.jpg" width="34" height="38" border="no"><font size="1" face="Times New Roman, Times, serif"> 
  </font><font size="1" face="Times New Roman, Times, serif" class="titulo1"> 
  Datos Utiles </font> </h1>
<form action="DUadd.php" method="post" name="form1">
  <table width="90%">
    <TR> 
      <TD width="37%" class="fila1">Elegir Opci&oacute;n</TD>
      <TD width="63%"> 
        <?php require_once('../Include/cboDU.php'); ?>
      </TD>
    </TR>
    <TR> 
      <TD class="fila2">Denominaci&oacute;n *</TD>
      <TD><input name="nombre" type="text" size="30" maxlength="30" class="cuadrotexto"></TD>
    </TR>
    <TR> 
      <TD class="fila1">Domicilio</TD>
      <TD><input name="domicilio" type="text" size="30" maxlength="30" class="cuadrotexto"></TD>
    </TR>
    <TR> 
      <TD class="fila2">Localidad</TD>
      <TD><input name="localidad" type="text" size="30" maxlength="30" class="cuadrotexto"></TD>
    </TR>
    <TR> 
      <TD class="fila1">Codigo Postal</TD>
      <TD><input name="codPostal" type="text" size="10" maxlength="10" class="cuadroTexto"></TD>
    </TR>
    <TR> 
      <TD class="fila2">Provincia</TD>
      <TD><?php require_once('../Include/CboProvincias.php'); ?> </TD>
    </TR>
    <TR> 
      <TD class="fila1">Tel&eacute;fono</TD>
      <TD><input name="telPartic" type="text" size="10" maxlength="10" class="cuadrotexto"></TD>
    </TR>
    <TR> 
      <TD class="fila2">Fax</TD>
      <TD><input name="telAdic" type="text" size="10" maxlength="10" class="cuadrotexto"></TD>
    </TR>
    <TR> 
      <TD class="fila1">Email</TD>
      <TD><input name="email" type="text" size="50" maxlength="50" class="cuadroTexto"></TD>
    </TR>
	<TR> 
      <TD class="fila2">Web</TD>
      <TD><input name="web" type="text" size="50" maxlength="50" class="cuadroTexto"></TD>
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
</form>
<a href="DatosUtiles.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a>
</body>
</html>
