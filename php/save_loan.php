<?php
session_start();
include("../processing/db_connection.php");
$loan=$_POST['txtloanname'];
$rate=$_POST['txtrate'];
$type=$_POST['cmbloantype'];
$sql1 = "SELECT loanname FROM tblloan where loanname='$loan'";
$result = $conn->query($sql1);
if ($result->num_rows > 0)
	{
		header('Location: ../Admin/application.php?msg="Found Duplicate"');
	}
else
	{
		$sql = "INSERT INTO tblloan(loanname,intrate,loantype,remark) values('".$loan."','".$rate."','".$type."','')";
		if (mysqli_query($conn, $sql))
				{
				header('Location: ../Admin/application.php?msg= "Save Successfully"');
				}
			else 
				{
				$message= "New Loan" . $sql . "<br>" . mysqli_error($conn);
				echo $message;
				}
	}
mysqli_close($conn);

?>