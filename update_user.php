<?php

//session_start();
//	
//$type=filter_var($_SESSION['type'],FILTER_SANITIZE_STRING)    ;
//$typee=md5($type);
//
//if ($typee!=md5("maneger")){
//header('Location: index.php');
//}

	require('connect.php');
    

if($_SERVER['REQUEST_METHOD']=='POST'){

$name= addslashes(trim($_POST['name']));
	$pass=addslashes(trim($_POST['pass']));
	$id=addslashes(trim($_POST['id']));
	
	
	

// Perform a query, check for error
if (!mysqli_query($con,"UPDATE `users` SET `name`='$name',`password`='$pass' WHERE `id`='$id'"))
  {
  echo("Error description: " . mysqli_error($con));
  }

mysqli_close($con);
	
	
header("Location: users.php?id=$id");
	
	
		
		
		
} 


?>