<?php
  $Servername = "localhost";
  $Username = "root";
  $Password = "";
  $Database ="artworld";

  // Create connection
  $connect = mysqli_connect($Servername, $Username, $Password, $Database);

if (!$connect){
  die("Connection failed : ".$connect);
}

?>
