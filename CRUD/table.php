<?php
$connection = new mysqli("localhost","root","","sdc");

if($connection->connect_errno!=0){
    die("Connection Failed");
}

try{

$sql="CREATE TABLE IF NOT EXISTS student(

id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
phone VARCHAR(20),
course VARCHAR(50),
dob DATE,
username VARCHAR(50),
password VARCHAR(255),
semester VARCHAR(20)

)";

if($connection->query($sql)){
    echo "Student Table Created Successfully";
}
else{
    throw new Exception("Table Creation Failed");
}

}
catch(Exception $e){
    die($e->getMessage());
}
?>