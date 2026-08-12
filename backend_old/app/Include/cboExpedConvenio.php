<?php 
/****************************************************************************************/
/* Pagina : cboExpedConvenio.php															*/
/* Funcion: Muestra en un combobox los Nros Expedientes y caratulas  para crear convenio*/
/* Relizado por: Veronica Galati													*/
/* Fecha : 04/10/2003 																	*/
/* Objetivo: Proyecto SGL - UNLM 														*/
/* Comentario:  																		*/
/*  																					*/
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
	header("Location: http://".$SERVIDOR ."/".$DIRWORK."/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}

$link=mysql_connect($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if(!$link)
{
	$mensaje="Error no se pudo establecer la conexion a la Base de Datos";
	$pagina="javascript:history.back();";
	$texto="Volver";
	header("Location: http://" .$SERVIDOR ."/".$DIRWORK."/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}
else
{
	$StrSql="Select idExpediente, nroExp , caratula from EXP_Expedientes";
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0)
	{
		echo "<SELECT name=idExpediente class=\"cuadroTexto\">";
		echo "<Option value=\"null\">Seleccionar Expediente</Option>";
		while($rstExpediente=mysql_fetch_array($resultado))
		{
			// Verifico si ya tiene asociado un convenio..
			$StrVerif="Select idExpediente from CAU_Convenios where idExpediente={$rstExpediente['idExpediente']}";
			mysql_select_db ($_SESSION['bddConnect'], $link);
			$resVerif=mysql_db_query($_SESSION['bddConnect'], $StrVerif);
			if (mysql_errno($link) == 0) {
				if(!$rstVerif=mysql_fetch_array($resVerif)) {

				  if(!isset($flgUpdCboCausa)) 
				  	echo "<OPTION value={$rstExpediente['idExpediente']} Class=\"SmallFonts\" >" . $rstExpediente['nroExp'] . " - " . $rstExpediente['caratula']."</OPTION>" ;	  			  
				  else 
				  	if($rstExpediente['idExpediente']==$expediente)
						  echo "<OPTION value={$rstExpediente['idExpediente']} Class=\"SmallFonts\" SELECTED>" . $rstExpediente['nroExp'] . " - " .$rstExpediente['caratula']."</OPTION>" ;
					else		 		  
						echo "<OPTION value={$rstExpediente['idExpediente']} Class=\"SmallFonts\" >" . $rstExpediente['nroExp'] . " - " .$rstExpediente['caratula']."</OPTION>" ;	  			  
				}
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