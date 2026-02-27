

<?php 

require('check_protection.php');
session_start();

if (isset($_GET['log'])){
	
	
include("connect.php");

//$name= addslashes($_POST['user']);
//$password =addslashes($_POST['password']);

$name=mysqli_real_escape_string($con,$_POST['name']);
	
$password=mysqli_real_escape_string($con,$_POST['pass']);
//$command="SELECT * FROM users WHERE name='$name' and password='$password'";
	$command="SELECT * FROM users WHERE name=? and password=?;";
	$stmt= mysqli_stmt_init($con);
	if(!mysqli_stmt_prepare($stmt,$command)){
		
	echo"error";	
	}else{
		mysqli_stmt_bind_param($stmt,"ss",$name,$password);
		mysqli_stmt_execute($stmt);
		$result=MYSQLI_STMT_GET_RESULT($stmt);
		$inf=mysqli_fetch_array($result);
		
	
	
	
//$result=mysqli_query($con,$command);
//$rowcount=mysqli_num_rows($result);
//printf("Result set has %d rows.\n",$rowcount);
//if ($rowcount > 0){
	
 //$inf=	mysqli_fetch_array($result);
	
if(!empty($inf['name'])){

	
$_SESSION['id']=$inf['id'];
$_SESSION['name']=$inf['name'];
	

	echo "<center><h2> ".$_SESSION['name']." مرحبا  </center></h2>";
//	echo " <center> <a href 'index.php'><h2>الصفحة الرئيسة</h2></center>";
	 echo"<script type='text/javascript'>
	 	
	 location.href = 'view.php';
	 
	 </script>
	 ";
	
	
	
	
	
	

} else {
	
	echo "<center> <h2>خطأ في اسم المستخدم وكلمة السر </h2>   "."<br/></center>";
	//header('Location: index.php');
}




}
	//header('Location: index.php');
//}else{
	
	
//	echo "<center> <h2>خطأ في اسم المستخدم وكلمة السر </h2>   "."<br/></center>";
	
	
//}
}







?>





