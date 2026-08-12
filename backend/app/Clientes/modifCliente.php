<html>
<body>
<?php 
/****************************************************************************************/
/* Modulo :conCliente.php																																			*/
/* Funcion: consulta en la base al cliente seleccionado														*/
/* Relizado por: Roxana Maturo																																*/
/* Fecha : 24/06/03																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: esta pag es llamada una vez que el usuario decide modificar al cliente																		*/									
/****************************************************************************************/
session_start();
if(!isset($_SESSION['PHPSESSID']))
{
	$msg="Debe haber iniciada una sesion para poder ver la informacion de la pagina";
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Error/ErrNoIngreso.php?mensaje={$msg}");
}

$link = mysql_pconnect ($_SESSION['host'], $_SESSION['usuario'], $_SESSION['password']);
if (mysql_errno() != 0 )
{
	$val=mysql_errno();
	$msg="Error ({$val}): no se pudo conectar al sistema.";
	$msg=$msg . "Usuario o Password ingresados incorrectos";
	header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Error/ErrorMessg.php?mensaje={$msg}");
	exit; 
}
	$nomb=HTTP_POST_VAR [apellido];
	$StrSql="Select idCliente, apynom, nrodoc , domicilio, nacionalidad, telParticular, telAdicional from CLI_clientes  where apynom = '{$nomb}'";
	$resultado=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
	if (mysql_errno() == 0)
	{
		if ( mysql_num_rows($resultado) != 0)
		{
			$row=mysql_fetch_array($resultado);
			echo "<table>";
				echo  "<TR><TD class=\"fila1\">Apellido y Nombre</TD><TD><input type='text' name='txtName' size=4 maxlength=25  value='{$row['apynomb']}' readonly=\"true\" class=\"cuadrotexto1\"></TD></TR>";
				echo  "<TR><TD class=\"fila1\">Tipo Documento</TD><TD>" ;
				$doc=$row['idDoc'];
				include('../include/CboTdoc.php');
				echo  "</TD></TR>";
				echo "<tr><td height="22" align="center" bgcolor="#CCCCCC"><input type="checkbox" name="selected_fld[]" value="idCliente"/></td></tr>";
				echo  "<TR><TD class=\"fila1\">Documento</TD><TD><input type='text' name='txt_doc' size=8 maxlength=8 value='{$row['nroDoc']}'"></TD></TR>";
				echo  "<TR><TD class=\"fila1\">Telf.Particular</TD><TD><input type='text' name='txt_telp' size=8 maxlength=15 value='{$row['telParticular']}'"></TD></TR>";
				echo  "<TR><TD class=\"fila1\">Telf.Adicional</TD><TD><input type='text' name='txt_telo' size=8 maxlength=15 value='{$row['telAdicional']}'"></TD></TR>";
				echo  "<TR><TD class=\"fila1\">Email</TD><TD><input type='text' name='txt_email' size=8 maxlength=15 value='{$row['email']}'"></TD></TR>";
				echo  "<TR><TD class=\"fila1\">Descripcion &nbsp;&nbsp;</TD><TD><textarea name=txt_Descrip rows=4 cols=40 class=\"cuadroTexto\">". $row['Descripcion'] ." </textarea></TD></TR>";
				echo  "<TR><td bgcolor="#CCCCCC"><a href="modificar.php" field=IdCliente"> Cambiar</a> 
     			</td></TR>";
			
				if(!empty($row['idCliente'] ))
				{
					$StrSql= "Select idCliente, apynom, nrodoc , domicilio, nacionalidad, telParticular, telAdicional from CLI_clientes  where apynom = '{$nomb}'";
					mysql_select_db ($_SESSION['bddConnect'], $link);
					$fil=mysql_db_query($_SESSION['bddConnect'], $StrSql,$link);
					if(mysql_errno() == 0)
					{
						if(mysql_num_rows($fil)!= 0 )
						{
							$Cli=mysql_fetch_array($curAlarma);
							echo  "<TR><TD class=\"fila1\">IdCliente </TD><TD><input type='text' name='txt_id' size=4 maxlength=20 value='{$Cli['idCliente']}' ></TD></TR>";
							echo  "<TR><TD class=\"fila1\">Apellido</TD><TD><input type='text' name='txt_nomb' size=10 maxlength=20 value='{$Cli['apynom']}' ></TD></TR>";
							echo  "<TR><TD class=\"fila1\">Tel Particular </TD><TD><input type='text' name='txt_telP'  size=8 maxlength=15 value='{$Cli['telParticular']}' ></TD></TR>";
							echo  "<TR><TD class=\"fila1\">Tel Adicional</TD><TD><input type='text' name='txt_telA'  size=2 maxlength=15 value='{$Cli['telAdicional']}'></TD></TR>";
							echo  "<TR><TD class=\"fila1\">Email</TD><TD><input type='text' name='txt_mail'  size=2 maxlength=25 value='{$Cli['email']}'></TD></TR>";
						}
						else
							echo " No se pudo abrir el cursor con los datos de clientes<BR>";
					}
					else
					{
						$msg="Error(".mysql_errno()."):". mysql_error() ;
						header("Location: http://" .$SERVIDOR ."/{$DIRWORK}/Error/ErrorMessg.php?mensaje={$msg}");
					}
				}
				else
				{
					echo "</table>";									
				}				
			echo "</table>";			
		}
	}
mysql_close($lnk);
?>