<?php 
/****************************************************************************************/
/* Pagina : DUmodificar.php															*/
/* Funcion: opcion para buscar segun la categoria de  tipo de datos utiles cargados								*/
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
	
<link href="../Estilos/infjur.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico70.jpg" width="36" height="39" border="no"> <font class="titulo1">Modificar
</font> 
<br>
  <font color="#0000FF"><strong>Posicionese en la Entidad a la que quiere modificar 
  o borrar y presione click:</strong></font> 
  
<table>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFCC99"><img src="../Imagenes/Tilde_Sombreado_Verde.gif" width="20" height="10"></TD>
    <TD bgcolor="#FFCC99"> <a href="ModAFJP/modifAFJP.php" ><img src="../Imagenes/afjp.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFFFCC"> <img src="../Imagenes/Tilde_Sombreado_Verde.gif" width="20" height="10"></TD>
    <TD bgcolor="#FFFFCC"> <a href="ModART/modifART.php" ><img src="../Imagenes/ART.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFCC99" ><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></TD>
    <TD bgcolor="#FFCC99"> <a href="ModEF/modEF.php" ><img src="../Imagenes/entidadFciera.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFFFCC"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></TD>
    <TD bgcolor="#FFFFCC"> <a href="ModDEF/modDef.php" ><img src="../Imagenes/defensorias.gif" width="90" height="20" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFCC99"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></TD>
    <TD bgcolor="#FFCC99"> <a href="ModFisc/modFisc.php" ><img src="../Imagenes/Fiscalias.gif" width="80" height="20" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFFFCC"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></TD>
    <TD bgcolor="#FFFFCC"> <a href="ModJuzg/modJuz.php" ><img src="../Imagenes/juzgados.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFCC99"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></td>
    <td bgcolor="#FFCC99"> <a href="ModPolic/modPF.php" ><img src="../Imagenes/policia.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFFFCC"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></td>
    <td bgcolor="#FFFFCC"> <a href="ModTJ/modTC.php" ><img src="../Imagenes/tarjetaCredito.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFCC99"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></td>
    <td bgcolor="#FFCC99"> <a href="ModSeg/modSeg.php" ><img src="../Imagenes/seguros.gif" border="no"></a></TD>
  </TR>
  <TR>
    <TD></TD>
    <TD bgcolor="#FFCC99"><img src="../Imagenes/Tilde_Sombreado_Verde.gif"></td>
    <td bgcolor="#FFCC99"><a href="ModVarios/modVarios.php" ><img src="../Imagenes/varios.gif" width="90" height="20" border="no"></a></TD>
  </TR>
</table>
		</form>
<em><a href="DatosUtiles.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a></em> 
</body>
</html>
