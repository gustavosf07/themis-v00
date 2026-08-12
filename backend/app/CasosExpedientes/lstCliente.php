<?php 
/****************************************************************************************/
/* Pagina : ConsExpClientes.php															*/
/* Funcion: Consulta los expedientes por cliente 										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 25/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra un puldown con los clientes y envia la query    					*/
/* 																						*/
/****************************************************************************************/
if(!isset($fileLog))
{	require('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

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
	$pagina="http://".$SERVIDOR."/".$DIRWORK."/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR . "/". $DIRWORK . "/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

 if(!isset($cmdEnviar))
 {
 	if($flgCons==1)
	{

	     echo "<form action=\"ConsExpCliente.php?titulo=". $titulo ." method=\"post\" name=\"frmConExpCli\">";

	}
	else
		{

		    echo "<form action=\"ConsTestigosClie.php?titulo=". $titulo. " method=\"post\" name=\"frmConExpCli\">";

		}


	echo "<table>";
	echo "<tr>";
	echo "<td><img src=\"../Imagenes/Cliente1.gif\" border=\"no\"></td><td>";include ('../Include/CboClientes.php'); echo "</td>";
	echo "<td><input type=\"submit\" name=\"cmdEnviar\" value=\"Consultar\"></td>";
	echo "</tr>";
	echo "</table>";
	echo "</form>";

 }