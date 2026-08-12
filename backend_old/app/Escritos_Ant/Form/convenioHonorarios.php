<?php 
//****************************************************************************
// Modulo : Convenio de Honorarios.php
// Funcion: Formulario para carga de datos del escrito Convenio de Honorarios
// Relizado por: Juan Diaz / Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto SGL - UNLM
// Comentario:
//****************************************************************************
echo "Levanto convenioHonorarios!"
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
<title>Formulario Escrito Convenio de Honorarios</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Completar Convenio Honorarios</font><BR><HR>

<FORM name = "frmenvio" action="generarEscrito.php" method="post">
<TABLE width="90%">
    <TBODY >

   	 <TR><TD width="40%" class="fila1">Abogado:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomLetrado size=25></TD></TR>

     <TR><TD width="40%" class="fila2">Tomo:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=tomo size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Folio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=folio size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Ciudad:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=ciudad size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Cliente:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomCliente size=25></TD></TR>

     <!--PRIMERO: Cliente y letrado-->
 	 <TR></TR><TD width="40%" class="fila2"><em><strong>Cliente y Letrado:</strong></em><TR></TD>
	 <TR><TD width="40%" class="fila2">Cliente:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Abogado:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomLetrado size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Rubro:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=rubroLetrado size=25></TD></TR>

     <!--SEGUNDO: forma y tipo de pago al letrado-->
	 <TR><TD width="40%" class="fila1">Se Conviene:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=forma size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Plus:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=plus size=25></TD></TR>

     <!-- QUINTO: Domicilio del COMITENTE y del LETRADO-->
     <!-- COMITENTE -->
	 <TR><TD width="40%" class="fila1">Domicilio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=domCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Numero:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=nroCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Piso:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=pisoCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Departamento:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=dptoCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Ciudad:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=ciudadCliente size=25></TD></TR>
     <!-- LETRADO -->
	 <TR><TD width="40%" class="fila1">Domicilio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=domLetrado size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Numero:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=nroLetrado size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Piso:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=pisoLetrado size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Departamento/Oficina:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=dptoLetrado size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Ciudad:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=ciudadLetrado size=25></TD></TR>

     <!--Lugar del Convenio-->
	 <TR><TD width="40%" class="fila1">Ciudad Convenio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apellido size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Dia Convenio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=diaConvenio size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Mes Convenio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=mesConvenio size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Año Convenio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=anioConvenio size=25></TD></TR>

     <!--Ficha personal del Cliente-->
	 <TR><TD width="40%" class="fila1">Apellido Cliente:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Nombre Cliente:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=nomCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Apell.y Nom.Padre:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomPadre size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Apell.y Nom.Madre:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNomMadre size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Estado Civil:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=ESCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Nacionalidad:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=nacCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Dia Nacimiento:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=diaNacCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Mes Nacimiento:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=mesNacCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Año Nacimiento:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=anioNacCliente size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">DNI/LE/LC:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=docCliente size=25></TD></TR>

      </TBODY>
      </TABLE>
<center>
<table>
<TR>
</TR>
</table>
</center>
</body>
</html>