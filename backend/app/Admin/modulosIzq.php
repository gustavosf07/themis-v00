<?php 
/****************************************************************************************/
/* Pagina : modulosIzq.php																    */
/* Funcion: Administracion de Modulos - Modulos												    */
/* Relizado por: Veronica Galati														*/
/* Fecha : 28/10/03																		*/
/* Objetivo: Proyecto Themis - UNLM														*/
/* Comentario:  																		*/
/* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}

if(!isset($fileLog))
	include('../Include/funciones.php');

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
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php  
$SqlMod="Select idModulo, nombre, pagPrincipal
		 From USR_Modulos";
		 
		 
$StrUpd="Insert into CAU_Convenios (idExpediente, fecAlta, usrAlta)
         values(". $expediente." , ". " sysdate() ," . $idusuario .")";	

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 ) {
		$mensajes="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		echo $mensajes;
		//header("location: http://" .$SERVIDOR ."/".$DIRWORK."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else {
		mysql_db_query($_SESSION['bddConnect'],"set autocommit=0",$link);
		$resultado=mysql_db_query($_SESSION['bddConnect'],$SqlMod,$link);		
		if( mysql_errno($link)!= 0 ) {
				$mensaje = "No se Leer la tabla Modulos. Error [".mysql_errno($link)."]:".mysql_error($link);
				echo $mensaje;
				$pagina="Javascript:history.back();";
				$texto="Volver";
				mysql_db_query($_SESSION['bddConnect'],"rollback");
				mysql_close();
//				header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
				exit;
		}
?>
	<TABLE>
	<TR><TD>
	<strong>Modulos Actuales</strong>
	</TR></TD>
	<TR><TD>
	<select name="Modulos" size="10" >
				
<?php 
		while($rst=mysql_fetch_array($resultado)) {	
?>
			<option><?php  echo $rst['nombre']; ?> </option>
<?php 
		}
	}
?>
		</select>		
		</TR>
		</TABLE>

		</B>

</body>
</html>