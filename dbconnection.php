<?php
	
$host = "localhost";
$username = "root";
$password = "root";
$dbname = "pinpost";

$link = mysql_connect($host, $username, $password);
if (!$link)
	die('Could not connect: '.mysql_error());

$db_selected = mysql_select_db($dbname, $link);

if (!$db_selected)
	die('Can\'t use $dbname: '.mysql_error());
?>