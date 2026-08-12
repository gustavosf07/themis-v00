<?php 
/****************************************************************************************/
/* Pagina : editarPerfil.php												    */
/* Funcion: Editar Usuario										    */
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
<img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="titulo">Perfiles
</font>
<HR>
<FORM action="ValidarPerfil.php?idPersonal=<?php  echo $idPersonal; ?>&BD=<?php  echo $BD; ?>&accion=<?php  echo $accion; ?>" method="post" name = "frmModifUsr">
<?php 

if(($accion=="modificar") or ($accion=="eliminar")) {

	$SqlPer="Select t.tipoPersonal idPerfil,
				t.descripcion perfil,
				m.nombre modulo
		 From USR_PERFIL p, USR_tipoPersonal t, USR_Modulos m
		 Where p.tipoPersonal=t.tipoPersonal
		 And   p.idModulo= m.idModulo
         And   t.tipoPersonal=".$idPerfil;
echo $SqlPer;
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
				$mensaje = "No se Leer la tabla USR_Perfil. Error [".mysql_errno($link)."]:".mysql_error($link);
				echo $mensaje;
				$pagina="Javascript:history.back();";
				$texto="Volver";
				mysql_db_query($_SESSION['bddConnect'],"rollback");
				mysql_close();
				include("../../Include/MensajesErr.php");
				exit;
		}

		if($row=mysql_fetch_array($resultado)) {

			$idPerfil=$row['idPerfil'];
			$perfil=$row['perfil'];
			$modulo=$row['modulo'];
        }
    }
}

if($accion=="alta") {
	//nuevo.
	$idPerfil='';
	$perfil='';
	$modulo='';
}


if(($accion=="modificar") or ($accion=="alta")) {

?>
		<TABLE>
			<TR>
			    <TD Class="filaTipo3" width="202"><strong><FONT  class="SmallFonts" >Perfil</FONT></strong></TD>
			    <TD ><FONT  Class="SmallFonts" ><INPUT name="perfil" value="<?php  echo $perfil; ?>" size="50" ></Font></TD>
			</TR>
		   	<TR>
			    <TD Class="filaTipo4" width="202"><strong><FONT  class="SmallFonts" >Modulo</FONT></strong></TD>
			    <TD ><FONT  Class="SmallFonts" ><INPUT name="modulo" value="<?php  echo $modulo; ?>" size="20" ></Font></TD>
			</TR>
		</TABLE>
<center>
			<TD align="center"><input name="btnModificar" type="submit" value="Grabar" class="smallFonts"></TD>
			<TD align="center"><input name="btnCancelar" type="reset" value="Cancelar" class="smallFonts"></TD>
</FORM>
</center>
<?php 
}
else{
   // Eliminar...
?>
<center>
<B>Desea Eliminar al Usuario: </B>
<BR><BR>
		<TABLE>
			<TR>
			    <TD Class="filaTipo3" width="202"><strong><FONT  class="SmallFonts" >Nombre y Apellido</FONT></strong></TD>
			    <TD width="20"><FONT  Class="SmallFonts" ><INPUT name="apyNom" value="<?php  echo $apyNom; ?>" size="50" ></Font></TD>
			</TR>
		   	<TR>
			    <TD Class="filaTipo4" width="202"><strong><FONT  class="SmallFonts" >Nombre Usuario</FONT></strong></TD>
			    <TD ><FONT  Class="SmallFonts" ><INPUT name="idUser" value="<?php  echo $idUser; ?>" size="20" ></Font></TD>
			</TR>
		</TABLE>
<BR>
		<input name="btnEliminar" type="submit" value="Eliminar" class="smallFonts">
</center>

<a href="usuarios.php" target="_self">Volver</a>
</FORM>
<?php 
}
?>

</body>
</html>