<?php 
/****************************************************************************************/
/* Pagina : nuevoEvento.php																*/
/* Funcion: Permite cargar datos para un nuevo evento   								*/
/* Modificacion: Se agrego cantidad de veces que se quiere enviar la alarma				*/
/* Relizado por: Gustavo San Felipe / Veronica Galati									*/
/* Fecha : 28/04/2003 / 16/10/2003														*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 								 											*/
/* 																						*/
/****************************************************************************************/
//require('../include/funciones.php');
require('../Include/Cfg.php');
require('../Include/funcionesBdd.php');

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
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

?>

<HTML>
<HEAD>
	<LINK REL="stylesheet" Type="text/css" href="../Estilos/themis2.css">
</HEAD>
<BODY>
<img src="../Imagenes/ico93.jpg" width="34" height="35" border="no"><FONT Class="tituloAgenda">Nuevo Evento </FONT>
<HR>
<form  name="frm1" action="ValidarEvento.php" target="_self" method="post">
<TABLE>
<TR>

</TR>
	<TABLE>
	<TR>
			<TD><img src="../Imagenes/causa.gif"></TD>
	</TR>
	<TR>
			<TD><?php  include("cboCausas.php"); ?></TD>
	</TR>
	</TABLE>
	<TABLE>
		<TR>
				<TD><img src="../Imagenes/FecEvento.gif"></TD>
		    	<TD><strong><FONT  Class="mediumFonts" >
				<?php 
					// Seteo Fecha Actual o la ingresada anteriormente
					if(isset($recupEvDia))
						$diaActual=$recupEvDia;
					else
						$diaActual = date("d",time());

					if(isset($recupEvMes))
						$mesActual=$recupEvMes;
					else
						$mesActual = date("m",time());

					if(isset($recupEvAnio))
						$anioActual=$recupEvAnio;
					else
						$anioActual = date("y",time());
					$flag=1; include("cboFecha.php"); ?></FONT></strong></TD>
		</TR>
		<TR>
				<TD><img src="../Imagenes/HoraEvento.gif"></TD><TD>
				<?php 
					// Seteo Hora Actual o la ingresada anteriormente.
					if(isset($recupEvHora))
						$horaActual=$recupEvHora;
					else
						$horaActual = date("H",time());

					if(isset($recupEvMin))
						$minActual=$recupEvMin;
					else
						$minActual = date("i",time());
					include('cboHoras.php'); ?> </TD>
		</TR>
	</TABLE>


	<TABLE>
		<TR>
			<TD valign="top"><img src="../Imagenes/MensajeEvento.gif"><Font class="SmallFonts"> (Maximo 160 caracteres) </Font></TD>
		</TR>
		<TR>
			<TD><TextArea name=txtEvento rows='4' cols='60'  class="cuadroTexto" ><?php  echo $recupTxtEvento ?></Textarea></TD>
		</TR>
			<TD></TD>

	</TABLE>
</TABLE>

  <BR>
  <BR>
<table width="24%" border="0" cellspacing="1" cellpadding="1">
  <tr>
    <td width="29%"><img src="../Imagenes/CLOCK.GIF" width="34" height="37" align="middle"></td>
    <td width="71%"><FONT class="tituloAgenda">Alarma</FONT> </td>
  </tr>
</table>
<HR>
  <TABLE width="449">
    <!--DWLayoutTable-->
    <TR>
      <TD><img src="../Imagenes/ActivAlarma.gif"></TD>
	  <?php  if($recupAlarma==1) { ?>
	      <TD><Input name=alarma type='checkbox' value="1" checked></TD>
      <?php  } else { ?>
	      <TD><Input name=alarma type='checkbox' value="1" ></TD>
	  <?php  } ?>
	  <td width="272"></td>
    </TR>
    <TR>
      <TD><img src="../Imagenes/FecAlarma.gif"></TD>
      <TD>
        <?php  $flag=3; include('cboFechaAlarma.php')?>
      </TD>
      <td></td>
    </TR>
    <TR>
      <TD><img src="../Imagenes/HoraAlarma.gif"></TD>
      <TD><?php  include('cboHorasAlarma.php'); ?></TD>
      <td></td>
    </TR>
  </TABLE>
  <TABLE>
    <TR>
      <TD><img src="../Imagenes/EVE_cada.gif" align="left"></TD>
      <TD><?php  include('../include/cboVeces.php'); ?> </TD>
      <TD><img src="../Imagenes/EVE_veces.gif" align="left"></TD>
      <TD><?php  include('../include/cboFrecuencia.php'); ?> </TD>
      <TD><img src="../Imagenes/EVE_minutos.gif" align="left"></TD>
      <td></td>
  </TABLE>
<hr>
<TABLE>
	<TR>
		<TD><img src="../Imagenes/Destinatario.gif"></TD><TD><?php  include('./destinatarios.php'); ?> </TD>
	</TR>
</TABLE>
<BR>

<center>
<TABLE>
	<TR>
		<TD><input type=submit value=Agregar name=cmdAgregar Class="MediumFonts" ></TD>
		<TD><input type=Reset value=Cancelar name=cmdCancelar Class="MediumFonts" ></TD>
	</TR>
</TABLE>
</center>
</form>
<!--
<A href="../Agenda/Agenda.htm" target="der"><img src="../Imagenes/volver.gif" border="no"></A>
-->
</BODY>
</HTML>