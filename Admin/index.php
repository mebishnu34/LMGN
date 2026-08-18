<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>ECIS,Admin</title>
<?php
include("collect_css.htm");
?>

</head>

<body class="content">
<div class="body_table">
	<?php
		include("admin_banner.php");
	?>
	<form action="../Admin_Php/admin_login.php" name="adminlogin" method="post">
		<h2>Admin Login</h2>
			<table cellpadding="10" align="center">
				<tr>
						<td>Login Name</td>
						<td><input type="Text" name="txtlogin" id="txtclientlogin" placeholder="Login Name" size="25"></td>
				</tr>
				<tr>
						<td>Password</td>
						<td><input type="password" name="txtpass" id="txtclientpass" placeholder="Password" size="25"></td>
				</tr>
							</table>
							<br>
				<div align="center"><input type="submit" value="Login" name="btnadmin"></div>
				<br>
			 	<div align="center">Forgot Password?</div>
				</form>
		<div class="footer_row">Copyright 2023: Ministry of Social Development, Bagamati Province Government</div>
</div>
</body>
</html>
