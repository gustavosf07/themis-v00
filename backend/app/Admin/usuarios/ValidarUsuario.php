<?php 
/****************************************************************************************/
/* Pagina :ValidarUsuario.php														*/
/* Funcion: Valida los campos a ingresar obligatorios									*/
/* Relizado por: Veronica Galati														*/
/* Fecha : 18/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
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
<img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="MediumFonts">

<?php 

	$err2 = 0;
	if($apyNom=='') {
		$err2 = 1;
	}
	$err3 = 0;
	if($idUser=='') {
		$err3 = 1;
	}

	$suma=$err2+$err3;
	if( $suma > 0) {
?>
		<strong class="tituloConvenio">	Control de Datos Ingresados:<br>
		<HR>
		<BR>
<?php 
		if($err2!=0) {
?>
			<font color="#FF0000"><strong>Debe Ingresar el <em>Nombre y Apellido</em> del Usuario.</strong></font>
			<BR>
<?php 
		}
		if($err3!=0) {
?>
			<font color="#FF0000"><strong>Debe Ingresar la <em>identificacion</em> del usuario.</strong></font>
			<BR>
<?php 
		}
	}
	else
		include("grabarUsuario.php");
?>
<BR>
</table>
<?php 
	if( $suma > 0) {
?>

<TABLE>
<TR>
<TD>
<?php 
		echo "<a href=\"editarUsuario.php?bd=1&idPersonal={$idPersonal}
			&provincia=${idProvincia}
			&tipoPersonal=${idTipoPersonal}
			&apyNom=${apyNom}
			&idUser=${idUser}
			&tomo=${tomo}
			&folio=${folio}
			&domicilio=${domicilio}
			&localidad=${localidad}
			&codPostal=${codigoPostal}
			&telPart=${telpart}
			&telAdic=${telopc}
			&email=${email}
									 \">Volver a Modificar</a>";
	}
?>
</TD>
</TABLE>
</table>
</body>
</html>