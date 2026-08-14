<?php
include 'dbconnection.php';

$title=addslashes($_POST['title']);
$body=addslashes($_POST['body']);
$dept_id=addslashes($_POST['department']);
$emonth = addslashes($_POST['emonth']);
$edate = addslashes($_POST['edate']);
$eyear = addslashes($_POST['eyear']);

$expiry = "$eyear-$emonth-$edate";

if (isset($_FILES['userfile']) && $_FILES['userfile']['size']  > 0){
  
$fileName = $_FILES['userfile']['name'];
$tmpName  = $_FILES['userfile']['tmp_name'];
$fileSize = $_FILES['userfile']['size'];
$fileType = $_FILES['userfile']['type'];

$fp      = fopen($tmpName, 'r');
$content = fread($fp, filesize($tmpName));
$content = addslashes($content);
fclose($fp);


if(!get_magic_quotes_gpc())
{
    $fileName = addslashes($fileName);
}

$query= "insert into posts(title,body,dept_id,pic,expiry) values ('$title','$body','$dept_id','$fileName','$expiry')";
$result=mysql_query($query)or die('Invalid query'.mysql_error());

$query1= "select * from posts where title='$title' and body='$body'";
$result1=mysql_query($query1)or die('Invalid query'.mysql_error());
$count=mysql_num_rows($result1);
if($count>0){
	while($row=mysql_fetch_array($result1,MYSQL_BOTH)){
		$postID=$row['postID'];
	}
}
$query2= "insert into upload(postID,name,size,type,content) values('$postID','$fileName','$fileSize','$fileType','$content')";
$result2=mysql_query($query2)or die('Invalid query'.mysql_error());

if (file_exists("upload/" . $_FILES["userfile"]["name"])){
	//echo $_FILES["file"]["name"] . " already exists. ";
}
else{
move_uploaded_file($_FILES["userfile"]["tmp_name"], "upload/" . $_FILES["userfile"]["name"]);
    //  echo "Stored in: " . "upload/" . $_FILES["userfile"]["name"];
    }
}
else{
$query= "insert into posts(title,body,dept_id) values ('$title','$body','$dept_id')";
$result=mysql_query($query)or die('Invalid query'.mysql_error());

 // echo "Invalid file";
}

header("Location:main.php");
 
?>
