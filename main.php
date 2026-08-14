<?php
session_start();
?><!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>PinPost&trade; - Home</title>
		<link rel="stylesheet" type="text/css" href="styles/default.css"/>
		<link rel="stylesheet" type="text/css" href="styles/default.css"/>
		<script type="text/javascript" src="scripts/jquery.js"></script>
		<script type="text/javascript" src="scripts/scripts01.js"></script>
	</head>
	<body>
		<div id="wrapper">
			<div id="header">
				<a href="main.php"><img src="images/pinheader.png" width="180px" height="200px" border="0"/></a>
			</div>
			<div id="body">
				<div id="left-content">
					<table height="100%" width="100%">
						<tr>
							<td><h2 align="center"><a href="post.php">Post Announcement</a></h2></td>
						</tr>
						<tr>
							<td><h2 align="center"><a href="viewposts.php">View Announcements</a></h2></td>
						</tr>
					</table>
				</div>
				<div id="login-div">
					You are logged in as 
					<?php
						echo $_SESSION['username'];
					?><br>
					<br/><a href="logout.php">Logout</a>
				</div>
				<br class="clearfloat"/>
			</div>
			<div id="footer">
				Copyright &copy; PinPost&trade;. All Rights Reserved.
			</div>
		</div>
	</body>
</html>