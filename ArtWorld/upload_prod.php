<?php
include 'connectDb.php';

if (isset($_POST['Upload'])) {
	$id =$_POST['id'];
		$pname = $_POST['Product_Name'];
			$price = $_POST['price'];

		$folder = "products/".basename($_files['image']['prod_name']);
		mysqli_query($connect, 'insert into products (id, image, prod_name, price,prod_type)' values ('$id','$img','$pname','$price','$prod_type'));
	}
?>