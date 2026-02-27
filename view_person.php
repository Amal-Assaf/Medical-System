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
<title>Medical System</title>
	<link rel="stylesheet" type="text/css"  href="b4.css">
	 
		
<link rel="stylesheet" href="css/link1.css">
	<link rel="stylesheet" href="css/link2.css">
	<script type="text/javascript" src="css/s1.js"></script>
	<script type="text/javascript" src="css/s2.js"></script>
	<script type="text/javascript" src="css/s3.js"></script>
	<style type="text/css">
	
<!--	<link rel="stylesheet" type="text/css"  href="css_frame.css">-->
	<style type="text/css">
		
		body{
			font-size: 22px;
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
			padding-bottom: 20px;
			padding-top: 10px;
			margin-bottom: 20px;
			margin-top: 10px;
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
  font-size: 16px;
  font-weight: bold;
  text-transform: uppercase;
  padding: 0.375rem 0.75rem;
	margin-top: 1px;
			margin-bottom: 1px;
		}
		
		hr{
			
 border-radius:35px;
		 background: #0207FB;
			height: 5px;
		width: 75%;
		
		}
		h3{
			font-size: 24px;
			color: #603cba;
		}
	</style>
</head>

<body style="background:  #b3d1ff ">
	<div class=" container hh" style="position: relative; " >
		<div class="row">
		<div style="position: relative; left: 10px" class="col-sm-6"><a href="logout.php"><button class="btn btn-secondary">  <img src="img/3.png" style="width: 30px; height: 30px">تسجيل الخروج</button></a></div>
		<div class="col-sm-6">
		<?php
		if(isset($_GET)&& isset($_GET['id'])&& is_numeric($_GET['id'])&& ! empty($_GET['id'])){
	$id=$_GET['id'];
include("connect.php");



      $person=mysqli_query($con,"SELECT * FROM `persons` WHERE 	`id` ='$id'");
	$ruselt=mysqli_num_rows($person);
	if($ruselt <= 0){
		header('Location: index.php');
	
	}
      while($person1=mysqli_fetch_array($person,MYSQLI_ASSOC)){
		  $photo=$person1['photo'];
		  $photo2=$person1['photo2'];
		  
		  echo "<center>" . $person1['name']. "<center/>"; 
		  echo'<span style="font-size: 24px; font-weight: 900;" >  الزياره الأولى </span>';
		  $name_per=$person1['name'];
		 $id=$person1['id'];
		 $sex=$person1['sex'];
		 $age = $person1['age'];
		$weigth= $person1['weigth'];
	$tall= $person1['tall'];
	$headd= $person1['head'];
	//$headd=addslashes(trim($_POST['headd']));
	$detail=$person1['detail'];
		 $detail2=$person1['detail2'];
$statee= $person1['state'];
	$note=$person1['nots'];
	//$medication=addslashes(time($_POST['medication']));
//$medication= addslashes(time($_POST['medication'])) ;
	$medication = $person1['medication'];
		 $photo = $person1['photo'];
		 $photo2 = $person1['photo2'];
		 
		  
		  
		  
     ?>
			
			
			
		</div>	
		</div>
	</div>
	
	<div  style=" background: linear-gradient(to top, #ccffff 0%, #ffffff 79%); " class="container vv  ">
		
		<div class="row">
		<div class="col-sm-3">
		<a href="view.php">
			<button  style=""type="button" class="btn btn-outline-primary"><img style="width: 40px; height: 40px" src="img/28.jpg">سجلات المرضى</button></a>
		
			
	
		
		
		</div>
			
			<div class="col-sm-3">
			
			<a href="#uppp<?php echo $id; ?>" data-toggle="modal"><button type="button" class="btn btn-outline-warning">
  <img style="width: 30px; height: 30px" src="img/7.png">
	</button></a>

<!-- The Modal -->
<div align="right" class="modal fade  " id="uppp<?php echo $id; ?>">
  <div class=" modal-dialog modal-lg">
    <div  class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4  style="margin-left: 400px;" class="modal-title">تعديل   </h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div style=" background: linear-gradient(to bottom, #ccffff 0%, #ffffff 100%);" class="modal-body">
        
		  
		  
		  <form method="post" action="update_person.php"  enctype="multipart/form-data">
		
		
		<div class="row">
			
			
			
		
		<div class="col-sm-6">
			<h3>الجنس</h3>
		</div>
		
			<div class="col-sm-6">
				<h3>اسم المريض</h3>
		</div>
		
		
		</div>
		
			  
		
		<div class="row">
			
			
		<div class="col-sm-6">
		<select name="sex" style="width: 90%; text-align: right " class="form-control">
			<option value="<?php echo $sex;?> " selected ><?php echo $sex;?></option>
			<option value="mal">ذكر</option>
			<option value="femal">أنثى</option>
			
			</select>
		</div>
			<div class="col-sm-6">
		<input name="name" style="width: 90%; text-align: right" class="form-control" value="<?php echo $name_per;?>"    type="text"></div>
		
		
		
		
		
		</div>
		
		
			  
		<div class="row">
			
			<div class="col-sm-6">
				<h3>العمر</h3>
		</div>
			
			<div class="col-sm-6">
				<h3>محيط الرأس</h3>
		</div>
		
		</div>
		
			<div class="row">
			
			
			
			<div class="col-sm-6">
		<input value="<?php echo $age;?>" name="age" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
		<div class="col-sm-6">
		<input value="<?php echo $headd;?>" name="headd" style="width: 90%; text-align: right " class="form-control"     type="text"></div>
		
		
		
		
		</div>
		  
			  
		<div class="row">
			
			
		
		<div class="col-sm-6">
			<h3> الوزن</h3>
		</div>
		
			<div class="col-sm-6">
				<h3>الطول </h3>
		</div>
		
		
		</div>
		
		
		<div class="row">
			
			
			
		
		<div class="col-sm-6">
		<input value="<?php echo $weigth;?>" name="weigth" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
			<div class="col-sm-6">
		<input value="<?php echo $tall;?>" name="tall" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
		
		</div>
		
		
		
		
		
		<div class="row">
			
			
			<div class="col-sm-6">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-6">
			<h3>تفاصيل الفحوص الشعاعية</h3>
		</div>
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-6">
		<input  name="photo" style="width: 100%; text-align: right " class="form-control"  type="file" placeholder="اختر صورة"></div>
		
		<div class="col-sm-6">
		<textarea value="" name="detail" style="text-align: right" class="form-control"  rows="5"><?php echo $detail;?></textarea></div>
		
			
		
		
		</div>
		
		
			  
			  
		<div class="row">
			
			
			<div class="col-sm-6">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-6">
			<h3>تفاصيل الفحوص المخبريه</h3>
		</div>
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-6">
		<input  name="photo2" style="width: 100%; text-align: right " class="form-control"  type="file" placeholder="اختر صورة"></div>
		
		<div class="col-sm-6">
		<textarea value="" name="detail2" style="text-align: right" class="form-control"  rows="5"><?php echo $detail2;?></textarea></div>
		
			
		
		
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
		<textarea value="" name="note" style="text-align: right" class="form-control"  rows="5"><?php echo $note;?></textarea></div>
		
		<div class="col-sm-4">
		<textarea value="" name="medication" style="text-align: right" class="form-control"  rows="5"><?php echo $medication;?></textarea></div>
		
			<div class="col-sm-4">
		 <textarea value="" name="statee" style="text-align: right" class="form-control"  rows="5"><?php echo $statee;?></textarea></div>
		
		
		</div>
		<input  name="id" type="hidden" value="<?php echo $id;?>"/>
			  <input  name="photo" type="hidden" value="<?php echo $photo;?>"/>
			  <input  name="photo2" type="hidden" value="<?php echo $photo2;?>"/>
		
		<input type="submit" class="btn btn-outline-warning" value="تعديل" />
		</form>
		  
		  
		  
		  
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">تراجع عن التعديل</button>
      </div>

    </div>
  </div>
</div>
	
			  
			
			
			
			</div>
			
			<div class="col-sm-3"><a href="#up<?php echo $id; ?>" data-toggle="modal"><button type="button" class="btn btn-outline-primary">
  <img style="width: 30px; height: 30px" src="img/4 (2).png"> إضافة زيارة
	</button></a>

<!-- The Modal -->
<div class="modal fade  " id="up<?php echo $id; ?>">
  <div class=" modal-dialog modal-lg">
    <div  class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4  style="margin-left: 400px;" class="modal-title">إضافة زيارة   </h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div align="right" style=" background: linear-gradient(to bottom, #ccffff 0%, #ffffff 100%);" class="modal-body ">
        
		  
		  
		  <form method="post" action="add_visit.php"  enctype="multipart/form-data">
		
		
		<div class="row">
			
			
			
		
			<div class="col-sm-3">
				
		</div>
		
		
			<div class="col-sm-6">
				<h3>رقم الزيارة </h3>
		</div>
			
			
			<div class="col-sm-3">
				
		</div>
		
		
		</div>
		
			  
		
		<div class="row">
			
			<div class="col-sm-3">
				
		</div>
		
			<div class="col-sm-6">
		<input name="name" style="width: 90%; text-align: right" class="form-control" value=""    type="text"></div>
		
		<div class="col-sm-3">
				
		</div>
		
		
		
		</div>
		
		
			  
		<div class="row">
			
			<div class="col-sm-6">
				<h3>العمر</h3>
		</div>
			
			<div class="col-sm-6">
				<h3>محيط الرأس</h3>
		</div>
		
		</div>
		
			<div class="row">
			
			
			
			<div class="col-sm-6">
		<input  name="age" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
		<div class="col-sm-6">
		<input  name="headd" style="width: 90%; text-align: right " class="form-control"     type="text"></div>
		
		
		
		
		</div>
		  
			  
		<div class="row">
			
			
		
		<div class="col-sm-6">
			<h3> الوزن</h3>
		</div>
		
			<div class="col-sm-6">
				<h3>الطول </h3>
		</div>
		
		
		</div>
		
		
		<div class="row">
			
			
			
		
		<div class="col-sm-6">
		<input  name="weigth" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
			<div class="col-sm-6">
		<input  name="tall" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
		
		</div>
		
		
		
		
		
		<div class="row">
			
			
			<div class="col-sm-6">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-6">
			<h3>تفاصيل الفحوص الشعاعية</h3>
		</div>
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-6">
		<input  name="photo" style="width: 100%; text-align: right " class="form-control"  type="file" placeholder="اختر صورة"></div>
		
		<div class="col-sm-6">
		<textarea value="" name="detail" style="text-align: right" class="form-control"  rows="5"></textarea></div>
		
			
		
		
		</div>
		
		
			  
			  
		<div class="row">
			
			
			<div class="col-sm-6">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-6">
			<h3>تفاصيل الفحوص المخبريه</h3>
		</div>
		
		
		
		</div>
		
		
		<div class="row">
			
			
			<div class="col-sm-6">
		<input  name="photo2" style="width: 100%; text-align: right " class="form-control"  type="file" placeholder="اختر صورة"></div>
		
		<div class="col-sm-6">
		<textarea value="" name="detail2" style="text-align: right" class="form-control"  rows="5"></textarea></div>
		
			
		
		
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
		<textarea value="" name="note" style="text-align: right" class="form-control"  rows="5"></textarea></div>
		
		<div class="col-sm-4">
		<textarea value="" name="medication" style="text-align: right" class="form-control"  rows="5"></textarea></div>
		
			<div class="col-sm-4">
		 <textarea value="" name="statee" style="text-align: right" class="form-control"  rows="5"></textarea></div>
		
		
		</div>
		<input  name="id" type="hidden" value="<?php echo $id;?>"/>
			  <input  name="photo" type="hidden" value="<?php echo $photo;?>"/>
			  <input  name="photo2" type="hidden" value="<?php echo $photo2;?>"/>
		
		<input type="submit" class="btn btn-outline-primary" value="إضافه" />
		</form>
		  
		  
		  
		  
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">تراجع </button>
      </div>

    </div>
  </div>
</div>
	
		</div>
		
			
			
			<!-- زيارات المريض-->
			
			
			
		<div class="col-sm-3">	<a href="#upp<?php echo $id; ?>" data-toggle="modal"><button type="button" class="btn btn-outline-primary">
  <img style="width: 30px; height: 30px" src="img/30.png"> زيارات المريض
	</button></a>

<!-- The Modal -->
<div class="modal fade  " id="upp<?php echo $id; ?>">
  <div class=" modal-dialog modal-lg">
    <div  class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h2  style="margin-left: 400px;" class="modal-title"> زيارات المريض   </h2>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div align="right" style=" background: linear-gradient(to bottom, #ccffff 0%, #ffffff 100%);" class="modal-body ">
        
		<?php 
		  
		  $personn=mysqli_query($con,"SELECT * FROM `visitor` WHERE 	`id_person` ='$id'");
	$ruseltn=mysqli_num_rows($personn);
	  while($personn1=mysqli_fetch_array($personn,MYSQLI_ASSOC)){
		  
		  
		 // echo "<center>" . $personn1['name']. "<center/>"; 
		  
		  ?>
		  <div class="row">
		  
			  <div class="col-sm-4">   <a href="view_visit.php?id=<?php echo $personn1['id_visit'] ;?>"><button type="button" class="btn btn-outline-success">عرض</button></a>   </div>
			   <div class="col-sm-4"></div>
			   <div class="col-sm-4"><h3> <?php  echo "<center>" . $personn1['name']. "<center/>"; ?></h3> </div>
			  
		  
		  </div>
		  
		  
	<?php  }?>
		  
		</div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">تراجع </button>
      </div>

    </div>
  </div>
</div></div>
	
	
	
		
	</div>	
	
		
		
	
		
		
		<hr>
		
		<div align="right" class="row">
			
			<div class="col-sm-3">
				<h3>تاريخ الزيارة</h3>
		</div>
		
			<div class="col-sm-3">
				<h3>العمر</h3>
		</div>
		
		<div class="col-sm-3">
			<h3>الجنس</h3>
		</div>
		
			<div class="col-sm-3">
				<h3>اسم المريض</h3>
		</div>
		
		
		</div>
		
		
		<div  align="right" class="row">
			<div class="col-sm-3">
		    <?php echo  $person1['date'];  ?>  </div>
			
			<div class="col-sm-3">
		    <?php echo  $person1['age'];  ?>  </div>
		
		<div class="col-sm-3">
		 <?php echo $person1['sex'];  ?> 
		</div>
			<div class="col-sm-3">
		 <?php echo  $person1['name'];  ?> </div>
		
		
		
		
		
		</div>
		
		
		<div align="right" class="row">
			<div class="col-sm-3">
				<h3>تاريخ التعديل</h3>
		</div>
		
			
			<div class="col-sm-3">
				<h3>محيط الرأس</h3>
		</div>
		
		<div class="col-sm-3">
			<h3> الوزن</h3>
		</div>
		
			<div class="col-sm-3">
				<h3>الطول </h3>
		</div>
		
		
		</div>
		
		
		<div align="right" class="row">
			<div class="col-sm-3">
		 <?php echo  $person1['updatetime'];  ?> </div>
		
			
			<div class="col-sm-3">
		 <?php echo  $person1['head'];  ?> </div>
		
		<div class="col-sm-3">
		 <?php echo $person1['weigth'];  ?> </div>
		
			<div class="col-sm-3">
		 <?php echo $person1['tall'];  ?> </div>
		
		
		</div>
		
		
		
		
		
		
		
		
		
		
		<div align="right" class="row">
			
			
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
		
		
		<div align="right" class="row">
			
			
			<div class="col-sm-4">
		 <?php echo  $person1['nots']  ?> </div>
		
		<div class="col-sm-4">
		 <?php echo  $person1['medication'];  ?> </div>
		
			<div class="col-sm-4">
		  <?php echo  $person1['state'];  ?> </div>
		
		
		</div>
		
	<div align="right" class="row">
			
			<?php if (empty($photo)){
		 
		 ?>
		 <div class="col-sm-12">
			<h3>تفاصيل الفحوص الشعاعية</h3>
		</div><?php
	 }else{?>  
			<div class="col-sm-9">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-3">
			<h3>تفاصيل الفحوص الشعاعية</h3>
		</div>
		
		<?php }?>
		
		</div>
		
		
		<div align="right" class="row">
			<?php if (empty($photo)){?>
		 <div class="col-sm-12">
		 <?php echo  $person1['detail'];  ?> </div>
	<?php	 
	 }else{
		 
		?>
		 
	
			
			<div class="col-sm-9">
		 <img  style="width: 100% ;border-radius: 25px" src="<?php echo @$person1['photo'];  ?>"/></div>
		
		<div class="col-sm-3">
		 <?php echo  $person1['detail'];  ?> </div>
		
			<?php  }?>
		
		
		</div>
		
		
		
		
		<div align="right" class="row">
			<?php if(empty($photo2)){
		 ?>
		 <div class="col-sm-12">
			<h3>تفاصيل الفحوص المخبريه</h3>
		</div>
			<?php
	 }else{?>
		<div class="col-sm-9">
				<h3>الصورة</h3>
		</div>
		
		<div class="col-sm-3">
			<h3>تفاصيل الفحوص المخبريه</h3>
		</div>
		<?php 
	 }?>
			
			
		
		
		</div>
		
		
		<div align="right" class="row">
			<?php if (empty($photo2)){
		 ?>
			<div class="col-sm-12">
		 <?php echo  $person1['detail2'];  ?> </div>
		<?php
	 }else{
		 ?>
			<div class="col-sm-9">
		 <img  style="width: 100% ;border-radius: 25px" src="<?php echo @$person1['photo2'];  ?>"/></div>
		
		<div class="col-sm-3">
		 <?php echo  $person1['detail2'];  ?> </div>
		<?php
	 }
			
			?>
			
			
		
		
		</div>

		
<!-- قسم التقرير الطبي التفصيلي -->
<div style="margin-top:20px; margin-bottom:20px; direction: rtl; text-align: right;">
    <h3>تقرير طبي تفصيلي لتطور الحالة:</h3>
    <?php
    // جلب جميع زيارات المريض مرتبة حسب الأحدث أولاً
    $visitsQuery = mysqli_query($con,"SELECT * FROM visitor WHERE id_person='$id' ORDER BY id_visit ASC");
    $visits = [];
    while($row = mysqli_fetch_array($visitsQuery, MYSQLI_ASSOC)){
        $visits[] = $row;
    }

    if(count($visits) == 0){
        echo "<p>لا توجد زيارات سابقة للمريض.</p>";
    } else {
        $previousVisit = null;

        foreach($visits as $index => $visit){
            echo "<div style='margin-bottom:15px; padding:10px; border-radius:10px; background:#f0f8ff;'>";

            // الرقم والتاريخ
            echo "<strong>الزيارة رقم " . ($index+1) . " بتاريخ " . ($visit['date'] ?? "غير محدد") . ":</strong><br>";

            // الحالة الصحية
            $state = $visit['state'] ?? 'غير محددة';
            $stateText = "";
            switch($state){
                case "جيد": $stateText = "المريض في حالة جيدة."; break;
                case "متوسط": $stateText = "المريض في حالة متوسطة."; break;
                case "سيئ": $stateText = "المريض في حالة حرجة."; break;
                default: $stateText = "لا توجد معلومات كافية عن الحالة."; break;
            }
            echo $stateText . "<br>";

            // الوزن
            $weigth = $visit['weigth'] ?? "غير محدد";
            echo "الوزن: " . $weigth . " كغ<br>";

            // العمر
            $age = $visit['age'] ?? "غير محدد";
            echo "العمر: " . $age . " سنة<br>";

            // الأدوية
            $medication = !empty($visit['medication']) ? $visit['medication'] : "لا توجد أدوية مذكورة";
            echo "الأدوية الموصوفة: " . $medication . "<br>";

            // تحليل التغيرات مقارنة بالزيارة السابقة
            if($previousVisit){
                // مقارنة الحالة
                $prevState = $previousVisit['state'] ?? 'غير محددة';
                if($prevState != $state){
                    echo "<em>تغيرت الحالة الصحية من '" . $prevState . "' إلى '" . $state . "'.</em><br>";
                }

                // مقارنة الوزن
                $prevWeigth = $previousVisit['weigth'] ?? null;
                if($prevWeigth && $weigth && $prevWeigth != $weigth){
                    $diff = $weigth - $prevWeigth;
                    if($diff > 0){
                        echo "<em>الوزن زاد بمقدار " . $diff . " كغ منذ الزيارة السابقة، وهو أمر إيجابي.</em><br>";
                    } elseif($diff < 0){
                        echo "<em>الوزن نقص بمقدار " . abs($diff) . " كغ منذ الزيارة السابقة، يجب متابعة الحالة.</em><br>";
                    } else {
                        echo "<em>لم يحدث تغيير في الوزن منذ الزيارة السابقة.</em><br>";
                    }
                }

                // مقارنة الأدوية
                $prevMed = $previousVisit['medication'] ?? '';
                if($prevMed != $visit['medication']){
                    echo "<em>تم تعديل الأدوية مقارنة بالزيارة السابقة.</em><br>";
                }
            }

            echo "</div>";
            $previousVisit = $visit; // تحديث الزيارة السابقة
        }
    }
    ?>


	
<?php
// جلب آخر زيارتين للمريض
$visitsQuery = mysqli_query($con, "SELECT data FROM visitor WHERE id_person='$id' ORDER BY data DESC LIMIT 2");
$visits = [];
while($v = mysqli_fetch_array($visitsQuery, MYSQLI_ASSOC)){
    $visits[] = $v['data'];
}

if(count($visits) == 2){
    $latestDate = new DateTime($visits[0]);
    $previousDate = new DateTime($visits[1]);

    $interval = $latestDate->diff($previousDate);
    echo "الفترة بين آخر زيارتين: " . $interval->days . " يوم.";
} elseif(count($visits) == 1){
    echo "هناك زيارة واحدة فقط، لا يمكن حساب الفرق.";
} else {
    echo "لا توجد زيارات لحساب الفرق.";
}
?>




</div>




</div>

</div>

		
		
		
	</div>
	
	<?php } }?>




