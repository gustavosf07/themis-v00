<?php 
/************************************************************************************/
/* Pagina : MensajesERR.php															*/
/* Funcion: Muestra mensajes de Error 					 							*/
/* Relizado por: Gustavo San Felipe													*/
/* Fecha : 03/08/2003																*/
/* Objetivo: Proyecto SGL - UNLM													*/
/* Comentarios : recibe el mensaje y la direccion a donde debe redireccionar despues*/
/*				 de mostrar el error												*/
/************************************************************************************/
?>
<HTML>
<HEAD>
	<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/themis2.css">
</HEAD>
<BODY>
<table width="90%">
  <tr> 
    <td width="6%"><img src="../Imagenes/WARNING-.GIF" border="no"></td>
    <td width="94%" valign="middle"><Font color="#FF0000" size="+1"><?php  echo $mensaje ; ?></FONT></td>
  </tr>
</table>

<A Href= "<?php  echo $pagina; ?>"><Font CLASS="mediumFonts" color="#0033FF"><?php  echo $texto;?></FONT></A>
</BODY>
</HTML>
