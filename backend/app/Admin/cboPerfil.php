<?php 
/****************************************************************************************/
/* Pagina : cboPerfil.php																																		*/
/* Funcion: Muestra en un combobox los perfiles que existen en el sistema														*/
/* Relizado por: Veronica Galati																																*/
/* Fecha : 1/11/2003																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: 								 																															*/
/* 																																											*/
/****************************************************************************************/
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

$link=mysql_connect($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if(!$link)
{
	$mensaje="Error no se pudo establecer la conexion a la Base de Datos";
	$pagina="javascript:history.back();";
	$texto="Volver";
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}
else
{
	$StrSql="Select tipoPersonal, descripcion
	         from USR_TipoPersonal";
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0)
	{
		echo "<SELECT name=idTipoPersonal class=\"cuadroTexto\">";

		while($rst=mysql_fetch_array($resultado))
		{
			if($rst['tipoPersonal']!=9){
			  	if($rst['tipoPersonal']==$tipoPersonal)
					  echo "<OPTION value={$rst['tipoPersonal']} Class=\"SmallFonts\" SELECTED>" . $rst['descripcion'] ."</OPTION>" ;
				else		 		  
						echo "<OPTION value={$rst['tipoPersonal']} Class=\"SmallFonts\" >" . $rst['descripcion']."</OPTION>" ;
			}
		}
		echo "</SELECT>";
	}
	else{
		$mensaje="Error(".mysql_errno($link) ."):". mysql_error($link);
		$pagina="javascript:history.back();";
		$texto="Volver";
		include("../Include/MensajesErr.php");	
	}
	mysql_close($link);
}

?>