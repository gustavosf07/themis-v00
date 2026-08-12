<?php 
/****************************************************************************************/
/* Pagina :ValidarModEvento.php														*/
/* Funcion: Valida los campos a ingresar obligatorios									*/
/* Relizado por: Veronica Galati														*/
/* Fecha : 18/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../include/funciones.php');
//require('../include/cfg.php');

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
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="MediumFonts">
<?php 
	//Valido los datos correspondientes al Evento
	$err1 = 0;
	if($_POST["idCausa"]=='null') {
		$err1 = 1;
	}

	$err2 = 0;
	if(!checkdate($_POST["evMes"],$_POST["evDia"],$_POST["evAnio"])) {
		$err2 = 1;
	}

	$err3 = 0;
	if(preg_match('/^\s*$/', )) {
		$err3 = 1;
	}

	//Valido los datos correspondientes a la Alarma
	$err4 = 0;
	$err5 = 0;
	$err6 = 0;
	$err7 = 0;
	$recupAlarma=0;
	if(isset($_POST["alarma"])) {

		$recupAlarma=1;
		if( ($_POST["alMes"]=='null') or ($_POST["alDia"]=='null') or ($_POST["alAnio"]=='null') ){
			$err4 = 1;
		}

		if(!checkdate($_POST["alMes"],$_POST["alDia"],$_POST["alAnio"])) {
			$err4 = 1;
		}

		if( ($_POST["alHora"]=='null') or ($_POST["alMinuto"]=='null') )
			$err5 = 1;

		if ($destinatario==0)
			$err6 = 1;

		/* Obtengo Fecha y Hora de la Alarma y controlo si es posterior al evento */
        $fechEvento=date("Y-m-d", mktime(0,0,0,$_POST["evMes"],$_POST["evDia"],$_POST["evAnio"]));
		$horaEvento=date("H:i", mktime($_POST["evHora"],$_POST["evMinuto"]));
        $fechAlarma=date("Y-m-d", mktime(0,0,0,$_POST["alMes"],$_POST["alDia"],$_POST["alAnio"]));
		$horaAlarma=date("H:i", mktime($_POST["alHora"],$_POST["alMinuto"]));
		$sinoAlarma=$_POST["alarma"];

		if( fcnTestFechas($fechEvento,$fechAlarma,$horaEvento,$horaAlarma) != 0) {
			$err7 = 1;
		}

	}

	$suma=$err1+$err2+$err3+$err4+$err5+$err6+$err7;
	if( $suma > 0) {
?>
		<strong class="tituloConvenio">	Control de Datos Ingresados:<br>
		<HR>
		<BR>
<?php 
		if( $err1 != 0) {
?>
			<font color="#FF0000"><strong>Debe Seleccionar una <em>Causa</em>.</strong></font>
			<BR>
<?php 
		}
		if($err2!=0) {
?>
			<font color="#FF0000"><strong>La fecha del Evento no es válida</strong></font>
			<BR>
<?php 
		}
		if($err3!=0) {
?>
			<font color="#FF0000"><strong>Debe Ingresar el texto correspondiente al <em>Mensaje</em></strong></font>
			<BR>
<?php 
		}
		if($err4!=0) {
?>
			<font color="#FF0000"><strong>La fecha de la Alarma no es válida</em></strong></font>
			<BR>
<?php 
		}
		if($err5!=0) {
?>
			<font color="#FF0000"><strong>Debe ingresar la Hora de la Alarma</strong></font>
			<BR>
<?php 
		}
		if($err6!=0) {
?>
			<font color="#FF0000"><strong>Debe ingresar el <em>destinatario</em></strong></font>
			<BR>
<?php 
		}
		if($err7!=0) {
?>
			<font color="#FF0000"><strong>La fecha u hora de la alarma no puede ser posterior al evento</strong></font>
			<BR>
<?php 
		}
?>
<BR>
</table>
<br>
<?php 
	echo "<a href=\"updEvento.php?idEvento=$idEvento&
                                    alarma=$idAlarma&
                                    flgUpdCboCausa=1&
									causa={$_POST['idCausa']}&
									recupEvDia={$_POST['evDia']}&
									recupEvMes={$_POST['evMes']}&
									recupEvAnio={$_POST['evAnio']}&
									recupEvHora={$_POST['evHora']}&
									recupEvMin={$_POST['evMinuto']}&
									recupTxtEvento={$_POST['txtEvento']}&
									recupAlarma={$recupAlarma}&
									SelDiaAlarma={$_POST['alDia']}&
									SelMesAlarma={$_POST['alMes']}&
									SelAnioAlarma={$_POST['alAnio']}&
									SelHoraAlarma={$_POST['alHora']}&
									SelMinAlarma={$_POST['alMinuto']}&
									SelVeces={$_POST['veces']}&
									SelFrec={$_POST['frecuencia']}&
									selDestinatario={$destinatario}
									\" target=\"ag_frder\">Volver a Modificar</a>";
?>
</table>
<?php 
	}
	else
		include("Ev_Modificar.php");
?>
</body>
</html>