<?php
session_start();
include("../processing/msdb_connection.php");
$memcode=$_POST["txtmemcode"];
$loanuse=$_POST["txtloanuse"];
$lid=$_POST["cmbloan"];
$startdate=$_POST["txtstartdate"];
$enddate=$_POST["txtenddate"];
$loanamt=$_POST["txtloanamt"];
$noi=$_POST["txtnoi"];
$rem=$_POST["txtremark"];
$sdate="";
$edate="";
$rate=$_POST["txtrate"];
$nyear=$_POST["txtyear"];
$sql1 = "SELECT memcode  FROM tblloandemand  WHERE loanid = ? AND memcode = ?  AND startmiti = ?";
$params1 = array($lid, $memcode, $startdate);
$result = sqlsrv_query($msconn, $sql1, $params1);
if ($result === false)
	 {
    die(print_r(sqlsrv_errors(), true));
	}
if (sqlsrv_has_rows($result))
	 {
    //header("Location: ../Admin/application.php?msg=" . urlencode("Found Duplicate"));
	?>
		<script>
			alert("Found Duplicate.")
			window.close()
		</script>
	<?php
	 }
else
	{
		$sql = "INSERT INTO tblloandemand
        (
            memcode,
            loanfor,
            loanid,
            intrate,
			loanyear,
            startdate,
            startmiti,
            enddate,
            endmiti,
            loanamount,
            loannoi,
            remark
        )
        VALUES (?, ?, ?, ?, ?, ?,?, ?, ?, ?, ?, ?)";
		$params = array($memcode,$loanuse,$lid,$rate,$nyear,$sdate,$startdate,$edate,$enddate,$loanamt,$noi,$rem);
		$result = sqlsrv_query($msconn, $sql, $params);
		if ($result === false) 
			{
    			echo "<h3>Database Error</h3>";
    			echo "<pre>";
    			print_r(sqlsrv_errors());
    			echo "</pre>";
			} 
		else 
			{
    			//header("Location: ../Admin/application.php?msg=" . urlencode("Save Successfully"));
				?>
		<script>
			alert("Save Successfully.")
			window.close();
		</script>
	<?php
    			exit;
			}
	}
sqlsrv_close($msconn);
?>