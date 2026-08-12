<?php 
/****************************************************************************************/
/* Modulo: cboProv.php									*/
/* Funcion : arma y muestra un combobox(pulldown) con las provincias		*/
/* Program.: Roxana Maturo								*/
/* Fecha   : 28/07/03									*/
/****************************************************************************************/
session_start();
if(!isset($_SESSION['PHPSESSID']))
{
		echo "Debe iniciar una sesion de usuario para poder ver la informacion del sitio<BR>";
		echo "<a href=\"../index.htm\" target=\"_top\" >Ir a Pagina de Login</a>";
		exit;
}

$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if (mysql_errno() != 0 )
{
	echo "No se pudo establecer la conexion a la base de datos";
	exit;
}

mysql_select_db ($_SESSION['bddConnect'], $link);

$StrSql="Select codProvincia ,Descripcion from Provincias";
$resultado = mysql_db_query ($_SESSION['bddConnect'],$StrSql);

if (mysql_errno() == 0 )
{
	echo "<LINK REL=\"stylesheet\" Type=\"text/css\" HREF=\"//localhost/{$DIRWORK}/estilos/themis2.css\">";

	echo "<SELECT name=tipoProv CLASS=\"SmallFonts\" >";
	echo "<OPTION value=0></OPTION>";
	while($row=mysql_fetch_array($resultado))
	{
		echo "<OPTION value={$row[codProvincia]}>{$row[Descripcion]}</OPTION>";
	}
	echo "</SELECT>";
}
else
{
	echo "Error N°". mysql_errno().". No se pudo cargar los tipos de provincias";
}
	mysql_close($link);
?>
