<?php 
session_start();


if(isset($_GET)&& isset($_GET['id'])&& is_numeric($_GET['id'])&& ! empty($_GET['id'])){
$id=$_GET['id'];
	
include("connect.php");



if (!mysqli_query($con,"DELETE FROM `users` WHERE `id` ='$id'"))
  {
  echo("Error description: " . "");
  } 

mysqli_close($con);

header('Location: users.php');



}
?>