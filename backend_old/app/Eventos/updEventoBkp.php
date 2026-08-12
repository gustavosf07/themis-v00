<?php 
/****************************************************************************************/
/* Pagina : updEvento.php																*/
/* Funcion: Permite cambiar la informacion de un evento seleccionado 					*/
/* Relizado por: Gustavo San Felipe														*/
/* Fecha : 29/06/2003																	*/
/* Modificado Por: Veronica Galati														*/
/* Fecha: 17/10/2003 Modif: Se elimino en campo frecuencia.								*/	
/* Objetivo: Proyecto SGL - UNLM														*/
/* Comentario: 																			*/
/* 																						*/
/****************************************************************************************/

if(isset($FPATHLOG))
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

$lnk = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if (!lnk )
{
	$msglog="Error: no se pudo conectar al sistema.";
	$mensaje="Usuario o Password ingresados incorrectos";
	$pagina="javascript:history.back();";
	$texto="Volver";
	header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
	exit; 
}

	$StrSql="Select idEvento , idCausa, Descripcion , FecEvento , HoraEvento, idAlarma, cant_Alarmas, frec_Alarma from EVE_Eventos  where idEvento = ". $idEvento;
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$lnk);
	if (mysql_errno($lnk) == 0)
	{
		if ( mysql_num_rows($resultado) != 0)
		{
			$row=mysql_fetch_array($resultado);
			echo "<table>";
				echo  "<TR><TD class=\"colresaltada2\">Evento</TD><TD><input type='text' name='txtEvId' size=4 maxlength=4  value='{$row['idEvento']}' readonly=\"true\" class=\"cuadrotexto1\"></TD></TR>";
				echo  "<TR><TD class=\"colresaltada2\">Causa</TD><TD>" ;
				$causa=$row['idCausa'];
				$flgUpdCboCausa=1;
				include('../include/CboCausas.php');
				echo  "</TD></TR>";
				echo  "<TR><TD class=\"colresaltada2\">Fecha</TD><TD><input type='text' name='txtEvFecha' size=10 maxlength=10  value=". fcnSetFechas(1,$row['FecEvento']). " class=\"cuadroTexto\"></TD></TR>";
				echo  "<TR><TD class=\"colresaltada2\">Hora</TD><TD><input type='text' name='txtEvHora' size=8 maxlength=8 value='{$row['HoraEvento']}' class=\"cuadroTexto\" ></TD></TR>";
				echo  "<TR><TD class=\"colresaltada2\">Descripcion &nbsp;&nbsp;</TD><TD><textarea name=txtEvDescrip rows=4 cols=40 class=\"cuadroTexto\">". $row['Descripcion'] ." </textarea></TD></TR>";
				if(!empty($row['idAlarma'] ))
				{
					$StrSqlAl= "select a.idAlarma, fecha, hora, estado ,c.idDestinatario, apellido, nombres from EVE_alarmas a ,EVE_destinatAlarmas b , EVE_destinatarios c  where a.idAlarma = " .$row['idAlarma'] ." and  a.idAlarma = b.idAlarma and b.idDestinatario = c.idDestinatario" ;
					mysql_select_db ($_SESSION['bddConnect'], $lnk);
					$curAlarma=mysql_db_query($_SESSION['bddConnect'], $StrSqlAl,$lnk);
					if(mysql_errno() == 0)
					{
						if(mysql_num_rows($curAlarma)!= 0 )
						{
							$cAlarma=mysql_fetch_array($curAlarma);
							//echo  "<TR><TD class=\"colresaltada2\">Alarma      </TD><TD><input type='text' name='txtAlarma' size=4 maxlength=4 value='{$cAlarma['idAlarma']}' readonly=\"true\" class=\"cuadrotexto1\"></TD></TR>";
							echo  "<TR><TD class=\"colresaltada2\">Fecha Alarma</TD><TD><input type='text' name='txtAlFecha' size=10 maxlength=10 value=" . fcnSetFechas(1,$cAlarma['fecha']). " class=\"cuadrotexto\"></TD></TR>";
							echo  "<TR><TD class=\"colresaltada2\">Hora Alarma </TD><TD><input type='text' name='txtAlHora'  size=8 maxlength=8 value='{$cAlarma['hora']}' class=\"cuadrotexto\" ></TD></TR>";
							echo  "</table><table>";
							echo  "<TR><TD class=\"colresaltada2\">Alarma: </TD><TD><input type='text' name='txtAlfrec'  size=2 maxlength=2 value='{$row['cant_Alarmas']}'class=\"cuadrotexto\"></TD>";
							echo     " <TD class=\"colresaltada2\">veces, Cada </TD><TD><input type='text' name='txtAlfrec'  size=2 maxlength=2 value='{$row['frec_Alarma']}'class=\"cuadrotexto\"></TD><TD class=\"colresaltada2\"> minutos. </TD></TR>";
							echo  "</table><table>";
							//echo  "<TR><TD class=\"colresaltada2\">Estado   Alarma</TD><TD><input type='text' name='txtAlEsta'  size=2 maxlength=2 value='{$cAlarma['estado']}'class=\"cuadrotexto\"></TD></TR>";
							// echo  "<TR><TD class=\"colresaltada2\">Destinatario</TD><TD><input type='text' name='txtDestinatario' size=20 maxlength=20  value=\" {$cAlarma['apellido']} , {$cAlarma['nombres']}\" class=\"cuadrotexto\"></TD></TR>";
							echo  "<TR><TD class=\"colresaltada2\">Destinatario</TD><TD>";$flgDestin=1; include('./destinatarios.php'); "</TD></TR>";
						}
						else
							{
									$msglog="Pagina   :[{$PHP_SELF}]\n";
									$msglog=$msglog."Mensaje  :[No se pudo abrir el cursor con los datos de la alarma].";
									logText($fileLog,$msglog);
									$mensaje="No se pudo abrir el cursor con los datos de la alarma.";
									$pagina="javascript:history.back();";
									$texto="Volver";
									header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
									exit; 

							}
					}
					else
					{
						$msglog="Pagina   :[{$PHP_SELF}]\n";
						$msglog=$msglog."Error: no se pudo conectar al sistema.";
						logText($fileLog,$msglog);
						$mensaje="Error(".mysql_errno($lnk)."):". mysql_error($lnk) ;
						$pagina="javascript:history.back();";
						$texto="Volver";
						header("Location: http://".$SERVIDOR ."/{$DIRWORKS}/Include/MensajesERR.php?mensaje={$mensaje}&pagina={$pagina}&texto={$texto}");	
						exit; 
					}
				}
				else
				{
					echo "</table>";									
					include('./updEv_Alarma.php');
				}				
			echo "</table>";			
		}
	}
mysql_close($lnk);
?>
		
