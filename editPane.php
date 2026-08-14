<?php
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>PinPost&trade; - Home</title>
		<link rel="stylesheet" type="text/css" href="styles/default.css"/>
		<link rel="stylesheet" type="text/css" href="styles/default.css"/>
		<link rel="stylesheet" type="text/css" href="styles/posts.css"/>
		<script type="text/javascript" src="scripts/jquery.js"></script>
		<script type="text/javascript" src="scripts/scripts01.js"></script>
	</head>
	<body style="margin:0 auto;">
		<div id='edit-form'>
			<form name="form" method="post" action="update_code.php" enctype="multipart/form-data">
				<table width="100%" height="100%">
				<tr><th colspan=2>Edit Post</th></tr>
				<?php
				$title = $_GET['title'];
				$img_src = $_GET['imageFile'];
				$details = $_GET['details'];
				$dept_id = $_GET['dept_id'];
				$postID = $_GET['postID'];
				echo '<tr style="display:none;"><td><input type="text" name="postID" value="'.$postID.'"></td></tr>';
				echo '<tr style="display:none;"><td><input type="text" name="deptID" value="'.$dept_id.'"></td></tr>';
				echo "<tr><td>Title:</td><td><input name='title' id='title' type='text' value='".$title."'/></td></tr>";
				echo "<tr><td valign='top'>Image:<br><input name='imageFile' type='file' id='imageFile' accept='image/gif, image/jpeg, image/png' onchange='javascript:refreshPhoto(this)'></td><td>";
				echo '<img id="image" src="upload/'.$img_src.'" width="200" height="200"></td></tr>';
				echo "<tr><td>Details: </td><td><textarea name='details' rows='10' cols='30' id='details'>".$details."</textarea></td></tr>";
				
				?>
				<tr><td colspan=2 align="center"><a id="save" href="javascript:submitForm();"/>Submit</a></td></tr>
				<tr></tr>
			<table></form>
			<script>
				function refreshPhoto(image){
					var path = image.value;
					this.document.getElementById('image').src = path;
					//alert("New path: "+path);
				}
				function submitForm(){
					this.document.form.submit();
				}
			</script>
		</div>
	</body>
<html>