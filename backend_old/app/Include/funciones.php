<?php 
/************************************************************************************************/
/* Pagina	: funciones.php									*/
/* Funcion	: Busca en la tabla de parametros y devuelve los valores nuemrico u string 	*/ 
/*		  correspondientes al parametro recibido					*/
/* Realizado por: Gustavo San Felipe								*/
/* Proyecto	: Themis-Unlm									*/
/* Fecha 	: 01/06/2003									*/
/************************************************************************************************/

function getParametros($host,$bddConnect,$usuario,$password,$param,&$valorNum)
{
	$link = mysql_connect ($host, $usuario, $password);
	if (mysql_errno() != 0 )
	{
		$val=mysql_errno();
		$mensaje="Error ({$val}): no se pudo conectar al sistema.<BR>";
		$mensaje=$mensaje . "Usuario o Password ingresados incorrectos";
	}
	else
	{
		$StrSql="Select valorNum from parametros where idParametro={$param}";
		mysql_select_db ($bddConnect, $link);
		$resultado=mysql_db_query($bddConnect, $StrSql);

		if (mysql_errno != 0)
		{
			echo "Error [".mysql_errno()."]:".mysql_error()."<BR>";
			mysql_close();
			exit;
		}

		if ( mysql_num_rows($resultado) == 0)
		{
			echo "Valores no encontrados para el parametro {$param}<BR>";
			$valorNum = mysql_num_rows($resultado);
			mysql_close($link);
			exit;
		}
		else
		{
			$row=mysql_fetch_array($resultado);
			$valorNum = $row['valorNum'];
		}
	}
	mysql_close($link)	;
}

function getIdUser($host,$bddConnect,$usuario,$password,&$idusuario)
{
	$link = mysql_connect ($host, $usuario, $password);
	if (mysql_errno() != 0 )
	{
		$val=mysql_errno();
		$mensaje="Error ({$val}): no se pudo conectar al sistema.<BR>";
		$mensaje=$mensaje . "Usuario o Password ingresados incorrectos";
	}
	else
	{
		$StrSql="Select idPersonal from USR_personal where iduser=lcase('".$usuario."')";
		// echo $StrSql;
		mysql_select_db ($bddConnect, $link);
		$resultado=mysql_db_query($bddConnect, $StrSql);

		if (mysql_errno != 0)
		{
			echo "Error [".mysql_errno()."]:".mysql_error()."<BR>";
			mysql_close();
			exit;
		}

		if ( mysql_num_rows($resultado) == 0)
		{
			echo "<BR>El usuario {$usuario} no existe <BR>";
			mysql_close($link);
			exit;
		}
		else
		{
			$row=mysql_fetch_array($resultado);
			$idusuario = $row['idPersonal'];
		}
	}
	mysql_close($link);

}

function openFile($file)
{
	$fd=fopen($file,'a+');
	return $fd;
}

function writeFile($file,$text)
{
	fputs($file,$text);
}

function closeFile($file)
{
	fclose($file);
}

function logText($fileLog,$text)
{
	if ($fpFile=openFile($fileLog))
	{
		writeFile($fpFile,$text);
		closeFile($fpFile);
	}
	else
	{
		echo "No se pudo abrir el archivo de log";
	}
}


/********************************************************************************/
/* Funciones para manejo de fecha												*/
/* recibe como parametro un string y lo formatea al formato dia-mes-anio		*/
/* recibe como parametro un string y lo formatea al formato anio-mes-dia 		*/
/* si opcion = 1 , recibe fecha anio-mes-dia y la transforma en dia-mes-anio 	*/
/* si opcion = 2, hace la inversa 												*/
/********************************************************************************/
function fcnSetFechas($opcion,$strFecIn)
{
	if($opcion == 1)
	{	$aa=strtok($strFecIn,"-");
		$mm=strtok("-");
		$dd=strtok("-");
		$strFecOut=$dd."-".$mm."-".$aa;
	}
	else
	{
		$dd=strtok($strFecIn,"-");
		$mm=strtok("-");
		$aa=strtok("-");
		$strFecOut=$aa."-".$mm."-".$dd;
	}
return $strFecOut;
}

function fcnTestFechas($strFecEvento,$strFecAlarma,$strHoraEvento,$strHoraAlarma)
{
	$eva=strtok($strFecEvento,"-");
	$evm=strtok("-");
	$evd=strtok("-");
	
	$evhh=strtok($strHoraEvento,":");
	$evmm=strtok(":");

	/* Parseo la fecha de la alarma */ 
	$ala=strtok($strFecAlarma,"-");
	$alm=strtok("-");
	$ald=strtok("-");
	
	$alhh=strtok($strHoraAlarma,":");
	$almm=strtok(":");
	
	$evFec=mktime($evhh,$evmm,0,$evm,$evd,$eva);
	$alFec=mktime($alhh,$almm,0,$alm,$ald,$ala);

	if($alFec < $evFec)
		$valret = 0 ; 
	else
		$valret = -1 ;
		
return $valret; 
}

function fcnEsNulo($parametro)
{
	if(empty($parametro))
		$valReturn='NULL';
	else	
		$valReturn=$parametro;

return $valReturn;
}

/********************************************************************************************/
/* Pagina	: funcionesBdd.php																*/
/* Funcion	: Funciones de conexion a la base de datos , devolucion del link , desconexion  */ 
/* Realizado por: Gustavo San Felipe														*/
/* Proyecto	: Themis-Unlm																	*/
/* Fecha 	: 08/07/2003																	*/
/********************************************************************************************/
/*function fcn_conectar($serv,$user,$pasw,&$link)
{
	$link = mysql_connect ($serv, $user, $pasw);
	return mysql_errno();
}

function fcn_desconectar($conn)
{
	mysql_close($conn);
}
*/
?>