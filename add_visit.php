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
	$allow=array("png","gif","jpg","PNG","Gif","jpeg","JPG");
 
$error=array();
 $max=10048560;

$name= addslashes(trim($_POST['name']));
		//$sex = addslashes(trim($_POST['sex']));
	$id_person = addslashes(trim($_POST['id']));
	$age = addslashes(trim($_POST['age']));
		$weigth= addslashes(trim($_POST['weigth']));
	$tall= addslashes(trim($_POST['tall']));
	$headd= addslashes(trim($_POST['headd']));
	//$headd=addslashes(trim($_POST['headd']));
	$detail=addslashes(trim($_POST['detail']));
	$detail2=addslashes(trim($_POST['detail2']));
$statee= addslashes(trim($_POST['statee']));
	$note=addslashes(trim($_POST['note']));
	//$medication=addslashes(time($_POST['medication']));
//$medication= addslashes(time($_POST['medication'])) ;
	$medication = addslashes(trim($_POST['medication']));
	
	
	$fil_size=$_FILES['photo']['size'];
	$fil_name=$_FILES['photo']['name'];
	$fil_temp=$_FILES['photo']['tmp_name'];
	$fil_type=$_FILES['photo']['type'];
	$fil_error=$_FILES['photo']['error'];
	
	
	if(empty($fil_name)){
		
		$path="";
	}else{
		$inf=explode(".",$fil_name);
	
	$x=end($inf);
	$neww= rand(1,100000000) . '.' .$x;
	$path='images/'.$neww;
	
	}
	

	
	
	
	$fil_size2=$_FILES['photo2']['size'];
	$fil_name2=$_FILES['photo2']['name'];
	$fil_temp2=$_FILES['photo2']['tmp_name'];
	$fil_type2=$_FILES['photo2']['type'];
	$fil_error2=$_FILES['photo2']['error'];
	
	
	if(empty($fil_name2)){
	$path2="";	
	}else{
		
		
	$inf2=explode(".",$fil_name2);
	
	$x2=end($inf2);
	$neww2= rand(1,100000000) . '.' .$x2;
	$path2='images/'.$neww2;
	
	}
	

	
	
		
		echo"<center>". $name."<br/>"."<br/>".$age."<br/>".$weigth."<br/>".$tall."<br/>".$headd."<br/>";
	echo $detail."<br/>".$statee."<br/>".$note."<br/>".$medication."<br/>".$path2."<br/>".$path."<center/>";
	
		
	
	    $day= date('d');
		$month= date('m');
		$year =date('Y');
		$hour= date('H');
		$menit= date('i');
		$sec= date('s');
		$postdate= $year.'-'.$month.'-'.$day.'-'.$hour.':'.$menit.':'.$sec;
		
		


	
	
	

	move_uploaded_file($fil_temp,"images/".$neww);
	
	move_uploaded_file($fil_temp2,"images/".$neww2);
	
	
	
	$day= date('d');
		$month= date('m');
		$year =date('Y');
		$hour= date('H');
		$menit= date('i');
		$sec= date('s');
		$postdate= $year.'-'.$month.'-'.$day.'-'.$hour.':'.$menit.':'.$sec;
		
		

// Perform a query, check for error
if (!mysqli_query($con,"INSERT INTO `visitor` (`id_person`, `name`, `age`, `tall`, `head`, `data`, `updatetime`, `weigth`, `detail`, `photo`, `detail2`, `photo2`, `state`, `medication`, `nots`) VALUES('$id_person', '$name', '$age', '$tall', '$headd', '$postdate', '$postdate','$weigth','$detail','$path','$detail2','$path2','$statee','$medication','$note');"))
  {
  echo("Error description: " . mysqli_error($con));
  }

mysqli_close($con);
	
header("Location: view_person.php?id=$id_person");

	
	
	
	
	
	
	
	
	
 // }
	
	
	
	
	
		
}
//	
	


?>