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
<?php  echo "Agregar Expediente";
			if ($accion >=0 )
				echo "<HR>";
		?></font>
<form  name="frmAddExpediente" action="ValidarExp.php" method="post">
	
  <TABLE border="0" cellpadding="1">
    <TR>
      <TD width="197" height="25"> 
<div align="left"><img src="../Imagenes/Cliente.gif" border="no"></div></TD>
      <TD width="300">
        <?php  include('../Include/CboClientes.php');?></TD>
    </TR>
    <TR> 
      <TD height="28">
<div align="left"><img src="../Imagenes/Caratula1.gif" border="no"> 
        </div></TD>
      <TD><input type="text" maxlength="80" class="cuadroTexto" name="caratula" size="70" value="<?php  echo $recup_caratula; ?>"></TD>
    </TR>
    <TR> 
      <TD height="27"> 
<div align="left"><img src="../Imagenes/NroExped.gif" border="no"></div></TD>
      <td><input type="text" maxlength="50" class="cuadroTexto" name="nroExp" size="20" value="<?php  echo $recup_nroExp; ?>"></td>
    </TR>
      <TD height="26"> 
<div align="left"><strong><em><img src="../Imagenes/AbogadoPatrocinante.gif"></em></strong></div></TD>
    <td><?php  include('../Include/cboUsuarios.php');?></td>
    </TR>
    <tr>
           <td><div align="center"><img src="../Imagenes/Suceso.gif" border="no"> 
        </div></td>
    </TR>
  </TABLE>

  <table>
	<TR>
		<TD><img src="../Imagenes/FecSuceso.gif" border="no"> </TD><TD><?php  $flag=4; include('../Include/CboFecha.php')?></TD>
	</TR>
	</table>

	<td><TR></TR></td>
  <img src="../Imagenes/Relato.gif"><BR>
	
  <textarea cols="65"  rows="5" name="txtDescripExped"></textarea>
	<BR>
  <table>
		<TR>
			<TD><input type="submit" name="btnEnviar" value="Guardar Expediente"></TD>
			<TD><input type="reset" name="btnCancelar" value="Cancelar"></TD>
		</TR>
	</table>
	</form>
	<A href="javascript:history.back();"><img src="../Imagenes/volver.gif" border="no"></A>
</body>
</html>