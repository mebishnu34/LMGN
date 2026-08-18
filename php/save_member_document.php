<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors',1);
//ini_set('display_errors','off');
if(isset($_POST['btnsave']))
{
include("../processing/db_connection.php");
$documentid=$_SESSION['id'];
$filename = $_FILES['document']['name'];
$temp_file=$_SESSION['id'].'_'. $_SESSION['memberid'] .'_' . $filename;
$folder = '../document/' . $temp_file;
$extension = pathinfo($filename, PATHINFO_EXTENSION);
$file = $_FILES['document']['tmp_name'];
$size = $_FILES['document']['size'];

$rem=$_POST['cmbrem'];
//echo $extension;
//echo $size;
//echo $temp_file;
//echo "<br>";
//echo $file;
//exit;
if (!in_array($extension, ['pdf','Pdf','PDF','jpg','Jpg','JPG','JPEG']))
    {
     header('Location: ../Admin/add_member_document.php?msg= "Your file extension must be .zip, .pdf or .docx or .xlsx, .jpg"');
    }
 elseif ($size > 5000000)
        { // file shouldn't be larger than 1Megabyte
        header('Location: ../Admin/add_member_document.php?msg= "File to large"');
    	}
else
   {
	
    if (copy($file, $folder))
       {
		
		$sql1 = "SELECT documentid FROM tbldocumentdetails where documentid='".$documentid."' and memberid='".$_SESSION['memberid']."'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
			$sql = "UPDATE tbldocumentdetails SET file_name = ?, remark = ? WHERE documentid = ? AND memberid = ?";
			$stmt = mysqli_prepare($conn, $sql);
			mysqli_stmt_bind_param($stmt,"ssss",$temp_file,$rem,$documentid,$_SESSION['memberid']);
			if (mysqli_stmt_execute($stmt)) 
				{
					header('Location: ../Admin/add_member_document.php');
					exit();
				}
				else 
				{
					$message = "Document update error: " . mysqli_error($conn);
					header('Location: error.php');
					exit();
				}
				
    		}
 		else
  			{
        		$sql = "INSERT INTO tbldocumentdetails(memberid,documentid,file_name,submitdate,remark,comment) values('". $_SESSION['memberid']."','".$documentid."','".$temp_file."',now(),'".$rem."','')";
       			if (mysqli_query($conn, $sql))
         			{
          			header('Location: ../Admin/add_member_document.php');
          			}
      			else 
          			{
		  			$message= "Company Profile" . $sql . "<br>" . mysqli_error($conn);
		  			//$_SESSION['errormsg']=$message;
					header('location: error.php');
					}
	 		 }
  	   }
	}
}

if(isset($_POST['btnsavescan']))
{
include("../processing/db_connection.php");
$documentid=$_SESSION['id'];
$filename = $_SESSION['scan_file'];
$temp_file=$_SESSION['id'].'_'.$_SESSION['memberid'] .'_' . $filename;
$folder = '../document/' . $temp_file;
$extension = pathinfo($filename, PATHINFO_EXTENSION);
$file = "../scan_document/".$_SESSION['scan_file'];
$size = filesize("../scan_document/".$_SESSION['scan_file']);

$rem=$_POST['cmbrem'];
//echo $extension;
//echo $size;
//echo $temp_file;
//echo "<br>";
//echo $file;
//exit;
if ($size > 5000000)
        { // file shouldn't be larger than 1Megabyte
        header('Location: ../Admin/add_member_document.php?msg= "File to large"');
    	}
else
   {
	
    if (copy($file, $folder))
       {
		
		$sql1 = "SELECT documentid FROM tbldocumentdetails where documentid='".$documentid."' and memberid='".$_SESSION['memberid']."'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
			$sql = "UPDATE tbldocumentdetails SET file_name = ?, remark = ? WHERE documentid = ? AND memberid = ?";
			$stmt = mysqli_prepare($conn, $sql);
			mysqli_stmt_bind_param($stmt,"ssss",$temp_file,$rem,$documentid,$_SESSION['memberid']);
			if (mysqli_stmt_execute($stmt)) 
				{
					header('Location: ../Admin/add_member_document.php');
					exit();

				}
				else 
				{
					$message = "Document update error: " . mysqli_error($conn);
					header('Location: error.php');
					exit();
				}
				
    		}
 		else
  			{
        		$sql = "INSERT INTO tbldocumentdetails(memberid,documentid,file_name,submitdate,remark,comment) values('". $_SESSION['memberid']."','".$documentid."','".$temp_file."',now(),'".$rem."','')";
       			if (mysqli_query($conn, $sql))
         			{
          			header('Location: ../Admin/add_member_document.php');
					
          			}
      			else 
          			{
		  			$message= "Company Profile" . $sql . "<br>" . mysqli_error($conn);
		  			//$_SESSION['errormsg']=$message;
					header('location: error.php');
					}
	 		 }
  	   }
	}
}

?>

