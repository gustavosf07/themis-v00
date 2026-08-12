<?php 
/****************************************************************************************/
/* Pagina :Convenio.php															*/
/* Funcion: Presenta los datos necesarios para crear convenio				*/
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
   $StrSql = "SELECT a.ApyNom abogado,
   					 a.tomo atomo,
					 a.folio afolio,
   					 a.domicilio adomicilio,
					 a.localidad alocalidad,
					 a.provincia aprovincia,
                     c.ApyNom cliente,
					 c.idCliente idCliente,
					 c.domicilio cdomicilio,
					 c.localidad clocalidad,
					 c.provincia cprovincia,
					 e.caratula ecaratula,
					 e.nroExp enroExp,
                     p.Descripcion adesProv
               FROM EXP_EXPEDIENTES e, CLI_CLIENTES c, USR_PERSONAL a,
                    Provincias p
               where e.idAbogado = a.idPersonal and
			         e.idcliente = c.idcliente and
                     a.provincia = p.idProvincia and
					 e.idExpediente=".$_POST['idExpediente'];

	$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno($link) == 0)
		{
			$rcs = mysql_fetch_array($resultado);
			$nroExp=$rcs['enroExp'];
			$caratula=$rcs['ecaratula'];
			$cliente=$rcs['cliente'];
			$abogado=$rcs['abogado'];
			$tomo=$rcs['atomo'];
			$folio=$rcs['afolio'];
			$labor=$_POST['labor'];
			$honorario=$_POST['honorario'];
			$plusHonorario=$_POST['plusHonorario'];
			
			if($rcs['cprovincia']!='') {
				$ProvCliSql="Select Descripcion
    	        			From Provincias
        	                Where idProvincia=".$rcs['cprovincia'];

				$res=mysql_db_query($_SESSION['bddConnect'], $ProvCliSql,$link);
    	   		$row = mysql_fetch_array($res);
			}
?>
		<p align="center"><strong class="tituloConvenio">	Convenio de Honorarios Para<br>
		<em><?php  $expCaratula=$rcs['enroExp']." - ".$rcs['ecaratula']; echo $rcs['enroExp']; ?> -
		    <?php  echo $rcs['ecaratula']; ?></em></strong></p>
<?php 
			  if ($accion >=0 )
					echo "<HR>";
			  ?>
				<table><TR><TD width="80%" class="smallfonts" >
				Entre el letrado <strong><em> <?php  echo $rcs['abogado'] ?></em></strong>
				, inscripto al tomo <strong><em><?php  echo $rcs['atomo'] ?></em></strong>
				  folio <em><strong><?php  echo $rcs['afolio'] ?></strong></em>
				y el señor<strong><em> <?php  echo $rcs['cliente'] ?></em></strong> convienen: <br><br>

				PRIMERO: El señor <strong><em> <?php  echo $rcs['cliente'] ?></em></strong> encarga al dr.
				<strong><em> <?php  echo $rcs['abogado']; ?></em></strong> y éste acepta, la labor profesional de
				<strong><em><?php  echo $_POST['labor']; $recup_labor=$_POST['labor']; ?></em></strong>.
				<br><br>
				SEGUNDO: El honorario del abogado, y su forma de pago, por su labor profesional aludida en
				cláusula anterior, se conviene en la siguiente forma: (ver nota 1 art. 4°; ley 21.839)
				<strong><em><?php  echo $_POST['honorario']?></em></strong>.
				<br>En caso de obtener el resultado perseguido por las tareas profesionales encomendadas, el
				honorario se incrementará en la siguiente forma:
				<strong><em><?php  echo $_POST['plusHonorario']?></em></strong>.
				<br><br>TERCERO: La revocación del poder o rescisión unilateral por el mandante, no anulará el presente
				convenio, teniendo entonces derecho el letrado nombrado a cobrar todos sus gastos, trabajos y
				honorarios. Lo establecido en esta cláusula no será de aplicación cuando la revocación o
				rescisión haya sido motivada por culpa del letrado.
				<br><br>
				CUARTO: La renuncia del poder a la cesación del mandato o patrocinio por causas imputables al
				abogado, antes de terminar el juicio o la gestión encomendada, anulará el presente convenio
				sobre honorarios que pueden regularse judicialmente en proporción a la labor profesional
				efectivamente desarrollada.
				<br><br>
				QUINTO: Para todos los efectos del presente convenio, las partes constituyen domicilio
				especial: el comitente, en <strong><em><?php  echo $rcs['cdomicilio'] ?></em></strong>,
				de la ciudad de <strong><em><?php  echo $rcs['clocalidad'] ?></em></strong>,
				provincia de <strong><em><?php  echo $row['Descripcion'] ?></em></strong> y el letrado,
				en <strong><em><?php  echo $rcs['adomicilio'] ?></em></strong>,
				de la ciudad de <strong><em><?php  echo $rcs['alocalidad'] ?></em></strong>,
				provincia de <strong><em><?php  echo $rcs['adesProv'] ?></em></strong>,
				lugares estos donde se tendrán por válidas y eficaces todas las notificaciones
				que se efectúen.
				<br><br>
				En prueba de conformidad, firman el presente en dos ejemplares de idéntico tenor y
				a un solo efecto, uno para cada una de las partes.
				</TD></TR>
				</table>

			  <?php 
			 }
	  		 mysql_close($link);
		}
?></font>
<br>
<FORM name="frmCreaConv" action="ImprimirConvenio.php?nroExp=<?php  echo $nroExp; ?>&
 													 expediente=<?php  echo $_POST['idExpediente']; ?>&
													 caratula=<?php  echo $caratula; ?>&
													 cliente=<?php  echo $cliente; ?>&
													 abogado=<?php  echo $abogado; ?>&
													 tomo=<?php  echo $tomo; ?>&
													 folio=<?php  echo $folio; ?>&
													 labor=<?php  echo $labor; ?>&
													 honorario=<?php  echo $honorario; ?>&
			cDomicilio=<?php  echo $rcs['cdomicilio'] ?>&
			cLocalidad=<?php  echo $rcs['clocalidad']?>&
			cProvincia=<?php  echo $row['Descripcion']?>&
			aDomicilio=<?php  echo $rcs['adomicilio']?>&
			aLocalidad=<?php  echo $rcs['alocalidad']?>&
			aProvincia=<?php  echo $rcs['adesProv']?>&
													 
													 plusHonorario=<?php  echo $plusHonorario; ?>" method="post">
<table>
</table>
<br>
</table>
<center><input name="btnCrearConv" type="submit" value="Crear Convenio" class="smallFonts"></center>
</form>
</body>
</html>