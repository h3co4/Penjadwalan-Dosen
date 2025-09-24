<?php

$host = "localhost";
$username = "root";
$password = "";
$db = "db_stmi";
// $db = "transport_292";
error_reporting(1);
$koneksi = mysqli_connect($host, $username, $password, $db) or die("GAGAL");

$base_url = "beranda.php";
date_default_timezone_set('Asia/Jakarta');
?>