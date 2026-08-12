<?php 
/****************************************************************************************/
/* Pagina : editarUsuario.php												    */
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
<img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="titulo">Usuarios
</font>
<HR>
<FORM action="ValidarUsuario.php?idPersonal=<?php  echo $idPersonal; ?>&BD=<?php  echo $BD; ?>&accion=<?php  echo $accion; ?>" method="post" name = "frmModifUsr">
<?php 

if(($accion=="modificar") or ($accion=="eliminar")) {

	$SqlPer="Select u.idPersonal idPersonal,
			    u.tipoPersonal tipoPersonal,
				u.tomo tomo, u.folio folio,
				u.domicilio domicilio,
				u.Provincia provincia,
				u.localidad localidad,
				u.codPostal codPostal,
				u.telParticular telParticular,
				u.telAdicional telAdicional,
				u.ApyNom apyNom,
				u.email email,
				u.idUser idUser
		 From USR_Personal u
		 Where u.idPersonal=".$idPersonal;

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

		if($row=mysql_fetch_array($resultado)) {

			$idPersonal=$row['idPersonal'];
			$provincia=$row['provincia'];
			$tipoPersonal=$row['tipoPersonal'];
			$apyNom=$row['apyNom'];
			$idUser=$row['idUser'];
			$tomo=$row['tomo'];
			$folio=$row['folio'];
			$domicilio=$row['domicilio'];
			$localidad=$row['localidad'];
			$codPostal=$row['codPostal'];
			$telPart=$row['telParticular'];
			$telAdic=$row['telAdicional'];
			$email=$row['email'];
        }

		$MySql="Select password usrPwd
	        From user
            Where User='".$idUser."'";

		mysql_db_query("mysql","set autocommit=0",$link);
		$res=mysql_db_query("mysql",$MySql,$link);
		if( mysql_errno($link)!= 0 )
		{
			$mensaje = "No se pudo actualizar Usuarios. Error [".mysql_errno($link)."]:".mysql_error($link);
			echo $mensaje;
			$pagina="usuarios.php";
			$texto="Volver";
			mysql_db_query("mysql","rollback");
			mysql_close();
			include("../../Include/MensajesErr.php");
			exit;
		}
		if($rst=mysql_fetch_array($res)) {
	        $usrPwd=$rst['usrPwd'];
        }
		mysql_close();

    }
}

if($accion=="alta") {
	//nuevo.
	$idPersonal='';
	$provincia='';
	$tipoPersonal='';
	$apyNom='';
	$idUser='';
	$tomo='';
	$folio='';
	$domicilio='';
	$localidad='';
	$codPostal='';
	$telPart='';
	$telAdic='';
	$email='';
}


if(($accion=="modificar") or ($accion=="alta")) {

?>
		<TABLE>
			<TR>
			    <TD Class="filaTipo3" width="202"><strong><FONT  class="SmallFonts" >Nombre y Apellido</FONT></strong></TD>
			    <TD ><FONT  Class="SmallFonts" ><INPUT name="apyNom" value="<?php  echo $apyNom; ?>" size="50" ></Font></TD>
			</TR>
		</TABLE>
        <TABLE>
		   	<TR>
			    <TD Class="filaTipo4" width="202"><strong><FONT  class="SmallFonts" >Nombre Usuario</FONT></strong></TD>
			    <TD ><FONT  Class="SmallFonts" ><INPUT name="idUser" value="<?php  echo $idUser; ?>" size="20" ></Font></TD>
<!--
			    <TD Class="filaTipo4" width="50"><strong><FONT  class="SmallFonts" >Password</FONT></strong></TD>
			    <TD ><FONT  Class="SmallFonts" ><INPUT name="usrPwd" value="<?php  echo $usrPwd; ?>" size="20" type=password></Font></TD>
-->
			</TR>
		</TABLE>
		<TABLE>
		   	<TR>
				<TD class="filaTipo3" width="202"><strong><FONT  Class="SmallFonts" >Perfil</FONT></strong></TD>
			    <TD ><?php  include('../cboPerfil.php'); ?></Font></TD>

				<td class="filaTipo4" width="20"><strong><FONT  Class="SmallFonts" >Tomo</FONT></strong></td>
		         <TD><INPUT  name=tomo type= "text" size=5 maxlength="5"  value="<?php  echo $tomo; ?>"></TD>

				<td class="filaTipo3" width="20"><strong><FONT  Class="SmallFonts" >Folio</FONT></strong></td>
		         <TD><INPUT  name=folio type= "text" size=5 maxlength="5"  value="<?php  echo $folio; ?>"></TD>
			</TR>
		</TABLE>
		<TABLE>
			<TR>
        		<TD  class="filaTipo3" width="202"><strong><FONT  Class="SmallFonts" >Domicilio:</FONT></strong></TD>
		         <TD><INPUT  name=domicilio type= "text" size=50 maxlength="80" value="<?php  echo $domicilio; ?>"></TD>
			</TR>
			<TR>
		        <TD class="filaTipo4" width="202"><strong><FONT  Class="SmallFonts" >Localidad:</FONT></strong></TD>
		         <TD><INPUT  name=localidad type= "text" size=15 maxlength="15" value="<?php  echo $localidad; ?>"></TD>
			</TR>
			<TR>
				<TD class="filaTipo3" width="202"><strong><FONT  Class="SmallFonts" >Codigo Postal:</FONT></strong></TD>
		        <TD><INPUT  name=codigoPostal type= "text" size="10" maxlength="10" value="<?php  echo $codPostal; ?>"></TD>
			</TR>
			<TR>
		        <TD class="filaTipo4" width="202"><strong><FONT  Class="SmallFonts" >Provincia:</FONT></strong></TD>
        		<TD><?php   include('../../Include/cboProvincias.php'); ?></TD>
			</TR>
		</TABLE>
		<TABLE>
		 	<TR>
		        <TD class="filaTipo3" width="202"><strong><FONT  Class="SmallFonts" >Tel&eacute;fono Particular:</FONT></strong></TD>
        		 <TD><INPUT name=telpart type= "text" size="12" maxlength="12" value="<?php  echo $telPart; ?>"></TD>
		        <TD class="filaTipo4"><strong><FONT  Class="SmallFonts" >Tel&eacute;fono Opcional:</FONT></strong></TD>
		         <TD><INPUT name=telopc type= "text" size="12" maxlength="12" value="<?php  echo $telAdic; ?>"></TD>
			</TR>
		</TABLE>
		<TABLE>
			<TR>
		        <TD class="filaTipo4" width="202"><strong><FONT  Class="SmallFonts" >Email :</FONT></strong></TD>
		        <TD><INPUT name=email type="text" size="50" value="<?php  echo $email; ?>"></TD>
			</TR>
		    <TR>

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