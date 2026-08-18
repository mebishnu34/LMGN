<?php
session_start();
//if(!isset($_SESSION['user']) || $_SESSION['user']=='')
//{
	//die('Direct Access not permitted');
//	header('Location:index.php');
//}

include("collect_css.htm");
include("../processing/db_connection.php");
include("../processing/msdb_connection.php");
if(isset($_GET['mid']))
	{
		$_SESSION['memberid']=$_GET['mid'];
	}
if(isset($_SESSION['memberid']))
	{
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Loan Document Management</title>
 
</head>

<body class="content">
<div class="body_table">
	<?php
		include("admin_banner.php");

	?>
	<div>
		<?php
			include("admin_menu_1.php");
					
		?>
	</div>
	<div class="middle_row">
		<div class="left_frame">
			<?php
				include("member_document.php");
				
			?>
		</div>
		<div class="details_frame">
			<?php
			if(isset($_GET['msg']))
				{
					echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
				}
		$sql1 = "SELECT cuscode,customername,memgender,contactno,citizenshipno,address FROM tblcustomer where cuscode='".$_SESSION['memberid']."'";
$stmt = sqlsrv_query($msconn, $sql1);
if ($stmt == true) 
    {
      if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                $mcode=$row["cuscode"]; 
               
               $memname= $row["customername"];
               $mobileno=$row["contactno"];
               $gender=$row["memgender"];
               $ctzno=$row["citizenshipno"];
               $address=$row["address"];
			}
	}
		?>
				<table id="form_table" class="table_center">
				<tr>
					<td>Member Code</td>
					<td><?php echo $mcode;?></td>
					<?php if($_SESSION['filename']<>"")
					{?>
					<td rowspan="3"><img src="../document/<?php echo $_SESSION['filename'];?>" width="100", Height="120" alt=""></td>
					<?php
					}
					?>
				</tr>
				<tr>
					<td>Name of Member</td>
					<td><?php echo $memname;?></td>
				</tr>
				<tr>
					<td>Contact No</td>
					<td><?php echo $mobileno;?></td>
				</tr>
				
				</table>
		<?php
		
		if(isset($_GET['linkid']))
			{
			$_SESSION['id']=$_GET['linkid'];
				include("add_document.php");
			}
				
	?>
		</div>
	</div>
		</div>
<?php
	}
	?>
</body>
</html>
