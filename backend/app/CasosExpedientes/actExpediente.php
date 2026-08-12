<?php 
/****************************************************************************************/
/* Pagina : actExpediente.php															*/
/* Funcion: Muestra los datos del expedientes seleccionado para actualizarlo			*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 29/07/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra la informacion del expediente y permite modificarlo				*/
/* 																						*/
/****************************************************************************************/
if(!isset($SERVIDOR))
{
	include('../Include/Cfg.php');
	$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
}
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

// echo "Actualizando expediente N°[". $idExpediente ."]";
$select="select idExpediente, a.nroExp nroExp,a.caratula caratula,ApyNom , a.idCliente idCliente,fecSuceso,relato";
$from=" From EXP_Expedientes a, Cli_CLientes b ";
$where=" Where a.idCliente= b.idCliente and idExpediente = ";

$StrSql = $select . $from .$where .$idExpediente;

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(mysql_errno($link)!= 0)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/".$DIRWORK ."/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		$rctExp=mysql_fetch_array($resultado);

		if(mysql_errno($link)!=0)
		{
			$mensaje="Error:(". mysql_errno($link)."):". mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			header("Location: http://" .$SERVIDOR ."/".$DIRWORK. "/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
			exit;
		}
		else
		{
        	$expediente=$rctExp['idExpediente'];
			$cliente=$rctExp['idCliente'];
			$caratula=$rctExp['caratula'];
			$apynom=$rctExp['ApyNom'];
			$fecSuceso=$rctExp['fecSuceso'];
			$relato=$rctExp['relato'];
			$idCliente=$rctExp['idCliente'];
			$nroExp=$rctExp['nroExp'];
		}
		mysql_close($link);
	}
?>
<HTML>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<BODY>
	<img src="../Imagenes/ico57.jpg" border="no"><font class="titulo">Actualizar Expediente</font><HR>
<BR>

<form action="updExpediente.php" method="post" name="frmExped">
  <table width="73%">
  	<TR class="filatipo1">
		<TD class="smallfonts">Carpeta Nro:</TD>
		<TD><input type="text" name="idExpediente" value="<?php  echo $idExpediente ?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
	</TR>
  	<TR class="filatipo2">
		<TD class="smallfonts">Expediente</TD>
		<TD><input type="text" name="nroExp" value="<?php  echo $nroExp ;?>"   size="20" maxlength="20" class="cuadrotexto"></TD>
	</TR>
    <tr class="filatipo1">
      <td class="smallfonts">Cliente</td>
      <td width="70%" class="filatipo1"> <?php  $flgUpdCboClientes=true;
						   include('../Include/CboClientes.php');
						?>
      </td>
  </tr>
  <tr class="filatipo2">
    <td class="smallfonts">Caratula</td>
	<td class="filaTipo2"><input type="text" name="caratula" value = "<?php  echo $caratula ; ?>" class="cuadrotexto" size="70" maxlength="80" > </td>
  </tr>
  <tr class="filatipo1">
    <td class="smallfonts">Fecha Suceso</td><td class="filatipo1"><input name="fecSuceso" type="text" size="10" maxlength="10" value="<?php  echo fcnSetFechas(1,$fecSuceso)?>" class="cuadrotexto" ></td>
  </tr>
  <tr class="filatipo2">
	    <td class="smallfonts">Relato</td><td><textarea name="relato" cols="50" rows="5" class="cuadrotexto" ><?php  echo $relato; ?></textarea></td>
  </tr>
</table>
<Center>
    <table width="37%"  >
      <tr>
        <td width="51%" align="center">
			<input name="btnUpdate" type="submit" value="Actualizar"></td>
      </tr>
</table>
</center>
</form>

<a href="accCasExp.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a>
</BODY>
</HTML>