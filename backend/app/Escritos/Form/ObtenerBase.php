<?php 
   $StrSql = "SELECT a.ApyNom abogado,
   					 a.tomo atomo,
					 a.folio afolio,
   					 a.domicilio adomicilio,
					 a.localidad alocalidad,
					 a.provincia aprovincia,
                     c.ApyNom cliente,
					 c.idCliente idCliente,
					 c.domicilio cdomicilio,
					 c.localidad clocalidad,
					 c.provincia cprovincia,
					 e.caratula ecaratula,
					 e.nroExp enroExp,
                     p.Descripcion adesProv,
					 c.idEmpresa idEmpresa
               FROM EXP_EXPEDIENTES e, CLI_CLIENTES c, USR_PERSONAL a,
                    Provincias p
               where e.idAbogado = a.idPersonal and
			         e.idcliente = c.idcliente and
                     a.provincia = p.idProvincia and
					 e.idExpediente=".$idExpediente;

	$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
	if(!$link)
	{
		$mensaje="Error: No se pudo establecer la conexion a la base de datos";
		$pagina="javascript:history.back();";
		$texto="Volver";
		logText($fileLog,$mensaje);
		header("location: http://" .$SERVIDOR ."/{$DIRWORK}/Include/MensajesErr.php?mensajes={$mensajes}&pagina={$pagina}&texto={$texto}");
		exit;
	}
	else
	{
		mysql_select_db ($_SESSION['bddConnect'], $link);
		$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
		if (mysql_errno($link) == 0)
		{
			$rcs = mysql_fetch_array($resultado);
			$nroExp=$rcs['enroExp'];
			$caratula=$rcs['ecaratula'];

			$abogado=$rcs['abogado'];
			$tomo=$rcs['atomo'];
			$folio=$rcs['afolio'];

			$cdomicilio=$rcs['cdomicilio'];
			$adomicilio=$rcs['adomicilio'];
			$alocalidad=$rcs['alocalidad'];
			$aprovincia=$rcs['adesProv'];
						

			if($rcs['idEmpresa']==1) {
				list($razonSoc,$cliente)= split(",",$rcs['cliente']);
			}
			else {
				$cliente=$rcs['cliente'];
				$razonSoc='';				
			}
				
			if($rcs['cprovincia']!='') {
				$ProvCliSql="Select Descripcion
    	        			From Provincias
        	                Where idProvincia=".$rcs['cprovincia'];

				$res=mysql_db_query($_SESSION['bddConnect'], $ProvCliSql,$link);
    	   		$row = mysql_fetch_array($res);
				$aprovincia=$row['Descripcion'];
				
			}
		}			
		mysql_close($link);
	}
?>

