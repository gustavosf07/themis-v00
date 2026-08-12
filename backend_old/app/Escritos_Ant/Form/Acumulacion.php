<?php 
//******************************************************************
// Modulo : Acumulacion.php
// Funcion: Formulario para carga de datos del escrito Acumulación
// Relizado por: Juan Diaz / Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto SGL - UNLM
// Comentario:
//******************************************************************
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
/*
echo "PIDE ACUMULACION";
echo " ";
echo "Señor Juez:";
echo "   <i>Abogado</i>, en mi carácter de Letrado <i>Tomo</i>, de la parte <i>Folio</i>, con  domicilio legal";
echo "constituido en la calle <i>Domicilo</i>, Nº <i>Nro.</i>, de <i>Ciudad</i>, en los autos caratulados  <i>Caratula</i>";
echo "c/ ACUM-08 s/ ACUM-09 , (Expediente Nº <i>Nro. Expediente</i>), a V.S. muy respetuosamente digo:";
echo " ";
echo "I.- Que por medio del presente, vengo a solicitar acumulación a los presentes actuados ,";
echo "respecto del juicio en extraña jurisdicción.";
echo " ";
echo "II.- Que motiva dicho pedido de acumulación <i>Pedido Acumulacion</i>";
echo " ";
echo "III.- Que vengo a solicitar a V.S. de conformidad con lo expuesto en los Apartados anteriores,";
echo "se declare competente a fines de entender en este juicio, y así se haga saber al Sr. Juez";
echo "titular del Juzgado en el cual se iniciaron los presentes actuados, mediante envío de oficio";
echo "al respecto.";
echo " ";
echo "Proveer de conformidad.";
echo " ";
echo "                                                                                SERA JUSTICIA";
echo " ";
echo "J: <i>Juzgado</i> / S: <i>Seccion</i>";
echo " ";
echo " ";
echo "NOTA: lo escrito en letra cursiva deberá ser reemplazado por los datos que correspondan.";
*/
?>

<html>
<head>
<title>Formulario Escrito Acumulacion</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Completar Acumulacion</font><BR><HR>

<!--<FORM name = "frmenvio" action="generarAcumulacion.php?{$apyNom}" method="post">-->
<FORM name = "frmcrearEscrito"  action="mostrarAcumulacion.php?apyNom={$apyNom},
                                                               tomo={$tomo},
															   folio={$folio},
															   domicilio={$domicilio},
															   numero={$numero},
															   ciudad={$ciudad},
															   nroExp={$nroExp},
															   caratula={$caratula},
															   pedidoAcum={$pedidoAcum},
															   juzgado={$juzgado},
															   seccion={$seccion}" method="post">
<TABLE width="90%">
    <TBODY >

   	 <TR><TD width="40%" class="fila1">Abogado:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=apyNom size=70 ></TD></TR>
		 			
     <TR><TD width="40%" class="fila2">Tomo:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=tomo size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Folio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=folio size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Domicilio:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=domicilio size=70></TD></TR>

	 <TR><TD width="40%" class="fila1">Nro.:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=numero size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Ciudad:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=ciudad size=70></TD></TR>

	 <TR><TD width="40%" class="fila1">Carátula:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=caratula size=70></TD></TR>

	 <TR><TD width="40%" class="fila2">Nro.Expediente:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=nroExp size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Pedido Acumulacion:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=pedidoAcum size=25></TD></TR>

	 <TR><TD width="40%" class="fila2">Juzgado:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=juzgado size=25></TD></TR>

	 <TR><TD width="40%" class="fila1">Sección:</TD>
 		 <TD  width="60%"><INPUT type= "text"  name=seccion size=25></TD></TR>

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