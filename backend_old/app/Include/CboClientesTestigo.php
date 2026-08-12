<?php 
/****************************************************************************************/
/* Pagina : cboClientesTestigo.php																*/
/* Funcion: Muestra en un combobox los clientes que tienen testigos											*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 26/10/03																	*/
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
	$StrSql="Select distinct Cli_Clientes.idCliente, Cli_Clientes.ApyNom 
			from Exp_Testigos, Exp_TestigoCaso, Exp_Expedientes, Cli_Clientes 
			where Exp_Testigos.idTestigo=Exp_TestigoCaso.idTestigo and
					Exp_TestigoCaso.idExpediente=Exp_Expedientes.idExpediente and
					Exp_Expedientes.idCliente=Cli_Clientes.idCliente
			order by ApyNom"	;

	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
	if (mysql_errno($link) == 0)
	{
		echo "<SELECT name=idCliente class=\"cuadroTexto\">";
		echo "<Option value=\"null\">Seleccione un Cliente</Option>";
		while($rstClientes=mysql_fetch_array($resultado))
		{
		  if(!isset($flgUpdCboClientes)) 
		  	echo "<OPTION value={$rstClientes['idCliente']} Class=\"SmallFonts\" >" . strtoupper($rstClientes["ApyNom"])."</OPTION>" ;	  			  
		  else 
		  	if($rstClientes['idCliente']==$cliente)
				  echo "<OPTION value={$rstClientes['idCliente']} Class=\"SmallFonts\" SELECTED>" . strtoupper($rstClientes["ApyNom"])."</OPTION>" ;
			else		 		  
				echo "<OPTION value={$rstClientes['idCliente']} Class=\"SmallFonts\" >" . strtoupper($rstClientes["ApyNom"])."</OPTION>" ;	  			  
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