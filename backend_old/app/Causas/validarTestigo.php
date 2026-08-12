<?php 
/****************************************************************************************/
/* Pagina :ValidarTestigo.php														*/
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
	//echo $filelog;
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
	if(ereg("(^[ ]*$)|(.*[0-9]+.*)",$_POST['apellido'])) 
	{
		$err1 = 1;
	}
	
	$err2 = 0;
	if ((ereg("(^[ ]*$)|(.*[0-9]+.*)",$_POST['nombres'])))	
	{
	 $err2 = 1; 
	}
	
	$err3 = 0; 
	if(ereg("(^[ ]*$)|(.*[a-zA-Z]+.*)",$_POST['documNro'])) 
	{
		$err3 = 1;
	}
	
	$err4 = 0;
	if(preg_match('/^\s*$/', )) 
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
<font color="#FF0000"><strong>Debe Seleccionar ingresar el <em>Expediente </em>asociado.</strong></font> 
<BR>
<?php       }
		if( $err1 != 0) {
?>
<font color="#FF0000"><strong>Debe Ingresar una <em>Apellido </em>válido.</strong></font> 
<BR>
<?php  
		}
		if($err2!=0) {
?>
<font color="#FF0000"><strong>Debe Ingresar un <em>Nombre </em><font color="#FF0000"><strong>válido.</strong></font></strong></font> 
<BR>
<?php  
		}
		if($err3!=0) {
?>
<font color="#FF0000"><strong>Debe Ingresar un Numero de <em>Documento </em><font color="#FF0000"><strong><font color="#FF0000"><strong>válido</strong></font></strong></font></strong></font>.<BR>
<?php  
		}
		if($err4!=0) {
?>
<font color="#FF0000"><strong>Debe Ingresar un <em>Domicilio </em><font color="#FF0000"><strong><font color="#FF0000"><strong>válido.</strong></font></strong></font></strong></font> 
<BR>
<BR>
<br>



<?php  }

	echo "<a href=\"causaAddTestigo.php?flgUpdCboCausa=1&
										expediente={$_POST['idExpediente']}&
  									    recup_apellido={$_POST['apellido']} &
										 recup_nombre={$_POST['nombres']}& 
										 recup_documento={$_POST['documNro']}&
										 recup_domicilio={$_POST['domicilio']}
										\">Volver a Modificar el formulario</a>";
				

	}
	else
		include("addTestigo.php");
?>
