<HTML>
<HEAD>
<LINK REL="stylesheet" Type="text/css" HREF="../Estilos/themis2.css">
<Script language = 'JavaScript'>
    var contents = true;
</Script>
</HEAD>
<BODY BGCOLOR='DARKBLUE' LINK='#33CCFF' VLINK='#33CCFF' ALINK='#FF0000'>
<TABLE width="203">
  <TR> 
    <TD width="195" height="60"><img src="../Imagenes/banner_themis.jpg" width="195" height="52" align="top"></TD>
  <TR> 
  <TR> 
    <TD><div align="center"><strong><font color="#FFFFFF"> <?php  
$fecha=getdate();
$mes=$fecha["mon"];
$anio=$fecha["year"]; 
echo "<FONT  SIZE=1 CLASS=\"MediumFonts\">". date("d\/m\/Y") ."</FONT>";
?> </font></strong></div></TD>
  </TR>
  <TR> 
    <TD height="37"> <div align="center"><FONT COLOR='WHITE' face="Georgia, Times New Roman, Times, serif" CLASS="SmallFonts"><em>Themis<BR>
        Sistema de Gestion Legal</em></FONT></div></TD>
  </TR>
</TABLE>
</BODY>
</HTML>