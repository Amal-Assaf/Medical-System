<?php


	require('connect.php');
    

if($_SERVER['REQUEST_METHOD']=='POST'){
	
$name= addslashes(trim($_POST['name']));
	$pass=addslashes(trim($_POST['pass']));
	
	
if (!mysqli_query($con,"INSERT INTO `users`(`name`,`password`) VALUES ('$name','$pass');"))
  {
  echo("Error description: " . mysqli_error($con));
  }

mysqli_close($con);
	
	
header('Location: users.php');

	
	
		
		
		
} 
	


?>