<?php 
//************************************************************************
// Modulo : Susecion.php
// Funcion: Formulario para carga de datos del escrito Sucesión
// Relizado por: Juan Diaz / Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto Themis - UNLM
// Comentario:
//************************************************************************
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
<title>Formulario Escrito Sucesión</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Completar Sucesión</font><BR><HR>

<FORM name = "frmcrearEscrito"  action="mostrarAcumulacion.php?apyNomCliente={$apyNomCliente},
                                                               apyNomFallecido={$apyNomFallecido},
															   apyNomBeneficiario={$apyNomBeneficiario},
															   domCliente={$domCliente},
															   nroCliente={$nroCliente},
															   domRealCliente={$domRealCliente},
															   nroRealCliente={$nroRealCliente},
															   profFallecido={$profFallecido},
															   nacFallecido={$nacFallecido},
															   LEFallecido={$LEFallecido},
															   CIFallecido={$CIFallecido},
															   diaFallecido={$diaFallecido},
															   mesFallecido={$mesFallecido},
															   anioFallecido={$anioFallecido},
															   apyNomPadreFallecido={$apyNomPadreFallecido},
															   apyNomMadreFallecido={$apyNomMadreFallecido},
															   diaDefuncion={$diaDefuncion},
															   mesDefuncion={$mesDefuncion},
															   anioDefuncion={$anioDefuncion},
															   diaEnlace={$diaEnlace},
															   mesEnlace={$mesEnlace},
															   anioEnlace={$anioEnlace},
															   diaBeneficiario={$diaBeneficiario},
															   mesBeneficiario={$mesBeneficiario},
															   anioBeneficiario={$anioBeneficiario},
															   datosBien={$datosBien},
															   nroPartidas={$nroPartidas},
															   anios={$anios},
															   abogado={$anios}" method="post">
<TABLE width="90%">
    <TBODY >

     <!-- Datos del Cliente-->
   	 <TR><TD width="37%" class="fila1">Ap. y Nom.Cliente:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomCliente size=25></TD></TR>
		 
	 <TR><TD width="37%" class="fila1">Ap. y Nom.Fallecido/a:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomFallecido size=25></TD></TR>

     <TR><TD width="37%" class="fila2">Beneficiario:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomBeneficiario size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Domicilio:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=domCliente size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Nro.:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nroCliente size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Domicilio Real:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=domRealCliente size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Nro. Real:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nroRealCliente size=25></TD></TR>

     <!-- I) Datos del Fallecido -->
	 <TR><TD width="37%" class="fila2">Profesión:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=profFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Nacionalidad:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nacFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">L.E.:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=LEFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">C.I.:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=CIFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Dia:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=diaFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Mes:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=mesFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Año:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=anioFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Ap.y Nom.Padre:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomPadreFallecido size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Ap.y Nom.Madre:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomMadreFallecido size=25></TD></TR>

     <!-- II) Fechas de: fallecimento y enlace-->
     <!-- a)Fallecimento-->
	 <TR><TD width="37%" class="fila1">Dia:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=diaDefuncion size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Mes:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=mesDefuncion size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Año:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=anioDefuncion size=25></TD></TR>
     <!-- b) Enlace-->
	 <TR><TD width="37%" class="fila2">Dia:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=diaEnlace size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Mes:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=mesEnlace size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Año:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=anioEnlace size=25></TD></TR>

     <!-- III) Fechas de Nacimiento Beneficiario-->
	 <TR><TD width="37%" class="fila1">Dia:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=diaBeneficiario size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Mes:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=mesBeneficiario size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Año:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=anioBeneficiario size=25></TD></TR>

     <!-- IV) Datos del bien hererado-->
	 <TR><TD width="37%" class="fila2">Datos Bien Sucedido:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=datosBien size=27></TD></TR>

     <!-- V) -->
	 <TR><TD width="37%" class="fila2">Partidas Nº:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nroPartidas size=28></TD></TR>

	 <TR><TD width="37%" class="fila2">De los años:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=anios size=29></TD></TR>

     <!-- V) PETITORIO-->
	 <TR><TD width="37%" class="fila2">Dr. Patrocinante:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=abogado size=25></TD></TR>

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