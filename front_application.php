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
include("processing/db_connection.php");
include("collect_css.htm");
include("collect_script.htm");
?>
</head>

<body class="content">
<div class="body_table">
	<?php
		include("banner.php");
	?>
	<div>
		<?php
			include("front_menu.php");
		?>
	</div>
	<div class="middle_row">
		<div class="left_frame">
			<table id="left_category">
			<tr>
				<td><a href="front_application.php?linkid=100">Member Loan</a></td>
			</tr>
			<!--
			<tr>
				<td><a href="front_application.php?linkid=101"></a></td>
			</tr> -->
			<tr>
				<td><a href="Admin/create_application.php">Create</a></td>
			</tr>
			<tr>
				<td><a href="Admin/report_application.php">Report</a></td>
			</tr>
					
			<tr>
				<td><a href="front_application.php?linkid=105">New User</a></td>
			</tr>
			
		</table>
		</div>

		<div class="details_frame">
		<?php 
		if(isset($_GET['linkid']))
		{
			$id=$_GET['linkid'];
			if($id==100)
				{
				include("Admin/member_code_loan.php");
				}
			elseif($id==101)
				{
				//include("Admin/debtor_search.php");
				}
			elseif($id==105)
				{
					include("Admin/new_user.php");
				}
			
		}
// Search By Member Code
if(isset($_GET['did']))
		{
		$_SESSION['mcode']=$_GET["did"];
		$id=0;
		$sql1 = "SELECT debtor_id,debtor_name,membercode, mobileno, citizenshipno FROM tbldebtor where membercode='$_SESSION[mcode]'";
		$result = $conn->query($sql1);
		$sn=1;
		if($result->num_rows > 0)
			{
				while($row = $result->fetch_assoc())
					{
					   $id=$row["debtor_id"]; 
					   $_SESSION['debtorid'] =$id; 
					   echo "<b>Name:- " . $row["debtor_name"] . " || Member Code :- " . $row["membercode"] . " || Contact No. :-" . $row['mobileno'] . "<br>Citizenship No. :- " . $row['citizenshipno'];
					}
		 
		?>
		<center>Member Loan>Display Loan Account>Add Document</center>
			<table id="details" class="table_center">
				<tr>
					<th>S.No</th>
					<th>Name of Loan</th>
					<th>Account No.</th>
					<th>Loan Start Date</th>
					<th>Loan Mature Date</th>
					<th>Loan Amount</th>
					<th>Rate</th>
					<th>Year</th>
					<th></th>
				</tr>
				<?php
					$sqlrenew = "SELECT loanname, accountno, startmiti, endmiti, loanamt, intrate, fyear,remark  FROM tbltransation where membercode='$_SESSION[mcode]'";
					$resultrenew = $conn->query($sqlrenew);
					if($resultrenew->num_rows>0)
						{
						while($row1 = $resultrenew->fetch_assoc())
							{
				?>
								<tr>
								<td><?php echo $sn;?></td>
								<td><?php echo $row1['loanname']; $_SESSION['loanname']=$row1['loanname'];?></td>
								<td><?php echo $row1['accountno'];?></td>
								<td align="center"><?php echo $row1['startmiti'];?></td> 
								<td align="center"><?php echo $row1['endmiti'];?></td> 
								<td align="center"><?php echo $row1['loanamt'];?></td> 
								<td align="center"><?php echo $row1['intrate'];?></td>
								<td align="center"><?php echo $row1['fyear'];?></td>
								<td align="center" bgcolor="#336699"><?php echo "<a href=front_application.php?mid=$row1[loanname]>";?>Add Document</a> &nbsp;&nbsp; <?php echo "<a href=front_application.php?acno=$row1[accountno]>";?>Document A/C</a></td> 
								</tr>
								<tr>
								<th align="center" colspan="9">
								<?php echo "<a href=Admin/member_document_details.php?member=$_SESSION[mcode] target= _blank>";?>Display Document</a>
								</th>
								</tr>
								<?php
									$sn=$sn+1;
							}
						}
			}
			else
			{
				echo "Type Correct Member Code";
			}
			
		?>
		</table>
		<?php
		}

