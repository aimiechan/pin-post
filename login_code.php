<?php
include 'dbconnection.php';

session_start();

$username=addslashes($_POST['username']);


$password=addslashes($_POST['password']);

$_SESSION['username'] = $username;
if(isset($_POST['username']))
{
$query = "Select * from admin where username='$username' and password='$password'";

$result = mysql_query($query) or die("Invalid query".mysql_error());
$num=mysql_num_rows($result);
if($num==0){
	header("Location:index.php?error=1");
}
else if ($_SESSION['username']==$_POST['username'])
{

header("Location:main.php");
}


}
?>