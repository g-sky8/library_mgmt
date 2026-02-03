<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "lib_db";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn){
    echo ("Connection failed; ". mysqli_connct_error());
}
?>