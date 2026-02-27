



<?php  
ini_set('display_errors','off');
ini_set('max_execution_time', 9000);

?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Log In</title>
</head>
	<script type="text/javascript" src="jq-3.1.0.js"></script>
	<script type="text/javascript">
	$(function(){
	'use strict'
		var h=$(window).height();
		//var f=$('.upper-bar').innerHeight();
		//var ff=$('#ggff').innerHeight();
		$('.ll').height(380);
		
		
	})
		
		
	
	</script>
	
	
	
	
	<script type="text/javascript">
	
	$(document).ready(function(){
		
		$('#btn').click(function(){
			
		data=	$('#log').serializeArray();
		$.post("login.php?log",data,function(data){
			
			$('#msg').html(data);
			
		})	;
			
		});
		
		
		
		
	})
	;
		
		</script>
		
<!--
	<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://www.w3schools.com/lib/w3-colors-metro.css">
-->
<link href="bcss.css" type="text/css" rel="stylesheet">
	<link rel="stylesheet" type="text/css"  href="b4.css">
<!--	<link rel="stylesheet" type="text/css"  href="css_frame.css">-->
	<style type="text/css">
		body {background: linear-gradient(to bottom, #33ccff 0%, #ff99cc 100%);}
		
	.ll{
   box-shadow: 0 40px 40px rgba(0, 0, 0, 0.4);
  transition: all 0.4s;
  border-radius:35px;
		background: #FCFCFC;
		width: 50%;
		margin-bottom: 250px;
}
		spain{
			font-size: 24px;
			text-align: right;
			
		}
		hr{
			
 border-radius:35px;
		color: #4B04F8;
			height: 5px;
		width: 50%;
		
		}

	</style>
<body>
	
	<div style="position: relative ;" class="ll container">
	
  <div ><center><h1>الرجاء تسجيل الدخول</h1></center></div>
 <hr   style="background: #0207FB" >
    <form id="log">
    <div align="right" class="form-group ">
		<img style="width: 7%" src="img/2.png"/>
      &nbsp&nbsp&nbsp&nbsp&nbsp <spain align="right"  >اسم المستخدم</spain>
     <input name="name" style="width: 75%; margin-right: 50px" class="form-control"   placeholder="أدخل اسم المستخدم" type="text">
    </div>
    <div align="right" class="form-group">
		<img style="width: 7%" src="img/1.ico"/>
       &nbsp&nbsp&nbsp&nbsp&nbsp<spain align="right" >كلمة السر</spain>
      <input name="pass" style="width: 75% ;margin-right: 50px" class="form-control"  placeholder="أدخل كلمة السر" type="password">
		
		
		
    
		
    </div>
   </form>

		<button style="padding-bottom: 5px;margin-bottom: 5px; margin-left: 50px;" id="btn"class="btn btn-outline-success" >تسجيل الدخول </button >
		<a href="restor_step.php">
		<button style="padding-bottom: 5px;margin-bottom: 5px; margin-left:200px;" id="btn"class="btn btn-outline-success" >خطوات استعادة النسخة الاحتياطية</button ></a>
		 <div class="form-group " id="msg"> </div>
<!--
	<input  id="btn" style="margin-top: 5px;margin-right: 50px" class="btn btn-outline-primary" type="submit" value="إرسال" />
	</div>
-->
<!--	<br/><br/><br/><br/><br/><br/><br/>-->
</body>
</html>
	
	
	