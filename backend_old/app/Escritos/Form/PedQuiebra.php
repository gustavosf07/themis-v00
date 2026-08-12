<?php 
/****************************************************************************************/
/* Pagina :PedQuiebra.php															*/
/* Funcion: Presenta Pedido de Quiebra en pantalla			*/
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
		<p align="center"><strong class="tituloConvenio">	Pedido de Quiebra<br>
		<em><?php  $expCaratula=$nroExp." - ".$caratula; echo $nroExp; ?> -
		    <?php  echo $caratula; ?></em></strong></p>
<?php 
			  if ($accion >=0 )
					echo "<HR>";
			  ?>
				<table><TR><TD width="80%" class="smallfonts" >
				Señor Juez Nacional:<BR>
				<strong><em><?php  echo $abogado; ?></em></strong> abogado inscripto en el Tomo<strong><em> <?php  echo $tomo; ?></em></strong>
				Folio <?php  echo $folio ?> constituyendo domicilio en
				<strong><em> <?php  $adomic=$adomicilio." - ".$alocalidad.", ".$aprovincia; echo $adomic;?></em></strong>
				<BR><BR>
				a V.S. digo: <br><br>
				I) Según el documento que acompaño, un pagaré firmado por el deudor se adeuda a mi conferente la cantidad
				<strong><em> <?php  echo $deuda ?></em></strong>
		<br>		La deuda no ha sido pagada a su vencimiento, conforme a su protesto, estando comprendido el deudor en el art. 77 ley 24.522.
				<br><br>
			  	II) Con arreglo al art. 77 de la ley 24.522 y atento a lo expuesto, solicito a V.S. se sirva,
				    en su oportunidad, decretar la quiebra por haber cesado el deudor en sus pagos.
<br><br>
				III)
<br>					1°) Me tenga por presentado, por parte y por constituido el domicilio.
<br>					2°) V.S. se servirá citar al deudor para que dé las explicaciones del art. 84 ley 24.522.
<br>					3°) Se oficie a la Inspección General de Justicia, a fin de que se informe si el deudor se
						halla inscripto como comerciante.
<br>					4°) Se decrete oportunamente su quiebra, con costas.
<br><br>
					Provea V.S. de conformidad.

				</TD></TR>
				</table>

</font>
<br>
<FORM name="frmCreaConv" action="PedQuiebraImprimir.php?expediente=<?php  echo $idExpediente; ?>&
													 nroExp=<?php  echo $nroExp; ?>&
													 caratula=<?php  echo $caratula; ?>&
													 cliente=<?php  echo $cliente; ?>&
													 abogado=<?php  echo $abogado; ?>&
													 adomicilio=<?php  echo $adomic; ?>&
													 tomo=<?php  echo $tomo; ?>&
													 folio=<?php  echo $folio; ?>&
													 deuda=<?php  echo $deuda; ?>" method="post">
<table>
</table>
<br>
</table>
<center><input name="btnCrearConv" type="submit" value="Crear Intimación" class="smallFonts"></center>

<?php 
	echo "<a href=\"PedQuiebraCompletar.php?recup_deuda={$deuda}&
											   idExpediente={$idExpediente}
											 \">Volver a Modificar</a>";
?>
</form>
</body>
</html>