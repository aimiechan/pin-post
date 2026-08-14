<?php
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<title>PinPost&trade; - Post Announcement</title>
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
				<form name="form" method="post" action="post_code.php" enctype="multipart/form-data">
					<table height="100%" width="100%">
						<th>
							<h2>Post Announcement</h2>
						</th>
						<tr><td><label>Department:</td><td>
							<select name="department">
										<?php
											include 'dbconnection.php';
											$query = "Select * from department ";
											$result= mysql_query($query) or die ("Error". mysql_error());
											while ($row = mysql_fetch_array($result, MYSQL_BOTH)) {

												echo "<option value=\"$row[dept_id]\">$row[deptName]</option>";

											}
										?>
										
							</select></td></tr>
						<tr><td><label>Title:</td><td><input type="text" name="title"></td></tr>
						<tr><td><label>Body:</td><td><textarea name="body">type here...</textarea></td></tr>
						<tr><td><label>Image:</td><td><input name="userfile" type="file" id="userfile"></td></tr>
						<tr><td><label>Expiry:</td><td>
							<select title="- Select Month -" name="emonth">
								<option value="" SELECTED >- Select Month -</option>
								<option value="1">January</option>
								<option value="2">February</option>
								<option value="3">March</option>
								<option value="4">April</option>
								<option value="5">May</option>
								<option value="6">June</option>
								<option value="7">July</option>
								<option value="8">August</option>
								<option value="9">September</option>
								<option value="10">October</option>
								<option value="11">November</option>
								<option value="12">December</option>
							</select>
						
							<input type="text" name="edate" class="inputcreate" value="dd" size="5" maxlength="2" onfocus="if(this.value=='dd') this.value='';" onblur="this.value=(!this.value)?'dd':this.value;"/>
							<input type="text" name="eyear" class="inputcreate" value="yyyy" size="5" maxlength="4" onfocus="if(this.value=='yyyy') this.value='';" onblur="this.value=(!this.value)?'yyyy':this.value;"/><br/><br/>
							
						</td></tr>
						<tr><td></td><td><input type="submit"  value="Submit" id="upload" /></td></tr>
					</table>
				</form>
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
	</body>
</html>