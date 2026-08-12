<?php 
/****************************************************************************************/
/* Pagina : usuarios.php															    */
/* Funcion: Administracion de Usuarios												    */
/* Relizado por: Veronica Galati														*/
/* Fecha : 28/10/03																		*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario:  																		*/
/* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
	include('../../Include/funciones.php');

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
?>


<html>
<head>
	<link href="../../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="titulo">Usuarios
</font>
<HR>
<FORM action="editarUsuario.php?accion=alta" method="post" name = "frmalraUsr">
<?php 
$SqlPer="Select u.idPersonal idPersonal,
			    u.tipoPersonal tipoPersonal,
				t.descripcion descripcion,
				u.ApyNom apyNom,
				u.idUser idUser
		 From USR_Personal u, USR_tipoPersonal t
		 Where u.tipoPersonal=t.tipoPersonal";

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 ) {
		$mensajes="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		echo $mensajes;
		include("../../Include/MensajesErr.php");
		exit;
	}
	else {
		mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
		$resultado=mysql_db_query($_SESSION['bddConnect'],$SqlPer,$link);
		if( mysql_errno($link)!= 0 ) {
				$mensaje = "No se Leer la tabla USR_Personal. Error [".mysql_errno($link)."]:".mysql_error($link);
				echo $mensaje;
				$pagina="Javascript:history.back();";
				$texto="Volver";
				mysql_db_query($_SESSION['bddConnect'],"rollback");
				mysql_close();
				include("../../Include/MensajesErr.php");
				exit;
		}
		echo "<center>";
		echo "<Font class=\"smallfonts\" > ". mysql_num_rows($resultado) ." Usuarios </FONT>";
		echo "<TABLE>";
		echo "<TR Class=\"filaTipoHead\">";
	//	echo "<TD ><FONT  Class=\"mediumFonts\" >Acción</FONT></TD>";
		echo "<TD ><FONT  Class=\"mediumFonts\" >Nombre y Apellido</FONT></TD>";
	   	echo "<TD ><FONT  Class=\"mediumFonts\" >Nombre Usuario</FONT></TD>";
	   	echo "<TD ><FONT  Class=\"mediumFonts\" >Perfil</FONT></TD>";
		echo "</TR>";

		$i=0;
		while($row=mysql_fetch_array($resultado)) {
			if($i==0) {
				echo "<TR Class=\"filaTipo1\">";
				$i=1;
			}
		  	else{
				echo "<TR Class=\"filaTipo2\">";
				$i=0;
			}
			if($row['tipoPersonal']==9) {
           	//	echo "<TD ><FONT  Class=\"mediumFonts\" ></FONT></TD>";
            	echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['apyNom']}</Center></FONT></TD>";
			}
			else {
//				echo "<TD ><FONT  Class=\"SmallFonts\" ><Center><a href=\"editarUsuario.php?accion=eliminar&idPersonal={$row['idPersonal']}\" target=\"_self\"><Center>Eliminar</Center></a></Center></Font></TD>";
				echo "<TD ><FONT  Class=\"SmallFonts\" ><Center><a href=\"editarUsuario.php?accion=modificar&idPersonal={$row['idPersonal']}\" target=\"_self\"><Center>{$row['apyNom']}</Center></a></Center></Font></TD>";
			}
			echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['idUser']}</Center></FONT></TD>";
			echo "<TD ><FONT  Class=\"SmallFonts\">{$row['descripcion']}</FONT></TD>";

	 	  	echo "</TR>";
		}
		echo "</TABLE>";
?>
<!--			<TD align="center"><input name="btnAgregar" type="submit" value="Agregar Usuario" class="smallFonts"></TD>-->
</FORM>
<?php 
		echo "</center>";

	}
?>
</body>
</html>