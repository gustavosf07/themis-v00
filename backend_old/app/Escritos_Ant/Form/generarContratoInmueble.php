<?php 
//******************************************************************
// Modulo : generarContratoInmueble.php
// Funcion: Formulario para carga de datos del escrito Contrato de Inmueble
// Relizado por: Juan Diaz / Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto Themis - UNLM
// Comentario:
//******************************************************************
include('../../Include/funcionesEscritos.php');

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
<title>Generar Acumulacion</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<LINK REL="stylesheet" Type="text/css" href="../../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Completar Acumulacion</font><BR><HR>

<?php  include('../../Include/Cfg.php');

// Se abre plantilla (<Nombre_Escrito>.TXT) en modo lectura. 
	if (!$fp_leido = abrirArchivo($PATH_ESCPLANTILLA."Acumulacion.txt",'r'))
	{
		echo "No se pudo abrir el escrito {$p_nombrePlantilla}";
		exit;
	}	

// Desde aca se lee el escrito y se lo levanta a una cadena.
   $escrito_total = fgets($fp_leido,256);	
	
    while (!feof($fp_leido)){	
	  $escrito_total = $escrito_total.fgets($fp_leido,256);
	}

// En la cadena se reemplazan los codigos correspondientes con los datos
//ingresados.
   $escrito_total = str_replace ( "_1_", $cantidadDias, $escrito_total);	
   $escrito_total = str_replace ( "_2_", $apyNomLocador, $escrito_total);
   $escrito_total = str_replace ( "_3_", $DNILocador, $escrito_total);
   $escrito_total = str_replace ( "_4_", $domLocador, $escrito_total);
   $escrito_total = str_replace ( "_5_", $apyNomLocatario, $escrito_total);	
   $escrito_total = str_replace ( "_6_", $DNILocatario, $escrito_total);
   $escrito_total = str_replace ( "_7_", $domLocatario, $escrito_total);
   $escrito_total = str_replace ( "_8_", $domInmueble, $escrito_total);
   $escrito_total = str_replace ( "_9_", $nroPM, $escrito_total);
   $escrito_total = str_replace ( "_10_", $diaInicio, $escrito_total);   
   $escrito_total = str_replace ( "_11_", $mesInicio, $escrito_total);   
   $escrito_total = str_replace ( "_12_", $anioInicio, $escrito_total);   
   $escrito_total = str_replace ( "_13_", $diaFin, $escrito_total);   
   $escrito_total = str_replace ( "_14_", $diaFin, $escrito_total);   
   $escrito_total = str_replace ( "_15_", $anioFin, $escrito_total);   
   $escrito_total = str_replace ( "_16_", $montoTotal, $escrito_total);   
   $escrito_total = str_replace ( "_17_", $descMontoTotal, $escrito_total);   
   $escrito_total = str_replace ( "_18_", $actividadLocatario, $escrito_total);   
   $escrito_total = str_replace ( "_19_", $CUILLocatario, $escrito_total);   
   $escrito_total = str_replace ( "_20_", $montoEntrega, $escrito_total);   
   $escrito_total = str_replace ( "_21_", $descMontoEntrega, $escrito_total);   
   
//  Se abre otro archivo en modo escritura. En este ultimo se grabara el 
//Escrito con los datos ingresados
	if (!$fp_escrito = abrirArchivo($PATH_ESCPLANTILLA.$_SESSION['usuario']."_Acumulacion.txt",'w'))
	{
		echo "No se pudo abrir el escrito".$_SESSION['usuario']."{$p_nombrePlantilla}";
		exit;
	}
	
   $res= fputs($fp_escrito,
		       $escrito_total);
			   
    fclose($fp_leido);
	
	if fclose($fp_escrito) then;
	 echo "El escrito upper({$p_nombrePlantilla}), se ha generado con exito.";	
	else 
	 echo "Error al generar upper({$p_nombrePlantilla}).";	
    	
			
 ?>
 
</body>
</html>