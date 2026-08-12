<?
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

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>

<body>
<p><font color="#999966"><strong>El comprobante seleccionado para ser modificado 
  es el Nro: <font color="#000000"><?php echo $row_Rec_ctacte['factRecibo']; ?></font></strong></font></p>
<p><font color="#999966"><strong>Corresponde al Cliente:<font color="#000000"> 
  <?php echo $row_Rec_ctacte['ApyNom']; ?></font></strong></font></p>

<form action="modif_grabar.php" method="post">
  <table width="80%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td width="24%" bgcolor="#FFFFCC"><strong>Registro:</strong></td>
      <td width="76%" bordercolor="#9966FF"> <div align="left"><strong><input  name="idCredito" type="text" value="<? echo $row_Rec_ctacte['idCredito'];?>"  readonly="true" size="4" maxlength="4" > 
          </strong></div></td>
    </tr>
    <tr> 
      <td width="24%" height="24" bgcolor="#CCCC99"><strong>Fecha:</strong></td>
	        <td width="76%"><input name="FechaAlta" type="text" id="FechaAlta" value="<?php echo fcnSetFechas(1,$row_Rec_ctacte['FechaAlta']); ?>" size="10" maxlength="10"></td>
    </tr>
    <tr> 
      <td bgcolor="#FFFFCC"><strong>Comprobante:</strong></td>
      <td><input name="factRecibo" type="text" id="factRecibo" value="<?php echo $row_Rec_ctacte['factRecibo']; ?>" size="15" maxlength="15"></td>
    </tr>
    <tr> 
      <td bgcolor="#CCCC99"><strong>Nro. Cuota:</strong></td>
      <td><input name="cuotaCant" type="text" id="cuotaCant" value="<?php echo $row_Rec_ctacte['cuotaCant']; ?>" size="5" maxlength="5"></td>
    </tr>
    <tr> 
      <td bgcolor="#FFFFCC"><strong>Monto Total:</strong></td>
      <td><input name="importe" type="text" id="importe" value="<?php echo $row_Rec_ctacte['importe']; ?>" size="15" maxlength="15"></td>
    </tr>
    <tr> 
      <td bgcolor="#CCCC99"><strong>Pagos</strong></td>
      <td><input name="cuotaValor" type="text" id="cuotaValor" value="<?php echo $row_Rec_ctacte['cuotaValor']; ?>" size="15" maxlength="15"></td>
    </tr>
    <tr> 
      <td bgcolor="#FFFFCC"><strong>Observacion:</strong></td>
      <td><textarea name="observacion" cols="40" rows="2" id="observacion"><?php echo $row_Rec_ctacte['observacion']; ?></textarea></td>
    </tr>
    <tr> 
      <td bgcolor="#FFFFFF">&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr> 
      <td bgcolor="#FFFFFF">&nbsp;</td>
      <td><input name="modificar" type="submit" id="modificar" value="Modificar"></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php
mysql_free_result($Rec_ctacte);
?>

