<?php 
/****************************************************************************************/
/* Pagina : PageMesgError.php								*/
/* Funcion: Muestra mensajes de error 							*/
/* Relizado por: Gustavo San Felipe							*/
/* Fecha : 28/03/2003									*/
/* Objetivo: Proyecto SGL - UNLM							*/
/* Comentario: 	recibe un valor de parametro y muestra el mensaje correspondiente de 	*/
/*		error									*/
/****************************************************************************************/
?>
<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/themis2.css">
</HEAD>
<BODY>
<Font CLASS="ErrorMessg"><?php  echo $mensaje; ?></FONT><BR>
<A Href= "javascript:history.back();"><Font CLASS="mediumFonts">Volver</FONT></A>
</BODY>
</HTML>
