<?php
include_once 'connectDb.php';

if (isset($_POST["Submit"])) {
	
$Fname=$_POST['Fname'];
$Lname=$_POST['Lname'];
$address=$_POST['Address'];
$cp=$_POST['cp'];
$age=$_POST['Age'];
$sex=$_POST['Sex'];

$insert="INSERT INTO user (Name,Lastname,address,cp_number,age,sex) 
VALUES('$Fname','$Lname','$address','$cp','$age','$sex');";
$db =mysqli_query($connect,$insert);

}

?>