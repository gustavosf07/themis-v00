<?php 
/****************************************************************************************/
/* Pagina :ValidarCausa.php														*/
/* Funcion: Valida los campos a ingresar obligatorios									*/
/* Realizado por: Roxana Maturo
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
	include('../Include/funciones.php');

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

	$err0 = 0; 
	if($_POST['idExpediente']=='null') 
	{
		$err0 = 1;
	}
	
	$err1 = 0;
	if($_POST['ECausa']=='null') 
	{
		$err1 = 1;
	}
	$err2 = 0;
	if($_POST['idFuero']=='') 
	{
		$err2 = 1;
	}
	$err3 = 0;
	if($_POST['sitCliente']=='') 
	{
		$err3 = 1;
	}
	$err4 = 0;
	if($_POST['idTipoProc']=='') 
	{
		$err4 = 1;
	}

	$suma=$err0+$err1+$err2+$err3+$err4;
	if( $suma > 0) {
?>
		<strong class="tituloConvenio">	Control de Datos Ingresados:<br> 
		<HR>
		<BR>
<?php 
				
		if( $err0 != 0) {
?>
<font color="#FF0000"><strong>Debe Seleccionar un <em>Expediente</em>.</strong></font> 
<BR>
<?php  
						}

		if( $err1 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar la<em> Etapa de la Causa</em>.</strong></font> 
<BR>
<?php  
						}

		if( $err2 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar el<em> Fuero de la Causa</em>.</strong></font> 
<BR>
<?php  
						}

		if( $err3 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar la<em> Situación del Cliente</em>.</strong></font> 
<BR>
<?php  
						}

		if( $err4 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar la<em> Tipo de Proceso</em>.</strong></font> 
<BR>




<BR>
<br>
<?php  }
	echo "<a href=\"CausaAgregar.php?flgUpdCboCausa=1&
										expediente={$_POST['idExpediente']}&
									 flgCausa=1&	
										causa={$_POST['ECausa']}									
									\">Volver a Modificar la Causa</a>";


	}
	else
		include("addCausa.php");
?>



