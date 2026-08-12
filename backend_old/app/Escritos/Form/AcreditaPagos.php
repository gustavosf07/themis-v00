<?php 
/****************************************************************************************/
/* Pagina :AcreditaPagos.php															*/
/* Funcion: Presenta Acredita Pagos en pantalla			*/
/* Relizado por: Juan Diaz / Veronica Galati														*/
/* Fecha : 18/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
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
</head>
<body>
<?php 
 include("ObtenerBase.php");
?>
		<p align="center"><strong class="tituloConvenio">	Acredita Pagos<br>
		<em><?php  $expCaratula=$nroExp." - ".$caratula; echo $nroExp; ?> -
		    <?php  echo $caratula; ?></em></strong></p>
<?php 
			  if ($accion >=0 )
					echo "<HR>";
			  ?>
				<table><TR><TD width="80%" class="smallfonts" >
				Señor Juez:<BR>
				<strong><em><?php  echo $abogado; ?></em></strong> , en mi carácter de Letrado inscripto en el Tomo<strong><em> <?php  echo $tomo; ?></em></strong>
				Folio <?php  echo $folio ?> constituyendo domicilio en
				<strong><em> <?php  $adomic=$adomicilio." - ".$alocalidad.", ".$aprovincia; echo $adomic;?></em></strong>
				<BR><BR>
				a V.S.  muy respetuosamente digo: <br><br>

                I.- Que habiendo percibido mis honorarios, por medio del presente vengo a
					acreditar el pago de las retenciones legales y de los pertinentes aportes
					previsionales, acompañando a tal efecto los correspondientes comprobantes
					bancarios.

				</TD></TR>
				</table>

</font>
<br>
<FORM name="frmCreaConv" action="AcreditaPagosImprimir.php?expediente=<?php  echo $idExpediente; ?>&
													 nroExp=<?php  echo $nroExp; ?>&
													 caratula=<?php  echo $caratula; ?>&
													 cliente=<?php  echo $cliente; ?>&
													 abogado=<?php  echo $abogado; ?>&
													 adomicilio=<?php  echo $adomic; ?>&
													 tomo=<?php  echo $tomo; ?>&
													 folio=<?php  echo $folio; ?>" method="post">
<table>
</table>
<br>
</table>
<center><input name="btnCrearConv" type="submit" value="Crear Acredita Pagos" class="smallFonts"></center>

</form>
</body>
</html>