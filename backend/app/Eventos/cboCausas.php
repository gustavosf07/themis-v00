<?php 
/****************************************************************************************/
/* Pagina : cboCausas.php																																		*/
/* Funcion: Muestra en un combobox las causas que pueden recibir una alarma														*/
/* Relizado por: Gustavo San Felipe																																*/
/* Fecha : 28/04/2003																																				*/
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
	$StrSql="Select c.idCausa idCausa, e.nroExp nroExp, e.caratula caratula
	         from CAU_causas c, EXP_EXPEDIENTES e
			 WHERE e.idExpediente=c.idExpediente";
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0)
	{
		echo "<SELECT name=idCausa class=\"cuadroTexto\">";
		echo "<Option value=\"null\"></Option>";
		while($rstCausas=mysql_fetch_array($resultado))
		{
		  if(!isset($flgUpdCboCausa)) 
		  	echo "<OPTION value={$rstCausas['idCausa']} Class=\"SmallFonts\" >" . $rstCausas['nroExp'] . " - " . $rstCausas['caratula']."</OPTION>" ;
//		  	echo "<OPTION value={$rstCausas['idCausa']} Class=\"SmallFonts\" >" . $rstCausas["idCausa"]."</OPTION>" ;	  			  
		  else {
		  	if($rstCausas['idCausa']==$causa)
				  echo "<OPTION value={$rstCausas['idCausa']} Class=\"SmallFonts\" SELECTED>" . $rstCausas['nroExp'] . " - " .$rstCausas['caratula']."</OPTION>" ;
//				  echo "<OPTION value={$rstCausas['idCausa']} Class=\"SmallFonts\" SELECTED>" . $rstCausas["idCausa"]."</OPTION>" ;
			else		 		  
				echo "<OPTION value={$rstCausas['idCausa']} Class=\"SmallFonts\" >" . $rstCausas['nroExp'] . " - " .$rstCausas['caratula']."</OPTION>" ;
//				echo "<OPTION value={$rstCausas['idCausa']} Class=\"SmallFonts\" >" . $rstCausas["idCausa"]."</OPTION>" ;	  			  
			}
		}
		echo "</SELECT>";
	}
	else
	{
		$mensaje="Error(".mysql_errno($link) ."):". mysql_error($link);
		$pagina="javascript:history.back();";
		$texto="Volver";
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	}
	mysql_close($link);
}

?>