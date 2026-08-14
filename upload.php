<?php
$path1= "uploads/".$_FILES["imageFile"]["name"][0];
copy($_FILES["imageFile"]["tmp_name"][0], $path1);
$filesize1=$_FILES["imageFile"]["size"][0];
?>

 