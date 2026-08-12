<?php 
/****************************************************************************************/
/* Pagina : ConvenioCompletar.php														*/
/* Funcion: Seleccion de Causa para crear Convenio 		*/
/* Relizado por: Juan Diaz / Veronica Galati											*/
/* Fecha : 18/10/03																		*/
/* Objetivo: Proyecto Themis - UNLM														*/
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
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="titulo">Convenio de Honorarios
</font>
<?php  echo "<HR>"; ?>
<FORM name = "frmenvio" action="Form/ValidarConvenio.php" method="post">
<TABLE>
	<TR><TD><img src="../Imagenes/ExpedCartula.gif" border="no"></TD><TD><?php include('../Include/CboExpedConvenio.php'); ?></TD></TR>
</TABLE>

 <!-- <HR><img src="../Imagenes/CON_CompCampos.gif"> -->
  <table><TR><TD><img src="../Imagenes/CON_labor.gif"></TD></TR>
		 <TR><TD><textarea name="labor" cols="55" rows="2"><?php  echo $recup_labor; ?> </textarea>
         </TD></TR>
	     <TR><TD><img src="../Imagenes/CON_honorarios.gif"></TD></TR>
		 <TR><TD><textarea name="honorario" cols="55" rows="2"><?php  echo $recup_honorario; ?> </textarea><br> </TD></TR><TR></TR>
		 <TR><TD><img src="../Imagenes/CON_plushonorario.gif"></TD></TR>
		 <TR><TD><textarea name="plusHonorario" cols="55" rows="2"><?php  echo $recup_plusHonorario; ?> </textarea> </TD></TR>		   
</table>

<br>
<center>
<table>
<TR>
	<TD align="center"><strong><input name="btnAceptar" type="submit" value="Vista Preliminar" class="MediumFonts"></strong></TD>
</TR>
</table>
</center>
</FORM>
<br><br>
<em><a href="../Escritos/Escritos.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a></em>
</body>
</html>