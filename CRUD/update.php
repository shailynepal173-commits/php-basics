<?php

$connection=new mysqli("localhost","root","","sdc");

if($connection->connect_errno!=0){
    die("Connection Failed");
}

try{

$sql="UPDATE student

SET
course='CSIT',
semester='8th'

WHERE id=1";

if($connection->query($sql)){
    echo "Record Updated Successfully";
}
else{
    throw new Exception("Update Failed");
}

}
catch(Exception $e){
    die($e->getMessage());
}
?>