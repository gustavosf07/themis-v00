<?php 
/****************************************************************************************/
/* Pagina : alarmassDelDia.php															*/
/* Funcion: Muestra las alarmas que se han creado para el evento que se recibe como para	*/
/* 			metro																		*/
/* Relizado por: Veronica Galati													*/
/* Fecha : 28/10/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 								 											*/
/*											 											*/
/****************************************************************************************/
require('../include/funciones.php');
require('../Include/Cfg.php');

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
	include("../Include/MensajesERR.php");
	exit;
}
?>
<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../estilos/themis2.css">
</HEAD>
<BODY>
<FONT Class="titulo">Alarmas del Evento <?php  echo $idEvento; ?></FONT>
<HR>

<?php 

if(isset($_GET['dia']) && isset($_GET['mes']) && isset($_GET['anio'])) {
	$fecEvento=$_GET['anio']."-".$_GET['mes']."-".$_GET['dia'];
	$fecEvTitulo=date("d/m/Y",mktime(0,0,0,$_GET['mes'],$_GET['dia'],$_GET['anio']));
}
else {
	$_SESSION['fecha']=time();
	if(isset($_SESSION['fecha'])) {
		$fecEvento=date("Y",$_SESSION['fecha']) ."-".date("m",$_SESSION['fecha']) ."-".date("d",$_SESSION['fecha']) ;
		$fecEvTitulo=date("d/m/Y",$_SESSION['fecha']);
	}
	else {
		$fecEvento=date("Y-m-d",time());$fecEvTitulo=date("d/m/Y",time());
	}
}

	$link=mysql_connect($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if( !$link)
	{
		$mensaje="Error ({$StatConnl}): no se pudo conectar al sistema.";
		$mensaje=$mensaje . "Usuario o Password ingresados incorrectos";
		$texto="Volver";
		$pagina="javascript:history.back();";
		include("../Include/MensajesERR.php");
		exit;
	}
	else {
	    $StrDes="Select apellido, nombres
				 From EVE_DestinatAlarmas a, EVE_Destinatarios d
				 Where a.idDestinatario=d.idDestinatario
				 And   a.idAlarma = ".$idAlarma;

	    $StrSql="Select a.Fecha Fecha,
		                a.Hora  Hora,
						e.idEstado idEstado,
						e.descrip Estado,
						a.descrip Descrip
				 From EVE_alarmas a, EVE_Estados e
				 Where a.Estado=e.idEstado
				 And   a.idAlarma = ".$idAlarma.
				 " order by Fecha, Hora";

		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrDes);
		if (mysql_errno($link) != 0) {
			$mensaje="Error(".mysql_errno($link)."):".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			include("../Include/MensajesERR.php");
			exit;
		}
		else {
			if ( mysql_num_rows($resultado) != 0) {
				$row=mysql_fetch_array($resultado);
			?>
				<TABLE>
				<TR>
				<TD><strong>Evento:</strong></TD>
				<TD></TD>
				<TD><?php  echo $descrip; ?></TD>
				</TR>
				<TR>
				<TD><strong>Causa:</strong></TD>
				<TD></TD>
				<TD><?php  echo $nroexp." - ". $caratula; ?></TD>
				</TR>
				</TABLE>
				<TABLE>
				<TR>
				<TD><strong>Fecha del Evento:</strong></TD>
				<TD></TD>
				<TD><?php  echo $fechaEvento; ?></TD>
				<TD></TD>
				<TD></TD>
				<TD><strong>Hora:</strong></TD>
				<TD><?php  echo $horaEvento; ?></TD>
				</TR>
				<TR>
				<TD><strong>Destinatario:</strong></TD>
				<TD></TD>
				<TD><?php  echo $row['apellido'].", ".$row['nombres']; ?></TD>
				</TR>
				<TR></TR>
				<TR></TR>
				</TABLE>
				<HR>
				<Center>
				<TABLE>
				<TR>
				<TD><strong>Alarmas</strong></TD>
				</TR>
				</TABLE>
				<TABLE width="90%">
				<TR Class="filaTipoHead">
				<TD ><FONT  Class="mediumFonts" >Fecha</FONT></TD>
			   	<TD ><FONT  Class="mediumFonts" >Hora</FONT></TD>
			   	<TD ><FONT  Class="mediumFonts" >Estado</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Observación</FONT></TD>
				</TR>
				<?php 
				}
				mysql_select_db ($_SESSION['bddConnect'], $link);
				$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
				if (mysql_errno($link) != 0) {
					$mensaje="Error 2(".mysql_errno($link)."):".mysql_error($link);
					$pagina="javascript:history.back();";
					$texto="Volver";
					include("../Include/MensajesERR.php");
					exit;
				}
				else {
				$i=0;
				while($row=mysql_fetch_array($resultado))
				{
			   		if($i==0)
			   		{
						echo "<TR Class=\"filaTipo1\">";
						$i=1;
					}
				   	else
					{
			    	   	echo "<TR Class=\"filaTipo2\">";
						$i=0;
					}
					/* Verifico si por algun problema se salteo una alarma, le cambio el estado a error*/
					$fechaAct=date("Y-m-d",time());
					$horaAct=date("H:i", time());
					if( ($fechaAct  >= $row['Fecha']) and
                        ($horaAct > $row['Hora']) and
					    ($row['idEstado']=='AC') ) {
						// actualizo el estado de la alarma.
						echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['Fecha']}</Center></FONT></TD>";
						echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['Hora']}</Center></FONT></TD>";
					   	echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>Error</Center></FONT></TD>";
					   	echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>No se proceso la alarma</Center></FONT></TD>";
		 	  			echo "</TR>";
					}
					else {
						echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['Fecha']}</Center></FONT></TD>";
						echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['Hora']}</Center></FONT></TD>";
					   	echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['Estado']}</Center></FONT></TD>";
					   	echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['Descrip']}</Center></FONT></TD>";
		 	  			echo "</TR>";
					}
				 }
				?>
				</TABLE>
				</Center>
				<?php 
			}
			mysql_close($link);
		}
	}

?>
<Br><Br><Br>
<A href="EventosDelDia.php" target="_self">Ver Eventos del día  <?php  echo $fecEvTitulo; ?></A>
</BODY>
</HTML>