<?php require_once('../Connections/ConnBDGAMMA.php'); ?>
<?php
$colname_Rec_ctacte = 1;
if (isset($HTTP_GET_VARS['id'])) {
  $colname_Rec_ctacte = (get_magic_quotes_gpc()) ? $HTTP_GET_VARS['id'] : addslashes($HTTP_GET_VARS['id']);
}

mysql_select_db($database_ConnBDGAMMA, $ConnBDGAMMA);
$query_Rec_ctacte = sprintf("SELECT CLI_Clientes.idCliente, CLI_Clientes.ApyNom, CLI_Creditos.idCredito, CLI_Creditos.FechaAlta, CLI_Creditos.cuotaValor, CLI_Creditos.cuotaCant, CLI_Creditos.importe, CLI_Creditos.factRecibo, CLI_Creditos.observacion, CLI_Creditos.fecAlta FROM CLI_Creditos, CLI_Clientes WHERE idCredito = %s and CLI_Clientes.idCliente= CLI_Creditos.idConvenio", $colname_Rec_ctacte);
$Rec_ctacte = mysql_query($query_Rec_ctacte, $ConnBDGAMMA) or die(mysql_error());
$row_Rec_ctacte = mysql_fetch_assoc($Rec_ctacte);
$totalRows_Rec_ctacte = mysql_num_rows($Rec_ctacte);
?>

<html>
<head>
<title>Observaciones</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!--
<SCRIPT LANGUAGE="JavaScript">

 function a()  {
   var opciones="left=100,top=100,width=300,height=150";
   ventana=window.open("","",opciones);
   ventana.moveBy(500,500);
   ventana.moveTo(300,100);
   ventana.document.write("<table width='80%' height='111' border='1' align='left' cellpadding='0' cellspacing='0'>");
   ventana.document.write("<tr> ");
   ventana.document.write("<td width='23%' height='24' bgcolor='#999966'><strong>Cliente:</strong></td>");
   ventana.document.write("<td width='77%'><strong><?php //echo $row_Rec_ctacte['ApyNom']; ?></strong></td>");
   ventana.document.write("</tr>");
   ventana.document.write("<tr>");
   ventana.document.write("<td height='20' bgcolor='#99CC66'><strong>Comprobante:</strong></td>");
   ventana.document.write("<td><strong><font color='#990033'><?php// echo $row_Rec_ctacte['factRecibo']; ?></font></strong></td>");
   ventana.document.write("</tr>");
   ventana.document.write("<tr> ");
   ventana.document.write("<td bgcolor='#999966'><strong>Observacion:</strong></td>");
   ventana.document.write("<td> <p><?php //cho $row_Rec_ctacte['observacion']; ?></p>");
   ventana.document.write("<p>&nbsp;</p></td>");
   ventana.document.write("</tr>");
   ventana.document.write("</table>");
   }

 </SCRIPT>
-->
</head>

<body>
 <table width='80%' height='111' border='1' align='left' cellpadding='0' cellspacing='0'>
   <tr> 
   <td width='23%' height='24' bgcolor='#999966'><strong>Cliente:</strong></td>
   <td width='77%'><strong><?php echo $row_Rec_ctacte['ApyNom']; ?></strong></td>
   </tr>
   <tr>
   <td height='20' bgcolor='#99CC66'><strong>Comprobante:</strong></td>
   <td><strong><font color='#990033'><?php echo $row_Rec_ctacte['factRecibo']; ?></font></strong></td>
   </tr>
   <tr> 
   <td bgcolor='#999966'><strong>Observacion:</strong></td>
   <td> <p><?php echo $row_Rec_ctacte['observacion']; ?></p>
   <p>&nbsp;</p></td>
   </tr>
   </table>
  
<?php
mysql_free_result($Rec_ctacte);
?>

