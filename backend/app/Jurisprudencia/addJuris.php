<?php 
/**********************************************************/
/* Modulo :addJursi.php									*/
/* Funcion: da de alta a la web seleccionada				*/
/* Relizado por: Roxana Maturo							*/
/* Fecha : 10/10/03												*/
/* Objetivo: Proyecto SGL - UNLM						*/
/* Comentario:													*/
/**********************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	// echo $fileLog;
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

/* Obtengo el ultimo numero de jurisprudencia */
logText($fileLog,"Accion  :[Buscando id secuencial de nro Jurisprudencia en tabla parametros]\n");
$param=16;
getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
$nroJuris=$valorNum;
$nroJuris++;

//echo $fileLog
/* obtengo el id del usuario logueado para poder crear el evento y asignarselo */
logText($fileLog, "Accion :[Buscando idPersonal en tabla usuario]\n");
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
logText($fileLog, "idPersonal:[". $idusuario ."]\n");

//armo la query de insercion del nuevo cliente
	$web=fcnEsNulo($_POST['web']);
	$observacion=fcnEsNulo(strtoupper($_POST['observacion']));
	$insert="Insert into Juris_Jurisprudencia(idJuris,web,observacion,fecAlta,fecUmod,usrAlta,usrUmod) values";
	$valores="('".$nroJuris."','".$web."','".$observacion."', sysdate() , sysdate(), ". $idusuario.",".$idusuario .")";
	$SqlIns= $insert .$valores;
	// echo $SqlIns ."<BR>";

/* Query para actualizar el numero de web */
 $StrSqlUpdJur="Update parametros set valorNum = " .$nroJuris .",valorStr='".$nroJuris."' where idParametro = " .$param ;

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno($link) != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
			mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
			mysql_db_query($_SESSION['bddConnect'],$StrSqlUpdJur,$link);
			if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar el secuencial de Empresa . Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}
			
			mysql_db_query($_SESSION['bddConnect'],$SqlIns,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo insertar la nueva empresa .Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}			
			mysql_db_query($_SESSION['bddConnect'],"commit");
			mysql_close($link);

	}

	$mensaje="Se dio de alta correctamente la Empresa" ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/Jurisprudencia/jurisAgregar.php";
	$texto="Menu Principal Datos Utiles";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			
?>
