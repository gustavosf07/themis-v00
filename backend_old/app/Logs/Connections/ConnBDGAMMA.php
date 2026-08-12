<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
session_start ();
$hostname_ConnBDGAMMA = $_SESSION["host"];
$database_ConnBDGAMMA = $_SESSION['bddConnect'];
$username_ConnBDGAMMA = $_SESSION['usuario'];
$password_ConnBDGAMMA =	$_SESSION['password'];
$ConnBDGAMMA = mysql_pconnect($hostname_ConnBDGAMMA, $username_ConnBDGAMMA, $password_ConnBDGAMMA) ;
?>