<?
/****************************************************************************************/
/* Pagina :consCtaCte.php															*/
/* Funcion: Consulta un cliente seleccionado y tira el estado de cta del mismo										*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 30/09/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 		*/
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
<?php require_once('../Connections/ConnBDGAMMA.php'); ?> 

<?php
$colname_Rec_ctacte = 6;
if (isset($HTTP_POST_VARS['selectCli'])) {
  $colname_Rec_ctacte = (get_magic_quotes_gpc()) ? $HTTP_POST_VARS['selectCli'] : addslashes($HTTP_POST_VARS['selectCli']);
}
mysql_select_db($database_ConnBDGAMMA, $ConnBDGAMMA);
$query_Rec_ctacte = sprintf("SELECT CLI_Clientes.idCliente, CLI_Clientes.ApyNom, CLI_Creditos.idCredito, 
							CLI_Creditos.idConvenio, CLI_Creditos.cuotaValor, CLI_Creditos.cuotaCant, 
							CLI_Creditos.importe, CLI_Creditos.factRecibo, CLI_Creditos.observacion, 
							 CLI_Creditos.FechaAlta FROM CLI_Creditos, CLI_Clientes
							  WHERE idConvenio = %s and CLI_Creditos.idConvenio=CLI_Clientes.idCliente 
							   ORDER BY CLI_Creditos.FechaAlta", $colname_Rec_ctacte);
$Rec_ctacte = mysql_query($query_Rec_ctacte, $ConnBDGAMMA) or die(mysql_error());
$row_Rec_ctacte = mysql_fetch_assoc($Rec_ctacte);
$totalRows_Rec_ctacte = mysql_num_rows($Rec_ctacte);

mysql_select_db($database_ConnBDGAMMA, $ConnBDGAMMA);
$query_Rec_saldo = "SELECT A1.idConvenio,A1. cuotaValor,A1. importe, A2.idCliente, A1.cuotaValor as Saldo FROM CLI_Creditos A1, CLI_Clientes A2 WHERE A2.idCliente=A1.idConvenio";
$Rec_saldo = mysql_query($query_Rec_saldo, $ConnBDGAMMA) or die(mysql_error());
$row_Rec_saldo = mysql_fetch_assoc($Rec_saldo);
$totalRows_Rec_saldo = mysql_num_rows($Rec_saldo);


?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Estilos/infjur.css" rel="stylesheet" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
 function a( parametro ) 
  {
//   var opciones="left=100,top=100,width=300,height=150";
//   alert ("por aca paso");
//    ventana=window.open(parametro,"",opciones);
day = new Date();
id = day.getTime();
eval("page" + id + " = window.open(parametro, '" + id + "', 'toolbar=0,scrollbars=0,location=0,statusbar=0,menubar=1,resizable=0,width=350,height=150,left=420,top = 0');");
	}
 </SCRIPT>

</head>
<body text="#000099">
<p><strong><font color="#99CC66">La situcion del Cliente N&ordm;:</font><font color="#333399"> 
  <font color="#990066"><?php echo $row_Rec_ctacte['idConvenio']; ?></font></font></strong></p>
<p><font color="#333399"><strong><font color="#99CC66">Apellido y Nombre:</font> 
  <font color="#990000"><?php echo $row_Rec_ctacte['ApyNom']; ?></font></strong></font>
<div align="center">
  
<span class=""><strong><font color="#99CC66" size="4">Detalle de Cobros: </font></strong></span> 
</div>
<table width="96%" height="72" border="0" bordercolor="#999999">
     <tr bgcolor="#99CC66"> 
    <td width="17%"> 
<div align="center"><font color="#990000"><strong>Fecha</strong></font></div></td>
    <td width="18%"> 
      <div align="center"><font color="#990000"><strong>Comprobante</strong></font></div></td>
    <td width="15%"> 
      <div align="center"><font color="#990000"><strong>Nro. Cuota</strong></font></div></td>
    <td width="17%"> 
      <div align="center"><font color="#990000"><strong>Monto Total</strong></font></div></td>
    <td width="14%"> 
      <div align="center"><font color="#990000"><strong>Pagos</strong></font></div></td>
    <td width="19%"> 
      <div align="center"><font color="#990000"><strong>Observacion</strong></font></div></td>
  </tr>
  <?php do { ?>
  <tr bordercolor="#CCCCCC" bgcolor="#CCCCCC">                                     
    <td><font color="#000000" size="2" face="Arial, Helvetica, sans-serif">&nbsp;<?php echo fcnSetFechas(1,$row_Rec_ctacte['FechaAlta']);?></font></td>
    <td> 
      <div align="center"> <font color="#000000" size="2" face="Arial, Helvetica, sans-serif"><a href="modif_cobroPagos.php?id=<?php echo $row_Rec_ctacte['idCredito']; ?>"><?php echo $row_Rec_ctacte['factRecibo']; ?></a></font></div></td>
    <td> 
      <div align="center"><?php echo $row_Rec_ctacte['cuotaCant']; ?> </div></td>
    <td> 
      <div align="right"><font color="#000000" size="2" face="Arial, Helvetica, sans-serif"><?php echo $row_Rec_ctacte['importe']; ?></font> 
      </div></td>
    <td> 
      <div align="right"><font color="#000000" size="2" face="Arial, Helvetica, sans-serif"><?php echo $row_Rec_ctacte['cuotaValor']; ?></font></div></td>
    <td valign="middle"> 
      <div align="center"> <font color="#000000" size="2" face="Arial, Helvetica, sans-serif">
       	<img src="../Imagenes/LUPA.GIF" width="16" height="16" border="0" onClick="javascript:a('observacion.php?id=<?php echo $row_Rec_ctacte['idCredito']; ?>')" ></a> 
        </font></div>	
    </td>
  </tr>
  <?php $cred+=$row_Rec_ctacte['importe']; ?>
  <?php $deb+=$row_Rec_ctacte['cuotaValor']; ?>
  <?php } while ($row_Rec_ctacte = mysql_fetch_assoc($Rec_ctacte)); ?>
  <?php $sum=$cred-$deb; ?>
</table>
<table>
  <tr> 
    <td width="511"><div align="center"><img src="../Imagenes/BACK.GIF"><strong>Seleccionar 
        Comprobante para ser modificado </strong></div></td>
  </tr>
</table>
<div align="center"> <span class=""><strong><font color="#99CC66" size="4">Resumen: </font></strong></span> 
</div>
  
<div align="center">
  <table width="60%" height="30" border="0" bordercolor="#999999" dwcopytype="CopyTableRow">
    <tr bgcolor="#99CC66"> 
      <td width="32%"> <div align="center"><font color="#990000" size="2"><strong>Total 
          Deuda</strong></font> <font size="2"></font> </div></td>
      <td width="32%"> <div align="center"><font color="#990000" size="2"><strong>Total 
          Cobros</strong></font><font size="2"></font></div></td>
      <td width="36%"> <div align="center"><font color="#990000" size="2"><strong>Saldo</strong></font></div></td>
    </tr>
    <?php $cred+=$row_Rec_ctacte['importe']; ?>
    <?php $deb+=$row_Rec_ctacte['cuotaValor']; ?>
    <?php $sum=$cred-$deb; ?>
  </table>
  <table width="60%" height="28" border="0" cellpadding="0" bordercolor="#CCCCFF">
    <tr bgcolor="#CCCCCC"> 
      <td width="32%"> <div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>$<?php echo $cred; ?></strong></font><font color="#000000" size="2" face="Arial, Helvetica, sans-serif"> 
          </font> </div></td>
      <td width="32%"> <div align="right"><font size="1"><font size="2"></font></font></div></td>
      <td width="36%"> <div align="center"><font size="1"><font size="2"></font></font></div></td>
    </tr>
    <?php $cred+=$row_Rec_ctacte['importe']; ?>
    <?php $deb+=$row_Rec_ctacte['cuotaValor']; ?>
    <?php $sum=$cred-$deb; ?>
  </table>
  <table width="60%" height="28" border="0">
    <tr bgcolor="#CCCCCC"> 
      <td width="32%"> <div align="right"><font size="2"></font> </div></td>
      <td width="32%"> <div align="right"><font size="2" face="Geneva, Arial, Helvetica, sans-serif"><strong>$<?php echo $deb; ?></strong></font></div></td>
      <td width="36%"> <div align="center"><font color="#990000" size="2"><strong><font face="Geneva, Arial, Helvetica, sans-serif">$ 
          <?php echo $sum; ?></font></strong></font></div></td>
    </tr>
    <?php $cred+=$row_Rec_ctacte['importe']; ?>
    <?php $deb+=$row_Rec_ctacte['cuotaValor']; ?>
    <?php $sum=$cred-$deb; ?>
  </table></div>
  </div>
</body>
</html>
<?php
mysql_free_result($Rec_ctacte);

mysql_free_result($Rec_saldo);
?>


