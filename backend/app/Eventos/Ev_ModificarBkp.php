<?php 
/****************************************************************************************/
/* Pagina : Ev_Modificar.php															*/
/* Funcion: Realiza la modificacion fisica del evento en la base de datos 			    */
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 08/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Recibe parametros desde EventosModificar, que a su vez los carga de 		*/
/* 			   updEventos 																*/
/****************************************************************************************/

require('../Include/Cfg.php');
require('../Include/funciones.php');
require('../Include/funcionesBdd.php');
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
	$pagina="http://{$SERVIDOR}/{$DIRWORKS}/index.htm";	
	$texto="Ir a login";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}


/* Si el evento no tiene alarma asociada y  */ 
if(isset($flgNewAlarma))
{
	/* Obtengo el ultimo numero de alarma */
	$param=2;
	logText($filelog,"Accion :[Buscando id secuencial de nro alarma en tabla parametros]\n");
	getParametros($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$param,$valorNum,$valorStr);
	$nroAlarma=$valorNum;
	$nroAlarma++;

	/*  armo la cadena sql para actualizar el numero de alarma en la tabla de parametros */
	$StrSqlUpdAlarma="update parametros set valorNum=".$nroAlarma.",valorStr='{$nroAlarma}' where idParametro = ".$param;

	/* Armo la cadena con el query para insertar la nueva Alarma */ 
	$fechAlarma=$_POST["alAnio"]."-".$_POST["alMes"]."-".$_POST["alDia"];
	$horaAlarma=$_POST["alHora"].":".$_POST["alMinuto"];
	$frecAlarma=$_POST["frecuencia"];
	$sinoAlarma=$_POST["alarma"];
	$StrSqlInsAlarma="insert into EVE_alarmas values(".$nroAlarma.",'".$fechAlarma."','".$horaAlarma."',".$frecAlarma.", 'AC' )";
	
	/* armo la query para asociar el destinatario con la alarma */ 
	$StrSqlInsDestinatario="insert into eve_destinatAlarmas values (" . $nroAlarma."," .$destinatario .")"; 
}

/* armo la cadena para actualizar la tabla eventos */ 
$evComando="Update EVE_Eventos set " ;
$evValores="descripcion = '". $_POST['txtEvDescrip']."' , ";
$evValores=$evValores ."fecEvento = '" . fcnSetFechas(2,$_POST['txtEvFecha']) ."', ";
$evValores=$evValores ."horaEvento= '" . $_POST['txtEvHora']."', ";
$evValores=$evValores ."idCausa= ". $_POST['idCausa'].", ";

/* Si el evento seleccionado tiene alarma y se modifican los datos de esta, entra en este */
if(isset($_POST['txtAlarma']))
{
	$evValores=$evValores ."idAlarma=" .$_POST['txtAlarma'].", ";
	$alComando="update EVE_Alarmas set ";
	$alValores="fecha= '".fcnSetFechas(2,$_POST['txtAlFecha'])."' , " ; 
	$alValores=$alValores."hora= '".$_POST['txtAlHora']."', " ; 
	$alValores=$alValores."frecuencia=".$_POST['txtAlfrec']." ," ; 
	$alValores=$alValores."estado= '".$_POST['txtAlEsta']."' "; 
	$alCondicion="where idAlarma = " .$_POST['txtAlarma'];
	$StrSqlUpdAlarma=$alComando . $alValores .$alCondicion ; 
	/* armo la query para actualizar el destinatario de la alarma */ 
	$StrSqlUpdDestinatario="update eve_destinatAlarmas set iddestinatario = " .$destinatario ." where idAlarma=" . $_POST['txtAlarma']; 
}

/* Si se va a agregar una alarma nueva al evento, entonces entra en este if */ 	
if(isset($flgNewAlarma))
	$evValores=$evValores ."idAlarma=" . $nroAlarma .",";

