<?php require_once('../Connections/ConnBDGAMMA.php'); ?>
<?php
mysql_select_db($database_ConnBDGAMMA, $ConnBDGAMMA);
$query_Rec_Juris = "SELECT idJuris, web, observacion FROM JURIS_Jurisprudencia ORDER BY web ASC";
$Rec_Juris = mysql_query($query_Rec_Juris, $ConnBDGAMMA) or die(mysql_error());
$row_Rec_Juris = mysql_fetch_assoc($Rec_Juris);
$totalRows_Rec_Juris = mysql_num_rows($Rec_Juris);
?>
<?php 
/****************************************************************************************/
/* Pagina : jursivisitar.php															*/
/* Funcion: Muestra un listado con links a las paginas								*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario:  																		*/
/* 																						*/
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
<link href="../Estilos/THEMIS2.CSS" rel="stylesheet" type="text/css">
</head>
<body>
<p><img src="../Imagenes/ALPHA.GIF" width="58" height="54" border="no"> <font class="titulo">Visitar 
  </font> <br>
</p>
<p><strong><font color="#0000FF" size="4">Posici&oacute;nese encima de la direcci&oacute;n 
  web para visitar la p&aacute;gina</font></strong>: <br>
  <br>

<table width="99%" height="66" border="0" bordercolor="#999999">
<tr bgcolor="#99CC66"> 
    <td width="49%"> 
<div align="center"><font color="#990000"><strong>Web</strong></font></div></td>
    <td width="40%"> 
      <div align="center"><font color="#990000"><strong>Observacion</strong></font></div></td>
    <td width="11%"> 
      <div align="center"><font color="#990000"><strong>Modificar</strong></font></div></td>
  </tr>
  <?php do { ?>
  <tr bordercolor="#CCCCCC" bgcolor="#CCCCCC"> 
    <td height="28"> 
<div align="center" ><a href=HTTP://<?php echo $row_Rec_Juris['web']; ?> target="_blank" ,'',toolbar="NO",location="yes",status="yes",menubar="NO",scrollbars="yes",resizable="yes",width="400",height="400"><font color="#000099" class="linkTitulo"><?php echo $row_Rec_Juris['web']; ?></font></a> </div></td>
    <td> 
      <div align="left"><font color="#000000" size="2" face="Arial, Helvetica, sans-serif"><?php echo $row_Rec_Juris['observacion']; ?></font></div></td>
    <td>																					
      <div align="center"><font color="#000000" size="2" face="Arial, Helvetica, sans-serif"><a href="modifJuris.php?idJuris=<?php echo $row_Rec_Juris['idJuris']; ?>" target="_self" toolbar="no" location="no" status="no" menubar="no" scrollbars="no" resizable="no"><img src="../Imagenes/ICO93.JPG" width="24" height="21" border="0"></a> 
        </font></div></td>
  </tr>
  <?php } while ($row_Rec_Juris = mysql_fetch_assoc($Rec_Juris)); ?>
</table>
<table width="76%" border="0" cellspacing="0" cellpadding="0">
  <tr> 
    <td width="63%"> 
<div align="center"><img src="../Imagenes/hand.up.gif" width="20" height="22"><strong><em>Presione 
        arriba</em></strong></div></td>
    <td width="37%">&nbsp;</td>
  </tr>
</table>

<p><em><a href="Jurisprudencia.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a></em> </p> 
</p>
</body>
</html>
<?php
mysql_free_result($Rec_Juris);
?>
