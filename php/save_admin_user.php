<?php
session_start();
include("../processing/db_connection.php");
$user=$_POST['txtname'];
$login=$_POST['txtlname'];
$password=$_POST['txtpass'];
$cpassword=$_POST['txtcpass'];
$usertype=$_POST['utype'];
if($password<>$cpassword)
{
 header('Location: ../Admin/application.php?msg="Password and Confirm Password Not Match"');
}
else
{
        
	$sql1 = "SELECT username FROM tbluser where loginname='$login'";
	$result = $conn->query($sql1);
	if ($result->num_rows > 0)
		{
		    header('Location: ../Admin/application.php?msg="Found Duplicate"');
	    }
 	else
  		{
	 		$sql = "INSERT INTO tbluser(username,loginname, loginpass, usertype,remark) values('$user','$login','$password','$usertype','Active')";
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
}
mysqli_close($conn);

?>