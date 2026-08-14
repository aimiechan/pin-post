<?php
	include '../dbconnection.php';
	$studentID =$_GET['studentID'];
	$password=$_GET['password'];
	$fname=$_GET['fname'];
	$lname=$_GET['lname'];
	$deptID=$_GET['deptID'];

	$count=0;
	$query1 = "select * from users where studentID = '$studentID'";
	$result = mysql_query($query1) or die ("invalid query ".mysql_error());
	while ($row=mysql_fetch_array($result1, MYSQL_BOTH)){
		$count = 1;
	}
	
	if($count==1){
		header("Content-type: application/json; charset=utf-8");
		$message = "ID Number already in use!";
		$json = json_encode(array('Message ' => $message));  
		echo $json."\n";  
	
	}
	
	else{
		$query="insert into users(studentID,password,fname,lname,deptID) values('$studentID','$password','$fname','$lname','$deptID')";
		$result=mysql_query($query,$link) or die ("sayop diri : ". mysql_error());

		header("Content-type: application/json; charset=utf-8");
		$message = "Registration Successful!";
		$json = json_encode(array('Message ' => $message));  
		echo $json."\n";  
	}
	
	 
?>





