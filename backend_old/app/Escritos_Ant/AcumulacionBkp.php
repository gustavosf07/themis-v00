<html>
<head></head>
<body>
<p><font size="+3"><b>ACREDITA PAGOS LEY 6.716 ART. 20</b></font> </p>
<p>
<?php 
/****************************************************************************************
 Pagina : Ley6716_Art20.php
 Funcion: Levanta Ley6716_Art20.php, y lo copia a n plano <.TXT>
 Relizado por: Juan R. Díaz
 Fecha : 14/09/2003
 Objetivo: Proyecto SGL - UNLM
 Comentario:
*****************************************************************************************/

	require('../include/Cfg.php');
	require('../include/funciones.php');
    //Variables: Path, usuario y pwd
	$filelog = $FPATHLOG . $FNAMELOG . $FEXT_LOG;
	session_start();
	if(!isset($_SESSION['PHPSESSID']))
	{
		logText($filelog,"\nIntento de acceso al sitio\n");
		logText($filelog,"**************************\n");
		logText($filelog ,"Fecha :[" . date('d/m/Y',time())."]\n");
		logText($filelog ,"Hora  :[" . date('H:i',time())."]\n");
		logText($filelog ,"Accion:Intento de acceso incorrecto a la pagina \n");
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			
		exit;
	}



	if (!$fp_escrito = abrirArchivo("{$PATH_ESCRITO}Acumulacion.txt","r+"))
	{
		echo "No se pudo abrir el escrito Ley6716_Art20.txt";
		//echo "<a href=\"../index.htm\" target=\"_top\" >Ir a Pagina de Login</a>";
		exit;
	}


    $Ley6716_Art20 := $v1.$v2.$v3.$v4.$v5.$v6.$v7.$v8.$v9.$v10.$v11.$v12.$v13.
                      $v14.$v15.$v16.$v17;
    escribirArchivo($fp_escrito, $Ley6716_Art20);
    cerrarArchivo("{$PATH_ESCRITO}Acumulacion.txt","r+")
?>
</p>
</body>
</html>