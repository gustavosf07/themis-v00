<?php 
/****************************************************************************************/
/* Pagina : cboCausaIngreso.php															*/
/* Funcion: Muestra en un combobox los Nros Expedientes que no han sido agregado en la causa		*/
/* Relizado por: Roxana Maturo													*/
/* Fecha : 28/10/03																	*/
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
	$StrExp= "Select idExpediente 
			  From CAU_Causas group by idExpediente";
		
	$StrSql= "Select  idExpediente, nroExp, caratula
		  	  From EXP_Expedientes ";

	
	mysql_select_db ($_SESSION['bddConnect'], $link);
	
	// Obtengo los expedientes con causas y lo agrego a la lista del not in de la otra query
	$res=mysql_db_query($_SESSION['bddConnect'], $StrExp);
	$conWhere=0;
	if (mysql_errno($link) == 0) {

		while($rstExp=mysql_fetch_array($res)) {

			if ($conWhere==0) {
				$StrSql=$StrSql." where idExpediente not in ({$rstExp['idExpediente']}";
				$conWhere=1;
			}		
			else
				$StrSql=$StrSql.", {$rstExp['idExpediente']}";
		}
		if ($conWhere == 1)
			$StrSql=$StrSql.")";
	}
	else {
		$mensaje="Error(".mysql_errno($link) ."):". mysql_error($link);
		$pagina="javascript:history.back();";
		$texto="Volver";
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	}

	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0) {
		echo "<SELECT name=idExpediente class=\"cuadroTexto\">";
		echo "<Option value=\"null\">Seleccionar Expediente</Option>";

		while($rstExpediente=mysql_fetch_array($resultado))	{
			if(!isset($flgUpdCboCausa)) 
				echo "<OPTION value={$rstExpediente['idExpediente']} Class=\"SmallFonts\" >" . $rstExpediente['nroExp'] . " - " . $rstExpediente['caratula']."</OPTION>" ;	  			  
			else 
		  		if($rstExpediente['idExpediente']==$expediente)
					  echo "<OPTION value={$rstExpediente['idExpediente']} Class=\"SmallFonts\" SELECTED>" . $rstExpediente['nroExp'] . " - " .$rstExpediente['caratula']."</OPTION>" ;
				else		 		  
					echo "<OPTION value={$rstExpediente['idExpediente']} Class=\"SmallFonts\" >" . $rstExpediente['nroExp'] . " - " .$rstExpediente['caratula']."</OPTION>" ;	  			  
		}
		echo "</SELECT>";
	}
	else {
		$mensaje="Error(".mysql_errno($link) ."):". mysql_error($link);
		echo $StrSql;
		echo $mensaje;
		
		$pagina="javascript:history.back();";
		$texto="Volver";
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	}

	mysql_close($link);
}

?>