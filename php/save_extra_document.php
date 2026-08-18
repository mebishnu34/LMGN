<?php
session_start();
include("../processing/db_connection.php");
if($_POST['fileupload']=="yes")
{
	$page=$page+$_SESSION['documentno'];
	header('Location: ../front_application.php?page='.($page+1));
	$_SESSION['documentno']=$_SESSION['documentno']+1;
}
elseif($_POST['fileupload']=="update" and $_FILES['document']['name']=='')
{
	$page=$page+$_SESSION['documentno'];
	header('Location: ../front_application.php?page='.($page+1));
	$_SESSION['documentno']=$_SESSION['documentno']+1;
}
else
{
$filename = $_FILES['document']['name'];
$temp_file=$_SESSION['mcode'] .'_' . $filename;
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
if (!in_array($extension, ['pdf','Pdf', 'PDF','jpg','JPEG','png','Png']))
    {
     header('Location: ../front_application.php?msg= "Your file extension must be .zip, .pdf or .docx or .xlsx, .jpg"');
    }
 elseif ($size > 5000000)
        { // file shouldn't be larger than 1Megabyte
        header('Location: ../front_application.php?msg= "File to large"');
    	}
else
   {
    if (move_uploaded_file($file, $folder))
       {
		$sql1 = "SELECT document_name FROM tbldocument where membercode='$_SESSION[mcode]' and document_name='$_SESSION[documentname]' and accountno='$_SESSION[ac]'";
		$result = $conn->query($sql1);
		if ($result->num_rows > 0)
   			{
      		$sql = "update tbldocument set file_name='$temp_file',document_file='$file',submitdate=now(),updatedate=now() where membercode='$_SESSION[mcode]' and document_name='$_SESSION[documentname]' and accountno='$_SESSION[ac]'";
       			if (mysqli_query($conn, $sql))
         			{
						$page=$page+$_SESSION['documentno'];
						header('Location: ../front_application.php?page='.($page+1));
						$_SESSION['documentno']=$_SESSION['documentno']+1;
          			}
      			else 
          			{
		  			$message= $_SESSION['documentname'] . $sql . "<br>" . mysqli_error($conn);
		  			echo $message;
					}
    		}
 		else
  			{
        		$sql = "INSERT INTO tbldocument(membercode, accountno,document_name,file_name,document_file,submitdate,updatedate,financial_year,remark,comment) values('$_SESSION[mcode]','$_SESSION[ac]','$_SESSION[documentname]','$temp_file','$file',now(),now(),'','Upload Document','')";
       			if (mysqli_query($conn, $sql))
         			{
						$page=$page+$_SESSION['documentno'];
						header('Location: ../front_application.php?page='.($page+1));
						$_SESSION['documentno']=$_SESSION['documentno']+1;
          			}
      			else 
          			{
		  			$message= $_SESSION['documentname'] . $sql . "<br>" . mysqli_error($conn);
		  			echo $message;
					}
	 		 }
  	   }
	}
}
?>

