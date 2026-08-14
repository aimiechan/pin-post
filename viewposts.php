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
	<body>
		<div id="wrapper">
			<div id="header">
				<a href="main.php"><img src="images/pinheader.png" width="180px" height="200px" border="0"/></a>
			</div>
			<div id="body">
				<div id="left-content" class="announcements">
					
						<?php
							include 'dbconnection.php';
							$date = date("y-m-d");
							$query="select * from posts where expiry is NULL or expiry>'$date'";
							$result=mysql_query($query) or die('Invalid query '.mysql_error());
							while($row=mysql_fetch_array($result, MYSQL_BOTH)){
								$dept_id = $row['dept_id'];
								$title = $row['title'];
								$body = $row['body'];
								$pic = $row['pic'];
								$postID = $row['postID'];
								
								$query1="select deptName from department where dept_id='$dept_id'";
								$result1 = mysql_query($query1) or die("invalid query ".mysql_error());
								while($row=mysql_fetch_array($result1, MYSQL_BOTH)){
									$deptName = $row['deptName'];
								}
								echo "<div id='post'>";
								echo "<h3><span>$title</span></h3>";
								echo "Department: $deptName";
								if ($pic!=NULL){
									echo '<p class="img-thumb"><img class="img-thumb" width="450" height="450" src="upload/'.$pic.'" /></p>';
									}
								echo "<p class='details'>$body</p>";
								echo "<span class='edit-option'><a href='editPane.php?title=$title&imageFile=$pic&details=$body&dept_id=$dept_id&date=$date&postID=$postID' target='editPane' onclick='showEditPane();'>Edit</a></span>";
								echo "<span class='delete-option'><a href='deletepost.php?postID=$postID&imageFile=$pic'>Delete</a></span>";
								echo '</div><br/><br/>';
							}
						?>
					
				</div>
				<div id="login-div">
					You are logged in as 
					<?php
						echo $_SESSION['username'];
					?><br>
					<a href="logout.php">Logout</a>
				</div>
				<br class="clearfloat"/>
			</div>
			<div id="footer">
				Copyright &copy; PinPost&trade;. All Rights Reserved.
			</div>
		</div>
		
		<div id="border-div" style='display:none;'>
			<iframe name="editPane" id="editPane" src="editPane.php" scrolling="no">
			</iframe><br>
			<p align="center">
			<a id="closePane" href="javascript:hidePane();">Close</a></p>
		</div>
	</body>
</html>