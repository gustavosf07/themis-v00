<?php require_once('../Connections/ConnBDGAMMA.php'); ?>
<?php
mysql_select_db($database_ConnBDGAMMA, $ConnBDGAMMA);
$query_Rec_Clte_Conve = "SELECT idCliente, ApyNom, categoria FROM CLI_Clientes  WHERE  categoria = 1 ORDER BY ApyNom";
$Rec_Clte_Conve = mysql_query($query_Rec_Clte_Conve, $ConnBDGAMMA) or die(mysql_error());
$row_Rec_Clte_Conve = mysql_fetch_assoc($Rec_Clte_Conve);
$totalRows_Rec_Clte_Conve = mysql_num_rows($Rec_Clte_Conve);
?>
<?php 
/***********************************************************/
/* Modulo : formCobro.php																																			*/
/* Funcion: Formulario para carga de datos de cobros														*/
/* Relizado por: Roxana Maturo																																*/
/* Fecha : 23/09/03																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: Form.invocado por la ctasctes.htm y luego exe el addcobro.php																		*/									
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
}
/*************************************************************/
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<link href="../Estilos/infjur.css" rel="stylesheet" type="text/css">
</head>

<body>
<h1 align="left"><img src="../Imagenes/ico103.jpg" width="34" height="38" border="no"><font size="1" face="Times New Roman, Times, serif" class="titulo1"> 
  Cobranzas</font> </h1>
<form action="addCobro.php" method="post" name="form1">
  <table width="90%">
    <TR> 
      <TD width="37%" class="fila3">Elegir Cliente:</TD>
      <TD width="63%"> <select name="id" id="id">
          <option value="value">Seleccionar</option>
          <?php do {  ?>
          <option value="<?php echo $row_Rec_Clte_Conve['idCliente']?>"><?php echo $row_Rec_Clte_Conve['ApyNom']?></option>
          <?php
} while ($row_Rec_Clte_Conve = mysql_fetch_assoc($Rec_Clte_Conve));
  $rows = mysql_num_rows($Rec_Clte_Conve);
  if($rows > 0) {
      mysql_data_seek($Rec_Clte_Conve, 0);
	  $row_Rec_Clte_Conve = mysql_fetch_assoc($Rec_Clte_Conve);
  }
?>
        </select> </TD>
    </TR>
    
	 <!--<TR>
     <TD class="fila4">Recibo N&deg;:</TD>
      <TD><input name="factRecibo" type="text" size="20" maxlength="20" class="cuadrotexto"></TD>
    </TR>-->
   <TR>
     <TD class="fila4">Recibo N&deg;:</TD>
      <TD><select name="letra">
          <option value="A">A</option>
          <option value="C">C</option>
          <option value="X">X</option>
        </select>
        <input name="factRecibo" type="text" class="cuadrotexto" value="0002-" size="20" maxlength="20"></TD>
    </TR>
   
   <TR>
      <TD height="23" class="fila3">Fecha Recibo: <font size="2">(dia/mes/a&ntilde;o)</font></TD>
      <TD><?php  $flag=1; include('../Include/CboFecha.php')?></TD>
    </TR>
   
    <TR> 
      <TD class="fila4"> N&deg; de Cuota que abona:</TD>
      <TD> 
        <select name="cuotaCant" id="cuotaCant">
          <option value="1">1</option>
          <option value="2">2</option>
          <option value="3">3</option>
          <option value="4">4</option>
          <option value="5">5</option>
          <option value="6">6</option>
          <option value="12">12</option>
          <option value="24">24</option>
        </select></TD>
    </TR>
    <TR> 
      <TD class="fila3">Importe de la Cuota:</TD>
      <TD><input name="cuotaValor" type="text" size="15" maxlength="15" class="cuadrotexto"></TD>
    </TR>
     <TR>
        <TD  class="fila4" height="70" align=left vAlign=top>Observaci&oacute;n:</TD>
          
        <TD><textarea cols=40 type="text" name="observacion" rows=4></textarea> 
        </TD>
      </TR>
  </table>

<center>
<table>
<TR>
	<TD align="center"><input name="btnAgregar" type="submit" value="Alta Cobro" class="smallFonts"></TD>
	<TD align="center"><input name="btnCancelar" type="reset" value="Cancelar" class="smallFonts"></TD>
</TR>
</table>
</center>
</form>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/banner.jpg"> 
<DIV align=center> <A href="formCtaCte.php"><font color="#66CCFF">Alta en Cuenta 
          Cte. </font></A>&nbsp; |&nbsp;<strong> </strong><font > <font color="#66CCFF" ></font></A></font> 
          <A href="lstCliente.php"><font color="#66CCFF" >Consultar Cuenta Cte.</font></A> 
        </DIV>
	 </TD></TR></TBODY></TABLE>
<p><a href="CtasCtes.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a></p>
</p>
</body>
</html>
<?php
mysql_free_result($Rec_Clte_Conve);
?>

