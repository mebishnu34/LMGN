<?php
session_start();
//if(!isset($_SESSION['user']) || $_SESSION['user']=='')
//{
	//die('Direct Access not permitted');
//	header('Location:index.php');
//}

include("collect_css.htm");
include("../processing/msdb_connection.php");
include("../processing/db_connection.php");
if(isset($_GET['mid']))
	{
		$mcode=$_GET['mid'];
$sql1 = "SELECT cuscode,customername,memgender,contactno,citizenshipno,address FROM tblcustomer where cuscode='".$mcode."'";
$stmt = sqlsrv_query($msconn, $sql1);
if ($stmt == true) 
    {
      if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
               $memname= $row["customername"];
               $mobileno=$row["contactno"];
               $gender=$row["memgender"];
               $ctzno=$row["citizenshipno"];
               $address=$row["address"];
			}
	}
	
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Loan Document Management</title>
 
</head>

<body class="content">
<div class="body_table">

<form action="../php/save_loan_demand.php" name="clientlogin" method="post">
		<h2>Demand Loan</h2>
			<table id="form_table" class="table_center">
				<tr>
						<td>Member ID</td>
						<td><?php echo $mcode;?><input type="hidden" name="txtmemcode" value="<?php echo $mcode;?>"></td>
				</tr>
				<tr>
						<td>Name of Member</td>
						<td><?php echo $memname;?></td>
				</tr>
				<tr>
						<td>Mobile No.*</td>
						<td><?php echo $mobileno;?></td>
				</tr>
				<tr>
						<td>User of Loan</td>
						<td><input type="Text" name="txtloanuse" size="80" placeholder="Use of Loan" required></td>
				</tr>
				<tr>
						<td>Loan Type</td>
						<td>
							<select name="cmbloan">
				<?php
				$sql = "SELECT loanid,loantype FROM tblloan ORDER BY loantype";
				$stmt = sqlsrv_query($msconn, $sql);
				if ($stmt === false) 
					{
  						die(print_r(sqlsrv_errors(), true));
					}
				while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
					{
						echo "<option value=".$row["loanid"].">".$row["loantype"]."</option>";
					}
					
				?>
			</select>

						</td>
				</tr>
				<tr>
						<td>Date</td>
						<td>Start From<input type="Text" name="txtstartdate" size="20" placeholder="Start Date" required> To <input type="Text" name="txtenddate" size="20" placeholder="End Date" required></td>
				</tr>
				<tr>
						<td>Loan Amount</td>
						<td><input type="text" name="txtloanamt" size="20" placeholder="Loan Amount" required></td>
				</tr>
				<tr>
						<td>Rate</td>
						<td><input type="text" name="txtrate" size="10" placeholder="Rate" required></td>
				</tr>
				<tr>
						<td>Loan Period(in Year)</td>
						<td><input type="text" name="txtyear" size="10" placeholder="Year" required></td>
				</tr>
				<tr>
						<td>NOI</td>
						<td><input type="text" name="txtnoi" size="20" placeholder="Number of Installment" required></td>
				</tr>
				<tr>
						<td>Remark</td>
						<td><input type="text" name="txtremark" size="50" placeholder="Remark"></td>
				</tr>
				<tr>
								<td colspan="2"><center><input type="submit" value="SAVE" name="btnsave"></center></td>
							</tr>
				
				</table>
							
				</form>
</body>
</html>
<?php
	}
?>