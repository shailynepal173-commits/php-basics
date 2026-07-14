<?php
require("connect.php");

try{

    $sql="CREATE DATABASE IF NOT EXISTS sdc";

    if($connection->query($sql)){
        echo "Database Created Successfully";
    }
    else{
        throw new Exception("Database Creation Failed");
    }

}
catch(Exception $e){
    die($e->getMessage());
}
?>