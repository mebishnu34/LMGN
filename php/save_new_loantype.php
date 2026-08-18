<?php
//include("object_include.php");
include("../processing/db_connection.php");
$loanname=$_POST['txtname'];
$intrate=$_POST['txtrate'];
$sql1 = "SELECT loanname FROM tblloan where loan_name='$loanname'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
      			header('Location: ../Admin/create_application.php?msg= "Found Duplicate"');
    		}
 		else
  			{
     			$sql = "INSERT INTO tblloan(loan_name, intrate) values('$loanname','$intrate')";
       			if (mysqli_query($conn, $sql))
         			{
					header('Location: ../Admin/create_application.php?msg= "Save Successfully"');
				
          			}
      			else 
          			{
		  			//$message= "New_Account" . $sql . "<br>" . mysqli_error($conn);
		  			//$mobileno="9851001482";
		  			//include("sms_code.php");
          			//header('Location: ../consultancy.php?msg= "Sorry, Try Later..."');
					//echo $message;
					//echo "Hello";
					
					header('Location: ../Admin/create_application.php?msg= '. $sql . mysqli_error($conn));
          			}
	 			}
mysqli_close($conn);
?>
