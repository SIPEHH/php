<?php 
//ini untuk protokol tcp/ip
$ipserver = "localhost";
$port = 3306;

//ini untuk mysql
$username = "root";
$password = "";
$database = "tugas3";

$connection = null;

try {
    $connection = new mysqli($ipserver, $username,$password,$database,$port);
    echo "masuk";
} catch (Exception $e) {
    echo "gagal konek";
}