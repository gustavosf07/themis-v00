<?php 
/****************************************************************************************/
/* Pagina :lstcliente.php															*/
/* Funcion: Consulta los clientes										*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra un puldown con los clientes y envia la query    					*/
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
<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/INFJUR.CSS">
<body>
<p align="left" ><Font Class="titulo1" >Modificar datos del Cliente</font> 
</p>
<HR>
	<form action="ConsCliente.php" method="post" name="frm">
	<table>
	<tr>	
      <td><img src="../Imagenes/Cliente_por.gif" width="111" height="30" border="no"></td>
<td><?php  include ('../Include/cboClienteIdCliente.php'); ?></td>
			<td><input type="submit" name="cmdEnviar" value="Consultar"></td>
		</tr>
	</table>
	</form>




<br><br><br><br><br><br><br><br><br><br>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/banner.jpg"> 
<DIV align=center> <A href="Formularios/formAddCliente.php"><font color="#66CCFF" >Agregar 
          Cliente</font></A>&nbsp; |&nbsp;<strong> </strong><font > <font color="#66CCFF" ></font></A></font> 
          <A href="Formularios/form_cons_gral.php"><font color="#66CCFF" >Consultar 
          Cliente </font></A>&nbsp; </DIV>
	 </TD></TR></TBODY></TABLE>
<a href="../Menu/Menu.php" target="izq" >Volver al Inicio del Sistema</a> 

</head></html>
