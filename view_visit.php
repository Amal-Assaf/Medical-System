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



      $person=mysqli_query($con,"SELECT * FROM `visitor` WHERE 	`id_visit` ='$id'");
	$ruselt=mysqli_num_rows($person);
	if($ruselt <= 0){
		header('Location: index.php');
	
	}
      while($person1=mysqli_fetch_array($person,MYSQLI_ASSOC)){
		  $photo=$person1['photo'];
		  $photo2=$person1['photo2'];
		  
		  echo "<center>" . $person1['name']. "<center/>"; 
		  //echo'<span style="font-size: 24px; font-weight: 900;" >  الزياره الأولى </span>';
		  $name_per=$person1['name'];
		$id_person=$person1['id_person'];
		// $sex=$person1['sex'];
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
	
	<div  style="  background: linear-gradient(to top, #ccffff 0%, #ffffff 79%); " class="container vv  ">
		
		<div class="row">
		
			
			<div class="col-sm-3">
		
					<a href="#up<?php echo $id; ?>" data-toggle="modal"><button type="button" class="btn btn-outline-warning">
  <img style="width: 30px; height: 30px" src="img/7.png">
	</button></a>

<!-- The Modal -->
<div class="modal fade  " id="up<?php echo $id; ?>">
  <div class=" modal-dialog modal-lg">
    <div  class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4  style="margin-left: 400px;" class="modal-title">تعديل   </h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div align="right" style=" background: linear-gradient(to bottom, #ccffff 0%, #ffffff 100%);" class="modal-body">
        
		  
		  
		  <form method="post" action="update_visit.php"  enctype="multipart/form-data">
		
		
		
		
			  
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
		<input  name="id_per" type="hidden" value="<?php echo $id_person;?>"/>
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
			
			
			<div class="col-sm-3">
		
				
					<a href="#del<?php echo $id; ?>" data-toggle="modal">		   <!-- Button to Open the Modal -->
<button type="button" class="btn btn-outline-danger" >
 <img src="img/4.png" style="width: 30px; height: 30px">
		</button></a>

<!-- The Modal -->
<div class="modal fade" id="del<?php echo $id; ?>">
  <div class="modal-dialog">
    <div  class="modal-content">

      <!-- Modal Header -->
      

      <!-- Modal body -->
      <div style=" background: linear-gradient(to bottom, #ccffff 0%, #ffccff 100%);"  class="modal-body">
		  <h5 align="right">
			<div style="margin-top: 40px" class="alert alert-dismissible alert-danger">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <strong> هل تريد حذف هذه الزياره ؟
	</strong> <a href="#" class="alert-link"></a> 
</div>
        	  </h5>
	<a href="delete_visit.php?id=<?php echo $id ;?>&id_per=<?php echo $id_person ;?>"> <button style="margin-top: 0px;margin-bottom: 0px" type="button" class="btn btn-outline-danger" >
  حذف
</button></a> 
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        	
		   <button  style="margin-left: 250px"  type="button" class="btn btn-outline-danger" data-dismiss="modal">تراجع عن الحذف</button>
      </div>

    </div>
  </div>
</div>
	  
	
				
				
	</div>	
	
			
			
			<div class="col-sm-3">
		<a href="view.php">
			<button  style=""type="button" class="btn btn-outline-primary"><img style="width: 40px; height: 40px" src="img/28.jpg">سجلات المرضى</button></a>
		
			
	
		
		
		</div>
			
			<div class="col-sm-3"> 
			
				<?php  $person_name=mysqli_query($con,"SELECT * FROM `persons` WHERE 	`id` ='$id_person'");
		  
		   while($person_name1=mysqli_fetch_array($person_name,MYSQLI_ASSOC)){
				?>
				
			<a href="view_person.php?id=<?php echo $id_person ;?>">
			<button  style=""type="button" class="btn btn-outline-primary">  <?php echo $person_name1['name'] ;
				
		   }?></button></a>
			
			</div>
		
		</div>
	
		
		
		<hr>
		
		<div align="right" class="row">
			<div class="col-sm-4">
				<h3>تاريخ التعديل</h3>
		</div>
			<div class="col-sm-4">
				<h3>تاريخ الزيارة</h3>
		</div>
		
			<div class="col-sm-4">
				<h3>العمر</h3>
		</div>
		
		
		
			
		
		
		</div>
		
		
		<div  align="right" class="row">
			
			<div class="col-sm-4">
		 <?php echo  $person1['updatetime'];  ?> </div>
			<div class="col-sm-4">
		    <?php echo  $person1['data'];  ?>  </div>
			
			
		
			<div class="col-sm-4">
		    <?php echo  $person1['age'];  ?>  </div>
		
		
		
		
		
		
		</div>
		
		
		<div align="right" class="row">
			
		
			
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
		
		
		<div align="right" class="row">
			
		
			
			<div class="col-sm-4">
		 <?php echo  $person1['head'];  ?> </div>
		
		<div class="col-sm-4">
		 <?php echo $person1['weigth'];  ?> </div>
		
			<div class="col-sm-4">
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
		 <img  style="width: 100% ;border-radius: 25px" src="<?php echo @$person1[photo];  ?>"/></div>
		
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
		 <img  style="width: 100% ;border-radius: 25px" src="<?php echo @$person1[photo2];  ?>"/></div>
		
		<div class="col-sm-3">
		 <?php echo  $person1['detail2'];  ?> </div>
		<?php
	 }
			
			?>
			
			
		
		
		</div>
		
		
		
	</div>
	
	<?php } }?>
</body>
</html>