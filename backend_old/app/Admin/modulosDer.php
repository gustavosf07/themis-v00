<?php 
/****************************************************************************************/
/* Pagina : modulosDer.php																    */
/* Funcion: Administracion de Modulos - Dereccha												    */
/* Relizado por: Veronica Galati														*/
/* Fecha : 28/10/03																		*/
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
<FORM name="frmModulos" action="delModulo.php" method="post">
	<TABLE>
		<TR><TD>
			<B><fieldset><legend>Modulo</legend>
			<TABLE>
	   		 <TR>
    	    	<TD class="filaTipo4">Identificador:</TD>
	    	     <TD><INPUT  name=idMod type= "text" size=2 maxlength="2"> </TD></TR>   
	   		 <TR>
    	    	<TD class="filaTipo3">Nombre:</TD>
	    	     <TD><INPUT  name=nuevoMod type= "text" size=25 maxlength="25"> </TD></TR>   
	   		 <TR>
    	    	<TD class="filaTipo4">Pagina Principal:</TD>
	    	     <TD><INPUT  name=nuevoMod type= "text" size=30 maxlength="30"> </TD></TR>   
			</TABLE>
			</fieldset></B>
		</TD></TR>
		</TABLE>		
</FORM>
</body>
</html>