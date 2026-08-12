<?php 
/****************************************************************************************/
/* Pagina : nuevoEvento.php																*/
/* Funcion: Permite cargar datos para un evento a modificar 								*/
/* Modificacion: Se agrego cantidad de veces que se quiere enviar la alarma				*/
/* Relizado por: Gustavo San Felipe / Veronica Galati									*/
/* Fecha : 24/10/2003														*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 								 											*/
/* 																						*/
/****************************************************************************************/
if(isset($FPATHLOG))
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

// Obtengo los datos de la tabla EVE_EVENTOS...
	$lnk = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (!lnk )
	{
		$msglog="Error: no se pudo conectar al sistema.";
		$mensaje="Usuario o Password ingresados incorrectos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit; 
	}

	$StrSql="Select idCausa,  
	                Descripcion, 
					FecEvento, 
					HoraEvento, 
		            idAlarma, 
					cant_Alarmas, 
					frec_alarma
					FROM EVE_Eventos
					WHERE idEvento = ". $idEvento;
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$lnk);	
	if (mysql_errno($lnk) == 0)
	{
		if ( mysql_num_rows($resultado) != 0)
		{
			$row=mysql_fetch_array($resultado);

			//EVENTO
			$expediente=$row['idExpediente'];
			$causa= $row['idCausa'];
			$flgUpdCboCausa = 1;
			list( $SelAnio, $SelMes, $SelDia) = split( '[/.-]', date($row['FecEvento']) );						
			list( $horaActual, $minActual) = split( '[:]', $row['HoraEvento'] );
			$descrip=$row['Descripcion'];

			$alarma = $row['idAlarma'];
			$SelVeces = $row['cant_Alarmas'];


			//Si tiene alarma, leo la tabla.
			if($alarma != 0) {
				$StrSqlAlarma="Select d.idDestinatario idDestinatario
							   FROM EVE_DestinatAlarmas d
							   WHERE idAlarma = ". $alarma;
				$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlAlarma,$lnk);	
				if (mysql_errno($lnk) == 0)	{
					if ( mysql_num_rows($resultado) != 0) {	
						$cAlarma=mysql_fetch_array($resultado);
						$flgDestin =1;						
					}
				}

				$StrSqlAlarma="Select fecha, hora
							   FROM EVE_Alarmas 
							   WHERE idAlarma = ". $alarma ;
							   " order by Fecha, Hora";
				$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlAlarma,$lnk);	
				if (mysql_errno($lnk) == 0)	{
					if ( mysql_num_rows($resultado) != 0) {	
						$row=mysql_fetch_array($resultado);

						list( $SelAnioAlarma, $SelMesAlarma, $SelDiaAlarma) = split( '[/.-]', date($row['fecha']) );						
						list( $SelHoraAlarma, $SelMinAlarma) = split( '[:]', $row['hora'] );						
					}
				}
			}


			
		}
	}
?>


<HTML>
<HEAD>
	<LINK REL="stylesheet" Type="text/css" href="../Estilos/themis2.css">
</HEAD>
<BODY>
<TABLE>
<!--
	<TABLE>
	<tr><td class="filaTipo4"><strong>Evento Nº:  </strong></td><TD><input  name="idEvento" type="text" value="<?php  echo $idEvento ;?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
	</TABLE>
-->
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
		    	<TD><strong><FONT  Class="mediumFonts" ><?php  $flag=1; include("cboFecha.php"); ?></FONT></strong></TD>
		</TR>
		<TR>				
				<TD><img src="../Imagenes/HoraEvento.gif"></TD><TD><?php 	include('cboHoras.php'); ?> </TD>
		</TR>
	</TABLE>
		
	<TABLE>
		<TR><BR></TR>
		<TR>
			<TD valign="top"><img src="../Imagenes/MensajeEvento.gif"><Font class="SmallFonts"> (Maximo 160 caracteres) </Font></TD>
		</TR>
		<TR>
			<TD><TextArea name=txtEvento rows='4' cols='60'  class="cuadroTexto" ><?php  echo $descrip; ?></Textarea></TD>
		</TR>
			<TD></TD>

	</TABLE>
</TABLE>
  <BR>
  <BR>
<table width="24%" border="0" cellspacing="1" cellpadding="1">
  <tr>
    <td width="29%"><img src="../Imagenes/CLOCK.GIF" width="34" height="37" align="middle"></td>
    <td width="71%"><FONT class="tituloAgenda">Alarma </FONT> </td>
	<td >  </td><TD><input  name="idAlarma" type="text" value="<?php  echo $alarma ;?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
  </tr>  


</table>
<HR>
  <TABLE width="449">
    <!--DWLayoutTable-->
    <TR> 
      <TD><img src="../Imagenes/ActivAlarma.gif"></TD>
	  <?php  if ($alarma != 0)		
			 echo "<TD><Input name=alarma type='checkbox' value=\"1\"  checked></TD>";
	   else 
	 	     echo "<TD><Input name=alarma type='checkbox' value=\"1\" ></TD>";
	  ?>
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
  </center>

</BODY> 
</HTML>