<!--  مخطط شارت -->

<?php
$labels = [];
$values = [];

$sql = "SELECT state, data 
        FROM visitor 
        WHERE id_person='$id' 
        ORDER BY STR_TO_DATE(data,'%Y-%m-%d-%H:%i:%s') ASC";

$res = mysqli_query($con, $sql);

while($row = mysqli_fetch_assoc($res)){
    $labels[] = $row['data'];

    if($row['state'] == 'سيئ') $values[] = 1;
    elseif($row['state'] == 'متوسط') $values[] = 2;
    elseif($row['state'] == 'جيد') $values[] = 3;
}
?>



<hr>
<h3 style="text-align:center; ">📊 تطور الحالة الصحية عبر الزيارات</h3>

<div style="background:#fff; padding:15px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); max-width:750px; margin:auto">
    <canvas id="stateChart" width="700" height="260"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('stateChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'الحالة الصحية',
            data: <?php echo json_encode($values); ?>,

            tension: 0.45,
            borderWidth: 2,
            borderColor: '#444',
            fill: false,

            pointStyle: 'circle',
            pointRadius: 7,
            pointHoverRadius: 9,
            pointBorderWidth: 2,
            pointBorderColor: '#ffffff',

            pointBackgroundColor: function(ctx){
                const v = ctx.raw;
                if(v === 1) return '#e74c3c';   // سيئ
                if(v === 2) return '#f1c40f';   // متوسط
                if(v === 3) return '#3498db';   // جيد
            }
        }]
    },
    options: {
        responsive: false,
        plugins: {
            legend: {
                labels: {
                    font: { size: 12 }
                }
            }
        },
        scales: {
            x: {
                ticks: {
                    font: { size: 11 }
                }
            },
            y: {
                min: 1,
                max: 3,
                ticks: {
                    stepSize: 1,
                    font: { size: 12 },
                    callback: function(v){
                        if(v === 1) return 'سيئ';
                        if(v === 2) return 'متوسط';
                        if(v === 3) return 'جيد';
                    }
                }
            }
        }
    }
});
</script>




</body>
</html>