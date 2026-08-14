<?php 
	include '../dbconnection.php';
	$deptID=$_GET['deptID'];

	$count_d=0;
	$count_u=0;
	
	$query = "select * from posts where dept_id='$deptID'";
	$result = mysql_query($query) or die("Invalid query".mysql_error());
	while($post_d=mysql_fetch_assoc($result))
	{	
		$count_d=1;
		$pd[]=array($post_d);
	}
	
	$query1 = "select * from posts where dept_id='0'";
	$result1 = mysql_query($query1) or die("Invalid query".mysql_error());
	while($postu=mysql_fetch_assoc($result1))
	{	
		$count_u=1;
		$pu[]=array($postu);
	}

	if($count_d==1){
		$json1 = json_encode(array('Department Posts: ' => $pd));
	}
	else{
		$message = array("No posts.");
		$json1 = json_encode(array('Message ' => $message));  
	}
	if($count_u==1){
		$json2 = json_encode(array('University Posts: ' => $pu));
	}
	else{
		$message = array("No posts.");
		$json2 = json_encode(array('Message ' => $message));  
	}
	
	
	header("Content-type: application/json; charset=utf-8");
	echo $json1;   	
	echo $json2;
?>