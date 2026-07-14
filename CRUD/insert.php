<?php

$connection=new mysqli("localhost","root","","sdc");

if($connection->connect_errno!=0){
    die("Connection Failed");
}

try{

$sql = "INSERT INTO student
(name,email,phone,course,dob,username,password,semester)
VALUES
('Aarav','aarav@gmail.com','9845671234','BCA','2004-09-18','aarav04','secure123','5th'),

('Sita','sita@gmail.com','9811111111','BIT','2003-05-10','sita01','pass123','6th'),

('Ram','ram@gmail.com','9800000000','BIM','2002-12-20','ram22','abc123','7th')";

if($connection->query($sql)){
    echo "Data Inserted Successfully";
}
else{
    throw new Exception("Insertion Failed");
}

}
catch(Exception $e){
    die($e->getMessage());
}
?>