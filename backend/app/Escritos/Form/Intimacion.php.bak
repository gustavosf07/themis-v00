<?
/****************************************************************************************/
/* Pagina :Intimacion.php															*/
/* Funcion: Presenta la Intimacion en pantalla			*/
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
<?
 include("ObtenerBase.php");
?>
		<p align="center"><strong class="tituloConvenio">	Intimación<br>
		<em><? $expCaratula=$nroExp." - ".$caratula; echo $nroExp; ?> -
		    <? echo $caratula; ?></em></strong></p>
<?
			  if ($accion >=0 )
					echo "<HR>";
			  ?>
				<table><TR><TD width="80%" class="smallfonts" >
				<strong><em><? echo $cliente; ?></em></strong> en representacion de <strong><em> <? echo $razonSoc; ?></em></strong>
				con domicilio constituido conjuntamente con mi letrado patrocinante 
				<strong><em> <? echo $abogado ?> (Tomo <? echo $tomo ?>, Folio <? echo $folio ?>) </em></strong> en 
				<strong><em> <? $adomic=$adomicilio." - ".$alocalidad.", ".$aprovincia; echo $adomic;?></em></strong>
				<BR><BR>				
				a V.S. digo: <br><br>

				Que en tiempo y forma vengo a cumplir intimación del proveído de fecha 
				<strong><em><? $fechaProv=$evDia."-".$evMes."-".$evAnio; echo $evDia."-".$evMes."-".$evAnio; ?></em></strong>
				acompañando el legajo y documentacion pertinente de:
				<strong><em> <? echo $docum ?></em></strong>
				</TD></TR>
				</table>

</font>
<br>
<FORM name="frmCreaConv" action="IntimacionImprimir.php?expediente=<? echo $idExpediente; ?>&
													 nroExp=<? echo $nroExp; ?>&
													 caratula=<? echo $caratula; ?>&
													 cliente=<? echo $cliente; ?>&
													 razonSoc=<? echo $razonSoc; ?>&
													 abogado=<? echo $abogado; ?>&
													 adomicilio=<? echo $adomic; ?>&
													 tomo=<? echo $tomo; ?>&
													 folio=<? echo $folio; ?>&
													 fechaProv=<? echo $fechaProv; ?>&
													 docum=<? echo $docum; ?>" method="post">
<table>
</table>
<br>
</table>
<center><input name="btnCrearConv" type="submit" value="Crear Intimación" class="smallFonts"></center>

<?
	echo "<a href=\"IntimacionCompletar.php?recup_docum={$docum}&
											   diaActual={$evDia}&
											   mesActual={$evMes}&
											   anioActual={$evAnio}&
											   idExpediente={$idExpediente}
											 \">Volver a Modificar</a>";
?>
</form>
</body>
</html>