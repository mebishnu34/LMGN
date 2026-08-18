<?php
session_start();
include("../processing/db_connection.php");
$id=$_POST['txtuid'];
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
$sql = "UPDATE tbluser set username='$user',loginname='$login', loginpass='$password', usertype='$usertype' where userid='$id'";
if (mysqli_query($conn, $sql))
	{
		?>
		<script>
			window.close();
		</script>

	<?php
    }
else 
	{
	$message= "Create New User" . $sql . "<br>" . mysqli_error($adminconn);
	echo $message;
    }
}
mysqli_close($conn);

?>