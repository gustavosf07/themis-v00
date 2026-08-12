<?php 
/****************************************************************************************/
/* Pagina : grabarUsuario.php															*/
/* Funcion: Graba un usuario en la base de datos.				*/
/* Relizado por:  Veronica Galati														*/
/* Fecha : 28/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../../Include/funciones.php');
require('../../Include/Cfg.php');

if(!isset($SERVIDOR))
{
	include('../../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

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
<!-- <img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="MediumFonts">
    -->
<?php 

getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

if($accion=="eliminar") {
	$StrUpd="delete from USR_Personal
			 Where idPersonal=".$idPersonal;
     /*
    $MyUpd="delete from user
    		Where User='".$idUser."'";
	*/
}
else {
	if($accion=="alta") {
		$StrUpd="insert into USR_Personal (tipoPersonal, tomo, folio,
	    domicilio, Provincia, localidad, codPostal, telParticular, telAdicional,
    	ApyNom, email, idUser) VALUES(".$idTipoPersonal.",
			 '". $tomo."',
			 '". $folio."',
			 '". $domicilio."',
			 ". $idProvincia.",
			 '". $localidad."',
			 '". $codigoPostal."',
			 '". $telpart."',
			 '". $telopc."',
			 '". $apyNom."',
			 '". $email."',
			 '". $idUser."')";
        /*
		$MyUpd="insert into user VALUES('localhost','".$idUser."',
        password('".$usrPwd."'),'Y','Y','Y','Y','Y','Y','Y','Y','Y','Y','Y','Y','Y','Y')";
		*/
	}
	else{
		$StrUpd="update USR_Personal set
			 tipoPersonal=".$idTipoPersonal.",
			 tomo='". $tomo."',
			 folio='". $folio."',
			 domicilio='". $domicilio."',
			 Provincia=". $idProvincia.",
			 localidad='". $localidad."',
			 codPostal='". $codigoPostal."',
			 telParticular='". $telpart."',
			 telAdicional='". $telopc."',
			 ApyNom='". $apyNom."',
			 email='". $email."',
			 idUser='". $idUser."'
			 Where idPersonal=".$idPersonal;
        /*
    	$MyUpd="update user set
	    		Password=password('".$usrPwd."')
                Where User='".$idUser."'";
        */
	}
}
	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 ) {
		logText($fileLog,$StrUpd);
		$mensajes="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		echo $mensajes;
		include("../../Include/MensajesErr.php");
		exit;
	}
	else
	{
			mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
			mysql_db_query($_SESSION['bddConnect'],$StrUpd,$link);
			if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar Usuarios. Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="usuarios.php";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					include("../../Include/MensajesErr.php");
					exit;
			}
	}

	mysql_db_query("mysql","set autocommit=0",$link);
//	mysql_db_query("mysql",$MyUpd,$link);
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

	mysql_close();
if($accion=="eliminar") {
?>
	<font color="#0000FF" class="titulo"><p align="center"><strong>Se elimino correctamente el Usuario</strong></p></font>
<?php 
}
else{
?>
	<font color="#0000FF" class="titulo"><p align="center"><strong>Se grabo correctamente el Usuario</strong></p></font>
<?php 
}
?>
<a href="usuarios.php" target="_self">Volver</a>
</body>
</html>