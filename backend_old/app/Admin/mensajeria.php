<?php 
/****************************************************************************************/
/* Pagina : mensajeria.php  															*/
/* Funcion: Administra el proceso EnviMe                                				*/
/* Relizado por:  Veronica Galati														*/
/* Fecha : 18/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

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
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico93.jpg" width="40" height="38" border="no"> <font class="titulo"> Mensajería
<?php 
// Obtengo los valores actuales de la Registry
$cmd = "c:\\apache\\htdocs\\{$DIRWORK}\\ejec\\leerReg.exe ";

$LogDir = exec($cmd."LogDir");
$printOnScreen = exec($cmd."LogPrintonScreen");
$monitorear = exec($cmd."Monitorear");

$myDSN = exec($cmd."myDSN");
$myHost = exec($cmd."myHost");
$myPwd = exec($cmd."myPwd");
$myUsr = exec($cmd."myUsr");

$smtpHost = exec($cmd."SmtpHost");
$smtpPort = exec($cmd."SmtpPort");
$smtpOrigen = exec($cmd."SmtpOrigen");

$enviMe = exec($cmd."EnviMe");
?>
<!--
<?php  if($enviMe=="ON") {
?>
		<img src="../Imagenes/b01-verde.gif">
<?php 
	}
	else {
?>
		<img src="../Imagenes/b01-rojo.gif">
<?php 
	}
?>
-->
</font>
<HR>

<FORM name="frmActualiza" action="actualizarParam.php" method="post">
<TABLE >
	<TR><TD>
	<B><fieldset><legend>Smtp Server</legend>
	<TABLE>
   		 <TR>
        	<TD class="filaTipo1">Host:</TD>
	         <TD><INPUT  name=msmtpHost type= "text" size=25 maxlength="100"
			       value="<?php  echo $smtpHost; ?>"> </TD></TR>
   		 <TR>
        	<TD class="filaTipo2">Port:</TD>
	         <TD ><INPUT  name=msmtpPort type= "text" size=5 maxlength="5"
			       value="<?php  echo $smtpPort; ?>"> </TD></TR>
   		 <TR>
	        <TD class="filaTipo1">Mail de:</TD>
    	     <TD ><INPUT  name=msmtpOrigen type= "text" size=25 maxlength="50"
			       value="<?php  echo $smtpOrigen; ?>"> </TD></TR>
	</TABLE>
	</fieldset></B>

	</TD> <TD>
	<B><fieldset><legend>MySql Server</legend>

	<TABLE>
   		 <TR>
        	<TD class="filaTipo1">Host:</TD>
	         <TD ><INPUT  name=mmyHost type="text" size=25 maxlength="100"
			       value="<?php  echo $myHost; ?>"> </TD></TR>
	     <TR>
	        <TD class="filaTipo2">DSN:</TD>
    	     <TD ><INPUT  name=mmyDSN type="text" size=25 maxlength="25"
			       value="<?php  echo $myDSN; ?>"> </TD></TR>
	   	 <TR>
    	    <TD class="filaTipo1">Usuario:</TD>
        	 <TD ><INPUT  name=mmyUsr type= "text" size=25 maxlength="25"
			       value="<?php  echo $myUsr; ?>"> </TD></TR>
	   	 <TR>
    	    <TD class="filaTipo1">Password:</TD>
	         <TD ><INPUT  name=mmyPwd type="password" size=25 maxlength="25"
			       value="<?php  echo $myPwd; ?>"> </TD></TR>
	</TABLE>
	</fieldset></B>
</TD></TR>
</TABLE>

	<B><fieldset><legend>Logs</legend>
	<TABLE>
	   	 <TR>
   	    <TD class="filaTipo1">Directorio:</TD>
        	 <TD ><INPUT  name=mlogDir type= "text" size=60 maxlength="255"
			       value="<?php  echo $LogDir; ?>"> </TD></TR>
<!--
    	 <TR>
	        <TD class="filaTipo2" >Pantalla:</TD>
    	    <TD > <select name=monScreen size="1">
				  <?php  if($printOnScreen=="SI") { ?>
				  		<option selected>SI</option>
				  		<option >NO</option>
				  <?php  }
				  	 else { ?>
 				  		<option >SI</option>
				  		<option selected>NO</option>
				  <?php 
					 }	?>
				  </select> </TD></TR>
-->
	</TABLE>
	</fieldset></B>
    <BR>
	<center>
		<TABLE>
			<TD align="center"><input name="btnActualizar" type="submit" value="Actualizar Parametros" class="smallFonts" ></TD>
</FORM>
<!--
<?php  if($dormir == "NO") { ?>
		<FORM action="actualizarEstado.php?dormir=SI"
		      method="post" name = "frmenvio">
			<TD align="center"><input name="btnReload" type="submit" value="Bajar Proceso" class="smallFonts"></TD>
<?php  }else {		?>
		<FORM action="actualizarEstado.php?dormir=NO"
		      method="post" name = "frmenvio">
			<TD align="center"><input name="btnReload2" type="submit" value="Subir Proceso" class="smallFonts"></TD>
<?php  } ?>
-->
</FORM>
<!--
<FORM action="mensajeria.php" method="post" name = "frmestado">
			<TD align="center"><input name="btnEstado" type="submit" value="Obtener Estado" class="smallFonts"></TD>
</FORM>
-->
		</TABLE>
	</center>
</body>
</html>