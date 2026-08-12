<?php 
/************************************************************************************/
/* Pagina : MensajesERRLogin.php															*/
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
<BODY BGCOLOR='DARKBLUE'>
<HR>
<Font color="#FFFFFF" class="SmallFonts"><?php  echo $mensaje ; ?></FONT><BR>
<A Href= "<?php  echo $pagina; ?>"><Font CLASS="mediumFonts" color="#FF0000">ir a Login</FONT></A>
</BODY>
</HTML>
