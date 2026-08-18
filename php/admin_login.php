<?php
ob_start();
session_start();
?>
<!DOCTYPE html>
<?php
include("../processing/db_connection.php");
include("../processing/msdb_connection.php");
$_SESSION['mysqldb']=$conn;
$_SESSION['serverdb']=$msconn;
$ln=$_POST['txtlogin'];
$up=$_POST['txtpass'];
$_SESSION['user']="";
$_SESSION['usertype']="";

$sql = "SELECT userfullname,username,upassword,usertype FROM tbluser where username='".$ln."' and upassword='".$up."'";
$stmt = sqlsrv_query($msconn, $sql);
if ($stmt == true) 
    {
        
        if($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
            {
                $_SESSION['user']=$row['username'];
                $_SESSION['usertype']=$row["usertype"];
                 header('Location: ../Admin/application.php');
            }
   		
	}
else
    {
        //die(print_r(sqlsrv_errors(), true));
        header('Location: ../index.php?msg= "Wrong Login Name Or Password"');
    }
 				
//$sql1 = "SELECT username,usertype FROM tbluser where loginname='$ln' and loginpass='$up'";
//$result = $conn->query($sql1);
//if ($result->num_rows > 0)
  //  {
    //    if($row1 = $result->fetch_assoc())
      //      {
        //    $_SESSION['user']=$row1['username'];
          //  $_SESSION['usertype']=$row1["usertype"];
           // header('Location: ../Admin/application.php');
            //}
    //}
//else
  //  {
        
    //    header('Location: ../index.php?msg= "Wrong Login Name Or Password"');
    //}
      
ob_end_flush();
?>
