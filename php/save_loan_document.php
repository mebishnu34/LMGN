<?php
//include("object_include.php");
include("../processing/db_connection.php");
$loanid=$_POST['txtloanid'];
$indexs=$_POST['txtindex'];
$documentids=$_POST['documentid'];

$n=0;
foreach($indexs as $index1)
	{
    $index[$n]=$index1;
   // echo $index[$n];
	 $n=$n+1;
     
	}
$d=0;
foreach($documentids as $documentids1)
	{
    $documentid[$d]=$documentids1;
    //echo $documentid[$d];
	 $d=$d+1;
	}
for($j=0;$j<$d;$j++)
    {
$sql1 = "SELECT * FROM tbldocument where loanid='".$loanid."' and documentid='".$documentid[$j]."'";
		$result = $conn->query($sql1);
		if ($result->num_rows == 0)
   			{
      			$sql = "INSERT INTO tbldocument(loanid, documentid, indexno, remark) values('".$loanid."','".$documentid[$j]."','".$index[$j]."','use')";
       			if (mysqli_query($conn, $sql))
         			{
					header('Location: ../Admin/application.php?msg= "Save Successfully"');
				
          			}
      			else 
          			{
	    			header('Location: ../Admin/application.php?msg= '. $sql . mysqli_error($conn));
          			}
	 		}
        else
        {
            header('Location: ../Admin/application.php?msg= "Found Duplicate"');
        
            }
    }
mysqli_close($conn);
?>
