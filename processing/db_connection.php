<?php
//$dbuser="ecisbagamatigov_mebishnu";
//$dbpassword=")cU2mFw)03i;";
$dbuser="root";
$dbpassword="";
//$database="ecisbagamatigov_consultancy";
$database="lgmn_db";
$host = "localhost";
//$ado=new data($host,$dbuser,$dbpassword,$database);

$conn = mysqli_connect($host, $dbuser, $dbpassword, $database);
// Check connection
//echo "Initial character set is: " . $conn -> character_set_name();
// Change character set to utf8
$conn -> set_charset("utf8");

//echo "Current character set is: " . $conn -> character_set_name();
if (!$conn) 
{
    
    die("Connection failed: " . mysqli_connect_error());
    //echo "Sorry, We are working in server...";
}
/*
else
{
    mysqli_set_charset( $conn, 'UTF-8');
}
*/
?>
