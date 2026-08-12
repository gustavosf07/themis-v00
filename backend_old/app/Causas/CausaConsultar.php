<?php 
/****************************************************************************************/
/* Pagina : causaConsultar.php															*/
/* Funcion: Muestra un listado con los expedientes creados								*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 25/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario:  																		*/
/* 																						*/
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
?>

<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico70.jpg" width="36" height="39" border="no"> <font class="titulo"> 
<?php  echo "Consultar Causa";
	if ($accion >= 0 )
			echo "<HR>"; 
?></font> 
<?php 
	if(!isset($opcionBusq))
	{
?>
<form action="CausaConsultar.php" method="post">
		<input type="hidden" name="titulo"  value="<?php  echo "Consultar Causa"; ?> ">
		<table>
		<TR>
      <TD><font color="#003399" size="3"><strong>Consultar por:</strong></font></TD>
<TD></TD></TR>
		<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="1">
        <img src="../Imagenes/Cliente1.gif" alt="Cliente" border="no"></TD>
    </TR> <!-- <label>Cliente</label> -->
		<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="2">
        <img src="../Imagenes/Fuero1.gif" alt="Fuero" border="no"></TD>
    </TR><!--<label>Fuero</label>-->
		<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="3">
        <img src="../Imagenes/tipoProceso1.gif" alt="Tipo de Proceso" border="no"></TD>    
	</TR><!-- <label>Tipo Proceso</label> -->
<!--
		<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="4">
        <img src="../Imagenes/Fecha.gif" alt="Listado Por Fecha" border="no"></TD>
    </TR><!-- <label>Fecha</label> -->
	
	<!--	<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="5">Abogado</TD></TR> -->
		<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="6">
        <img src="../Imagenes/Caratula.gif" alt="Nombre del Expediente" border="no"></TD>
    </TR>		
		<TR><TD></TD><TD align="center"><input type="submit" name="cmdTipoCons" value="Consultar"></TD></TR>		
		</table>
		</form>
<?php 
	}
	else
	{
		switch($opcionBusq)
		{
			case 1 : include('lstClienteCausa.php');break;
			case 2 : include('lstFueros.php');break;
			case 3 : include('lstTipProceso.php');break;												
			case 4 : include('lstFechas.php');break;						
			//case 5 : include('lstAbogado.php');break;						
			case 6 : {$flgCar=1;include('lstCaratulasCausa.php');}break;									
		}
	}
?>
<em><a href="Causas.htm" target="izq"><img src="../Imagenes/volver.gif" border="no"></a></em> 
</body>
</html>