<?php
error_reporting(E_ERROR);

$connection = new mysqli("localhost","root","","");

if($connection->connect_errno != 0){
    die("Connection Failed");
}

echo "Connected Successfully<br>";
?>