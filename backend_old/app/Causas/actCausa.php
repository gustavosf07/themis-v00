<?php 
/****************************************************************************************/
/* Pagina : actCausa.php															*/
/* Funcion: Muestra los datos de la causa  seleccionado para actualizarlo			*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 05/10/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: Muestra la informacion de la causa y permite modificarla				*/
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
	//echo $filelog;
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

// echo "Actualizando causa N°[". $idCausa ."]"; 
$select="SELECT  a.idCausa, b.nroExp, c.ApyNom, c.idCliente ,a.etapaCausa, a.Observacion, d.Descripcion as Fuero , d.idFuero, f.Descripcion as sitcliente, f.SitCliente, e.Descripcion as TipoProceso, e.TipoProceso, a.Observacion";
$from=" FROM Cau_Causas a, Exp_Expedientes b, Cli_Clientes c,Cau_Fueros d, Cau_TiposProceso e , Cli_SitCliente f  ";
$where=" WHERE a.idExpediente = b.idExpediente and b.idcliente=c.idcliente and a.tipoProceso = e.tipoProceso and a.sitCliente = f.sitCliente";
$where = $where ." and a.idFuero = d.idFuero and a.idCausa = " ; 
$StrSql = $select . $from .$where .$idCausa; 
logText($fileLog,$StrSql);

	$link = mysql_connect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(mysql_errno($link)!= 0)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		include("../Include/MensajesErr.php");
		exit;
	}
	
		// mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado = mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		$rcsCausa = mysql_fetch_array($resultado);
		if(mysql_errno($link)!=0)
		{
			$mensaje="Error:(". mysql_errno($link)."):". mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			logText($fileLog,$mensaje);
			include("../Include/MensajesErr.php");
			exit;
		}
		else
		{
			$causa=$rcsCausa['idCausa'];
			$nroExp =  $rcsCausa['nroExp'];
			$ApyNom = $rcsCausa['ApyNom'];
			$cliente = $rcsCausa['idCliente'];
			$sitCliente=$rcsCausa['SitCliente'];
			$idFuero=$rcsCausa['idFuero'];
			$observacion=$rcsCausa['Observacion'];
			$tipProceso=$rcsCausa['TipoProceso'];
			$etapaCausa=$rcsCausa['etapaCausa'];
		}
		mysql_close($link);

?>
<HTML>
<head>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<BODY>
	<img src="../Imagenes/ico57.jpg" border="no"><font class="titulo">Actualizar Causa</font><HR>
<BR>
<form action="updCausa.php" method="post" name="frmCausa">
  <table width="82%" border="0">
    <TR>
		
      <TD width="32%" class="filatipo1">Causa Nro:</TD>
		<TD><input type="text" name="idCausa" value="<?php  echo $idCausa ?>"  readonly="true" size="4" maxlength="4" class="filatipohead"></TD>
	</TR>
  	<TR>
		<TD class="filatipo2">Expediente:</TD>
		<TD><input type="text" name="nroExp" value="<?php  echo $nroExp ;?>"  readonly="true" size="20" maxlength="20" class="filatipohead"></TD>
	</TR>
    <tr > 
      <td  class="filatipo1">Apellido y Nombres:</td>
      <td width="68%"> 
        <?php  $flgUpdCboClientes = true;
//		   include('../Include/CboClientes.php');
//						echo $ApyNom; ?>
        <font color="#0033CC" size="3"><strong><?php  echo $ApyNom; ?></strong></font> </td>
  </tr>
  <tr > 
    <td  class="filatipo2">Situacion:</td>
	  <td width="68%" > 
        <?php  include('../Include/CboSitCliente.php'); ?>
   </td>
  </tr>
  <tr> 
    <td  class="filatipo1">Fuero:</td><td ><?php  include('../Include/CboFueros.php'); ?></td>
  </tr>
  <tr > 
    <td  class="filatipo2">Tipo Proceso:</td><td ><?php   include('../Include/CboTipoProc.php');?></td>
  </tr>
  <tr > 
    <td class="filatipo1">Observacion:</td><td><textarea name="Observacion" cols="50" rows="5"><?php  echo $observacion; ?></textarea></td>
  </tr>
</table>
<Center>
    <table width="37%"  >
      <tr> 
        <td width="51%" align="center"> 
			<input name="btnUpdate" type="submit" value="Actualizar"></td>
        <td width="49%" align="center"> 
          	<input name="btnCancelar" type="reset" value="Cancelar"></td>
  </tr>
</table>
</center>
</form>

<a href="accCausa.php?accion=1"><img src="../Imagenes/volver.gif" border="no"></a> 
</BODY>
</HTML>