/*Continuo armando el query para actulizar el evento */ 	
$evValores=$evValores ."fecUmod= sysdate() , ";
$usrUmod = $_SESSION['usuario'];
getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$usrUmod);
$evValores=$evValores ."usrUmod='". $usrUmod ."' ";
$evCondicion="where idEvento = ".$_POST['txtEvId'];
$StrSqlUpdEvento=$evComando .$evValores . $evCondicion ;

if(isset($flgNewAlarma))
{
	if (isset($_POST['txtAlarma']))
		$fec=fcnTestFechas( fcnSetFechas(2,$_POST['txtEvFecha']),fcnSetFechas(2,$_POST['txtAlFecha']),$_POST['txtEvHora'],$horaAlarma );
	else
		$fec=fcnTestFechas( fcnSetFechas(2,$_POST['txtEvFecha']),$fechAlarma,$_POST['txtEvHora'],$horaAlarma );

	if($fec!=0)
	{
		$mensaje="Actualización del Evento: La fecha evento es mayor a fecha alarma";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
}

$conn = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if (!$conn)
{
	$mensaje="Error: no se pudo establecer la conexion a la base de datos";
	$pagina="javascript:history.back();";	
	$texto="Volver";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit;
}

mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$conn);

/*  Si se agrega una alarma nueva a este evento , entonces debe ejecutar las siguientes  querys */ 
if(isset($flgNewAlarma))
{
	// echo $StrSqlUpdAlarma . "<BR>";
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlUpdAlarma,$conn);
	if (mysql_errno($conn) != 0)
	{
		$mensaje="Error(".mysql_errno($conn)."): No se pudo actualizar la alarma";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		mysql_query("rollback",$conn);
		mysql_close($conn);
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
	// echo $StrSqlInsAlarma ."<BR>";
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlInsAlarma,$conn);
	if (mysql_errno($conn) != 0)
	{
		$mensaje="Error(".mysql_errno($conn)."):No se pudo insertar la alarma";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		mysql_query("rollback",$conn);
		mysql_close($conn);
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
	// echo $StrSqlInsDestinatario ."<BR>";
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlInsDestinatario,$conn);
	if (mysql_errno($conn) != 0)
	{
		$mensaje="Error(".mysql_errno($conn)."):No se pudo insertar el destinatario de la alarma";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		mysql_query("rollback",$conn);
		mysql_close($conn);
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
}

/* Si el evento tiene alarma y se modificaron los valores, entonces ejecuta la siguiente query */ 
if(isset($_POST['txtAlarma']))
{
	// echo $StrSqlUpdAlarma ."<BR>";
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlUpdAlarma,$conn);
	if (mysql_errno($conn) != 0)
	{
		$mensaje="Error(".mysql_errno($conn)."):No se pudo actualizar la alarma";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		mysql_query("rollback",$conn);
		mysql_close($conn);
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
	
	//echo $StrSqlUpdDestinatario ."<BR>"; 
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlUpdDestinatario,$conn);
	if (mysql_errno($conn) != 0)
	{
		$mensaje="Error(".mysql_errno($conn)."):No se pudo actualizar  el destinatario de la alarma";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		mysql_query("rollback",$conn);
		mysql_close($conn);
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
	
}
/* Finalmente ejecuta la query de actualizacion del evento */ 
	// echo $StrSqlUpdEvento ."<BR>"; 
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSqlUpdEvento,$conn);
	if (mysql_errno($conn) != 0)
	{
		$mensaje="Error(".mysql_errno($conn)."):No se pudo actualizar el evento";
		$pagina="javascript:history.back();";	
		$texto="Volver";
		mysql_query("rollback",$conn);
		mysql_close($conn);
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
	$mensaje="Se dio de alta correctamente el evento";
	$pagina="javascript:history.back();";
	$texto="Volver";
	logText($fileLog, "Final :[{$mensaje}]\n");
	$resultado=mysql_query("commit",$conn);
	mysql_close($conn);
 	header("Location: http://" .$SERVIDOR ."/{$DIRWORKS}/Include/MensajesOk.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");

?>