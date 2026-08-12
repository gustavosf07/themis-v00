<?php
/****************************************************************************************/
/* Pagina : salir.php																																					*/
/* Funcion: Salida del sistema																																		*/
/* Relizado por: Gustavo San Felipe																																*/
/* Fecha : 07/04/2003																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: elimina las variables de session y redirecciona a la pagina index.htm														*/
/****************************************************************************************/
require('../Include/Cfg.php');
require('../Include/funciones.php');

session_start();
if(!isset($_SESSION['PHPSESSID']))
{
	logText($_SESSION['fileLogs'],"\nIntento de salida del sitio\n");
	logText($_SESSION['fileLogs'],"****************************\n");
	logText($_SESSION['fileLogs'] ,"Fecha :[" . date('d/m/Y',time())."]\n");
	logText($_SESSION['fileLogs'],"Hora  :[" . date('H:i',time())."]\n");
	logText($_SESSION['fileLogs'] ,"Accion:Intento de salida incorrecto del pagina \n");	
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Error/ErrExit1.php");
	exit;
}
else
{
	logText($_SESSION['fileLogs'],"\nFinalizacion de Sesion\n");
	logText($_SESSION['fileLogs'],"****************************\n");
	logText($_SESSION['fileLogs'] ,"Fecha :[" . date('d/m/Y H:i',time())."]\n");
	logText($_SESSION['fileLogs'],"usuario :[".$_SESSION['usuario'] ."]\n");
	logText($_SESSION['fileLogs'],"================================================================\n");
	unset($_SESSION['usuario']);
	unset($_SESSION['password']);
	unset($_SESSION['PHPSESSID']);
	unset($_SESSION['host']);
	unset($_SESSION['bddConnect']);
	unset($_SESSION['fecha']);
	unset($_SESSION['fileLogs']);
	
	session_destroy();
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/index.htm");
}
?>