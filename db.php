<?php
$serveername = "localhost";
$username = "root";
$password = "";
$database = "login_db";

$conn = mysqli_connect($serveername,$username,$password,$database);

if(!$conn){
    die("connectionfaild:". mysqli_connect_error());
}


?>