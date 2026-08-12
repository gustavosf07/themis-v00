<?php 
//************************************************************************
// Modulo : PedQuiebra.php
// Funcion: Formulario para carga de datos del escrito Pedido Quiebra
// Relizado por: Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto Themis - UNLM
// Comentario:
//************************************************************************
include('../../Include/funcionesEscritos.php');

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
	include("../../Include/MensajesERR.php");
	exit;
}

?>

<html>
<head>
 <font class="titulo">Completar Escrito
</font>
<HR>
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">
<body>
<?php 
if(!isset($idExpediente))
	$idExpediente=$_POST['idExpediente'];

?>
		<strong class="tituloConvenio">	Pedido de Quiebra</strong>
<FORM name = "frmIntimacion"  action="PedQuiebra.php?idExpediente=<?php  echo $idExpediente ?>" method="post">
<TABLE >
	<TR>
      <TD><b>Importe Deuda:</b></TD>
		<TD><input name="deuda"  maxlength="80" size="80" value="<?php  echo $recup_deuda; ?>"> </textarea> </TD></TR>
</TABLE >
<BR>
<center>
<TABLE>
<TR><TD><Input type=submit name=cmdEnviar value="Vista Preliminar" Class="SmallFonts"></TD>
</TABLE>
</center>
</FORM>

</body>
</html>