<?
/****************************************************************************************/
/* Pagina :ValidarValConvenio.php														*/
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

<? 
	$err1 = 0;
	if($_POST['idExpediente']=='null') {
		$err1 = 1;
	}
	$err2 = 0;
	if(ereg("^[ ]*$",$_POST['labor'])) {
		$err2 = 1;
	}
	$err3 = 0;
	if(ereg("^[ ]*$",$_POST['honorario'])) {
		$err3 = 1;
	}
	$err4 = 0;
	if(ereg("^[ ]*$",$_POST['plusHonorario'])) {
		$err4 = 1;
	}	
	$suma=$err1+$err2+$err3+$err4;
	if( $suma > 0) {
?>
		<strong class="tituloConvenio">	Control de Datos Ingresados:<br> 
		<HR>
		<BR>
<?
		if( $err1 != 0) {
?>
			<font color="#FF0000"><strong>Debe Seleccionar una <em>Causa</em>.</strong></font>
			<BR>
<? 
		}
		if($err2!=0) {
?>
			<font color="#FF0000"><strong>Debe Ingresar el texto correspondiente a <em>Labor</em></strong></font>
			<BR>
<? 
		}
		if($err3!=0) {
?>
			<font color="#FF0000"><strong>Debe Ingresar el texto correspondiente a <em>Honorarios</em></strong></font>
			<BR>
<? 
		}
		if($err4!=0) {
?>
			<font color="#FF0000"><strong>Debe Ingresar el texto correspondiente a <em>Plus Honorarios</em></strong></font>
			<BR>

<?
		}
	}
	else
		include("Convenio.php");
?>
<BR>
</table>
<?/*
	echo "<a href=\"ImprimirConvenio.php?recup_honorario={$_POST['honorario']}&
											 recup_labor={$_POST['labor']}&
											 recup_plusHonorario={$_POST['plusHonorario']}&
											 flgUpdCboCausa=1&
											 expediente={$_POST['idExpediente']}
											 \">Crear Convenio</a>";
*/
?>
<TABLE>
<TR>
<TD>
<?
	echo "<a href=\"../ConvenioCompletar.php?recup_honorario={$_POST['honorario']}&
											 recup_labor={$_POST['labor']}&
											 recup_plusHonorario={$_POST['plusHonorario']}&
											 flgUpdCboCausa=1&
											 expediente={$_POST['idExpediente']}
											 \">Volver a Modificar</a>";
?>
</TD>
</TABLE>
</table>
</body>
</html>