<?php
//include("object_include.php");
include("../processing/db_connection.php");
$mcode=$_POST['txtcode'];
$loanname=$_POST['cmbloan'];
$ac=$_POST['txtaccount'];
$sql2 = "SELECT membercode FROM tbldebtor where membercode='$mcode'";
		$result2 = $conn->query($sql2);
		if ($result2->num_rows > 0)
   			{
        $sql1 = "SELECT accountname FROM tblloan_account where accountname='$ac'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
      			header('Location: ../Admin/create_application.php?msg= "Found Duplicate"');
    		}
 		else
  			{
     			$sql = "INSERT INTO tblloan_account(memcode, loanname, accountname) values('$mcode','$loanname', '$ac')";
       			if (mysqli_query($conn, $sql))
         			{
					header('Location: ../Admin/create_application.php?msg= "Save Successfully"');
				
          			}
      			else 
          			{
		  				header('Location: ../Admin/create_application.php?msg= '. $sql . mysqli_error($conn));
          			}
	 			}
            }
        else
            {
                header('Location: ../Admin/create_application.php?msg= "Member Not Exist, Please Create New Member."');
            }
mysqli_close($conn);
?>
