<?php 
/************************************************************************************/
/* Pagina : Ev_Modificar.php														*/
/* Funcion: Modifica un nuevo evento en la base de datos 							*/
/* Modificacion: Se cambio para que grabe un registro por cada alarma a enviar		*/
/* Relizado por: Gustavo San Felipe /Veronica Galati								*/
/* Fecha : 28/04/2003 / 16/10/2003													*/
/* Objetivo: Proyecto SL - UNLM														*/
/* Comentario: Recibe parametros de EventosModificar.php y busca los codigos de Evento y */
/* de alarma  llamando a la													      	*/
/* funcion getParametros que esta definida en el archivo incluido en el require     */
/************************************************************************************/

//require('../include/funciones.php');
//require('../include/cfg.php');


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
	include("Include/MensajesERR.php");
	exit;
}

getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

$fechEvento=$_POST["evAnio"]."-".$_POST["evMes"]."-".$_POST["evDia"];
$horaEvento=$_POST["evHora"].":".$_POST["evMinuto"];
$descEvento=$_POST["txtEvento"];
$causEvento=$_POST["idCausa"];
$idEvento=$_POST["idEvento"];
$idAlarma=$_POST["idAlarma"];
$destEvento=$destinatario;

if (isset($_POST["alarma"]))
{
	/* Obtengo Fecha y Hora de la Alarma y controlo si es posterior al evento */

	$fechAlarma=date("Y-m-d", mktime(0,0,0,$_POST["alMes"],$_POST["alDia"],$_POST["alAnio"]));
	$horaAlarma=date("H:i", mktime($_POST["alHora"],$_POST["alMinuto"]));

	$sinoAlarma=$_POST["alarma"];

	if( fcnTestFechas($fechEvento,$fechAlarma,$horaEvento,$horaAlarma) != 0) {
		$mensaje="La fecha u hora de la alarma no puede ser posterior al evento" ;
		$pagina="javascript:history.back();";
		$texto="Volver";
		include("../Include/MensajesERR.php");
		exit;
	}

}


