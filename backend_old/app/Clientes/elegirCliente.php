<?php 
/****************************************************************************************/
/* Pagina :elegirCliente.php															*/
/* Funcion: Consulta los pesonas fisicas o juridicas										*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 					*/
/* 																						*/
/****************************************************************************************/
if(!isset($fileLog))
{	require('../Include/Cfg.php');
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

 
?>
<html>
<head>
<title>Formulario para modificar clientes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/infjur.css">
<body>
<p align="left" ><Font Class="titulo1" >Elegir opci&oacute;n para modificar los 
  datos</font></p>
<HR>
	



<br>
<table width="56%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr> 
    <td width="36%" height="44"><font color="#000099" size="4"><strong> Persona 
      F&iacute;sica </strong></font></td>
    <td width="64%"> 
      <div align="left"><a href="lstCliente.php"><img src="../Imagenes/FINKWELL.GIF" width="32" height="32" border="0" align="top"></a></div></td>
  </tr>
  <tr><td></td><td></td></tr>
   <tr><td></td><td></td></tr>
  <tr> 
    <td height="45"><font color="#336666" size="4"><strong> Persona Jur&iacute;dica</strong></font></td>
    <td><div align="left"><a href="lstEmpresa.php"><img src="../Imagenes/FINKWELL.GIF" width="32" height="32" border="0" align="top"></a></div></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><img src="../Imagenes/hand.up.gif" width="20" height="22"> <em><strong>Elegir 
      opci&oacute;n</strong></em> </td>
  </tr>
</table>
<br><br><br><br><br><br>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/banner.jpg"> 
<DIV align=center> <A href="Formularios/formAddCliente.php"><font color="#66CCFF" ><strong>Agregar 
          Cliente</strong></font></A><strong>&nbsp; </strong>|&nbsp;<strong> </strong><font > </A> 
          </font> <strong><A href="Formularios/formAddPersJurid.php"><font color="#66CCFF" >Agregar 
          Empresa</font></A></strong>&nbsp; |&nbsp;<strong><strong><font > </A></font></strong> 
          <strong><A href="Formularios/form_cons_gral.php"><font color="#66CCFF" >Consultar 
          Cliente </font></A>&nbsp; </strong></DIV>
	 </TD></TR></TBODY></TABLE>
<a href="../Menu/Menu.php" target="izq" >Volver al Inicio del Sistema</a> 

</head></html>
