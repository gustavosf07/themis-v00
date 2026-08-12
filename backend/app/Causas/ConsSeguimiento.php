<?php 
/****************************************************************************************/
/* Pagina : consSeguimiento.php 														*/
/* Funcion: Consulta los Testigos por numero de Expediente								*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 14/11/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 					*/
/****************************************************************************************/
require('../Include/Cfg.php');
if(!isset($fileLog))
	include('../Include/funciones.php');
	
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

$StrSqlExped ="SELECT CAU_Causas.idCausa, EXP_Expedientes.nroExp,EXP_Expedientes.idExpediente,
		EXP_Expedientes.fecSuceso, EXP_Expedientes.fecAltaDia , EXP_Expedientes.relato ,     
	    EXP_Expedientes.caratula ,
		CLI_Clientes.ApyNom, CAU_Causas.etapaCausa,CAU_EtapasCausa.Descripcion as etapa,
		CLI_Clientes.fecNacimiento, CLI_Clientes.domicilio, CLI_Clientes.telParticular,
		CLI_Clientes.email,CLI_Clientes.idCliente,
		CAU_Fueros.Descripcion as Fuero ,CLI_SitCliente.descripcion as sitcliente,  
		CAU_TiposProceso.Descripcion as TipProceso,CAU_Causas.idFuero, 
		CAU_Causas.tipoProceso,CAU_Fueros.Descripcion as Fuero , CAU_Causas.Observacion,
		EXP_Expedientes.idCliente, CAU_Causas.idExpediente, 
		EXP_Expedientes.idExpediente, CAU_TiposProceso.Descripcion
		
		FROM CAU_Causas, CAU_Fueros, CAU_TiposProceso, CLI_Clientes,
		EXP_Expedientes, CLI_SitCliente,CAU_EtapasCausa  
		
		WHERE CAU_Causas.sitCliente= CLI_SitCliente.sitCliente AND
		CAU_Causas.idFuero=CAU_Fueros.idFuero AND 
		
	
		CAU_Causas.tipoProceso=CAU_TiposProceso.TipoProceso AND 
		CLI_Clientes.idCliente=EXP_Expedientes.idCliente AND 
		CAU_Causas.idExpediente= EXP_Expedientes.idExpediente AND 
		EXP_Expedientes.idExpediente= " .$idExpediente;


$StrSqlEsc= "SELECT EXP_Expedientes.nroExp,EXP_Expedientes.idExpediente,
		ESC_Escrito.fecAlta as feEsc,  ESC_Escrito.Observacion as obsEsc,
	    ESC_Escrito.titulo   
		FROM EXP_Expedientes, ESC_Escrito  
		WHERE ESC_Escrito.idExpediente=EXP_Expedientes.idExpediente AND 
		      EXP_Expedientes.idExpediente= " .$_POST['idExpediente'];

$StrSqlEvento= "SELECT EVE_Eventos.fecEvento, EVE_Eventos.horaEvento, 
			EVE_Eventos.descripcion as descEve,	EXP_Expedientes.idExpediente
		FROM EXP_Expedientes, CAU_Causas, EVE_Eventos  
		WHERE EVE_Eventos.idCausa=CAU_Causas.idCausa AND
		      CAU_Causas.idExpediente= EXP_Expedientes.idExpediente AND 
		      EXP_Expedientes.idExpediente= " .$_POST['idExpediente'];

