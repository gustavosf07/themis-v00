<?php 
/****************************************************************************************/
/* Pagina : DUlistar.php															*/
/* Funcion: opcion para buscar segun la categoria de  tipo de datos utiles cargados								*/
/* Relizado por: Roxana Maturo														*/
/* Fecha : 10/08/03																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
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
	
<link href="../Estilos/INFJUR.CSS" rel="stylesheet" type="text/css">
</head>
<body>
<img src="../Imagenes/ico70.jpg" width="36" height="39" border="no"> <font class="titulo1"> Listar
</font> 
<?php 
	if(!isset($opcionBusq))
	{
?>
<form action="DUlistar.php?titulo=<?php  echo $titulo ;?>" method="post">
		
  <table>
    <TR>
      <TD width="83"><font color="#000099" size="4"><strong>Listar por:</strong></font></TD> 
      <TD width="22"></TD> 
      <TD width="160"></TD> 
</TR>
	<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="1"></TD>
      <TD bgcolor="#FFCC99"> <img src="../Imagenes/afjp.gif"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFFFCC"><input type="radio" name="opcionBusq" value="2"></TD>
      <TD bgcolor="#FFFFCC"> <img src="../Imagenes/ART.gif"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFCC99" ><input type="radio" name="opcionBusq" value="3"></TD>
      <TD bgcolor="#FFCC99"><img src="../Imagenes/entidadFciera.gif"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFFFCC"><input type="radio" name="opcionBusq" value="4"></TD>
      <TD bgcolor="#FFFFCC"><img src="../Imagenes/defensorias.gif" width="90" height="20"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="5"></TD>
	<TD bgcolor="#FFCC99"><img src="../Imagenes/Fiscalias.gif" width="80" height="20"></TD>
	</TR>
	<TR><TD></TD><TD bgcolor="#FFFFCC"><input type="radio" name="opcionBusq" value="6"></TD>
      <TD bgcolor="#FFFFCC"><img src="../Imagenes/juzgados.gif"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="7"></td>
      <td bgcolor="#FFCC99"><img src="../Imagenes/policia.gif"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFFFCC"><input type="radio" name="opcionBusq" value="8"></td>
      <td bgcolor="#FFFFCC"><img src="../Imagenes/tarjetaCredito.gif"></TD>
    </TR>		
 <TR><TD></TD><TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="9"></td>
      <td bgcolor="#FFCC99"><img src="../Imagenes/seguros.gif"></TD>
    </TR>
	<TR><TD></TD><TD bgcolor="#FFFFCC"><input type="radio" name="opcionBusq" value="10"></td>
      <td bgcolor="#FFFFCC"><img src="../Imagenes/varios.gif"></TD>
    </TR>
	
  </table>
  
  <table align="center">
  	<TR>
      <TD><input type="submit" name="cmdTipoCons" value="Consultar"></TD>
	</TR>
  </table>
  
</form>
<?php 
	}
	else
	{
		switch($opcionBusq)
		{
			case 1 : include('lstAFJP.php');break;
			case 2 : include('lstART.php');break;
			case 3 : include('lstEntidadFciera.php');break;
			case 4 : include('lstDefensorias.php');break;
			case 5 : include('lstFiscalia.php');break;
			case 6 : include('lstJuzgados.php');break;
			case 7 : include('lstPolicia.php');break;
			case 8 : include('lstTjCr.php');break;									
			case 9 : include('lstSeguros.php');break;
			case 10 : include('lstVarios.php');break;			
									
							
			
									
		}
	}
?>

</body>
</html>