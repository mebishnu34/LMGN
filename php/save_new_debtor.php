<?php
//include("object_include.php");
include("../processing/db_connection.php");
$name=$_POST['txtdebtor'];
$gender=$_POST['optgender'];
$district=$_POST['cmbdistrict'];
$mun=$_POST['cmbmun'];
$ward=$_POST['cmbward'];
$mcode=$_POST['txtmemcode'];
$father=$_POST['txtfather'];
$gfather=$_POST['txtgfather'];
$mother=$_POST['txtmother'];
$mobile=$_POST['txtmobile'];
$citizenship=$_POST['txtcitizenshp'];

$sql1 = "SELECT debtor_name FROM tbldebtor where membercode='$mcode' OR mobileno='$mobile' OR citizenship='$citizenship'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
      		//header('Location: error.php?msg="Found Duplicate"');
			header('Location: ../Admin/create_application.php?msg= "Found Duplicate"');
    		}
 		else
  			{
     			$sql = "INSERT INTO tbldebtor(debtor_name, gender, membercode, fathername, gfathername, mothername, district, palika, wardno, mobileno, citizenshipno, remark) values('$name', '$gender', '$mcode', '$father', '$gfather', '$mother','$district', '$mun', '$ward','$mobile','$citizenship','')";
       			if (mysqli_query($conn, $sql))
         			{
					header('Location: ../Admin/create_application.php?msg= "Saved Successfully"');
				
          			}
      			else 
          			{
		  				header('Location: ../Admin/Create_application.php?msg= '. $sql . mysqli_error($conn));
          			}
	 			}
mysqli_close($conn);
?>
