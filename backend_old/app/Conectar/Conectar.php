<?php 
/****************************************************************************************/
/* Pagina : conectar.php																*/
/* Funcion: valida si el usuario y password ingresados son correctos					*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/03/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 	Se recibe como parametros usuario y password. Se realiza una conexion a */
/*		la base de datos y en caso de ser correcta permite ingresar al sistema  		*/
/*		Si los datos ingresados no son correctos, no permite ingresar al sistema		*/
/*																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
require('../Include/funciones.php');
$filelog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

$link = mysql_connect ($HOST,$_POST['usr'], $_POST['pwd']);
if (mysql_errno() != 0 )
{
	logText($filelog,"\nInicio de Sesion\n");
	logText($filelog,"----------------\n");
	logText($filelog,"Fecha   :[". date('d/m/Y',time())."]\n");
	logText($filelog,"Hora    :[". date('H:i',time())."]\n");
	logText($filelog,"usuario :[".$_POST['usr'] ."]\n");
	logText($filelog,"password:[".$_POST['pwd']."]\n");
	logText($filelog,"Error   :[(". mysql_errno() . "): " . mysql_error() ."]\n");	
 	header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Error/ErrLogin.php");	
}
else
{
	mysql_close($link);
	session_start();
	
//	if(!isset($_SESSION['usuario']))
		$_SESSION['usuario']=$_POST['usr'];
	
//	if(!isset($_SESSION['password']))
		$_SESSION['password']=$_POST['pwd'];
		
//	if(!isset($_SESSION['host']))
		$_SESSION['host']=$HOST;
	
//	if(!isset($_SESSION['bddConnect']))
		$_SESSION['bddConnect']=$BDD;
	
//	if(!isset($_SESSION['PHPSESSID']))
		$_SESSION['PHPSESSID']= session_id();
		
//	if(!isset($_SESSION['fecha']))
		$_SESSION['fecha']=time();
	
//	if(!isset($_SESSION['fileLogs']))
		$_SESSION['fileLogs']=$filelog;
	
	
	logText($filelog,"\nInicio de Sesion\n");
	logText($filelog,"----------------\n");
//	logText($filelog,"Fecha   :[".$_SESSION['fecha']['mday']."/".$_SESSION['fecha']['mon']."/".$_SESSION['fecha']['year']."]\n");
//	logText($filelog,"Hora    :[".$_SESSION['fecha']['hours'].":".$_SESSION['fecha']['minutes']."]\n");
	logText($filelog,"Fecha   :[". date('d/m/Y',time())."]\n");
	logText($filelog,"Hora    :[". date('H:i',time())."]\n");
	logText($filelog,"usuario :[".$_SESSION['usuario'] ."]\n");
	logText($filelog,"password:[".$_SESSION['password']."]\n");
	logText($filelog,"host    :[".$_SESSION['host']."]\n");
	logText($filelog,"bdd     :[".$_SESSION['bddConnect']."]\n");
	header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Menu/Menu.php");
}
?>
