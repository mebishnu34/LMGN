<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>ECIS</title>
<?php
include("collect_css.htm");
?>

</head>

<body class="content">
<div class="body_table">
	<?php
		include("client_banner.php");
	?>
	<div>
		<table id="category">
		<tr>
			<td><a href="index.php">Home</a></td>
			<td>Objectives</td>
			<td>Notice</td>
			<td>Contact</td>
		</tr>
	</table>
	</div>
	<div class="middle_row">
		<div class="left_frame">
			<?php
				include("client_category.php");
			?>
		</div>
		<div class="details_frame">
		<form action="php/consultancy_login.php" name="clientlogin" method="post">
		<h2>CUNSULTANCY LOGIN</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Login Name</td>
						<td><input type="Text" name="txtclientlogin" id="txtclientlogin" placeholder="Login Name" size="25" required></td>
				</tr>
				<tr>
						<td>Password</td>
						<td><input type="password" name="txtclientpass" id="txtclientpass" placeholder="Password" size="25" required></td>
				</tr>
							</table>
							<br>
				<div align="center"><input type="submit" value="Login" name="btnlogin"></div>
				<br>
			 	<div align="center">Forgot Password?</div>

				</form>
		</div>
	</div>
	
	<div class="footer_row">Copyright 2023: Ministry of Social Development, Bagamati Province Government</div>
</div>
</body>
</html>
