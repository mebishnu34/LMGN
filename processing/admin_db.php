<?php
//$dbuser="ecisbagamatigov_mebishnu";
$dbuser="root";
//$dbpassword=")cU2mFw)03i;";
$dbpassword="";
//$database="ecisbagamatigov_admindb";
$database="ecis_admindb1";
$host = "localhost";

//$ado=new data($host,$dbuser,$dbpassword,$database);

$adminconn = mysqli_connect($host, $dbuser, $dbpassword, $database);
// Check connection
//echo "Initial character set is: " . $conn -> character_set_name();
// Change character set to utf8
$adminconn -> set_charset("utf8");

//echo "Current character set is: " . $conn -> character_set_name();

if (!$adminconn) 
{
    die("Connection failed: " . mysqli_connect_error());
}
/*
else
{
    mysqli_set_charset( $conn, 'UTF-8');
}
*/
?>
