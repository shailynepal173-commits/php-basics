<?php

$connection=new mysqli("localhost","root","","sdc");

if($connection->connect_errno!=0){
    die("Connection Failed");
}

try{

$sql="SELECT * FROM student";

$result=$connection->query($sql);

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

echo "<hr>";
echo "ID : ".$row['id']."<br>";
echo "Name : ".$row['name']."<br>";
echo "Email : ".$row['email']."<br>";
echo "Phone : ".$row['phone']."<br>";
echo "Course : ".$row['course']."<br>";
echo "DOB : ".$row['dob']."<br>";
echo "Username : ".$row['username']."<br>";
echo "Password : ".$row['password']."<br>";
echo "Semester : ".$row['semester']."<br>";

}

}
else{
    echo "No Records Found";
}

}
catch(Exception $e){
    die($e->getMessage());
}
?>