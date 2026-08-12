<?php 
/***********************************************************/
/* Modulo : formAddCliente.php																																			*/
/* Funcion: Formulario para carga de datos de clientes nuevos														*/
/* Relizado por: Roxana Maturo																																*/
/* Fecha : 23/06/03																																				*/
/* Objetivo: Proyecto SGL - UNLM																																*/
/* Comentario: Form.invocado por la accCliente.php y luego exe el addCliente.php																		*/									
/**********************************************************/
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
	exit;
}
/*************************************************************/
?>
<html>
<head>
<title>Formulario Alta de CLientes</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script language="JavaScript">
<!--

function checkEmail(emailStr)
{
   if (emailStr.length == 0)
     //return true;
	alert('MAIL Incorrecto');
   var emailPat=/^(.+)@(.+)$/;
   var specialChars="()<>@,;:\".[]";
   var validChars="[^s" + specialChars + "]";
   var quotedUser="(\"[^\"]*\")";
   var ipDomainPat=/^(d{1,3})[.](d{1,3})[.](d{1,3})[.](d{1,3})$/;
   var atom=validChars + '+';
   var word="(" + atom + "|" + quotedUser + ")";
   var userPat=new RegExp("^" + word + "(." + word + ")*$");
   var domainPat=new RegExp("^" + atom + "(." + atom + ")*$");
   var matchArray=emailStr.match(emailPat);

   if (matchArray == null)
     // return false;
     alert('MAIL Incorrecto');
   
   var user=matchArray[1];
   var domain=matchArray[2];

   if (user.match(userPat) == null)
    //  return false;
     alert('MAIL Incorrecto');
   var IPArray = domain.match(ipDomainPat);
   if (IPArray != null) {
      for (var i = 1; i <= 4; i++) {
         if (IPArray[i] > 255)
         	//return false;
   alert('MAIL Incorrecto');		
		}

   return true;
	 }

   var domainArray=domain.match(domainPat);
   if (domainArray == null)
      return false;

   var atomPat=new RegExp(atom,"g");
   var domArr=domain.match(atomPat);
   var len=domArr.length;

   if (domArr[domArr.length-1].length < 2 || domArr[domArr.length-1].length > 3)
      return false;

   if (len < 2)
      return false;

   return true;
}
/*function fechas(caja)
{ 
   if (caja)
   {  
      borrar = caja;
      if ((caja.substr(2,1) == "/") && (caja.substr(5,1) == "/"))
      {      
         for (i=0; i<10; i++)
	     {	
            if (((caja.substr(i,1)<"0") || (caja.substr(i,1)>"9")) && (i != 2) && (i != 5))
			{
               borrar = '';
               break;  
			}  
         }
	     if (borrar)
	     { 
	        a = caja.substr(6,4);
		    m = caja.substr(3,2);
		    d = caja.substr(0,2);
		    if((a < 1900) || (a > 2050) || (m < 1) || (m > 12) || (d < 1) || (d > 31))
		       borrar = '';
		    else
		    {
		       if((a%4 != 0) && (m == 2) && (d > 28))	   
		          borrar = ''; // Año no viciesto y es febrero y el dia es mayor a 28
			   else	
			   {
		          if ((((m == 4) || (m == 6) || (m == 9) || (m==11)) && (d>30)) || ((m==2) && (d>29)))
			         borrar = '';	      				  	 
			   }  // else
		    } // fin else
         } // if (error)
      } // if ((caja.substr(2,1) == "/") && (caja.substr(5,1) == "/"))			    			
	  else
	     borrar = '';
	  if (borrar == '')
	     alert('Fecha erronea');
   } // if (caja)   
} // FUNCION

// -->*/

//-->//-->
</script>
</head>
<LINK REL="stylesheet" Type="text/css" href="../Estilos/infjur.css">

<body>
<Font Class="titulo1" >Alta de Clientes</font><BR><HR>

