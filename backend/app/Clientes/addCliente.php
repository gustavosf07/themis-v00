<?php 
/**********************************************************/
/* Modulo :addCliente.php									*/
/* Funcion: da de alta al Cliente en la BD				*/
/* Relizado por: Roxana Maturo							*/
/* Fecha : 24/07/03												*/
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

               //echo $fileLog
/* Obtengo el ultimo numero de cliente */
logText($fileLog,"Accion  :[Buscando id secuencial de nro cliente en tabla parametros]\n");
$param=15;
getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
$nroCliente=$valorNum;
$nroCliente++;

/* obtengo el id del usuario logueado para poder crear el evento y asignarselo */
logText($fileLog, "Accion :[Buscando idPersonal en tabla usuario]\n");
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);
logText($fileLog, "idPersonal:[". $idusuario ."]\n");

//armo la query de insercion del nuevo cliente
	
	
	$cat=$_POST['tipoCli'];
	$apynomb=trim(strtoupper($_POST['apellido'].",".$_POST['nombre']));
    $fech=$_POST["cliAnio"]."-".$_POST["cliMes"]."-".$_POST["cliDia"];
	$docTipo=$_POST['tipoDoc'];
	$docNro=$_POST['doc'];
	$nacionalidad=$_POST['tipoPais'];
	$estaCivil=$_POST['idEstado'];
	$domicilio=fcnEsNulo(strtoupper($_POST['domicilio']));
	$localidad=fcnEsNulo(strtoupper($_POST['localidad']));
	$codPostal=fcnEsNulo(strtoupper($_POST['codigoPostal']));
	$provincia=fcnEsNulo(strtoupper($_POST['idProvincia']));
	$telPartic=fcnEsNulo(strtoupper($_POST['telp']));
//	$telPartic=str_replace("-","\\-",$_POST['telp']);
	$telAdic=fcnEsNulo(strtoupper($_POST['telo']));
	$email=fcnEsNulo($_POST['email']);
	$observacion=fcnEsNulo(strtoupper($_POST['observacion']));
	$a = 0; 
	$insert="Insert into CLI_Clientes(idCliente,categoria,ApyNom,tipoDoc,nroDoc,nacionalidad,estaCivil,domicilio,";
    $insert=$insert ."localidad,codPostal,provincia,telParticular,telAdicional,fecNacimiento,email,observacion,idEmpresa,fecAlta,fecUmod,usrAlta,usrUmod) values";
	$valores="(" . $nroCliente. ",".$cat.", '". $apynomb . "' ,'" . $docTipo ."',". $docNro .",'" .$nacionalidad."','".$estaCivil."','".$domicilio."',";
	$valores=$valores ."'".$localidad ."','".$codPostal."',".$provincia.",'".$telPartic."','".$telAdic."','".$fech."','".$email."','".$observacion."','$a', sysdate() , sysdate(), ". $idusuario.",".$idusuario .")";

	$SqlInsCli= $insert .$valores;
	// echo $SqlInsCli ."<BR>";

/* Query para actualizar el numero de cliente */
   $StrSqlPar="Update parametros set valorNum = " .$nroCliente.",valorStr='".$nroCliente."' where idParametro = " .$param ;


	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno($link) != 0 )
		{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		echo $mensaje;
		//include("../Include/MensajesErr.php");
		//header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
		}
    else
    {
	// echo "Ejecutando $StrSqlPar<BR> " ;
	mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
	mysql_db_query($_SESSION['bddConnect'],$StrSqlPar,$link);
		if( mysql_errno($link)!= 0 )
			{
					$mensaje = "No se pudo actualizar el secuencial de CLIENTE . Error [".mysql_errno($link)."]:".mysql_error($link);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					//include("../Include/MensajesErr.php");
					//header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}

  	mysql_db_query($_SESSION['bddConnect'],$SqlInsCli,$link);
			if(mysql_errno($link)!=0)
			{
					$mensaje = "No se pudo insertar el nuevo expediente . Error [".mysql_errno($link)."]:".mysql_error($link);
					//$mensaje=$StrSqlInsExp;
					//logText($fileLog,"Comando:".$StrSqlInsExp);
					$pagina="Javascript:history.back();";
					$texto="Volver";
					mysql_db_query($_SESSION['bddConnect'],"rollback");
					mysql_close();
					//include("../Include/MensajesErr.php");
					header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
					exit;
			}
	mysql_db_query($_SESSION['bddConnect'],"commit");
	mysql_close($link);
}
	$mensaje="Se dio de alta correctamente al Cliente" ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/Clientes/formAddCliente.php";
	$texto="Menu Cliente";
	logText($fileLog, $mensaje);
 	include("../Include/MensajesOk.php");
	//header("Location: http://".$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

    ?>
