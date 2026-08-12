<?php 
/****************************************************************************************/
/* Pagina : ImprimirConvenio.php															*/
/* Funcion: Imprime el Convenio y graba la base de datos				*/
/* Relizado por:  Veronica Galati														*/
/* Fecha : 28/10/2003																	*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario: */
/****************************************************************************************/
require('../../Include/funciones.php');
require('../../Include/Cfg.php');

if(!isset($SERVIDOR))
{
	include('../../Include/Cfg.php');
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
	<link href="../../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../../Imagenes/ico101.jpg" width="40" height="38" border="no"> <font class="MediumFonts">

<?php 

getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
$fechaAct=date("Y_m_d",time());
$file=$CONV_DIR.$_SESSION['usuario']."\\Convenio_".$cliente."_".$fechaAct.".fdf";
$fileSave=str_replace("\\","\\\\",$file);
$StrUpd="Insert into CAU_Convenios (idExpediente, fecAlta, usrAlta, observacion)
         values(". $expediente." , ". " sysdate() ," . $idusuario .",'".$fileSave."')";	

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 ) {
		logText($fileLog,$StrUpd);
		$mensajes="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		echo $mensajes;
		//header("location: http://" .$SERVIDOR ."/".$DIRWORK."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
			mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
			mysql_db_query($_SESSION['bddConnect'],$StrUpd,$link);
			echo mysql_error($link);
			if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar Convenios. Error [".mysql_errno($link)."]:".mysql_error($link);
					echo $mensaje;
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					include("../Include/MensajesErr.php");
					exit;
			}			
	}
//	include('mostrarConv.php');

/* Creo fdf para la plantilla del convenio */

	$fd=fopen($file,'w');
	fputs($fd,"%FDF-1.2\n");
	fputs($fd,"%âãÏÓ\n");
	fputs($fd,"1 0 obj\n");
	fputs($fd,"<< /FDF\n");
	fputs($fd,"<< /Fields\n");
	fputs($fd,"[\n");
	fputs($fd,"<< /V ({$caratula}) /T (txCaratula) >>\n");
	fputs($fd,"<< /V ({$abogado}) /T (txAbogado) >>\n");
	fputs($fd,"<< /V ({$cliente}) /T (txCliente) >>\n");
	fputs($fd,"<< /V ({$tomo}) /T (txTomo) >>\n");
	fputs($fd,"<< /V ({$folio}) /T (txFolio) >>\n");
	fputs($fd,"<< /V ({$labor}) /T (txLabor) >>\n");
	fputs($fd,"<< /V ({$honorario}) /T (txHonorario) >>\n");
	fputs($fd,"<< /V ({$plusHonorario}) /T (txPlusHonorario) >>\n");
	fputs($fd,"<< /V ({$cDomicilio}) /T (txcDirec) >>\n");
	fputs($fd,"<< /V ({$cLocalidad}) /T (txdCiudad) >>\n");
	fputs($fd,"<< /V ({$cProvincia}) /T (txteProvincia) >>\n");
	fputs($fd,"<< /V ({$aDomicilio}) /T (txtfLetrado) >>\n");
	fputs($fd,"<< /V ({$aLocalidad}) /T (txtgCiudad) >>\n");
	fputs($fd,"<< /V ({$aProvincia}) /T (txthProvincia) >>\n");	
	fputs($fd,"]\n");
	fputs($fd,"/F (".$CONV_PLANTILLA.")>>\n");
	fputs($fd,">>\n");
	fputs($fd,"endobj\n");
	fputs($fd,"trailer\n");
	fputs($fd,"<<\n");
	fputs($fd,"/Root 1 0 R\n");
	fputs($fd,">>\n");
	fputs($fd,"%%EOF\n");
	fclose($fd);
	/* Muestro link para levantarlo */
?>
	<font color="#0000FF" class="titulo"><p align="center"><strong>Se dio de alta correctamente el Convenio</strong></p></font>	

	<a href="<?php  echo $file; ?>" >Ver Convenio</a>

</body>
</html>