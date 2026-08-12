<?php
require('../Include/Cfg.php');
$filelog=$FPATHLOG . $FNAMELOG . $FEXT_LOG;
/************************************************************************************************/
/*Nota : Como este archivo esta incluido dentro de otro que incluyo a funciones.php				*/
/*		no es necesario que lo vuelva a incluir y las variables incluidas en funcioens.php		*/
/*		tambien son visibles desde aca, por lo cual , por elo puedo armar el nombre del archivo	*/
/*		de logs directamente.																	*/
/************************************************************************************************/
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

switch($flag)
{
	case 1: { 	$nombredia="evDia";
		   	  	$nombremes="evMes";
			  	$nombreanio="evAnio";
			  	break;
			 }
	case 2:{ 	$nombredia="cliDia";
			 	$nombremes="cliMes";
			 	$nombreanio="cliAnio";
			 	break;
			}
	case 3:	{	$nombredia="alDia";
				$nombremes="alMes";
				$nombreanio="alAnio";
				break;
			}
	case 4:{ 	$nombredia="expSucesoDia";
			 	$nombremes="expSucesoMes";
			 	$nombreanio="expSucesoAnio";
			 	break;
			}
	case 5:{ 	$nombredia="DiaDesde";
			 	$nombremes="MesDesde";
			 	$nombreanio="AnioDesde";
			 	break;
			}
	case 6:{ 	$nombredia="DiaHasta";
			 	$nombremes="MesHasta";
			 	$nombreanio="AnioHasta";
			 	break;
			}
}

$fecha=getdate();
$anio=$fecha['year'];
$mes=$fecha['mon'];

	echo "<TABLE>";
	echo "<TR><TD>";
	echo "<SELECT name={$nombredia} class=\"cuadroTexto\">";
        echo "<OPTION value=\"null\"></OPTION>";
	for($i=1;$i<32;$i+=1)
	{
		if($i<10)
		{
		  if ($i == $SelDiaAlarma)
			  echo "<Option value=".$i." SELECTED>0".$i."</OPTION>"; 
		  else
		  	  echo "<Option value=".$i." >0".$i."</OPTION>"; 
		}
		else
		{
		  if ($i == $SelDiaAlarma)
			  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
		  else
			  echo "<Option value=".$i.">".$i."</OPTION>"; 
		}
	}
	echo "</SELECT>";
	echo "</TD><TD>";
	echo "<SELECT name={$nombremes} class=\"cuadroTexto\">";
        echo "<OPTION value=\"null\"></OPTION>";
	for($i=1;$i<13;$i+=1)
	{
		if($i<10)
		{
		  if ($i == $SelMesAlarma)
			  echo "<Option value=".$i." SELECTED>0".$i."</OPTION>"; 
		  else
  			  echo "<Option value=".$i.">0".$i."</OPTION>"; 
		}
		else
		{
		  if ($i == $SelMesAlarma)
			  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
		  else
			  echo "<Option value=".$i.">".$i."</OPTION>"; 
		}
	}
	echo "</SELECT>";
	echo "</TD><TD>";	
	echo "<SELECT name={$nombreanio} class=\"cuadroTexto\">";
        echo "<OPTION value=\"null\"></OPTION>";
	
	switch($flag)	
	{
		case 1:	for($i=$anio;$i<$anio+10;$i+=1)
				{
					if( $i == $SelAnioAlarma)					
						  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
					else
						  echo "<Option value=".$i.">".$i."</OPTION>"; 
				}; break; 

		case 2:  for($i=$anio-60;$i<=$anio;$i+=1)
				{
				if( $i == $SelAnioAlarma)
					  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
				else
					  echo "<Option value=".$i.">".$i."</OPTION>"; 					  
				}; break ;
				
		case 3: for($i=$anio;$i<$anio+10;$i+=1)
				{
				if( $i == $SelAnioAlarma)
					  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
				else
					  echo "<Option value=".$i.">".$i."</OPTION>"; 					  
				}; break ; 
				
		case 4:	for($i=$anio-10;$i<=$anio;$i+=1)
				{
				if( $i == $SelAnioAlarma)
				  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
				else
  				  echo "<Option value=".$i.">".$i."</OPTION>"; 
				}; break ; 

		case 5:	for($i=$anio-10;$i<=$anio;$i+=1)
				{
				if( $i == $SelAnioAlarma)
					  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
				else
				  	  echo "<Option value=".$i.">".$i."</OPTION>"; 
				};break;

		case 6:	for($i=$anio-10;$i<=$anio;$i+=1)
				{
					if( $i == $SelAnioAlarma)					
						  echo "<Option value=".$i." SELECTED>".$i."</OPTION>"; 
					else
						  echo "<Option value=".$i.">".$i."</OPTION>"; 
				};break;
	}
	echo "</SELECT>";
	echo "</TD></TR>";
	echo "</TABLE>";
?>