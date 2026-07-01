<?php 
include'connectDb.php';

if (isset($_POST['Update'])) {
	$update = 'SELECT * FROM accounts where id ="'.$ID'"';
	$con = mysqli_query($connect, $update);
}

if (isset($_POST['UPdate'])) {
	$Update = 'SELECT * FROM products where id ="'.$ID'"';
	$con = mysqli_query($connect, $Update);
}

if (isset($_POST['UPDate'])) {
	$UPdate = 'SELECT * FROM users where id ="'.$ID'"';
	$con = mysqli_query($connect, $UPdate);
}

if (isset($_POST['UPDAte'])) {
	$UPDate = 'SELECT * FROM admin_table where username ="'.$user'"';
	$con = mysqli_query($connect, $UPdate);
}


?>