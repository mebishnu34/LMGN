<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']=='')
{
	//die('Direct Access not permitted');
	header('Location:index.php');
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>ECIS</title>
</head>
<body class="content">
<div class="body_table">
	<?php
		include("admin_banner.php");
	?>
	<div>
		<?php
			include("admin_menu.php");
		?>
	</div>
<?php
include("admin_collect_css.htm");
include("admin_collect_script.htm");
if(isset($_GET['uid']))
{
	$id=$_GET['uid'];
	include("../processing/db_connection.php");
	$sql1 = "SELECT userid, username,loginname, loginpass, usertype,remark FROM tbluser where userid='$id'";
	$result = $conn->query($sql1);
	if($result->num_rows > 0)
    	 {
	     if($row = $result->fetch_assoc())
    	     {
			 	$uid=$row['userid'];
			   	$uname=$row['username'];
           		$login=$row['loginname'];
		   		$pass=$row['loginpass'];
		   		$type=$row['usertype'];
		  	}
	 	}
?>
<div class="middle_row">
	<div class="details_frame">
		<form action="../php/edit_user_details.php" name="edit" method="post">
		<h2>Edit User</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Name of User*</td>
						<td><input type="Text" name="txtname" id="txtname" size="50" value="<?php echo $uname;?>" required><input type="hidden" name="txtuid" id="txtuid" size="5" value="<?php echo $uid;?>" required></td>
				</tr>
				<tr>
						<td>Login Name*</td>
						<td><input type="Text" name="txtlname" id="txtlname" size="20" value="<?php echo $login;?>" required></td>
				</tr>
				<tr>
						<td>Password*</td>
						<td><input type="Password" name="txtpass" id="txtpass" size="20" value="<?php echo $pass;?>" required></td>
				</tr>
				<tr>
						<td>Confirm Password*</td>
						<td><input type="Password" name="txtcpass" id="txtcpass" size="20" value="<?php echo $pass;?>" required></td>
				</tr>
				<tr>
						<td>User Type</td>
						<td><select name="utype">
								<option><?php echo $type;?></option>
								<option selected="selected">Normal</option>
								<option>Administrator</option>
						</select></td>
				</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="Edi" name="btncreate"></center></td>
							</tr>
				
				</table>
							
			</form>
		</div>
</div>
<?php
}
?>
</body>
</html>
