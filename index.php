<?php
session_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Debtor Documentation</title>
<?php
include("collect_css.htm");
include("processing/db_connection.php");
include("processing/msdb_connection.php");
$_SESSION['orgname']="";
$_SESSION['orgcontact']="";
$_SESSION["orgaddress"]="";
$_SESSION["orgpanno"]="";
$_SESSION["orgregno"]="";
$sql = "SELECT compname,compaddress,compcontact,compreg FROM tblcompany";
$stmt = sqlsrv_query($msconn, $sql);
if ($stmt == true) 
    {
        
        if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                $_SESSION['orgname']=$row["compname"];
				$_SESSION['orgcontact']=$row["compcontact"];
				$_SESSION["orgaddress"]=$row["compaddress"];
				$_SESSION["orgregno"]=$row["compreg"];
            }
   		
	}
?>
</head>

<body class="content">
<div class="body_table">
	<?php
		include("banner.php");
	?>
	<div>
	<table bgcolor="#336699" width="100%" cellpadding="10">
		<tr>

			<td align="center"><font size="+2" color="YelloW"><b>LOAN DOCUMENTATION </B></FONT>	</td>
		</tr>
		<tr>

			<td bgcolor="#FFFFFF">
			<marquee onMouseOver="this.stop()" OnMouseOut="this.start()"><font size="+1" color="Red">12% INTEREST ON BUSINESS LOAN, 11.5 INTEREST ON AGRICULTURE LOAN</font></marquee>
			</td>
		</tr>
	</table>
	</div>
	<div class="m5iddle_row">
		<div class="details_frame_index">
		<h1><center><u>DOCUMENTS FOR LOAN</u></center></h1>
			<?php
			include("display_require_document.php");
			//echo "Working in Server...";
			?>
		</div>
		<div class="right_frame">
		<form action="php/admin_login.php" name="clientlogin" method="post">
		<h2><font color="#FFFFFF">ADMIN LOGIN</font></h2>
			<table id="form_table" class="table_center">
				<tr>
						<td><font color="#FFFFFF">Login Name</font></td>
						<td><input type="Text" name="txtlogin" id="txtlogin" placeholder="Login Name" size="25" required></td>
				</tr>
				<tr>
						<td><font color="#FFFFFF">Password</font></td>
						<td><input type="password" name="txtpass" id="txtpass" placeholder="Password" size="25" required></td>
				</tr>
							</table>
				<div align="center"><input type="submit" value="Login" name="btnadmin"></div>
				</form>
			</div>
	</div>
	<?php 
if(isset($_GET['msg']))
	{
		echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
	}
?>
	<div class="footer_row">Copyright BIGYABIGESH GYAN SOFTWARE SOLUTION, 9851001482</div>
</div>
</body>
</html>
