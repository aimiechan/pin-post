<?php 
	include '../dbconnection.php';
	$studentID=$_GET['studentID'];
	$password=$_GET['password'];
	$count = 0;
	
	$query = "select * from users where studentID='$studentID' and password='$password'";
	$result = mysql_query($query) or die("Invalid query".mysql_error());
	while($student=mysql_fetch_assoc($result))
	{	
		$count = 1;
		$s=array($student);
		$json = json_encode(array('User ' => $s));
	}

	
	header("Content-type: application/json; charset=utf-8");
	
	if ($count==0){
		$message = array("Invalid studentID or password.");
		$json = json_encode(array('Message ' => $message));  
	}
	
	echo $json;   	
?>