<?php 
//************************************************************************
// Modulo : pedidoQuiebre.php
// Funcion: Formulario para carga de datos del escrito Pedido de Quiebre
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
<title>Formulario Escrito Pedido de Quiebre</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Completar Pedido de Quiebre</font><BR><HR>

<FORM name = "frmcrearEscrito"  action="mostrarAcumulacion.php?apyNomAbogado={$apyNomAbogado},
                                                               tomo={$tomo},
															   folio={$folio},
															   matricula={$matricula},
															   calleAbogado={$calleAbogado},
															   nroAbogado={$nroAbogado},
															   apyNomCliente={$apyNomCliente},
															   calleCliente={$calleCliente},
															   nroCliente={$nroCliente},
															   calleNeg={$calleNeg},
															   nroNeg={$nroNeg},
															   ocupacionCliente={$ocupacionCliente},
															   montoPago={$montoPago},
															   diaPago={$diaPago},
															   mesPago={$mesPago}" method="post">

<TABLE width="90%">
    <TBODY >

     <!-- Introducción -->
   	 <TR><TD width="37%" class="fila1">Abogado:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomAbogado size=25></TD></TR>

     <TR><TD width="37%" class="fila2">Tomo:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=tomo size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Folio:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=folio size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Matricula:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=matricula size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Calle:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=calleAbogado size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Nro.:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nroAbogado size=25></TD></TR>

     <!-- I) Datos del Cliente-->
	 <TR><TD width="37%" class="fila1">Cliente:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=apyNomCliente size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Calle:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=calleCliente size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Nro.:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nroCliente size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Calle(del Negocio):</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=calleNeg size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Nro.(del Negocio):</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=nroNeg size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Negocio Ocupacion:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=ocupacionCliente size=25></TD></TR>

     <!-- II) Datos del Pago-->
	 <TR><TD width="37%" class="fila1">Cantidad:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=montoPago size=25></TD></TR>

	 <TR><TD width="37%" class="fila2">Dia:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=diaPago size=25></TD></TR>

	 <TR><TD width="37%" class="fila1">Mes:</TD>
 		 <TD  width="63%"><INPUT type= "text"  name=mesPago size=25></TD></TR>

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