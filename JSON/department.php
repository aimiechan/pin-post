<?php 
	include '../dbconnection.php';
	$deptName = $_GET['deptName'];
	
	$query = "select * from department where deptName=UPPER('$deptName')";
	$result = mysql_query($query) or die("Invalid query".mysql_error());
	while($department=mysql_fetch_assoc($result))
	{	
		$d=array($department);
		$json = json_encode(array('Department ' => $d));
	}

	
	header("Content-type: application/json; charset=utf-8");

	
	echo $json;   	
?>