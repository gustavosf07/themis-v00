<?php 
/********************************************************************************************/
/* Pagina	: funcionesBdd.php																*/
/* Funcion	: Funciones de conexion a la base de datos , devolucion del link , desconexion  */ 
/* Realizado por: Gustavo San Felipe														*/
/* Proyecto	: Themis-Unlm																	*/
/* Fecha 	: 08/07/2003																	*/
/********************************************************************************************/
function fcn_conectar($serv,$user,$pasw,&$link)
{
	$link = mysql_connect ($serv, $user, $pasw);
	return mysql_errno();
}

function fcn_desconectar($conn)
{
	mysql_close($conn);
}
?>