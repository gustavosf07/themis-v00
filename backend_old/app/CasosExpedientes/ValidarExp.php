<?php 
/****************************************************************************************/
/* Pagina :ValidarExp.php														*/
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
?>
<?php  
	$err0 = 0; 
	if($_POST['idCliente']=='null') 
	{
		$err0 = 1;
	}
	
	$err1 = 0;
	if(preg_match('/^\s*$/', )) {
		$err1 = 1;
	}
	$err2 = 0;
	if(preg_match('/^\s*$/', )) {
		$err2 = 1;
	
	}
	$err3 = 0;
	if($_POST['usuario']=='null') {
		$err3 = 1;
	
	}	
	$suma=$err0+$err1+$err2+$err3;
	if( $suma > 0) {
?>
		<strong class="tituloConvenio">	Control de Datos Ingresados:<br> 
		<HR>
		<BR>
<?php 
		if( $err0 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar un <em>Cliente</em>.</strong></font> 
<BR>
<?php  
		}

		if( $err1 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar una <em>Carátula</em>.</strong></font> 
<BR>
<?php  
		}
		if($err2!=0) {
?>
<font color="#FF0000"><strong>Debe Ingresar el Número correspondiente al <em>Expediente.</em></strong></font> <BR>
<BR>

<?php 
		}
	
	if($err3!=0) {
?>
<font color="#FF0000"><strong>Debe Ingresar el Abogado correspondiente al <em>Expediente.</em></strong></font> <BR>
<BR>
<BR>
<br>
<?php  }
	echo "<a href=\"CasExpAgregar.php?flgUpdCboClientes=1&
									  cliente={$_POST['idCliente']}&
									  recup_caratula={$_POST['caratula']} &
									  recup_nroExp={$_POST['nroExp']}&
									  flgCboUsuario=1&
									  usr={$_POST['usuario']}
		           \">	Volver a Modificar el Expediente</a>";


	}
	else
		include("addExpediente.php");
?>

