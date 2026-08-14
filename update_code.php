<?php
include 'dbconnection.php';

$title=addslashes($_POST['title']);
$body=addslashes($_POST['details']);
$dept_id=addslashes($_POST['dept_id']);
$postID=addslashes($_POST['postID']);
$img_src = addslashes($_POST['imageFile']);

if (isset($_FILES['imageFile']) && $_FILES['imageFile']['size']  > 0){

$fileName = $_FILES['imageFile']['name'];
$tmpName  = $_FILES['imageFile']['tmp_name'];
$fileSize = $_FILES['imageFile']['size'];
$fileType = $_FILES['imageFile']['type'];

$fp      = fopen($tmpName, 'r');
$content = fread($fp, filesize($tmpName));
$content = addslashes($content);
fclose($fp);


if(!get_magic_quotes_gpc())
{
    $fileName = addslashes($fileName);	
}

move_uploaded_file($_FILES["imageFile"]["tmp_name"], "upload/" . $_FILES["imageFile"]["name"]);
//    echo "Stored in: " . "upload/" . $_FILES["imageFile"]["name"];

$query2= "update upload set name='$fileName', size='$fileSize', type='$fileType', content='$content' where upload.postID='$postID' ";
$result2=mysql_query($query2)or die('Invalid query'.mysql_error());
$query3= "update posts set pic='$fileName' where postID='$postID'";
$result3 = mysql_query($query3)or die('Invalid query'.mysql_error());
}
$query1 = "update posts set body='$body', title='$title' where postID='$postID'";
$result1 = mysql_query($query1)or die('Invalid query'.mysql_error());

header("Location:updateFinished.php");
 
?>
