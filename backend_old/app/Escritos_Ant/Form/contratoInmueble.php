<?php 
//***************************************************************************
// Modulo : Contrato de Inmueble.php
// Funcion: Formulario para carga de datos del escrito Contrato de Inmueble
// Relizado por: Juan Diaz / Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto Themis - UNLM
// Comentario:
//***************************************************************************
include('../../Include/funcionesEscritos.php');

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
<title>Formulario: Contrato Locacion Inmueble</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Completar Contrato Locacion Inmueble</font><BR><HR>

<FORM name = "frmcrearEscrito"  action="generarContratoInmueble.php?cantidadDias={$cantidadDias},
                                                                    apyNomLocador={$apyNomLocador},
																	DNILocador={$DNILocador},
																	domLocador={$domLocador},
																	apyNomLocatario={$apyNomLocatario},
																	DNILocatario={$DNILocatario},
																	domLocatario={$domLocatario},
																	domInmueble={$domInmueble},
																	nroPM={$nroPM},
																	diaInicio={$diaInicio},
																	mesInicio={$mesInicio},
																	anioInicio={$anioInicio},
																	diaFin={$diaFin},
																	mesFin={$mesFin},
																	anioFin={$anioFin},
																	montoTotal={$montoTotal},
																	descMontoTotal={$descMontoTotal},
																	montoEntrega={$montoEntrega},
																	descMontoEntrega={$descMontoEntrega}" method="post">
<TABLE width="90%">
    <TBODY >

     <!--Datos del LOCADOR-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Locador:</strong></em><TR></TD>
   	 <TR><TD width="40%" class="fila1">Cantidad de Dias:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=cantidadDias size=25></TD></TR>

     <TR><TD width="40%" class="fila2">Apell./Nom.:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomLocador size=70></TD></TR>

	 <TR><TD width="40%" class="fila1">DNI:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=DNILocador size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Domicilio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=domLocador size=70></TD></TR>

     <!--Datos del LOCATARIO-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Locatario:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila1">Apell./Nom.:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomLocatario size=70></TD></TR>

	 <TR><TD width="40%" class="fila2">DNI:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=DNILocatario size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Domicilio del Inmueble:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=domLocatario size=25></TD></TR>

     <!--PRIMERA: Datos del Inmueble-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Inmueble:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila2">Domicilio Inmueble:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=domInmueble size=70></TD></TR>

	 <TR><TD width="40%" class="fila1">Partida Municipal Nº:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=nroPM size=25></TD></TR>

     <!--SEGUNDA: Datos del plazo de locacion-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Plazo Locación:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila2">Dia Inicio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=diaInicio size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Mes Inicio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=mesInicio size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Año Inicio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=anioInicio size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Dia Finaliz.:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=diaFin size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Mes Finaliz.:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=mesFin size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Año Finaliz.:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=anioFin size=25></TD></TR>
     <!--TERCERA: Precio del Locación-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Monto:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila2">Pesos:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=montoTotal size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Denominación:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=descMontoTotal size=70></TD></TR>

     <!--DECIMA: Actividad del Locatario/a-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Ocupacion de Locatario/a:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila2">Actividad:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=actividadLocatario size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">CUIL:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=$CUILLocatario size=25></TD></TR>

     <!--DECIMOTERCERA: Monto inicial entregado al Locador-->
	 <TR></TR><TD width="100%" class="fila2"><em><strong>Datos Monto Inicial:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila2">Pesos:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=montoEntrega size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Denominación:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=descMontoEntrega size=70></TD></TR>

      </TBODY>
      </TABLE>

<TABLE>
<TR><TD><Input type=submit name=cmdEnviar value=Aceptar Class="SmallFonts"></TD>
<TD><Input type=Reset name=cmdCancela value=Cancelar Class="SmallFonts"></TD></TR>
</TABLE>	  
</FORM>
<center>
<table>
<TR>
</TR>
</table>
</center>
</body>
</html>