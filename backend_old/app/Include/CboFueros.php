<?php 
/****************************************************************************************/
/* Pagina : cboClientes.php																*/
/* Funcion: Muestra en un combobox los clientes											*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/04/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																			*/
/* 																						*/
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
	$StrSql="Select idFuero, Descripcion from Cau_Fueros";
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0)
	{
		echo "<TABLE>";
		$i=0;
		if(isset($idFuero))
		{
			echo "<TR>";
			while($rstFueros=mysql_fetch_array($resultado))
			{
				if( $idFuero == $rstFueros['idFuero'])
					echo "<TD border=1><input type=\"radio\" value='{$rstFueros['idFuero']}' name=idFuero checked><Font class=\"smallFonts\">" . $rstFueros['Descripcion'] ."</Font></TD>";
				else
					echo "<TD border=1><input type=\"radio\" value='{$rstFueros['idFuero']}' name=idFuero><Font class=\"smallFonts\">" . $rstFueros['Descripcion'] ."</Font></TD>";
			}
			echo "</TR>"; 			
		}
		else
		{
			while($rstFueros=mysql_fetch_array($resultado))
			{
				if($i==0)
				{
					echo "<TR Class=\"filaTipo1\">"; 
					$i=1;
				}
				else
				{
				   	echo "<TR Class=\"filaTipo2\">"; 
					$i=0;
				}
				echo "<TD><input type=\"radio\" value='{$rstFueros['idFuero']}' name=idFuero><Font class=\"smallFonts\">" . $rstFueros['Descripcion'] ."</Font></TD></TR>";
			}
		}
		echo "</TABLE>";		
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