$StrSqlConv="SELECT CAU_Convenios.fecAlta as fe, CAU_Convenios.Observacion as obs   
			FROM CAU_Convenios  
			WHERE idExpediente= " .$idExpediente;

	$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="accCausa.php?accion=4";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}

	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado1=mysql_db_query($_SESSION['bddConnect'], $StrSqlExped,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de Expediente" .mysql_errno($link) ." ". mysql_error($link);
		$pagina="accCausa.php?accion=4";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
             $rcsExpediente = mysql_fetch_assoc($resultado1);


 	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado0=mysql_db_query($_SESSION['bddConnect'], $StrSqlEsc ,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de Escrito " .mysql_errno($link) ." ". mysql_error($link);
		$pagina="accCausa.php?accion=4";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
			$rcEscrito = mysql_fetch_array($resultado0);
			$escrito= $rcsEscrito['idEscrito'];


	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado2=mysql_db_query($_SESSION['bddConnect'], $StrSqlEvento,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de Eventos" .mysql_errno($link) ." ". mysql_error($link);
		$pagina="accCausa.php?accion=4";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
   $rcsEvento = mysql_fetch_assoc($resultado2);

	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado3=mysql_db_query($_SESSION['bddConnect'], $StrSqlConv,$link);
	if (mysql_errno($link) != 0)
	{
		$mensaje="Error al ejecutar la consulta de Eventos" .mysql_errno($link) ." ". mysql_error($link);
		$pagina="accCausa.php?accion=4";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	  $rcsConv = mysql_fetch_assoc($resultado3);




	
?>

<html>
<head>
<title>Untitled Document</title>
	<link href="../Estilos/themis2.css" rel="stylesheet" type="text/css">
</head>
<body>
<p><img src="../Imagenes/ico42.jpg" width="43" height="39"> <font class="titulo"> 
  <?php  echo "Seguimiento de la Causa";
	if ($accion >= 0 )
			echo "<HR>"; 
?> </font> 

<table width="80%" border="0" cellspacing="1" cellpadding="1">
  <tr>
    <td width="15%"><font color="#006699" size="4" face="Times New Roman, Times, serif"><strong>Car&aacute;tula:</strong></font></td>
    <td width="85%"><font color="#0033FF"><strong><?php echo $rcsExpediente['caratula']; ?></strong></font></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>N&ordm;: <font color="#0033FF"><strong><?php echo $rcsExpediente['nroExp']; ?></strong></font > - Fecha de Suceso:<font color="#0033FF"><strong> <?php echo fcnSetFechas(1,$rcsExpediente['fecSuceso']);?> </strong></font>
    </td>
  </tr> 
  <tr>
    <td>&nbsp;</td>
    <td>Caracteristicas: <font color="#0033FF"><strong><?php echo $rcsExpediente['Fuero']; ?></strong></font > 
      - <?php echo $rcsExpediente['TipProceso']; ?> - <?php echo $rcsExpediente['etapa']; ?> 
    </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>Relato: <?php echo $rcsExpediente['relato']; ?></td>
  </tr>
</table>











<br>
<table width="80%" border="0" cellspacing="1" cellpadding="1">
  <tr> 
    <td width="15%"><font color="#006699" size="4" face="Times New Roman, Times, serif"><strong>Cliente:</strong></font></td>
    <td width="85%"><font color="#0033FF"><strong><?php echo $rcsExpediente['ApyNom']; ?></strong> </font>
      - <?php echo $rcsExpediente['sitcliente']; ?></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><?php echo $rcsExpediente['domicilio']; ?> </td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td>Email:<font color="#0033FF"><strong> <?php echo $rcsExpediente['email']; ?></strong></font > 
      - Tel: <?php echo $rcsExpediente['telParticular']; ?> </td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td>
     Fecha de Nacimiento: <?php echo $rcsExpediente['fecNacimiento']; ?>
    </td>
  </tr>
</table>
<BR>
<?php  if($rcsConv['obs']!= '') { ?>
<table width="80%" border="0" cellpadding="1" cellspacing="1">
  <tr> 
    <td width="15%"><font color="#006699" size="4" face="Times New Roman, Times, serif"><strong>Convenio:</strong></font></td>
    <td width="85%"><?php echo fcnSetFechas(1,strtoupper($rcsConv['fe'])); ?></td>
  </tr>
  <tr> 
    <td>&nbsp;</td>
    <td><font color="#000099"><strong><a href="file://<?php echo $rcsConv['obs']; ?>" target="_blank">Ver 
      Convenio</a></strong></font></td>
  </tr>
</table>
<?php  } ?>
<BR>
<table width="73%" border="0" cellpadding="1" cellspacing="1">
<tr> 
    <td width="15%"><font color="#006699" size="4" face="Times New Roman, Times, serif"><strong>Escritos:</strong></font></td>
    <td width="24%"> 
<div align="center"><font color="#006699" size="4"><strong>Fecha</strong></font></div></td>
    <td width="61%"> 
<div align="center"><font color="#006699" size="4"><strong>T&iacute;tulo</strong></font></div></td>
  </tr>
</table>

<table width="73%" border="0" cellpadding="1" cellspacing="1">
  <?php do { ?>
   <tr  bgcolor="#FFFFCC"  align="center" bordercolorlight="#99CCFF"> 
	<td width="15%" bgcolor="#FFFFFF"></td>   
    <td width="24%"> 
      <div align="center"><font color="#000000"><?php echo fcnSetFechas(1,strtoupper($rcEscrito['feEsc'])); ?>
        </font></div></td>                      
    <td width="61%"> 
      <div align="center"><font color="#000000"><a href="file://<?php echo $rcEscrito['obsEsc']; ?>" target="_blank"><strong><?php echo $rcEscrito['titulo']; ?></strong></a></font></div></td>
  </tr>
 
  <?php } while ($rcEscrito = mysql_fetch_assoc($resultado0)); ?>
</table>
<BR>
<table width="73%" border="0" cellpadding="1" cellspacing="1">
<tr> 
    <td width="15%"><font color="#006699" size="4" face="Times New Roman, Times, serif"><strong>Eventos:</strong></font></td>
    <td width="24%"> 
<div align="center"><font color="#006699" size="4"><strong>Fecha-Hora</strong></font></div></td>
    <td width="61%"> 
<div align="center"><font color="#006699" size="4"><strong>Descripci&oacute;n</strong></font></div></td>
  </tr>
</table>

<table width="73%" border="0" cellpadding="1" cellspacing="1">
  <?php do { ?>
   <tr bgcolor="#CCFFFF"  align="center" bordercolorlight="#99CCFF"> 
	<td width="15%" bgcolor="#FFFFFF"></td>   
    <td width="24%"> 
      <div align="center"><font color="#000000"><?php echo fcnSetFechas(1,strtoupper($rcsEvento['fecEvento'])); ?>  <?php echo $rcsEvento['horaEvento']; ?>
        </font></div></td>                      
    <td width="61%"> <div align="left"><?php echo $rcsEvento['descEve']; ?> </div>
      </td>
  </tr>
 
  <?php } while ($rcEvento = mysql_fetch_assoc($resultado2)); ?>
</table><BR>

  <?php  	  mysql_close($link); ?>
  <BR>
  <BR>
  <BR>
  <a href="accCausa.php?accion=4"><img src="../Imagenes/volver.gif" border="no"></a> 
</p>
</body>
</html>
