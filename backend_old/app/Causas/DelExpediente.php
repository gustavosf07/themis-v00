<?php 
/******************************************************************************************************/
/* Pagina : DelExpediente.php																						*/
/* Funcion: Elimina un expediente de la base de datos													*/
/* Relizado por: Gustavo San Felipe																				*/
/* Fecha : 28/04/2003																									*/
/* Objetivo: Proyecto SGL - UNLM																				*/
/* Comentario:  realiza un movimiento de registro: el expediente seleccionado se			*/
/* traslada a la tablas exp_histExpediente, asi como tambien el/los testigos asociados	*/
/* a ese expediente se mueven a una tabla de historicos												*/
/*******************************************************************************************************/
require('../Include/funciones.php');
require('../Include/Cfg.php');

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
/* Query para mover el registro de Exp_TestigoCaso a Exp_HistTestigoCaso*/
$StrSqlTestCaso="Insert into Exp_HistTestigocaso (idExpediente,idtestigo,fecBaja) Select idExpediente,idTestigo, curdate() ";
$StrSqlTestCaso=$StrSqlTestCaso ."From EXP_TestigoCaso Where idexpediente = ".$idExpediente;

/* Query para mover el registro de Exp_Testigo a Exp_HistTestig*/
$StrSqlTestigos="Insert into EXP_HistTestigos(idTestigo,tipoTestigo,ApyNom,nroDoc,nacionalidad,estaCivil, Domicilio,localidad, ";
$StrSqlTestigos=$StrSqlTestigos." codpostal,provincia,telParticular,telAdicional, fecNacimiento, email,fecBajaDia,fecUmod,usrBaja,usrUmod  )";
$StrSqlTestigos=$StrSqlTestigos." Select a.idTestigo,tipoTestigo,a.ApyNom,nroDoc,nacionalidad,estaCivil, a.Domicilio,a.localidad,a.codpostal,a.provincia,";
$StrSqlTestigos=$StrSqlTestigos." a.telParticular,a.telAdicional, a.fecNacimiento,a.email,now(),now(),idPersonal,idPersonal  From exp_testigos a, exp_testigocaso b, usr_Personal c ";
$StrSqlTestigos=$StrSqlTestigos." Where a.idTestigo  = b.idTestigo and idExpediente = ". $idExpediente."  and idUser='".$_SESSION['usuario']."'"; 

/* Query para mover el registro de Exp_Expediente a Exp_HistExpediente*/
$StrSqlExpediente="Insert into Exp_HistExpedientes(idExpediente,caratula,idCliente,SitCliente,idFuero,fecSuceso,relato,tipoProceso,fecBajaDia,fecUmod,usrBaja,usrUmod)";
$StrSqlExpediente=$StrSqlExpediente."Select idExpediente,caratula,idCliente,SitCliente,idFuero,fecSuceso,relato,tipoProceso,now(),now(),idPersonal,idPersonal";
$StrSqlExpediente=$StrSqlExpediente." From exp_expedientes, usr_personal  Where idExpediente = ".$idExpediente ." and idUser='".$_SESSION['usuario']."'"; 

//echo $StrSqlTestCaso ."<BR><BR>".$StrSqlTestigos."<BR><BR>".$StrSqlExpediente."<BR><BR>";

/* Query para Borrar registro de la tabla Exp_Testigos*/
$StrSqlDelTestigo="Delete From Exp_Testigos Where idTestigo =";
$StrSqlidTestigos="Select idTestigo From Exp_TestigoCaso Where idExpediente = ".$idExpediente; 

/* Query para Borrar registro de la tabla Exp_TestigoCaso*/
$StrSqlDelTestCaso="Delete From Exp_testigoCaso Where idExpediente = ".$idExpediente;

/* Query para borrar de la tabla Exp_Expedientes*/
$StrSqlDelExpediente="Delete From Exp_Expedientes Where idExpediente = ".$idExpediente; 

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 )
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);

	mysql_db_query($_SESSION['bddConnect'],$StrSqlTestCaso,$link);
	if( mysql_errno($link)!= 0 )
	{
		//$mensaje = "No se pudo Actualizar el historico de Expediente-Testigos. Error [".mysql_errno($link)."]:".mysql_error($link);
		$mensaje=$StrSqlTestCaso;
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],$StrSqlTestigos,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Actualizar el historico de Testigos. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],$StrSqlExpediente,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Actualizar el historico de  Expediente . Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}


	$resultado=mysql_db_query($_SESSION['bddConnect'],$StrSqlidTestigos,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Obtener los id de los testigos asociados a este expediente. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	while($rctTestigos=mysql_fetch_array($resultado))
	{
		$StrSqlDelTestigo = $StrSqlDelTestigo . $rctTestigos['idTestigo'];
		mysql_db_query($_SESSION['bddConnect'], $StrSqlDelTestigo,$link);
		if(mysql_errno($link)!=0)
		{
				$mensaje = "No se pudo Eliminar los testigos asociados al expediente . Error [".mysql_errno($link)."]:".mysql_error($link);
				$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
				$texto="Volver";
				mysql_db_query($_SESSION['bddConnect'],"rollback");
				mysql_close();
				header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
				exit;
		}
	}

	mysql_db_query($_SESSION['bddConnect'],$StrSqlDelTestCaso,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Eliminar  la relacion TestigoCaso. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],$StrSqlDelExpediente,$link);
	if( mysql_errno($link)!= 0 )
	{
		$mensaje = "No se pudo Eliminar el Expediente. Error [".mysql_errno($link)."]:".mysql_error($link);
		$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
		$texto="Volver";
		mysql_db_query($_SESSION['bddConnect'],"rollback");
		mysql_close();
		header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_db_query($_SESSION['bddConnect'],"Commit",$link);
	mysql_close($link);
	$mensaje="Se Elimino Correctamente el Expediente y sus datos relacionados" ;
	$pagina="http://".$SERVIDOR."/{$DIRWORK}/CasosExpedientes/accCasExp.php?accion=1";
	$texto="Inicio";
	logText($fileLog, $mensaje);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");			

?>