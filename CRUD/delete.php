<?php

$connection=new mysqli("localhost","root","","sdc");

if($connection->connect_errno!=0){
    die("Connection Failed");
}

try{

$sql="DELETE FROM student WHERE id=3";

if($connection->query($sql)){
    echo "Record Deleted Successfully";
}
else{
    throw new Exception("Delete Failed");
}

}
catch(Exception $e){
    die($e->getMessage());
}

?>