<?php
session_start();
include("../processing/db_connection.php");
$name=$_POST['txtname'];
$regno=$_POST['txtregistration'];
$panno=$_POST['txtpanno'];
$address=$_POST['txtaddress'];
$contactno=$_POST['txtcontactno'];
$sql1 = "SELECT orgname FROM tblorganization";
$result = $conn->query($sql1);
if ($result->num_rows > 0)
	{
		$sql = "UPDATE tblorganization set orgname='".$name."', contactno='".$contactno."',orgaddress='".$address."',orgpanno='".$panno."',orgregno='".$regno."'";
			if (mysqli_query($conn, $sql))
				{
				header('Location: ../Admin/application.php?msg= "Update Successfully"');
				}
			else 
				{
				$message= "Create New User" . $sql . "<br>" . mysqli_error($conn);
				echo $message;
				}
	}
else
	{
		$sql = "INSERT INTO tblorganization(orgname, contactno,orgaddress,orgpanno,orgregno) values('".$name."','".$contactno."','".$address."','".$panno."','".$regno."')";
		if (mysqli_query($conn, $sql))
				{
				header('Location: ../Admin/application.php?msg= "Save Successfully"');
				}
			else 
				{
				$message= "Create New User" . $sql . "<br>" . mysqli_error($conn);
				echo $message;
				}
	}
mysqli_close($conn);

?>