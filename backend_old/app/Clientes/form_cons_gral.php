<?php 
/**************************************************************************/
/* Modulo : formConsGral.php																																			*/
/* Funcion: Formulario para Busqueda si es un cliente determinado o si esta en una caterg												*/
/* Relizado por: Roxana Maturo																																*/
/* Fecha :29/07/03																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: 																		*/									
/**************************************************************************/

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
</font> <br>
<?php 
	if(!isset($opcionBusq))
	{
?>
<form action="form_cons_gral.php?titulo=<?php  echo $titulo ;?>" method="post">
		
  <table>
    <TR> 
      <TD width="153" class="texto"><strong><font color="#000099" size="4" face="Georgia, Times New Roman, Times, serif"><em>Seleccione 
        por:</em></font></strong></TD>
      <TD width="30"></TD>
      <TD width="110"></TD>
    </TR>
    <TR>
      <TD></TD>
      <TD bgcolor="#FFCC99"><input type="radio" name="opcionBusq" value="1"></TD>
      <TD bgcolor="#FFCC99"> <img src="../Imagenes/Cliente_por.gif" alt="Cliente" width="110" height="30"></TD>
    </TR>
    <TR>
      <TD></TD>
      <TD bgcolor="#FFFFCC"><input type="radio" name="opcionBusq" value="2"></TD>
      <TD bgcolor="#FFFFCC"> <img src="../Imagenes/Oponente_por.gif" alt="Oponente" width="110" height="30"></TD>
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
			case 1 : include('ClienteCateg.php');break;
			case 2 : include('OponenteCateg.php');break;
			//case 3 : include('../codigos/lstRelacion.php');break;
		}
	}
?>


<br><br><br><br>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/BANNER.JPG"> 
<DIV align=center> <A href="formAddCliente.php"><font color="#66CCFF" >Agregar 
          Persona Fisica</font></A>&nbsp; |&nbsp;&nbsp; <A href="formAddPersJurid.php"><font color="#66CCFF" >Agregar 
          Persona Juridica </font></A>&nbsp; </DIV>
	 </TD></TR></TBODY></TABLE>
<a href="../Menu/Menu.php" target="izq" >Volver al Inicio del Sistema</a> 
</body>
</html>
