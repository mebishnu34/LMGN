<?php
//include("object_include.php");
include("../processing/db_connection.php");
$documentname=$_POST['txtname'];
$rem=$_POST['cmbremark'];
$sql1 = "SELECT documentname FROM tbldocumenttitle where documentname='$documentname'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
      			header('Location: ../Admin/application.php?msg= "Found Duplicate"');
    		}
 		else
  			{
     			$sql = "INSERT INTO tbldocumenttitle(documentname, remark) values('".$documentname."','".$rem."')";
       			if (mysqli_query($conn, $sql))
         			{
					header('Location: ../Admin/application.php?msg= "Save Successfully"');
				
          			}
      			else 
          			{
		  			header('Location: ../Admin/application.php?msg= '. $sql . mysqli_error($conn));
          			}
	 			}
mysqli_close($conn);
?>
