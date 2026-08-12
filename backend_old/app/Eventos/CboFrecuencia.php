<?php
	echo "<SELECT name=frecuencia class=\"cuadroTexto\">";
        echo "<OPTION></OPTION>";
	for($i=0;$i<60;$i+=5)
	{
		if($i<10)
		{
		  echo "<Option value=".$i." class=\"cuadroTexto\">0".$i."</OPTION>"; 
		}
		else
		{
		  echo "<Option value=".$i." class=\"cuadroTexto\">".$i."</OPTION>"; 
		}
	}
	echo "</SELECT>";
?>