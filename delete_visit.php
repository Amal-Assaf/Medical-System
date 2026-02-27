<?php 
session_start();


if(isset($_GET)&& isset($_GET['id'])&& is_numeric($_GET['id'])&& ! empty($_GET['id'])){
$id=$_GET['id'];
$id_person=$_GET['id_per'];	
include("connect.php");



if (!mysqli_query($con,"DELETE FROM `visitor` WHERE `id_visit` ='$id'"))
  {
  echo("Error description: " . "");
  } 

mysqli_close($con);
	
	
	
	  $person_name=mysqli_query($con,"SELECT * FROM `persons` WHERE 	`id` ='$id_person'");
		  
		   while($person_name1=mysqli_fetch_array($person_name,MYSQLI_ASSOC)){
				$id_per= $person_name1['id_person'] ;
				
		   }

header("Location: view_person.php?id=$id_person");



}
?>