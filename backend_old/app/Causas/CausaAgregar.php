<?php 
/****************************************************************************************/
/* Pagina :CasExpAgregar.php															*/
/* Funcion: Presenta los datos necesarios para dar el alta del expediente				*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 21/07/2003																	*/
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
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="titulo"> 
<?php  echo "Agregar Causa";
			if ($accion >=0 )
				echo "<HR>"; 
		?></font> 
<form  name="frmAddExpediente" action="ValidarCausa.php" method="post">
<TABLE width="58%" border="0" cellspacing="0" cellpadding="0">
	<TR>
      <TD width="60%"> 
<div align="left"><img src="../Imagenes/ExpedCartula.gif" border="no"></div></TD>
      <TD width="40%"> <div align="center">
          <?php include('../Include/cboCausaIngreso.php'); ?>
        </div></TD></TR>
</TABLE>
 <br>
		
 <TABLE width="58%" border="0" cellspacing="0" cellpadding="0">
	<TR>
      <TD width="60%"> 
<div align="left"><font color="#0000CC" size="3"><strong><em><img src="../Imagenes/etapa_causa1.gif"></em></strong></font></div></TD>
      <TD width="40%"> <div align="center">
          <?php include('../Include/cboEtapaCausa.php'); ?>
        </div></TD></TR>
</TABLE> 
 <br>
   
  <table width="86%" height="42" border="0" cellpadding="0" cellspacing="0">
<tr> 
      <td width="174"><img src="../Imagenes/SitCliente.gif" alt="Situaci&oacute;n del Cliente" border="no"></td>
      <td width="154"><img src="../Imagenes/tipoProceso.gif" alt="Tipo de Proceso" border="no"> 
      </td>
      <td width="322">
        <div align="center"><img src="../Imagenes/Fuero.gif" alt="Fueros" border="no"></div></td>
    </tr>
    <tr> 
      <td> <div align="center"> 
          <?php  include('../Include/CboSitCliente.php');?>
        </div></td>
      <td width="154"> <div align="center"> 
          <?php  include('../Include/CboTipoProc.php');?>
        </div></td>
      <td width="322"> 
        <div align="center">
          <?php  include('../Include/CboFueros.php');?>
        </div></td>
    </tr>
  </table>
 
 
 
    <img src="../Imagenes/Observaciones.gif" border="no"> <BR>
    <textarea name="Observaciones" cols="100" rows="5" class="cuadrotexto" ></textarea>
  </p>
  <table width="29%"   align="center">
<tr> 
    <td align="center"><input name="cmdEnviar" type="submit" value="Agregar" ></td>
    <td align="center"><input name="cmdCancelar" type="reset" value="Cancelar"></td>
  </tr>
</table>

  </form>
	
<A href="Causas.htm"  target="izq"><img src="../Imagenes/volver.gif" border="no"></A> 
</body>
</html>