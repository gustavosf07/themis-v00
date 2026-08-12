<?php 
/***********************************************************/
/* Modulo : formAddCliente.php																																			*/
/* Funcion: Formulario para carga de datos de clientes nuevos														*/
/* Relizado por: Roxana Maturo																																*/
/* Fecha : 23/06/03																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: Form.invocado por la accCliente.php y luego exe el addCliente.php																		*/									
/**********************************************************/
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
	exit;
}
/*************************************************************/
?>
<html>
<head>
<title>Formulario Alta de CLientes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Alta de Empresa</font><BR>
<HR>

<FORM name = "frmenvio" action="validarPersJuridica.php" method="post">
<TABLE width="90%">
    <TBODY >
   	 <TR>
        <TD width="37%" class="fila2">Tipo de Cliente (*):</TD>
         <TD ><?php  include('../Include/cboTcliente.php'); ?></TD></TR>
   
     <TR>
        <TD width="37%" class="fila1" >Denominacion Social (*):</TD>
        <TD  width="63%"><INPUT  name=apellido type= "text" size=30 maxlength="30"  value="<?php  echo $recup_apellido; ?>"></TD>
 
	 <TR>
        <TD width="37%" class="fila2">Socio Nombre (*):</TD>
         <TD><INPUT  name=nombre type= "text" size=30 maxlength="30" value="<?php  echo $recup_nombre; ?>"></TD></TR>
	
	 <TR>
        <TD width="37%" height="28" class="fila1">Fecha Nacimiento: <font size="1">(dia/mes/a&ntilde;o)</font></TD>
         <TD ><?php  $flag=2; include('../Include/CboFecha.php')?></TD></TR>
	 <TR>
        <TD width="37%" height="25" class="fila2" >Tipo de Doc/Inscripci&oacute;n:</TD>
         <TD><?php  include('../Include/cboTDoc.php'); ?></TD></TR>  
	 <TR>
        <TD width="202" class="fila1" >Documento N&deg; (*):</TD>
         <TD><INPUT  name=doc type= "text" size=11 maxlength="11" value="<?php  echo $recup_documento; ?>"></TD></TR>
	 <TR>
        <TD width="202" class="fila2" >Nacionalidad:</TD>
         <TD><?php  include('../Include/cboPais.php'); ?></TD></TR>
	 <TR>
        <TD width="202" class="fila1" >Estado Civil:</TD>
         <TD><?php  include('../Include/cboEcivil.php'); ?></TD></TR>  
	 <TR>
        <TD width="202" class="fila2" >Domicilio Legal (*):</TD>
         <TD><INPUT  name=domicilio type= "text" size=30 maxlength="30"  value="<?php  echo $recup_domicilio; ?>"></TD></TR>
	 <TR>
        <TD width="202" class="fila1">Localidad:</TD>
         <TD><INPUT  name=localidad type= "text" size=20 maxlength="20"></TD></TR>
	 <TR>
        <TD width="202" class="fila2">Codigo Postal:</TD>
         <TD><INPUT  name=codigoPostal type= "text" size="10" maxlength="10"></TD></TR>	 
	 <TR>
        <TD width="202" class="fila1" >Provincia:</TD>
         <TD><?php  include('../Include/cboProvincias.php'); ?></TD></TR>	
	 <TR>
        <TD width="202" class="fila2">Tel&eacute;fono Particular:</TD>
         <TD><INPUT name=telp type= "text" size="12" maxlength="12"></TD></TR>
     <TR>
        <TD width="202" class="fila1">Tel&eacute;fono Opcional:</TD>
         <TD><INPUT name=telo type= "text" size="12" maxlength="12"></TD></TR> 
	 <TR>
        <TD width="202" class="fila2">E-mail :</TD>
         <TD><INPUT name=email type="text" size="50" maxlength="50"  value="<?php  echo $recup_email; ?>"></TD></TR>
     <TR>
        <TD  class="fila1" height="90" align=left vAlign=top>Observaci&oacute;n:</TD>
          
        <TD><textarea name="observacion" cols=40 rows=5 type="text"></textarea> 
        </TD>
      </TR>
      </TBODY> </TABLE>
<center>
<table>
<TR>
	<TD align="center"><input name="btnAgregar" type="submit" value="Agregar Empresa" class="smallFonts"></TD>
	<TD align="center"><input name="btnCancelar" type="reset" value="Cancelar" class="smallFonts"></TD>
</TR>
</table>
</center>
  <font color="#0000CC"><strong><em></P> (*) Informacion requerida </em></strong></font> 
  </FORM>
</table>
<br><br><br><br>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/BANNER.JPG"> 
<DIV align=center> <A href="form_cons_gral.php"><font color="#66CCFF" >Consultar 
          </font></A>&nbsp; |&nbsp;<strong> </strong><font > </font>&nbsp; <A href="lstEmpresa.php"><font color="#66CCFF" >Modificar 
          Empresa</font></A>&nbsp; </DIV>
	 </TD></TR></TBODY></TABLE>
<a href="../../Menu/Menu.php" target="izq" >Volver al Inicio del Sistema</a> 
</body>
</html>
