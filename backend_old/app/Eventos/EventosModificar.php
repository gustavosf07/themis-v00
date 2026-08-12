<?php 
/****************************************************************************************/
/* Pagina : EventoModificar.php															*/
/* Funcion: Muestra un listado con los eventos que se pueden modificar e invoca a la    */
/*			pagina que permite realizar la modificacion del evento						*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 29/06/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																 			*/
/* 																						*/
/****************************************************************************************/
require('../Include/Cfg.php');
require('../Include/funciones.php');
require('../Include/funcionesBdd.php');
$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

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
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}

?>
<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../estilos/themis2.css">
</HEAD>
<BODY>
	<?php 
		if(!isset($idEvento))
		{
			$flgAccion='U';
?>
<img src="../Imagenes/ico93.jpg" width="34" height="35" border="no"><FONT Class="tituloAgenda">Modificar Evento </FONT>
<HR>
<?php 
			include('./EventosListado.php');
		}
		else
		 {
		 ?>
<!--		 	<Form action="Ev_Modificar.php?idAlarma={$alarma}&idEvento={$idEvento}" method="post">
-->
		 	<Form action="ValidarModEvento.php?idAlarma={$alarma}&idEvento={$idEvento}" method="post">
			<img src="../Imagenes/ico93.jpg" width="34" height="35" border="no"><FONT Class="tituloAgenda">Modificar Evento <input  name="idEvento" type="text" value="<?php  echo $idEvento ;?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></FONT>
			<HR>
				<?php  include('./updEvento.php'); ?>
				<Center>
				<table>
					<TR><TD><input  type="submit" value="Modificar" name="cmdEnviar" ></TD><TD><input type="reset" name="cmdCancelar" value="Cancelar"></TD></TR>
				</table>
			</Center>
			</Form>

<?php 
			 }
		?>
<!-- <a href="../Agenda/Agenda.htm" target="der"><img src="../Imagenes/volver.gif" border="no"></a> -->
</BODY>
</HTML>