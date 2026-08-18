<?php
session_start();
include("../processing/db_connection.php");
$mcode=$_POST['txtcode'];
$name=$_POST['txtname'];
$gender=$_POST['optgender'];
$mdate=$_POST['txtdate'];
$mobileno=$_POST['txtmobileno'];
$district=$_POST['cmbdistrictnp'];
$palika=$_POST['cmbmunnp'];
$ward=$_POST['txtwardno'];
$dob=$_POST['txtdob'];
$ctzno=$_POST['txtctzno'];
$gfather=$_POST['txtgfather'];
$father=$_POST['txtfather'];
$hw=$_POST['txthw'];
$sql1 = "SELECT citizenshipno, mcode FROM tblmember where citizenshipno='".$ctzno."' OR mcode='".$mcode."'";
$result = $conn->query($sql1);
if ($result->num_rows > 0)
	{
		header('Location: ../Admin/application.php?msg="Found Duplicate"');
	}
else
	{
		$sql = "INSERT INTO tblmember(mcode, memname, gender, memdate,mobileno,district,palika,wardno,memdob,citizenshipno,fathername,grandfather,husbandwife,remark) values('".$mcode."','".$name."','".$gender."','".$mdate."','".$mobileno."','".$district."','".$palika."','".$ward."','".$dob."','".$ctzno."','".$father."','".$gfather."','".$hw."','Active')";
		if (mysqli_query($conn, $sql))
				{
				header('Location: ../Admin/application.php?msg= "Save Successfully"');
				}
			else 
				{
				$message= "New Member" . $sql . "<br>" . mysqli_error($conn);
				echo $message;
				}
	}
mysqli_close($conn);

?>