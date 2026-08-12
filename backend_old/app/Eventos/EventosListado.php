<?php 
/****************************************************************************************/
/* Pagina : EventoListado.php															*/
/* Funcion: Muestra un listado con los eventos a futuro que se pueden modificar 	    */
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 29/06/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																 			*/
/* 																						*/
/****************************************************************************************/
if(isset($FPATHLOG))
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
if(isset($_SESSION['fecha']))
{

	$fecEvento=date("Y",$_SESSION['fecha']) ."-".date("m",$_SESSION['fecha']) ."-".date("d",$_SESSION['fecha']) ;
	$hhmEvento=date("H",$_SESSION['fecha']).":".date("i",$_SESSION['fecha']);
}
else
{
*/
	$tiempo=time();
	$fecEvento=date("Y-m-d",$tiempo);
	$hhmEvento=date("H:i",$tiempo);
//}

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (!$link )
	{
		$mensaje="Error: no se pudo conectar a la base de datos.";
		$pagina="javascript:history.back();";
		$texto="Volver";
		include("../Include/MensajesERR.php");	
		exit; 
	}
	else
	{
		$StrSql="Select idEvento , idCausa, Descripcion , FecEvento , HoraEvento, idAlarma 
		         from EVE_Eventos  
				 Where (fecEvento > '".$fecEvento ."') or
				 (fecEvento = '".$fecEvento ."' and horaEvento > '".$hhmEvento."')
			     order by fecEvento, HoraEvento";
		// logText($fileLog,$StrSql ."\n" );
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);

		if (mysql_errno($link) == 0) {
		
			if ( mysql_num_rows($resultado) != 0) {
			
				echo "<Font class=\"smallfonts\" > ". mysql_num_rows($resultado) ." Eventos </FONT>"; 
				echo "<TABLE>";
				echo "<TR Class=\"filaTipoHead\">";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Evento</FONT></TD>";
			   	echo "<TD ><FONT  Class=\"mediumFonts\" >Causa</FONT></TD>";			
			   	echo "<TD ><FONT  Class=\"mediumFonts\" >Descripcion</FONT></TD>";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Fecha</FONT></TD>";
	   			echo "<TD ><FONT  Class=\"mediumFonts\" >Hora</FONT></TD>";
//  				echo "<TD ><FONT  Class=\"mediumFonts\" >Alarma</FONT></TD>";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Acción</FONT></TD>";
				echo "</TR>";
			
				$i=0;
				while($row=mysql_fetch_array($resultado)) {

					if($i==0) {
						echo "<TR Class=\"filaTipo1\">";
						$i=1;
					}
				  	else {
					   	echo "<TR Class=\"filaTipo2\">"; 
						$i=0;
					}
					echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['idEvento']}</Center></FONT></TD>";
					echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['idCausa']}</Center></FONT></TD>";
				   	echo "<TD ><FONT  Class=\"SmallFonts\">{$row['Descripcion']}</FONT></TD>";
			   		echo "<TD ><FONT  Class=\"SmallFonts\"><Center>" . fcnSetFechas(1,$row['FecEvento']) ."</Center></FONT></TD>";
					echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['HoraEvento']}</Center></FONT></TD>";

					if(isset($flgAccion))
					{
						if($flgAccion=='U')
							echo "<TD ><FONT  Class=\"SmallFonts\" ><Center><a href=\"EventosModificar.php?idEvento={$row['idEvento']}\" target=\"ag_frder\">Modificar</a></Center></Font></TD>";
						else
						   	echo "<TD ><FONT  Class=\"SmallFonts\" ><Center><a href=\"EventoBorrar.php?idEvento={$row['idEvento']}\" target=\"ag_frder\">Eliminar</a></Center></Font></TD>";
					}
		 	  	echo "</TR>";	
				}
			echo "</TABLE>";
			}
			else
			{
				echo "<FONT class=\"mediumFonts\">Se encontraron ". mysql_num_rows($resultado) ." eventos </FONT>";
			}
		}
		else
		{
			echo mysql_errno();
			$msglog="Error:(". mysql_errno($link). ")[". $mysql_error($link)."]";
			$mensaje=$msglog;
			logText($fileLog,$msglog."\n");
			$pagina="javascript:history.back();";
			$texto="Volver";
			header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
			exit; 
		}
		mysql_close($link);
	}
?>

