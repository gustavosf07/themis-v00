<?php 
/****************************************************************************************/
/* Pagina : consExpedientes.php															*/
/* Funcion: Muestra un listado con los expedientes creados								*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 25/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario:  																		*/
/* 																						*/
/****************************************************************************************/
if(!isset($fileLog))
	include('../Include/funciones.php');
	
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
<img src="../Imagenes/REF_BTN.GIF">
<font class="titulo">

<?php  echo $titulo;
	if ($accion >= 0 )
			echo "<HR>"; 
?></font>
	
<?php 
	if(isset($opcionBusq))
	{
		switch($opcionBusq)
		{
			case 1 : include('ConsCausaCliente.php');break;
			case 2 : echo "Consulta  por Fuero";break;
			case 3 : echo "Consulta  por Tipo Proceso";break;												
			case 4 : echo "Consulta  por Fecha";break;						
			case 5 : echo "Consulta por Usuario";break;						
			case 6 : echo "Todos";break;						
		}
	}
	else
	{
?>
		<form action="consExpedientes.php?titulo=<?php  echo $titulo ;?>" method="post">
		<table>
		<TR>
		<TD>Consultar por</TD>
		<TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="1"><label>Cliente</label></TD>
		<TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="2"><label>Fuero</label></TD>
		<TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="3"><label>Tipo Proceso</label></TD>		
		<TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="4"><label>Fecha</label></TD>		
		<TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="5"><label>Usuario</label></TD>		
		<TD><input type="submit" name="cmdTipoCons" value="Ver"></TD>				
		</TR>
		</table>
		</form>
<?php 
	}
?>
</body>
</html>