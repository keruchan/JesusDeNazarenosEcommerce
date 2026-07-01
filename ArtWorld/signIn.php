<?php 
session_start();
include 'connectDb.php'

if (isset($_POST['submit'])) {
	$Uname = $_POST['username'];
	$pw = $_POST['pass'];

	$query ="SELECT * FROM accounts where username ='"$Uname"' and password = '".$pw"'";
	$validate=mysqli_query($connect, $query);

	if (mysqli_fetch_assoc($validate)) {
		$_SESSION['username'] = $Uname;
		header("locagion:index.php")
	}

}


?>