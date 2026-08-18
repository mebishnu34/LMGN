<?php
//include("object_include.php");
include("../processing/db_connection.php");
$mcode=$_POST['txtcode'];
$ac=$_POST['txtaccount'];
$loanname=$_POST['txtloan'];
$sdate=$_POST['txtstartdate'];
$smiti=$_POST['txtstartdate'];
$edate=$_POST['txtmaturedate'];
$emiti=$_POST['txtmaturedate'];
$intrate=$_POST['txtintrate'];
$loanamt=$_POST['txtamount'];
$fyear=$_POST['cmbyear'];

$sql = "INSERT INTO tbltransation(membercode, accountno, loanname, startdate, startmiti, enddate, endmiti, intrate, loanamt, fyear, remark) values('$mcode','$ac','$loanname','$sdate','$smiti', '$edate', '$emiti', '$intrate', '$loanamt' ,'$fyear', 'Payment')";
if (mysqli_query($conn, $sql))
	{
    	header('Location: ../front_application.php?msg= "Save Successfully"');
	}
else 
	{
		header('Location: ../front_application.php?msg= '. $sql . mysqli_error($conn));
	}
mysqli_close($conn);
?>
