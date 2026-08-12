<?php 
/****************************************************************************************/
/* Pagina :ValidarEscrito.php														*/
/* Funcion: Valida los campos a ingresar obligatorios									*/
/* Relizado por: Veronica Galati														*/
/* Fecha : 18/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
	include('../../Include/funciones.php');

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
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
	<link href="../../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="MediumFonts">

<?php  
	$err1 = 0;
	if($idExpediente=='null') {
		$err1 = 1;
	}
	$err2=0;
	if($idEscrito=='null'){
		$err2=1;
	}
	
	$suma=$err1+$err2;
	if( $suma > 0) {
?>
		<strong class="tituloConvenio">	Control de Datos Ingresados:<br> 
		<HR>
		<BR>
<?php 
		if( $err1 != 0) {
?>
			<font color="#FF0000"><strong>Debe Seleccionar una <em>Causa</em>.</strong></font>
			<BR>
<?php  
		}
		if( $err2 != 0) {
?>
			<font color="#FF0000"><strong>Debe Seleccionar un <em>Escrito</em>.</strong></font>
			<BR>
<?php  
		}

	}
	else
		include($idEscrito);
?>
<BR>
</table>
<TABLE>
<TR>
<TD>

<a href="../EscritoCompletar.php?recup_Escrito=<?php  echo $idEscrito; ?>&flgUpdCboCausa=1&expediente=<?php  echo $idExpediente; ?>"><img src="../../Imagenes/volver.gif" border="no"></a>

</TD>
</TABLE>
</table>
</body>
</html>