<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "aman";

$con = mysqli_connect($server,$username,$password,$database);

if(!$con){
    echo die("connection failed: " . mysqli_connect_error());
};
?>