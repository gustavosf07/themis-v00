<?php 
/****************************************************************************************/
/* Pagina : EscritoCompletar.php														*/
/* Funcion: Muestra un listado con los tipos de escritos disponibles para crear 		*/
/* Relizado por: Juan Diaz / Veronica Galati											*/
/* Fecha : 10/09/03																		*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario:  																		*/
/* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
	include('../Include/funciones.php');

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
	include("../Include/MensajesERR.php");
	exit;
}
?>


<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico101.jpg" width="58" height="54" border="no"> <font class="titulo">Completar Escrito
</font>
<HR>
<br><br>
<FORM name = "frmenvio" action="Form/ValidarEscrito.php" method="post">
<TABLE>
	<TR><TD><img src="../Imagenes/ExpedCartula.gif" border="no"></TD><TD><?php include('../Include/CboExpedCaratulas.php'); ?></TD></TR>
</TABLE>
<br><br>
<?php 
	$StrSql = "SELECT Descripcion,
                      PaginaPhp
               FROM ESC_TipoEscrito
               where PaginaPhp != 'a'
               order by descripcion";

	$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		include("../Include/MensajesERR.php");
		exit;
	}
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno($link) == 0)
		{
			echo "Seleccione el Excrito a Completar";
			echo "<SELECT name=idEscrito class=\"cuadroTexto\">";
			echo "<Option value=\"null\">Seleccionar Escrito</Option>";			
			while($rcs = mysql_fetch_array($resultado)) {
				$paginaPhp = $rcs['PaginaPhp'];
				if( $paginaPhp != $recup_Escrito)
					echo "<OPTION value={$paginaPhp} Class=\"SmallFonts\" >" .strtoupper($rcs['Descripcion'])."</OPTION>" ;	  			  
				else
					echo "<OPTION value={$paginaPhp} Class=\"SmallFonts\" SELECTED>" .strtoupper($rcs['Descripcion'])."</OPTION>" ;	  			  						
			}
			echo "</SELECT>";			
		}
		mysql_close($link);
	}
?>
<BR><BR>
<center>
<table>
<TR>
	<TD align="center"><strong><input name="btnAceptar" type="submit" value="Completar" class="MediumFonts"></strong></TD>
</TR>
</table>
</center>
</form>
</body>
</html>