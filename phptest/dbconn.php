<?php

$Servername = "localhost";
$username = "root";
$password = "";
$dbname = "phptest";

$conn = new mysqli ($Servername , $username , $password , $dbname);

if (!$conn ){

echo "db not connected ";

}else {

//echo "db connected ";

}
?>