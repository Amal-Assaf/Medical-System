
<?php 
session_start();
if(empty($_SESSION['id'])){
	header('Location: index.php');

}
?>


<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>إضافة سجل جديد</title>
	<link rel="stylesheet" type="text/css"  href="b4.css">
	 
<!--
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
  
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
-->
<!--
	
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

-->
	<link rel="stylesheet" href="css/link1.css">
	<link rel="stylesheet" href="css/link2.css">
	<script type="text/javascript" src="css/s1.js"></script>
	<script type="text/javascript" src="css/s2.js"></script>
	<script type="text/javascript" src="css/s3.js"></script>
	<style type="text/css">
		body {background: #b3d1ff;
/*		 background-repeat:no-repeat;*/
/*			background-blend-mode: hard-light;*/
		}
	.card{
   box-shadow: 0 12px 12px rgba(0, 0, 0, 0.4);
  transition: all 0.4s;
  border-radius:0.8rem;
}
		.vv{
			background: #FFFFFF;
			box-shadow: 0 12px 12px rgba(0, 0, 0, 0.4);
  transition: all 0.4s;
  border-radius:0.9rem;
		width: 100%;	
		}
		.hh{
			background: #603cba;
			box-shadow: 0 12px 12px rgba(0, 0, 0, 0.4);
  transition: all 0.4s;
  border-radius:0.9rem;
			position: relative;
			padding-bottom: 10px;
			margin-bottom: 30px;
			color: #FfFfFf; 
			width: 100%;
			padding-bottom: 20px;
			padding-top: 20px;
			font-size: 24px;
		}
		.btn{padding: 0.375rem 0.75rem;
  border-radius: 0.8rem;
		border-style: solid;
  border-width: 0 1px 4px 4px;
  font-size: 12px;
  font-weight: bold;
  text-transform: uppercase;
  padding: 0.375rem 0.75rem;
	margin-top: 1px;
			margin-bottom: 1px;
		}
		.mm{
			background: #FFFFFF;
			box-shadow: 0 12px 12px rgba(0, 0, 0, 0.4);
  transition: all 0.4s;
  border-radius:35px;
			position: relative;
			padding-bottom: 10px;
			margin-bottom: 30px;
			
			width: 100%;
			padding-bottom: 20px;
			padding-top: 20px;
			font-size: 18px;
			
		}
		.row{
			padding-bottom: 10px;
			padding-top: 10px;
			margin-bottom: 5px;
			margin-top: 5px;
			align: right;
		}
		h3{
			
		}
		hr{
			
 border-radius:35px;
		 background: #0207FB;
			height: 5px;
		width: 50%;
		
		}
		
	</style>
	
</head>

<body>
	
	<div class="row container hh" style="position: relative; left: 125px" >
		<div style="position: relative; left: 10px" class="col-sm-4"><a href="logout.php"><button class="btn btn-secondary"><img style="width: 40px; height: 40px" src="img/3.png">تسجيل الخروج</button></a></div>
		<div style="position: relative; left: 10px" class="col-sm-4"> سجل جديد</div>
	<div align="right" style="position: relative; right: 10px" class="col-sm-4">
		<a href="view.php">
			<button  style="margin-bottom: 20px; margin-top: 20px"type="button" class="btn btn-outline-success"><img style="width: 40px; height: 40px" src="img/28.jpg">سجلات المرضى</button></a>
		
		</div>
		
	</div>
	<div align="right" class="container mm">
	<form method="post" action="add_process.php"  enctype="multipart/form-data">
		<center><h2>تفاصيل المريض</h2></center>
		
		<hr>
		<div class="row">
			
			
			<div class="col-sm-4">
				<h3>العمر</h3>
		</div>
		
		<div class="col-sm-4">
			<h3>الجنس</h3>
		</div>
		
			<div class="col-sm-4">
				<h3>اسم المريض</h3>
		</div>
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
		<input name="age" style="width: 75%; text-align: right " class="form-control"   type="text"></div>
		
		<div class="col-sm-4">
		<select name="sex" style="width: 75%; text-align: right " class="form-control">
			<option value="mal">ذكر</option>
			<option value="femal">أنثى</option>
			</select>
		</div>
			<div class="col-sm-4">
		<input name="name" style="width: 75%; text-align: right" class="form-control"     type="text"></div>
		
		
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
				<h3>محيط الرأس</h3>
		</div>
		
		<div class="col-sm-4">
			<h3> الوزن</h3>
		</div>
		
			<div class="col-sm-4">
				<h3>الطول </h3>
		</div>
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
		<input name="headd" style="width: 75%; text-align: right " class="form-control"     type="text"></div>
		
		<div class="col-sm-4">
		<input name="weigth" style="width: 75%; text-align: right " class="form-control"   type="text"></div>
		
			<div class="col-sm-4">
		<input name="tall" style="width: 75%; text-align: right " class="form-control"   type="text"></div>
		
		
		</div>
		
		
		
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-8">
			<h3>تفاصيل الفحوص الشعاعية</h3>
		</div>
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
		<input name="photo" style="width: 100%; text-align: right " class="form-control"  type="file" placeholder="اختر صورة"></div>
		
		<div class="col-sm-8">
		<input name="detail" style="width: 100%; text-align: right" class="form-control"   type="text"></div>
		
			
		
		
		</div>
		
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-8">
			<h3>تفاصيل الفحوص المخبريه</h3>
		</div>
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
		<input name="photo2" style="width: 100%; text-align: right " class="form-control"  type="file" placeholder="اختر صورة"></div>
		
		<div class="col-sm-8">
		<input name="detail2" style="width: 100%; text-align: right" class="form-control"   type="text"></div>
		
			
		
		
		</div>
		
		
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
				<h3>ملاحظات</h3>
		</div>
		
		<div class="col-sm-4">
			<h3>الأدوية</h3>
		</div>
		
			<div class="col-sm-4">
				<h3>التشخيص</h3>
		</div>
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-4">
		<textarea  name="note" style="text-align: right" class="form-control"  rows="3"></textarea></div>
		
		<div class="col-sm-4">
		<textarea name="medication" style="text-align: right" class="form-control"  rows="3"></textarea></div>
		
			<div class="col-sm-4">
		 <textarea name="statee" style="text-align: right" class="form-control"  rows="3"></textarea></div>
		
		
		</div>
		
		
		<input type="submit" class="btn btn-outline-primary" value="إضافة" />
		</form>
	</div>
	
</body>
</html>