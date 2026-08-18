<?php
//  `1phpinfo(); 
//print_r(get_loaded_extensions());

$serverName = "bishnu\\SQLEXPRESS";

$connectionOptions = array(
    "Database" => "CHO80",
    "Uid" => "sa",
    "PWD" => "a",
    "Encrypt" => false,
    "TrustServerCertificate" => true
);

$msconn = sqlsrv_connect($serverName, $connectionOptions);

if ($msconn) {
    //echo "Connected successfully";
} else {
    die(print_r(sqlsrv_errors(), true));
}

?>

