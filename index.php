<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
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
				<a href="index.php"><img src="images/pinheader.png" width="180px" height="200px" border="0"/></a>
			</div>
			<div id="body">
				<div id="left-content">
					<table height="100%" width="100%">
						<tr>
							<td><h2 align="center">Welcome to PinPost!</h2></td>
						</tr>
					</table>
				</div>
				<div id="login-div">
					<form id="login-form" name="form" method="post" action="login_code.php">
						<table>
							<tr>
								<td><label for="uname">Username: </label></td>
								<td><input id="uname" type="text" name="username"/></td>
							</tr>
							<tr>
								<td><label for="pword">Password: </label></td>
								<td><input id="pword" type="password" name="password"/></td>
								<td></td>
							</tr>
							<tr>
								<td><a href="registeradmin.php" class="small_link">Click here to Register</a></td>
								<td colspan="1" align="right"><input id="loginBtn" type="submit" value="Login"></td>
							</tr>
							<tr>
								<td></td>
							</tr>
						</table>
					</form>
					<div align="center">
						<a href="javascript:toggleShow();" id="show">&laquo; Login &raquo;</a>
						<a href="javascript:toggleHide();" id="hide">&laquo; Hide &raquo;</a>
					</div>
				</div>
				<br class="clearfloat"/>
			</div>
			<div id="footer">
				Copyright &copy; PinPost&trade;. All Rights Reserved.
			</div>
		</div>
	</body>
</html>