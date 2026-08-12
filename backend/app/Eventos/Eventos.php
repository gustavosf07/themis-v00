<?php 
/****************************************************************************************/
/* Pagina : eventos.php																	*/
/* Funcion: Muestra los eventos del dia y permite cargar un nuevo evento en la base de  */
/*	    datos.																			*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 31/03/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 								 											*/
/* 																						*/
/****************************************************************************************/
$fecha=getdate();
if(!session_is_registered($_GET["dia"]))
{
	$dia=$fecha["mday"];
}
else
{
	$dia=$_GET["dia"];
}

if(!session_is_registered($_GET["mes"]))
{
	$mes=$fecha["mon"];
}
else
{
	$mes=$_GET["mes"];
}

if(!session_is_registered($_GET["anio"]))
{
	$anio=$fecha["year"];
}
else
{
	$anio=$_GET["anio"];
}

if(session_is_registered($flag))
{
	/********************************************************************************/ 
	/* Modificacion 28/04/03														*/
	/* Se cambio todo el codigo de carga de un nuevo evento por un include a un 	*/
	/* archivo que contiene el codigo que permite cargar el evento 					*/
	/********************************************************************************/ 
	include('./EventoNuevo.php');
}
else
{
	echo "<HEAD>";
	echo "<LINK REL=\"stylesheet\" Type=\"text/css\" href=\"../Estilos/themis2.css\">";
	echo "</HEAD>";
	echo "<FONT class=\"titulo\">Eventos</FONT>";
	include('./EventosDelDia.php');
}

?>