<?php 
/***************************************************************************************/
/* Pagina : updVarios.php																	*/
/* Funcion: actualiza los datos de varios					*/
/* Realizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																				*/
/* Objetivo: Proyecto SGL - UNLM															*/
/* Comentario: Ejecuta la modificacion seguros							*/
/* 																											*/
/***************************************************************************************/
require('../../Include/funciones.php');
if(!isset($fileLog))
{
	include('../../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

session_start();
if(!isset($_SESSION['PHPSESSID']))
{
	$msg="Debe haber iniciada una sesion para poder ver la informacion de la pagina";
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/CasosExpediente/ErrorMessg.php?mensaje={$msg}");
	exit;
}

/* obtengo el id del usuario logueado para poder actualizar el expediente */
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

//nombre relacionados a actArt
$update="Update CLI_Empresas set ";
$c1="razonSocial='" . fcnEsNulo($_POST['nombres'])."', ";
$c2="domicilio='" . fcnEsNulo($_POST['domicilio'])."', ";
$c3="codPostal='".fcnEsNulo($_POST['codPostal'])."' , ";
$c4="localidad='". fcnEsNulo($_POST['localidad'])."' , ";
$c5="provincia=".$_POST['idProvincia']." , ";
$c6="telParticular=". fcnEsNulo($_POST['telPartic'])." , ";
$c7="telAdicional=".fcnEsNulo($_POST['telAdic'])." , ";
$c8="email='". $_POST['email']."' , ";
$c9="web='". $_POST['web']."' , ";
$c10="fecUmod=sysdate(), UsrUmod=". $idusuario;
$where=" where idEmpresa= " .$_POST['idEmpresa'];
$SqlUpdEmp=$update .$c1 . $c2 . $c3 . $c4 . $c5 . $c6 . $c7 . $c8 . $c9 . $c10 .$where;

// echo $SqlUpdEmp ."<BR>";

	$link=mysql_connect($_SESSION['host'],$_SESSION['usuario'],$_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

		mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);

		mysql_db_query($_SESSION['bddConnect'],$SqlUpdEmp,$link);
		if( mysql_errno($link)!= 0 )
		{
			$mensaje = "No se pudo actualizar la empresa . Error [".mysql_errno($link)."]:".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
			exit;
		}

	mysql_db_query($_SESSION['bddConnect'],"commit");
	mysql_close($link);
	$mensaje="Se Actualizo correctamente la empresa" ;
	$texto="Volver";
	$pagina="http://".$SERVIDOR ."/{$DIRWORK}/DatosUtiles/DUmodificar.php";
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
?>

<body>

</body>
</html>
