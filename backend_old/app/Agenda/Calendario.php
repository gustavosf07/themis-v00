<?php 
/****************************************************************************************/
/* Pagina : Calendario.php																*/
/* Funcion: Muestra un almanaque con el mes actual										*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 29/03/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 	Se utilizara para programar las alarmas que se quieren enviar 			*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
require('../Include/funciones.php');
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
	$pagina="http://{$SERVIDOR}/{$DIRWORK}/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

function nombre_mes($m)
{
	$mes=array("ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE");

	$m --;

	return $mes[$m];
}
/****************************************************************************************/
/*					M A I N																*/
/****************************************************************************************/
$fecha=getdate();
if(!isset($_GET["dia"]))
{
	$dia=$fecha["mday"];
}
else
{
	$dia=$_GET["dia"];
}

if(!isset($_GET["mes"]))
{
	$mes=$fecha["mon"];
}
else
{
	$mes=$_GET["mes"];
}

if(!isset($_GET["anio"]))
{
	$anio=$fecha["year"];
}
else
{
	$anio=$_GET["anio"];
}

	if($mes<1)
	{
	  $mes +=12;
	}
	else
	{
	  if ($mes>12)
		$mes -=12;
	}

	$mes_actual=$fecha["mon"];
	$anio_actual=$fecha["year"];

	if($mes_actual == $mes && $anio_actual == $anio)
	{
		$dia_actual = $fecha["mday"];
	}
	else
	{
		$dia_actual=0;
	}

	$tmstp_dia_uno=mktime(0,0,0,$mes,1,$anio);
	$fecha=getdate($tmstp_dia_uno);
	$comenzar=$fecha["wday"]+1;
	$vec_dias = array("31", "28", "31", "30", "31", "30", "31", "31", "30", "31", "30", "31");
	$dias_mes = $vec_dias[$mes-1];

	if($mes == 2 && $anio%4 ==0)
	{
		$dias_mes=29;
	}

	$celda=1;
	$dia_mes=1;
?>

<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/themis2.css">
</HEAD>
<BODY>
<!--
<font class="titulo">Calendario</font>
<HR>
-->
<TABLE border=1 cellspacing=0>
<TR align='center'><TD colspan=7>

<TABLE>
<TR><TD><A href="calendario.php?<?php  echo "mes=".$mes."&anio=".($anio-1); ?>"> <IMAGE SRC='../imagenes/Flech_D_izq.gif' border=0></A></TD>
<TD><CENTER><FONT CLASS="mediumFonts"> <?php  echo $anio ?></FONT></CENTER></TD>
<TD><A href="calendario.php?<?php  echo "mes=".$mes."&anio=".($anio+1); ?> "><IMAGE SRC='../imagenes/Flech_D_der.gif'  border=0 ></A></TD></TR>
<?php 
	$anio_prox=$anio;
	$anio_ante=$anio;

	if($mes==12) $anio_prox=$anio+1;
	else if($mes==1)$anio_ante=$anio-1;
?>
<TR><TD><A href="calendario.php?<?php  echo "mes=".($mes-1)."&anio=".$anio_ante; ?>" ><IMAGE SRC='../imagenes/Flech_D_izq.gif' border=0></A></TD>
<TD><B><FONT CLASS="mediumFonts"><?php  echo nombre_mes($mes); ?></FONT></B></TD>
<TD><A href="calendario.php?<?php  echo "mes=" .($mes+1)."&anio=".$anio_prox ; ?>"><IMAGE SRC='../imagenes/Flech_D_der.gif'  border=0 ></A></TD></TR>
</TABLE>

<TR align='center' class="filaTipoHead">
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>D</B></FONT></TD>
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>L</B></FONT></TD>
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>M</B></FONT></TD>
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>M</B></FONT></TD>
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>J</B></FONT></TD>
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>V</B></FONT></TD>
<TD><FONT CLASS="mediumFonts" COLOR=WHITE><B>S</B></FONT></TD>
</TR>
<?php 
	for($semana=1;$semana<=6 && $dia_mes<=$dias_mes;$semana++)
	{
	    echo "<TR align='center'>";
		for($dia_semana=1;$dia_semana<=7;$dia_semana++)
		{
			echo "<TD>";
			if(($celda==$comenzar || $dia_mes>1)&& $dia_mes<=$dias_mes)
			{
				if($dia_mes==$dia_actual)
				{
					echo "<FONT CLASS=\"smallFonts\"><A href='../Eventos/Eventosdeldia.php?flag=1&dia={$dia_mes}&mes={$mes}&anio={$anio}' Target='ag_frder' Class=\"estilo1\" ><B>".$dia_mes."</B></A></FONT>";
				}
				else
				{
					echo "<FONT CLASS=\"smallFonts\"><A href='../Eventos/Eventosdeldia.php?flag=1&dia={$dia_mes}&mes={$mes}&anio={$anio}' Target='ag_frder' Class=\"estilo1\" >".$dia_mes."</A></FONT>";
				}

				$dia_mes++;
			}
			else
				echo "<IMAGE SRC='../imagenes/vine157.gif'>";
			echo "</TD>";
			$celda++;
		}
		echo "</TR>\n";
	}
?>
</TD></TR>
</TABLE>
<TABLE>
	<TR>
	    <TD align="left"><a href="../Eventos/EventoNuevo.php" target="ag_frder"><img  src="../Imagenes/AddEvento1.jpg"  border="no"></a></TD>
	</TR>
	<TR>
		<TD align="left"><a href="../Eventos/EventosModificar.php" target="ag_frder"><img src="../Imagenes/modEvento.jpg" border="no"></a></TD>
	</TR>
	<TR>
		<TD align="left"><a href="../Eventos/EventoBorrar.php" target="ag_frder"><img src="../Imagenes/delEvento.jpg" border="no"></a></TD>
	</TR>
	<TR>
    	<TD><center><A href="../Agenda/Agenda.htm" target="der">Ver Eventos del Día</A></center></TD>
   	</TR>
</TABLE>
</BODY>
</HTML>