<?php
ob_start();
session_start();
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>ECIS</title>
<?php
include("collect_css.htm");
include("../collect_script.htm");
?>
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
	<div class="middle_row">
		<div class="left_frame">
			<table id="left_category">
			<tr>
				<td><a href="create_application.php?linkid=101">Create Loan Name</a></td>
			</tr>
			<tr>
				<td><a href="create_application.php?linkid=102">Create Document Name</a></td>
			</tr>
			<tr>
				<td><a href="create_application.php?linkid=103">Set Documents For Loan</a></td>
			</tr>
			<tr>
				<td><a href="create_application.php?linkid=104">New Member</a></td>
			</tr>
			<tr>
				<td><a href="create_application.php?linkid=106">Member Loan Account</a></td>
			</tr>
			<tr>
				<td><a href="create_application.php?linkid=105">New User</a></td>
			</tr>
			
		</table>
		</div>

		<div class="details_frame">
		<?php 
		if(isset($_GET['linkid']))
		{
			if($_GET['linkid']==101)
				{
					include("new_loan_type.php");
				}
			elseif($_GET['linkid']==102)
				{
					include("new_document.php");
				}
			elseif($_GET['linkid']==103)
				{
					include("loan.php");
				}
			elseif($_GET['linkid']==104)
				{
					include("new_debtor.php");
				}
			elseif($_GET['linkid']==106)
				{
					include("member_loan_account.php");
				}
			elseif($_GET['linkid']==105)
				{
					include("new_user.php");
				}
		}
	if(isset($_POST['btnloan']))
	{
		include("../processing/db_connection.php");
		$loan=$_POST["cmbloan"];
		$sql1 = "SELECT loan_id FROM tblloan where loan_name='$loan'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
				while($row1 = $result->fetch_assoc())
				{
					$loanid=$row1['loan_id'];
				}
			}
		echo "<center>".$loan . "-". $loanid . "</center>";
		include("display_document.php");
	}
if(isset($_GET['msg']))
	{
		echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
	}
?>
		</div>
</div>
	
	<div class="footer_row">Copyright Bigyabigesh Gyan Software Solution Pvt. Ltd. 9851001482</div>
</div>
<?php
if(isset($_GET['endconlinkid']))
{
	if($_GET['endconlinkid']==100)
		{
		session_destroy();
		header('Location: index.php');
		}
	
}
?>
</body>
</html>
<?php
ob_end_flush();
?>
