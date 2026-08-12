<?php 
require('../include/funciones.php');
require('../Include/Cfg.php');
$filelog=$FPATHLOG . $FNAMELOG . $FEXT_LOG;

session_start();

if(!isset($_SESSION['PHPSESSID']))
{
	logText($filelog,"\nIntento de acceso al sitio\n");
	logText($filelog,"****************************\n");
	logText($filelog ,"Fecha :[" . date('d/m/Y',time())."]\n");
	logText($filelog ,"Hora  :[" . date('H:i',time())."]\n");
	logText($filelog ,"Accion:Intento de acceso incorrecto a la pagina \n");	
	header("location: http://localhost/{$DIRWORK}/Error/noLog.php");
	exit;
}
?>
<html>
<head>
	<title>Contenido del Menu</title>
	<link href="../Estilos/themis1.css" rel="stylesheet" type="text/css">
</head>

<body onLoad="parent.der.location.href='../Eventos/EventosDelDia.php' ;return true;">
Menu Principal<BR>
<HR>
<Table>
<?php 

getIdUser($_SESSION['host'],$_SESSION['bddConnect'],$_SESSION['usuario'],$_SESSION['password'],$idusuario);

// Obtengo el perfil del usuario
$SqlPerf="Select p.idModulo idModulo,
				 m.nombre nombre,
				 m.pagPrincipal pagPrincipal
          From USR_Perfil p, USR_Personal u, USR_Modulos m
		  Where p.tipoPersonal=u.tipoPersonal
		  And   p.idModulo=m.idModulo
		  And   u.idPersonal=".$idusuario;

$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if(!$link) {
	$mensaje="Error: No se pudo establecer la conexion a la base de datos";
	$pagina="javascript:history.back();";
	$texto="Volver";
	logText($fileLog,$mensaje);
	header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensaje}&pagina={$pagina}&texto={$texto}");
	exit;
}
else {
	mysql_select_db ($_SESSION['bddConnect'], $link);
	$resultado=mysql_db_query($_SESSION['bddConnect'], $SqlPerf, $link);
	echo mysql_error($link);
	if (mysql_errno($link) == 0) {
			$iNombre="n1";
			$i = 1;
			while($rcs = mysql_fetch_array($resultado)) {
				echo "<tr><td><img src=\"../Imagenes/VINE180.GIF\"></td><td><a name=\"".$iNombre."\" href=../".$rcs['pagPrincipal']." target=\"izq\"><Font Class=\"smallfonts\"> ". $rcs['nombre'] ." </Font></a><br></td></tr>";
				$i = $i +1;
				$iNombre="n".$i;
			}
	
	}
	 mysql_close($link);
}
?>

<!--
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="01" href="../Clientes/Clientes.htm" target="izq"><Font Class="smallfonts">Clientes</Font></a><br></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="02" href="../CasosExpedientes/CasosExpedientes.htm" target="izq"><Font Class="smallfonts">Expedientes</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td>
<td><a name="03" href="../Causas/Causas.htm" target="izq"><Font Class="smallfonts">Causas</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="04" href="../CtasCorrientes/ctasctes.htm" target="izq"><Font Class="smallfonts">Cuentas Corrientes</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="05" href="../Convenios/convenios.htm" target="izq"><Font Class="smallfonts">Convenios</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="06" href="../DatosUtiles/DatosUtiles.htm"><Font Class="smallfonts">Datos Utiles</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="07" href="../Escritos/Escritos.htm" target="izq"><Font Class="smallfonts">Escritos</Font></a></td>  </tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="08" href="../Jurisprudencia/Jurisprudencia.htm" target="izq"><Font Class="smallfonts">Jurisprudencia</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="09" href="../Agenda/AgendaOpc.htm" target="izq"><Font Class="smallfonts">Agenda</Font></a></td>  </tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="10" href="../Ayuda/Ayuda.htm" target="izq"><Font Class="smallfonts">Ayuda</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="11" href="../Salir/Salir.php" target="_top"><Font Class="smallfonts">Salir</Font></a></td></tr>
-->

<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="10" href="../Ayuda/Ayuda.htm" target="izq"><Font Class="smallfonts">Ayuda</Font></a></td></tr>
<tr><td><img src="../Imagenes/VINE180.GIF"></td><td><a name="11" href="../Salir/Salir.php" target="_top"><Font Class="smallfonts">Salir</Font></a></td>  </tr>  
</table>
</TABLE>
<br>
<br>
<br></p>
</body>
</html>
