<?php
	include 'dbconnection.php';
	$username = addslashes($_POST['username']);
	$password = addslashes($_POST['password']);
	$fname = addslashes($_POST['fname']);
	$lname = addslashes($_POST['lname']);
	$username = addslashes($_POST['username']);
	
	$query = "insert into admin (username, password, fname, lname) values ('$username', '$password','$fname','$lname')";
	$result = mysql_query($query) or die ("invalid query ".mysql_error());
	
	header ("Location: index.php");
?>