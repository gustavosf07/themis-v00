<?php 
//******************************************************************
// Modulo : generarAcumulacion.php
// Funcion: Formulario para carga de datos del escrito Acumulación
// Relizado por: Juan Diaz / Veronica Galati
// Fecha : 23/09/03
// Objetivo: Proyecto SGL - UNLM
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
<!--<Font Class="titulo1" >Completar Acumulacion</font><BR><HR>-->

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
   $escrito_total = str_replace ( "_1_", $apyNom, $escrito_total);	
   $escrito_total = str_replace ( "_2_", $tomo, $escrito_total);
   $escrito_total = str_replace ( "_3_", $folio, $escrito_total);
   $escrito_total = str_replace ( "_4_", $domicilio, $escrito_total);
   $escrito_total = str_replace ( "_5_", $numero, $escrito_total);	
   $escrito_total = str_replace ( "_6_", $ciudad, $escrito_total);
   $escrito_total = str_replace ( "_7_", $nroExp, $escrito_total);
   $escrito_total = str_replace ( "_8_", $caratula, $escrito_total);
   $escrito_total = str_replace ( "_9_", $pedidoAcum, $escrito_total);
   $escrito_total = str_replace ( "_10_", $juzgado, $escrito_total);   
   $escrito_total = str_replace ( "_11_", $seccion, $escrito_total);   
   
//  Se abre otro archivo en modo escritura. En este ultimo se grabara el 
//Escrito con los datos ingresados
	if (!$fp_escrito = abrirArchivo($PATH_ESCPLANTILLA.$_SESSION['usuario']."_Acumulacion.txt",'w'))
	{
		echo "No se pudo abrir el escrito".$_SESSION['usuario']."{$p_nombrePlantilla}";
		exit;
	}
	
    $res= fputs($fp_escrito,
 		        $escrito_total);
	echo $escrito_total;
	
    fclose($fp_leido);
	fclose($fp_escrito);

/*	
    if (!fclose($fp_escrito)) then
	     echo "El escrito upper({$p_nombrePlantilla}), se ha generado con exito.";
	else
   	     echo "Error al generar upper({$p_nombrePlantilla}).";
*/  	
			
 ?>
 
</body>
</html>