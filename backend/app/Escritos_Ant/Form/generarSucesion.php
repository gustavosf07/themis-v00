<?php 
//******************************************************************
// Modulo : generarSucesion.php
// Funcion: Formulario para carga de datos del escrito Acumulación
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
<!--<Font Class="titulo1" >Completar Acumulacion</font><BR><HR>-->

<?php  include('../../Include/Cfg.php');

// Se abre plantilla (<Nombre_Escrito>.TXT) en modo lectura. 
	if (!$fp_leido = abrirArchivo($PATH_ESCPLANTILLA."Sucesion.txt",'r'))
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
   $escrito_total = str_replace ( "_1_", $apyNomCliente, $escrito_total);
   $escrito_total = str_replace ( "_2_", $apyNomFallecido, $escrito_total);
   $escrito_total = str_replace ( "_3_", $apyNomBeneficiario, $escrito_total);
   $escrito_total = str_replace ( "_4_", $domCliente, $escrito_total);
   $escrito_total = str_replace ( "_5_", $nroCliente, $escrito_total);
   $escrito_total = str_replace ( "_6_", $domRealCliente, $escrito_total);
   $escrito_total = str_replace ( "_7_", $nroRealCliente, $escrito_total);
   $escrito_total = str_replace ( "_8_", $profFallecido, $escrito_total);
   $escrito_total = str_replace ( "_9_", $nacFallecido, $escrito_total);
   $escrito_total = str_replace ( "_10_", $LEFallecido, $escrito_total);
   $escrito_total = str_replace ( "_11_", $CIFallecido, $escrito_total);
   $escrito_total = str_replace ( "_12_", $diaFallecido, $escrito_total);
   $escrito_total = str_replace ( "_13_", $mesFallecido, $escrito_total);
   $escrito_total = str_replace ( "_14_", $anioFallecido, $escrito_total);
   $escrito_total = str_replace ( "_15_", $apyNomPadreFallecido, $escrito_total);
   $escrito_total = str_replace ( "_16_", $apyNomMadreFallecido, $escrito_total);
   $escrito_total = str_replace ( "_17_", $diaDefuncion, $escrito_total);
   $escrito_total = str_replace ( "_18_", $mesDefuncion, $escrito_total);
   $escrito_total = str_replace ( "_19_", $anioDefuncion, $escrito_total);
   $escrito_total = str_replace ( "_20_", $diaEnlace, $escrito_total);
   $escrito_total = str_replace ( "_21_", $mesEnlace, $escrito_total);
   $escrito_total = str_replace ( "_22_", $anioEnlace, $escrito_total);
   $escrito_total = str_replace ( "_23_", $diaBeneficiario, $escrito_total);
   $escrito_total = str_replace ( "_24_", $mesBeneficiario, $escrito_total);
   $escrito_total = str_replace ( "_25_", $anioBeneficiario, $escrito_total);
   $escrito_total = str_replace ( "_26_", $datosBien, $escrito_total);
   $escrito_total = str_replace ( "_27_", $nroPartidas, $escrito_total);
   $escrito_total = str_replace ( "_28_", $anios, $escrito_total);
   $escrito_total = str_replace ( "_29_", $abogado, $escrito_total);
   
//  Se abre otro archivo en modo escritura. En este ultimo se grabara el 
//Escrito con los datos ingresados
	if (!$fp_escrito = abrirArchivo($PATH_ESCPLANTILLA.$_SESSION['usuario']."_Sucesion.txt",'w'))
	{
		echo "No se pudo abrir el escrito".$_SESSION['usuario']."{$p_nombrePlantilla}";
		exit;
	}
	
	$res= fputs($fp_escrito,
			   $escrito_total);
			   
    fclose($fp_leido);
    fclose($fp_escrito);
			
?>
 
</body>
</html>