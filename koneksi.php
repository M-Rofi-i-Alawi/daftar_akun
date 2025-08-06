<?php
$host = "localhost";
$name = "root";
$password = "";
$db = "login_logout";

$koneksi = mysqli_connect($host,$name,$password,$db);

if(!$koneksi){
    die("koneksi gagal".mysqli_connect_error());
}
?>