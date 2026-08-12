<?php 
/****************************************************************************************/
/* Pagina : confirmDelEv.php															*/
/* Funcion: Muestra  un evento a eliminar  										*/
/* Relizado por: Veronica Galati														*/
/* Fecha : 29/10/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																 			*/
/* 																						*/
/****************************************************************************************/
//require('../Include/Cfg.php');
//require('../Include/funciones.php');
if(!isset($fileLog))
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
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
?>
<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../estilos/themis2.css">
</HEAD>
<BODY>
<FONT Class="tituloAgenda"><img src="../Imagenes/ico01.jpg" border="no">Eliminar Evento </FONT>
<HR>
</BODY>
</HTML>
<B>Si desea eliminar el siguiente evento presione el botón <em>Eliminar</em></b>
<BR>
<BR>
<form  name="frm1" action="delEvento.php" target="_self" method="post">
<?php 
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
		$StrSql="Select idEvento , idCausa, Descripcion ,
                        FecEvento , HoraEvento, idAlarma
		         from EVE_Eventos
				 Where idEvento=".$idEvento;

		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);

		if (mysql_errno($link) == 0) {

			if ( mysql_num_rows($resultado) != 0) {
				echo "<TABLE>";
				echo "<TR Class=\"filaTipoHead\">";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Evento</FONT></TD>";
			   	echo "<TD ><FONT  Class=\"mediumFonts\" >Causa</FONT></TD>";
			   	echo "<TD ><FONT  Class=\"mediumFonts\" >Descripcion</FONT></TD>";
				echo "<TD ><FONT  Class=\"mediumFonts\" >Fecha</FONT></TD>";
	   			echo "<TD ><FONT  Class=\"mediumFonts\" >Hora</FONT></TD>";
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
			 	  	echo "</TR>";
				}
				echo "</TABLE>";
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
			include("../Include/MensajesERR.php");
			exit;
		}
		mysql_close($link);
	}
?>

<center>
<TABLE>
	<TR>
		<TD><input type=submit value=Eliminar name=cmdEliminar Class="MediumFonts" ></TD>
	</TR>
</TABLE>
</center>
</form>
</body>
</html>