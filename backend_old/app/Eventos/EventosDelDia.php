<?php 
/****************************************************************************************/
/* Pagina : eventosDelDia.php															*/
/* Funcion: Muestra los eventos que se hay creado para la fecha que se recibe como para	*/
/* 			metro																		*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 28/04/2003																	*/
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 								 											*/
/*											 											*/
/****************************************************************************************/
require('../include/funciones.php');
require('../Include/Cfg.php');

$fileLog=$FPATHLOG . $FNAMELOG. date('dmY',time()) . $FEXT_LOG;
session_start();

if(!isset($_SESSION['PHPSESSID']))
{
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


if(isset($_GET['dia']) && isset($_GET['mes']) && isset($_GET['anio']))
{
	$fecEvento=$_GET['anio']."-".$_GET['mes']."-".$_GET['dia'];
	$fecEvTitulo=date("d/m/Y",mktime(0,0,0,$_GET['mes'],$_GET['dia'],$_GET['anio']));
}
else
{
	$_SESSION['fecha']=time();
	if(isset($_SESSION['fecha']))
	{
		$fecEvento=date("Y",$_SESSION['fecha']) ."-".date("m",$_SESSION['fecha']) ."-".date("d",$_SESSION['fecha']) ;
		$fecEvTitulo=date("d/m/Y",$_SESSION['fecha']);
	}
	else
	{
		$fecEvento=date("Y-m-d",time());$fecEvTitulo=date("d/m/Y",time());
	}
}
	
	$link=mysql_connect($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if( !$link)
	{
		$mensaje="Error ({$StatConnl}): no se pudo conectar al sistema.";
		$mensaje=$mensaje . "Usuario o Password ingresados incorrectos";
		$texto="Volver";
		$pagina="javascript:history.back();";
		header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
		exit;
	}
	else
	{
		$StrSql="Select e.idEvento idEvento, 
		                e.idCausa idCausa, 
						e.Descripcion Descripcion, 
						e.FecEvento FecEvento, 
						e.HoraEvento HoraEvento, 
						e.idAlarma idAlarma, 
						e.cant_alarmas cant_alarmas,
						p.caratula caratula, 
						p.nroexp nroexp
		         From EVE_Eventos e, CAU_Causas c, EXP_Expedientes p				 
				 Where e.idCausa=c.idCausa
				 And c.idExpediente=p.idExpediente
				 And fecEvento = '".$fecEvento ."' order by HoraEvento";
		 mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql);
		if (mysql_errno($link) != 0)
		{
			$mensaje="Error(".mysql_errno($link)."):".mysql_error($link);
			$pagina="javascript:history.back();";
			$texto="Volver";
			include("../Include/MensajesERR.php");	
			exit;
		}
		else
		{
?>
			<HTML>
			<HEAD>
			<LINK REL="stylesheet" Type="text/css" HREF="../estilos/themis2.css">
			</HEAD>
			<BODY>
			<FONT Class="titulo">Eventos del día <?php  echo $fecEvTitulo; ?></FONT>
			<HR>
			<?php 
			if ( mysql_num_rows($resultado) != 0)
			{
			?>
				<TABLE width="90%">
				<TR Class="filaTipoHead">
				<TD ><FONT  Class="mediumFonts" >Evento</FONT></TD>
			   	<TD ><FONT  Class="mediumFonts" >Causa</FONT></TD>			
			   	<TD ><FONT  Class="mediumFonts" >Descripcion</FONT></TD>
				<TD ><FONT  Class="mediumFonts" >Fecha Evento</FONT></TD>
   				<TD ><FONT  Class="mediumFonts" >Hora Evento</FONT></TD>
  				<TD ><FONT  Class="mediumFonts" >Alarma</FONT></TD>
				</TR>
				<?php 
				$i=0;
				while($row=mysql_fetch_array($resultado))
				{
			   		if($i==0)
			   		{
						echo "<TR Class=\"filaTipo1\">";
						$i=1;
					}
				   	else
					{
			    	   	echo "<TR Class=\"filaTipo2\">"; 
						$i=0;
					}
					echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['idEvento']}</Center></FONT></TD>";
					echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['idCausa']}</Center></FONT></TD>";
				   	echo "<TD ><FONT  Class=\"SmallFonts\" >{$row['Descripcion']}</FONT></TD>";
		   			echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>". fcnSetFechas(1,$row['FecEvento']) ." </Center></FONT></TD>";
					echo "<TD ><FONT  Class=\"SmallFonts\" ><Center>{$row['HoraEvento']}</Center></FONT></TD>";
			   	 	if(($row['cant_alarmas'] == 0))
						 echo "<TD><FONT  Class=\"SmallFonts\" ><Center></Center></FONT></TD>";
		   			else					
					{
					  echo "<TD><FONT  Class=\"SmallFonts\" ><Center><a href=\"AlarmasDelDia.php?
					  													idEvento={$row['idEvento']}&												
																		descrip={$row['Descripcion']}&
																		idAlarma={$row['idAlarma']}&
																		fechaEvento={$row['FecEvento']}&
																		horaEvento={$row['HoraEvento']}&
																		caratula={$row['caratula']}&
																		nroexp={$row['nroexp']}
																		\" target=\"_self\"><img src=\"../Imagenes/clocks_006.gif\" border=\"NO\"></Center></FONT></TD>";
		    		}
		 	  		echo "</TR>";	
				 }
				?>
				</TABLE>
				<?php 
			}
			echo "<FONT class=\"mediumFonts\">Se registraron ". mysql_num_rows($resultado) ." eventos</FONT>";			
			mysql_close($link);
		}
	}
	$pagina=substr("$PHP_SELF",strlen("$PHP_SELF")-strlen("EventosDelDia.php"),strlen("EventosDelDia.php"));
	
	if(strcmp($pagina,"EventosDelDia.php"))
	{
?>
<Br>
<A href="../Menu/Menu.php" target="izq"><img src="../Imagenes/volverMenu.gif" width="89" height="11" border="no"></A> 
<?php 
	}
?>
</BODY>
</HTML>

