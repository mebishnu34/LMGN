<?php

session_start();

include("../processing/db_connection.php");

/* Test session value */
if(!isset($_SESSION['mcode']))
{
    $_SESSION['mcode'] = 'M001';
}

$json = file_get_contents("php://input");

$data = json_decode($json, true);

if(!isset($data['image']))
{
    exit("No image received");
}

$image = $data['image'];

$image = preg_replace('#^data:image/\w+;base64,#i','',$image);

$fileData = base64_decode($image);

$temp_file = "Scan_" . time() . ".jpg";
$imagePath = "../document/" . $temp_file;

if(file_put_contents($imagePath, $fileData))
{
$stmt = $conn->prepare("INSERT INTO tbldocumentdetails(memberid, documentid, file_name, submitdate, remark) VALUES (?, ?, ?, NOW(), ?)");
$remark = "Scan Document";
$documentid = 1;
$stmt->bind_param("siss",$_SESSION['mcode'],$documentid,$temp_file,$remark);
if ($stmt->execute()) {
    echo "Document saved successfully.";
} else {
    echo "Database Error: " . $stmt->error;
}
}
$stmt->close();
$conn->close();

?>