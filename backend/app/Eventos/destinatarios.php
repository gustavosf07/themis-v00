<?php 
/****************************************************************************************/
/* Pagina : destinatarios.php																																		*/
/* Funcion: Muestra en un combobox los destinatarios que pueden recibir una alarma														*/
/* Relizado por: Gustavo San Felipe																																*/
/* Fecha : 28/04/2003																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: 								 																															*/
/* 																																											*/
/****************************************************************************************/
$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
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
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

/*
$statConn=fcn_conectar($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password'],$link);
if($statConn!= 0 )
{
*/

$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if (!link )
{
		$mensaje="Error (". mysql_errno($link) ."): no se pudo establecer la conexion a la base de datos.";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($filelog,$mensaje ."\n");
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
}
else
{
	$StrSql="Select idDestinatario , Apellido , Nombres from EVE_destinatarios order by apellido";
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
	if (mysql_errno == 0)
	{
		echo "<SELECT name=destinatario class=\"cuadroTexto\" >";
		echo "<Option value=0></Option>";
		while($row=mysql_fetch_array($resultado))
		{
			if(!isset($flgDestin)) {
				if($row['idDestinatario'] == $selDestinatario)
			   		echo "<OPTION value={$row['idDestinatario']} Class=\"mediumFonts\" SELECTED >" . $row["Apellido"].",".$row["Nombres"]."</OPTION>" ;
				else
			   		echo "<OPTION value={$row['idDestinatario']} Class=\"mediumFonts\" >" . $row["Apellido"].",".$row["Nombres"]."</OPTION>" ;
			}
			else
				{
					if($row['idDestinatario'] == $cAlarma['idDestinatario'])
						echo "<OPTION value={$row['idDestinatario']} Class=\"mediumFonts\" SELECTED>" . $row["Apellido"].",".$row["Nombres"]."</OPTION>" ;
					else
						echo "<OPTION value={$row['idDestinatario']} Class=\"mediumFonts\" >" . $row["Apellido"].",".$row["Nombres"]."</OPTION>" ;
				}
		}
		echo "</SELECT>";
	}
	else
	{
		echo mysql_errno();
	}
	//fcn_desconectar($link);
   	mysql_close($link);
}
?>