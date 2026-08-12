<?php 
/****************************************************************************************/
/* Pagina : perfiles.php															    */
/* Funcion: Administracion de Perfiles												    */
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
<center>
<?php 
$SqlMod="Select t.tipoPersonal idPerfil,
				t.descripcion perfil,
				m.nombre modulo
		 From USR_PERFIL p, USR_tipoPersonal t, USR_Modulos m
		 Where p.tipoPersonal=t.tipoPersonal
		 And   p.idModulo= m.idModulo
		 order by t.tipoPersonal";


$StrUpd="Insert into CAU_Convenios (idExpediente, fecAlta, usrAlta)
         values(". $expediente." , ". " sysdate() ," . $idusuario .")";

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 ) {
		$mensajes="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		echo $mensajes;
		include("../Include/MensajesErr.php");
		exit;
	}
	else {
		mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
		$resultado=mysql_db_query($_SESSION['bddConnect'],$SqlMod,$link);
		if( mysql_errno($link)!= 0 ) {
				$mensaje = "No se Leer la tabla Perfiles. Error [".mysql_errno($link)."]:".mysql_error($link);
				echo $mensaje;
				$pagina="Javascript:history.back();";
				$texto="Volver";
				mysql_db_query($_SESSION['bddConnect'],"rollback");
				mysql_close();
				include("../Include/MensajesErr.php");
				exit;
		}

		$perfAnt="";
		echo "<TABLE>";
		$i=0;
		while($rst=mysql_fetch_array($resultado)) {
			if($perfAnt!=$rst['perfil']) {
?>
				</TABLE>
				<BR>
<?php   		if($rst['idPerfil']==9){     ?>
				<strong>Perfil: </strong><?php  echo $rst['perfil']; ?>
<?php 			}
			else { ?>
<!--				<strong>Perfil: </strong><a href="editarPerfil.php?accion=modificar&idPerfil={$rst['idPerfil']}" target="_self"><?php  echo $rst['perfil']; ?></a>
-->
					<strong>Perfil: </strong><?php  echo $rst['perfil']; ?>
<?php 			} ?>
				<TABLE>
				<TR Class="filaTipoHead">
				<TD ><FONT  Class="mediumFonts" >Modulos con Acceso</FONT></TD>
				</TR>
<?php 
			}
			if($i==0) {
				echo "<TR Class=\"filaTipo3\">";
				$i=1;
			}
		  	else{
				echo "<TR Class=\"filaTipo4\">";
				$i=0;
			}
?>
			<TD ><FONT  Class="SmallFonts" ><?php  echo $rst['modulo']; ?></FONT></TD>
            </TR>
<?php 
			$perfAnt=$rst['perfil'];
		}
	}
?>
</center>
</body>
</html>