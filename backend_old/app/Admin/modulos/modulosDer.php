<?php 
/****************************************************************************************/
/* Pagina : modulosDer.php															    */
/* Funcion: Administracion de Modulos - Derecha										    */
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
	if(!isset($idModulo))
		$idModulo=0;

	echo $idModulo;
/*
	$SqlMod="Select idModulo, nombre, pagPrincipal
			 From USR_Modulos
			 Where idModulo=".$idModulo;		 		

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if (mysql_errno() != 0 ) {
		$mensajes="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		echo $mensajes;
		include("../Include/MensajesErr.php");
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
				include("../Include/MensajesErr.php");
				exit;
		}
	
		if($rst=mysql_fetch_array($resultado)) {	
			$nombreMod = $rst['nombre'];
			$paginaMod = $rst['rstpagPrincipal'];		
		}
		else {
			$idModulo="";
			$nombreMod="";
			$paginaMod="";
		}
		
	}
	*/
?>


<html>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<FORM name="frmModulos" action="delModulo.php" method="post">
<?php  echo $idModulo; ?>
	<TABLE>
		<TR><TD>
			<B><fieldset><legend>Modulo</legend>
			<TABLE>
	   		 <TR>
    	    	<TD class="filaTipo4">Identificador:</TD>
	    	     <TD><INPUT  name=idMod type= "text" size=2 maxlength="2" value="<?php  echo $idModulo; ?>"> </INPUT>  </TD></TR>   
	   		 <TR>
    	    	<TD class="filaTipo3">Nombre:</TD>
	    	     <TD><INPUT  name=nuevoMod type= "text" size=25 maxlength="25" value="<?php  echo $nombreMod; ?>"> </TD></TR>   
	   		 <TR>
    	    	<TD class="filaTipo4">Pagina Principal:</TD>
	    	     <TD><INPUT  name=nuevoMod type= "text" size=30 maxlength="30" value="<?php  echo $paginaMod; ?>"></TD></TR>   
			</TABLE>
			</fieldset></B>
		</TD></TR>
		</TABLE>		
</FORM>
</body>
</html>