<FORM action="validarCliente.php" method="post" name = "frmenvio">
<TABLE width="90%">
    <TBODY >
   	 <TR>
        <TD width="37%" class="fila2">Tipo de Cliente (*):</TD>
         <TD ><?php include('../Include/cboTcliente.php'); ?></TD></TR>
   
     <TR>
        <TD width="37%" class="fila1" >Apellido (*):</TD>
        <TD  width="63%"><INPUT  name=apellido type= "text" size=25 maxlength="25" value="<?php  echo $recup_apellido; ?>">
        </TD>

	 <TR>
        <TD width="37%" class="fila2">Nombre (*):</TD>
         <TD><INPUT  name=nombre type= "text" value="<?php  echo $recup_nombre; ?>" size=35 maxlength="35"></TD></TR>
	
	 <TR>
        <TD width="37%" height="28" class="fila1">Fecha Nacimiento: <font size="1">(dia/mes/a&ntilde;o)</font></TD>
         <TD ><?php  $flag=2; include('../Include/CboFecha.php')?></TD></TR>
	<!--<INPUT type= "text"  name=cajaFecha onChange='fechas(this.value); this.value=""' size=25>-->
	 <TR>
        <TD width="37%" height="25" class="fila2" >Tipo de Doc:</TD>
         <TD><?php  include('../Include/cboTDoc.php'); ?></TD></TR>  
	 <TR>
        <TD width="202" class="fila1" >Documento N&deg; (*):</TD>
         <TD><INPUT  name=doc type= "text"  value="<?php  echo $recup_documento; ?>"  size=11 maxlength="11"></TD></TR>
	 <TR>
        <TD width="202" class="fila2" >Nacionalidad:</TD>
         <TD><?php  include('../Include/cboPais.php'); ?></TD></TR>
	 <TR>
        <TD width="202" class="fila1" >Estado Civil:</TD>
         <TD><?php  include('../Include/cboEcivil.php'); ?></TD></TR>  
	 <TR>
        <TD width="202" class="fila2" >Domicilio (*):</TD>
         <TD><INPUT  name=domicilio type= "text"  value="<?php  echo $recup_domicilio; ?>" size=30 maxlength="30"></TD></TR>
	 <TR>
        <TD width="202" class="fila1">Localidad:</TD>
         <TD><INPUT  name=localidad type= "text" size=20 maxlength="20"></TD></TR>
	 <TR>
        <TD width="202" class="fila2">Codigo Postal:</TD>
         <TD><INPUT  name=codigoPostal type= "text" size="10" maxlength="10"></TD></TR>	 
	 <TR>
        <TD width="202" class="fila1" >Provincia:</TD>
         <TD><?php  include('../Include/cboProvincias.php'); ?></TD></TR>	
	 <TR>
        <TD width="202" class="fila2">Tel&eacute;fono Particular:</TD>
         <TD><INPUT name=telp type= "text" size="12" maxlength="12"></TD></TR>
     <TR>
        <TD width="202" class="fila1">Tel&eacute;fono Opcional:</TD>
         <TD><INPUT name=telo type= "text" size="12" maxlength="12"></TD></TR> 
	 <TR>
        <TD width="202" class="fila2">E-mail :</TD>
         <TD><INPUT name=email type="text" value="<?php  echo $recup_email; ?>" size="50"></TD></TR>
<!--<INPUT name=email onChange='checkEmail(this.value); this.value=""' type="text" size="50" >-->
     <TR>
        <TD  class="fila1" height="90" align=left vAlign=top>Observaci&oacute;n:</TD>
          
        <TD><textarea cols=40 type="text" name="observacion" rows=5></textarea> 
        </TD>
      </TR>
      </TBODY> </TABLE>
<center>
<table>
<TR>
	<TD align="center"><input name="btnAgregar" type="submit" value="Agregar Cliente" class="smallFonts" ></TD>
	<TD align="center"><input name="btnCancelar" type="reset" value="Cancelar" class="smallFonts"></TD>
</TR>
</table>
</center>

     
  <font color="#0000CC"><strong><em></P> (*) Informacion requerida </em></strong></font> 
</FORM>
</table>
<br><br><br><br>
<TABLE border=0 cellPadding=0 cellSpacing=0 height=36 width=735>
  <TBODY>
    <TR>
      <TD background="../Imagenes/BANNER.JPG"> 
<DIV align=center> <A href="form_cons_gral.php"><font color="#66CCFF" >Consultar 
          Cliente</font></A>&nbsp; |&nbsp;<strong> </strong><font > </font>&nbsp; 
          <A href="lstCliente.php"><font color="#66CCFF" >Modificar 
          Cliente </font></A>&nbsp; </DIV>
	 </TD></TR></TBODY></TABLE>
<a href="../Menu/Menu.php" target="izq" >Volver al Inicio del Sistema</a> 
</body>
</html>
