<?php
	include 'dbconnection.php';
	$postID = $_GET['postID'];
	$imageFile = $_GET['imageFile'];
	
	$myFile = "upload/$imageFile";
	
	unlink($myFile);
	
	$query1 = "delete from upload where upload.postID='$postID'";
	$query2 = "delete from posts where posts.postID='$postID'";
	$result1 = mysql_query($query1) or die ("Invalid query1 ". mysql_error());
	$result2 = mysql_query($query2) or die ("Invalid query2 ". mysql_error());
	
	header ("Location: viewposts.php");
?>