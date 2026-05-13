<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "nikhil_kumar";

$conn = mysqli_connect($host, $user, $pass, $db_name);

if (!$conn) {
    echo "Something went wrong during database connection...";
}
