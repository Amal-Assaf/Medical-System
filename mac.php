<?php  

//function mac(){
//	
//ob_start()	;
//	system('ipconfig/all');
//	$mycom=ob_get_contents();
//	ob_clean();
//	$findme="Physical";
//	$pmac=strpos($mycom,$findme);
//	$mac=substr($mycom,($pmac+36),17);
//	echo "MAC Address is = {$mac}";
//	
//}
//
//
//mac();





ob_start()	;
	system('ipconfig/all');
	$mycom=ob_get_contents();
	ob_clean();
	$findme="Physical";
	$pmac=strpos($mycom,$findme);
	$mac=substr($mycom,($pmac+36),17);
	$code = md5("{$mac}") ;
echo $code;

	require('connect.php');	  
		   
     
//     $person=mysqli_query($con,"SELECT * FROM `protections` ");
//     while($code1=mysqli_fetch_array($person,MYSQLI_ASSOC)){
////      
//		$code2=$code1['code'];
////
// echo $code2;
//if($code2===""){  

if (!mysqli_query($con,"INSERT INTO `protections`(`code`) VALUES ( '$code');"))
  {
  echo("Error description: " . mysqli_error($con));
  }

mysqli_close($con);

//}
//
//
//	 }



?>