$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if ( !$link ) {
	$mensaje="Error (". mysql_errno($link) ."): no se pudo establecer la conexion a la base de datos.";
	$pagina="javascript:history.back();";
	$texto="Volver";
	include("../Include/MensajesERR.php");
	exit;
}
else {
	$cantAlarmas = 0;
	$frecAlarma = 0;

	/*MODIF DE ALARMA */
	if (isset($_POST["alarma"])) {

		/* Antes no tenia alarma => obtengo nro para idAlarma */
		if($idAlarma == 0){
			$nroAlarma = 0;
			/* Obtengo el ultimo numero de alarma */
			$param=2;
			logText($fileLog,"Accion :[Buscando id secuencial de nro alarma en tabla parametros]\n");
			getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
			$nroAlarma=$valorNum;
			$nroAlarma++;

			/*  armo la cadena sql para actualizar el numero de alarma en la tabla de parametros */
			$StrSqlUpdAlarma="update parametros set valorNum=".$nroAlarma.",valorStr='{$nroAlarma}' where idParametro = ".$param;
			logText($fileLog, "Comando :[". $StrSqlUpdAlarma ."]\n");

			$r1=mysql_db_query($_SESSION['bddConnect'], $StrSqlUpdAlarma, $link);
			if (mysql_errno($link) != 0) {
				$mensaje = "No se pudo actualizar el secuencial de alarma. Error [".mysql_errno()."]:".mysql_error();
				$pagina="javascript:history.back();";
				$texto="Volver";
				mysql_db_query($_SESSION['bddConnect'],"rollback");
				mysql_close();
				include("../Include/MensajesERR.php");
				exit;
			}
			$idAlarma=$nroAlarma;

			$StrSqlInsEvDest="insert into EVE_destinatAlarmas
							  values(".$idAlarma.",".$destEvento.")";
			$r5=mysql_db_query($_SESSION['bddConnect'],$StrSqlInsEvDest, $link);
			if (mysql_errno($link) != 0) {
				$mensaje="No se pudo asociar la alarma con el destinatario.Error [".mysql_errno()."]:".mysql_error();
				$pagina="javascript:history.back();";
				$texto="Volver";
				mysql_db_query($bddConnect,"rollback");
				mysql_close();
				include("../Include/MensajesERR.php");
				exit;
			}


		}
		else {

			$StrSqlDelAl="delete from EVE_Alarmas where idAlarma =".$idAlarma;
			$r5=mysql_db_query($_SESSION['bddConnect'],$StrSqlDelAl, $link);
			if (mysql_errno($link) != 0) {
				$mensaje="No se pudo eliminar el registro de la tabla EVE_Alarmas.Error [".mysql_errno()."]:".mysql_error();
				$pagina="javascript:history.back();";
				$texto="Volver";
				mysql_db_query($bddConnect,"rollback");
				mysql_close();
				include("../Include/MensajesERR.php");
				exit;
			}

			$StrSqlUpdEvDest="update EVE_destinatAlarmas
							  set idDestinatario=".$destEvento ."
							  where idAlarma=".$idAlarma;

			$r5=mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdEvDest, $link);
			if (mysql_errno($link) != 0) {
				$mensaje="No se pudo asociar la alarma con el destinatario.Error [".mysql_errno()."]:".mysql_error();
				$pagina="javascript:history.back();";
				$texto="Volver";
				mysql_db_query($bddConnect,"rollback");
				mysql_close();
				include("../Include/MensajesERR.php");
				exit;
			}

		}

		/* Doy de Alta las alarmas */
		mysql_select_db ($_SESSION['bddConnect'], $link);

		$cantAlarmas =$_POST["veces"];

		$minutos = $_POST["alMinuto"];
		for ( $i= 1; $i<= $cantAlarmas; $i++ ) {

				$StrSqlInsAlarma="insert into EVE_alarmas values(".$idAlarma.",'".$fechAlarma."','".$horaAlarma."', 'AC', '' )";
				logText($fileLog, "Comando :[". $StrSqlInsAlarma ."]\n");

				$r2=mysql_db_query($_SESSION['bddConnect'],$StrSqlInsAlarma,$link);
				if (mysql_errno($link) != 0) {
					$mensaje="No se pudo insertar la  alarma. Error [".mysql_errno()."]:".mysql_error();
					$pagina="javascript:history.back();";
					$texto="Volver";
					mysql_db_query($bddConnect,"rollback");
					mysql_close();
					header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
				}
				//echo "se inserto la alarma<BR>";

				if($cantAlarmas > 1) {
					/* Calculo hora de la siguiente alarma */
					$frecAlarma = $_POST["frecuencia"];
					$minutos = $minutos + $_POST["frecuencia"];
					$horaSigAlarma=date("H:i", mktime($_POST["alHora"],$minutos));
					if ( ($i >1) and ($horaSigAlarma == date("H:i",mktime(0,0)) ) ) {
						//le sumo un dia a la fecha
						$fechAlarma=date("Y-m-d", mktime(0,0,0,$_POST["alMes"],$_POST["alDia"]+1,$_POST["alAnio"]));
					}
					$horaAlarma = $horaSigAlarma;
				}
		} // END FOR

	} //endif alarma
	else {
		// elimino la alarma por las dudas si antes habia alarma.

		$StrSqlDelAl="delete from EVE_Alarmas where idAlarma =".$idAlarma;
		$r5=mysql_db_query($_SESSION['bddConnect'],$StrSqlDelAl, $link);

		$StrSqlDelDest="delete from EVE_DestinatAlarmas where idAlarma =".$idAlarma;
		$r5=mysql_db_query($_SESSION['bddConnect'],$StrSqlDelDest, $link);
		$cantAlarmas=0;
		$frecAlarma=0;
		$idAlarma=0;

	}

	/* Modifica el EVENTO */
	$StrSqlUpdEvento="update EVE_eventos set
						  descripcion='".$descEvento. "',
						  fecEvento='".$fechEvento. "',
						  horaEvento='".$horaEvento. "',
						  idCausa=".$causEvento .",
						  idAlarma=".$idAlarma .",
						  fecUmod= sysdate(),
						  usrUmod=".$idusuario .",
						  cant_alarmas=".$cantAlarmas .",
						  frec_alarma=".$frecAlarma ."
		                  where idEvento=".$idEvento;
	logText($fileLog, "Comando  :[". $StrSqlUpdEvento ."]\n");

	$r4=mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdEvento, $link);
	if (mysql_errno($link) != 0) {
		$mensaje="No se pudo modificar el evento.\n Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="javascript:history.back();";
		$texto="Volver";
		mysql_db_query($bddConnect,"rollback");
		mysql_close();
		include("../Include/MensajesERR.php");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],"commit", $link);
	mysql_close($link);


	$mensaje="Se modifico correctamente el evento";
	$pagina="../Agenda/Agenda.htm";
	$texto="Volver";
	logText($fileLog, "Final :[{$mensaje}]\n");
 	include("../Include/MensajesOk.php");

}	//endif link-connectDB

?>