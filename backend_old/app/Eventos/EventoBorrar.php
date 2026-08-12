<?php 
/****************************************************************************************/
/* Pagina : EventoBorrar.php															*/
/* Funcion: Muestra  un lista de evento que pueden ser eliminados						*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 29/06/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																 			*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
require('../Include/funciones.php');
if(!isset($fileLog))
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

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
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

if(!isset($idEvento))
{
?>
<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../estilos/themis2.css">
</HEAD>
<BODY>
<FONT Class="tituloAgenda"><img src="../Imagenes/ico01.jpg" border="no">Eliminar Evento </FONT>
<HR>
<?php 
	$flgAccion='D';
	include('./EventosListado.php');
?>
</BODY>
</HTML>
<?php 
}
else
	 {
//        include('confirmDelEv.php');
        include('./delEvento.php');
	 }
?>