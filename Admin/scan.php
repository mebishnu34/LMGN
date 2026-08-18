<?php
session_start();
$folder = realpath("../scan_document");

if(!$folder)
{
    die("Document folder not found");
}

$file =  date("YmdHis") . ".pdf";
//$file =  $_SESSION['dname'] . '_' . $_SESSION['id']. date("YmdHis") . ".jpg";
$fullpath = $folder . "\\" . $file;
$_SESSION['fullpath']=$fullpath;

$naps2 = '"C:\Program Files\NAPS2\NAPS2.Console.exe"';

$cmd = $naps2 . ' --driver wia' .' --device "EPSON L3110 Series"' .' -o "' . $fullpath . '"' .' -f pdf';
//$cmd = $naps2 . ' --driver wia' .' --device "EPSON L3110 Series"' .' -o "' . $fullpath . '"' .' -f jpg';

exec($cmd . " 2>&1", $output, $result);

if($result != 0)
{
    echo "SCAN_FAILED<br>";
    echo "<pre>";
    print_r($output);
    echo "</pre>";
    exit;
}
else
{
    echo "SCAN SUCCESS<br>";
    //echo $fullpath;
}
// save file name in session for next step
$_SESSION['scan_file'] = $file;
?>