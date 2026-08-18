<?php
session_start();
include("../processing/consultancy_db.php");
if($_POST['fileupload']=="yes")
{
	header('Location: ../bank_letter.php');
}
elseif($_POST['fileupload']=="update" and $_FILES['document']['name']=='')
{
	header('Location: ../bank_letter.php');
}
else
{
$documentname='Jagga Dhani Purja';
$fyear='';
$filename = $_FILES['document']['name'];
$reg=substr($_SESSION['regno'],0,6);
$temp_file=$reg .'_' . $filename;
$folder = '../document/' . $temp_file;
$extension = pathinfo($filename, PATHINFO_EXTENSION);
$file = $_FILES['document']['tmp_name'];
$size = $_FILES['document']['size'];

//echo $extension;
//echo $size;
//echo $temp_file;
//echo "<br>";
//echo $file;
//exit;
if (!in_array($extension, ['zip', 'pdf','Pdf', 'docx','doc','xls','xlsx','jpg']))
    {
     header('Location: ../jagga_dhani_purja.php?msg= "Your file extension must be .zip, .pdf or .docx or .xlsx, .jpg"');
    }
 elseif ($size > 5000000)
        { // file shouldn't be larger than 1Megabyte
        header('Location: ../jagga_dhani_purja.php?msg= "File to large"');
    	}
else
   {
    if (move_uploaded_file($file, $folder))
       {
		$sql1 = "SELECT document_name FROM tbldocument where comp_id='$_SESSION[compid]' and document_name='$documentname'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
      		$sql = "update tbldocument set file_name='$temp_file',document_file='$file',submitdate=now(),updatedate=now(),financial_year='$fyear' where comp_id='$_SESSION[compid]' and document_name='$documentname'";
       			if (mysqli_query($conn, $sql))
         			{
          			header('Location: ../bank_letter.php');
          			}
      			else 
          			{
		  			$message= "Jagga Dhani Purja" . $sql . "<br>" . mysqli_error($conn);
		  			echo $message;
					}
    		}
 		else
  			{
        		$sql = "INSERT INTO tbldocument(comp_id,document_name,file_name,document_file,submitdate,updatedate,financial_year,remark,comment,fyear) values('$_SESSION[compid]','$documentname','$temp_file','$file',now(),now(),'$fyear','Upload Document','','$fyear')";
       			if (mysqli_query($conn, $sql))
         			{
          			header('Location: ../bank_letter.php');
          			}
      			else 
          			{
		  			$message= "Jagga Dhani Purja" . $sql . "<br>" . mysqli_error($conn);
		  			echo $message;
					}
	 		 }
  	   }
	}
}
?>

