<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>PinPost&trade; - Register Admin</title>
		<link rel="stylesheet" type="text/css" href="styles/default.css"/>
		<link rel="stylesheet" type="text/css" href="styles/default.css"/>
		<link rel="stylesheet" type="text/css" href="styles/posts.css"/>
		<script type="text/javascript" src="scripts/jquery.js"></script>
		<script type="text/javascript" src="scripts/scripts01.js"></script>
	</head>
	<body>
		<div id="wrapper">
			<div id="header">
				<a href="main.php"><img src="../images/pinheader.png" border="0"/></a>
			</div>
			<div id="body">
				<div id="left-content">
				<form name="form" method="post" action="registeradmin_code.php">
					<table>
						<th>
							<h2>Admin Registration</h2>
						</th>
						<tr>
							<td align="right"><label>Username:</label></td>
							<td><input type="text" name="username"/></td>
						</tr>
						<tr>
							<td align="right"><label>Password:</label></td>
							<td><input type="password" name="password"/></td>
						</tr>
						<tr>
							<td align="right"><label>First Name:</label></td>
							<td><input type="text" name="fname"/></td>
						</tr>
						<tr>
							<td align="right"><label>Last Name:</label></td>
							<td><input type="text" name="lname"/></td>
						</tr>
						<tr>
							<td colspan="2" align="right"><input type="submit" value="Submit"/></td>
						</tr>
					</table>
				</form>
				</div>
				<div id="welcome-div">
					<table height="100%" width="100%">
						<tr>
							<td><h2 align="center"><a href="./index.php">Back to Homepage</a></h2></td>
						</tr>
					</table>
				</div>
				<br class="clearfloat"/>
			</div>
			<div id="footer">
				Copyright &copy; PinPost&trade;. All Rights Reserved.
			</div>
		</div>
	</body>
</html>