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
<?php require_once('../Connections/ConnBDGAMMA.php'); ?> <?php
mysql_select_db($database_ConnBDGAMMA, $ConnBDGAMMA);
$query_Rec_lstCliente = "SELECT distinct CLI_Clientes.idCliente, CLI_Clientes.ApyNom, CLI_Creditos.idConvenio FROM CLI_Creditos, CLI_Clientes WHERE CLI_Creditos.idConvenio=CLI_Clientes.idCliente";
$Rec_lstCliente = mysql_query($query_Rec_lstCliente, $ConnBDGAMMA) or die(mysql_error());
$row_Rec_lstCliente = mysql_fetch_assoc($Rec_lstCliente);
$totalRows_Rec_lstCliente = mysql_num_rows($Rec_lstCliente);
?>

<html>
<head>
<title>Formulario para modificar clientes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/INFJUR.CSS">
<body>
<p align="left" ><Font Class="titulo1" >Seleccionar Cliente para ver su estado 
  de Cuenta</font> </p>
<HR>
	
<form action="consCtaCte.php" method="post" name="frm">
  <table width="404">
    <tr> 
      <td width="54" height="45"><img src="../Imagenes/Cliente.gif" width="85" height="17" border="no"></td>
      <td width="133"> 
        <select name="selectCli" id="selectCli">
          <option value="value"></option>
          <?php
do {  
?>
          <option value="<?php echo $row_Rec_lstCliente['idConvenio']?>"><?php echo $row_Rec_lstCliente['ApyNom']?></option>
          <?php
} while ($row_Rec_lstCliente = mysql_fetch_assoc($Rec_lstCliente));
  $rows = mysql_num_rows($Rec_lstCliente);
  if($rows > 0) {
      mysql_data_seek($Rec_lstCliente, 0);
	  $row_Rec_lstCliente = mysql_fetch_assoc($Rec_lstCliente);
  }
?>
        </select>
      </td>
      <td width="201"><input type="submit" name="cmdEnviar" value="Consultar"></td>
    </tr>
  </table>
</form>




<br><br><br><br><br><br><br>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/banner.jpg"> 
<DIV align=center> <A href="formCtaCte.php"><font color="#66CCFF" >Alta en Cuenta 
          Cte.</font>&nbsp;</A> |&nbsp;<strong> </strong><font > <font color="#66CCFF" ></font></A></font> 
          <A href="formCobro.php"><font color="#66CCFF" >Ingresar Cobro </font></A></DIV>
	 </TD></TR></TBODY></TABLE>
<a href="../Menu/Menu.php" target="izq" >Volver al Inicio del Sistema</a> 

</head></html>
<?php
mysql_free_result($Rec_lstCliente);
?>