// Search By Member Code
if(isset($_POST['btncodeac']))
		{
		$mcode=$_POST["txtcode"];
		$id=0;
		$sql1 = "SELECT debtor_id,debtor_name,membercode, mobileno, citizenshipno FROM tbldebtor where membercode='$mcode'";
		$result = $conn->query($sql1);
		$sn=1;
		if($result->num_rows > 0)
			{
				while($row = $result->fetch_assoc())
					{
					   $id=$row["debtor_id"]; 
					   $_SESSION['debtorid'] =$id; 
					   $_SESSION['memname']=$row["debtor_name"];
					   $_SESSION['mobile']=$row["mobileno"];
					   echo "<b>Name:- " . $row["debtor_name"] . " || Member Code :- " . $row["membercode"] . " || Contact No. :-" . $row['mobileno'] . "<br>Citizenship No. :- " . $row['citizenshipno'];
					}
		 
		?>
		<center>Member Loan>Display Loan Account</center>
			<table id="details" class="table_center">
				<tr>
					<th>S.No</th>
					<th>Name of Loan</th>
					<th>Account No.</th>
					<th></th>
				</tr>
				<?php
					$sqlrenew = "SELECT loanname, accountname  FROM tblloan_account where memcode='$mcode'";
					$resultrenew = $conn->query($sqlrenew);
					if($resultrenew->num_rows>0)
						{
						while($row1 = $resultrenew->fetch_assoc())
							{
				?>
								<tr>
								<td align="Center"><?php echo $sn;?></td>
								<td><?php echo $row1['loanname'];?></td>
								<td align="center"><?php echo $row1['accountname'];?></td> 
								<td align="center" bgcolor="#336699"><?php echo "<a href=front_application.php?lid=$row1[accountname]>";?>Loan Payment</a> &nbsp; &nbsp;<?php echo "<a href=front_application.php?did=$mcode>";?>Add Document</a></td> 
								</tr>
								
								<?php
									$sn=$sn+1;
							}
						}
			}
			else
			{
				echo "Type Correct Member Code";
			}
			
		?>
		</table>
<?php
		}

if(isset($_GET['lid']))
{
	$laccount=$_GET['lid'];
	$sqlrenew = "SELECT memcode,loanname, accountname  FROM tblloan_account where accountname='$laccount'";
	$resultrenew = $conn->query($sqlrenew);
	if($resultrenew->num_rows>0)
						{
						while($row1 = $resultrenew->fetch_assoc())
							{
							$mcode=$row1['memcode'];
							$loanname=$row1['loanname'];
							$ac=$row1['accountname'];
							$sql1 = "SELECT debtor_name,membercode FROM tbldebtor where membercode='$mcode'";
							$result = $conn->query($sql1);
							if($result->num_rows > 0)
									{
									while($row = $result->fetch_assoc())
										{
				   						$memname=$row["debtor_name"]; 
										}
									}
							}
						}
		include("Admin/loan_payment.php");
}

if(isset($_GET['mid']))
{
	$mcode=$_SESSION['mcode'];
	$_SESSION['loanname']=$_GET['mid'];
	include("Admin/debtor_details.php");
}

if(isset($_GET['acno']))
{
	$_SESSION['ac']=$_GET['acno'];
	$mcode=$_SESSION['mcode'];
	include("Admin/debtor_details_1.php");
}
if(isset($_POST['btnnext']))
{
	include("Admin/loan_application.php");
}

if(isset($_POST['btnextranext']))
{
	include("Admin/loan_application_1.php");
}

if(isset($_POST['btnupload']))
{
	include("Admin/document_upload.php");
	
}

if(isset($_POST['btnextraupload']))
{
	include("Admin/extra_document_upload.php");
	
}

if (isset($_GET["page"]))
{
	include("Admin/document_upload.php");
}
if(isset($_GET['msg']))
	{
		echo "<center><font color=red size=+1>".$_GET['msg']."</font></center>";
	}
?>
		</div>
</div>
	
	<div class="footer_row">Copyright Bigyabigesh Gyan Software Solution Pvt. 9851001482</div>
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
