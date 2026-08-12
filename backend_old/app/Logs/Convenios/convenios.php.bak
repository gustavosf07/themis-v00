<? 
session_name("THEMIS");
session_start();

if(!session_is_registered("fecha"))
	$fecha=getdate();

$dia=$fecha["mday"];
$mes=$fecha["mon"];
$anio=$fecha["year"];

if(!session_is_registered("PHPSESSID"))
{
		echo "Debe iniciar una sesion de usuario para poder ver la informacion del sitio<BR>";
		echo "<a href=\"../index.htm\">Ir a Pagina de Login</a>";
}
else
{
	echo "<HEAD>";
	echo "<LINK REL=\"stylesheet\" Type=\"text/css\" HREF=\"../estilos/themis2.css\">";
	echo "</HEAD>";

	echo "<FONT Class=\"titulo\">Eventos del dia " . $dia."/".$mes."/".$anio ."</FONT><BR><BR><BR>";
	echo "Session = [" . session_name("THEMIS") ."]<BR>";
	echo "PHPSESSID = [" . $PHPSESSID ."]<BR>"; 
		
	if(!session_is_registered("usuario"))
		echo "variable {$v1} no definida<BR>";
	else
		echo "variable {$v1} =[" .$usuario ."]<BR>";
	
	if(!session_is_registered("usuario"))	
		echo "variable {$v2} no definida<BR>";
	else
	echo "variable {$v2} =[" .$password ."]<BR>";

	if(!session_is_registered("host"))
		echo "variable {$v3} no definida<BR>";
	else
		echo "variable {$v3} =[" .$host ."]<BR>";
	
	if(!session_is_registered("bddConnect"))
		echo "variable {$v4} no definida<BR>";
	else
		echo "variable {$v4} = [" .$bddConnect ."]<BR>";
?>