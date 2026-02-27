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
<!--	<link rel="stylesheet" type="text/css"  href="css_frame.css">-->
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
			margin-bottom: 20px;
			margin-top: 20px;
			position: relative;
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
			padding-bottom: 10px;
			padding-top: 10px;
			font-size: 20px;
			margin-bottom: 10px;
			margin-top: 10px;
		}
		.btn{padding: 0.375rem 0.75rem;
  border-radius: 20px;
		border-style: solid;
  border-width: 0 1px 4px 4px;
  font-size: 18px;
  font-weight: bold;
  text-transform: uppercase;
  padding: 0.375rem 0.75rem;
	margin-top: 1px;
			margin-bottom: 1px;
		}
		.table{
			
			
  
 
			position: relative;
			padding-bottom: 10px;
			
			
			width: 100%;
			
			padding-top: 10px;
			font-size: 20px;
			margin-bottom: 10px;
			margin-top: 10px!important
			
		}
		
		
		.alert{

  color: #fff;
  border-style: solid;
  border-width: 0 1px 4px 1px;
  border-radius: 0.25rem;

}
.alert-success {
  background-color: #28B62C;
  border-color: #23a127;
}
.alert-primary {

  background-color: #158CBA;
  border-color: #127ba3;

}
.alert-danger {
  background-color: #FF4136;
  border-color: #ff291d;
}
		
		
	</style>
	
</head>

	
	
	
<body>
	
	<div class="row container hh" style="position: relative; left: 125px" >
		<div style="position: relative; left: 10px" class="col-sm-4"><a href="logout.php"><button class="btn btn-secondary"><img src="img/3.png" style="width: 35px;height: 35px">تسجيل الخروج</button></a></div>
		<div style="position: relative; left: 10px" class="col-sm-4"><a href="view.php">
			<button  style="margin-bottom: 20px; margin-top: 20px"type="button" class="btn btn-outline-success"><img src="img/28.jpg" style="width: 35px ;height: 35px>">سجلات المرضى</button></a></div>
	<div align="right" style="position: relative; right: 10px" class="col-sm-4">حسابات المستخدمين</div>
		
	</div>
	
	<div class="row container vv" style="position: relative; left: 125px" >
	<div align="right" class="col-sm">
		
		<button type="button" class="btn btn-outline-success" data-toggle="modal" data-target="#myModall">
  <img src="img/5.ico" style="height: 35px;  width: 35px">إضافة مستخدم جديد
</button>

<!-- The Modal -->
<div class="modal fade" id="myModall">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 style="margin-left: 220px" class="modal-title">إضافة مستخدم جديد</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
       <form method="post" action="add_user.php">
    <div align="right" class="form-group ">
		<img style="width: 7%" src="img/2.png"/>
      &nbsp&nbsp&nbsp&nbsp&nbsp <spain align="right"  >اسم المستخدم</spain>
     <input name="name" style="width: 75%; margin-right: 50px" class="form-control"   placeholder="أدخل اسم المستخدم" type="text">
    </div>
    <div align="right" class="form-group">
		<img style="width: 7%" src="img/1.ico"/>
       &nbsp&nbsp&nbsp&nbsp&nbsp<spain align="right" >كلمة السر</spain>
      <input name="pass" style="width: 75% ;margin-right: 50px" class="form-control"  placeholder="أدخل كلمة السر" type="password">
		
		<input style="margin-top: 5px;margin-right: 50px" class="btn btn-outline-primary" type="submit" value="إرسال" />
		
     
    </div>
   </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-danger" data-dismiss="modal">تراجع</button>
      </div>

    </div>
  </div>
</div>
		
		
		</div>
	</div>
	
	
	<div class="container vv">
	<table class="table  ">
  <thead>
    <tr>
      <th scope="col">حذف</th>
      <th scope="col">تعديل</th>
      <th scope="col">كلمة السر</th>
      <th scope="col">اسم المستخدم</th>
    </tr>
  </thead>
  <tbody>
   
   <?php 
			
			include("connect.php");
		  
		   
     
      $person=mysqli_query($con,"SELECT * FROM `users` ORDER by id DESC ");
     while($person1=mysqli_fetch_array($person,MYSQLI_ASSOC)){
      
		$name_per=$person1['name'];
		 $id=$person1['id'];
		 $pass=$person1['password'];
		 
		  ?> 
		
		 <tr>
		   <td>
			  
	<a href="#del<?php echo $id; ?>" data-toggle="modal">		   <!-- Button to Open the Modal -->
<button type="button" class="btn btn-outline-danger" >
<img style="width: 35px;height: 35px" src="img/10.ico">
		</button></a>

<!-- The Modal -->
<div class="modal fade" id="del<?php echo $id; ?>">
  <div class="modal-dialog">
    <div  class="modal-content">

      <!-- Modal Header -->
      

      <!-- Modal body -->
      <div style=" background: linear-gradient(to bottom, #ccffff 0%, #ffccff 100%);"  class="modal-body">
		  <h2 align="right">
			<div style="margin-top: 40px" class="alert alert-dismissible alert-danger">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
  <strong> هل تريد تاكيد الحذف ؟
	</strong> <a href="#" class="alert-link"></a> 
</div>
        	  </h2>
	<a href="delete_user.php?id=<?php echo $person1['id'] ;?>"> <button style="margin-left: 350px" type="button" class="btn btn-outline-danger" >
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
	  
			   
		  </td>
		  <td>
		<a href="#up<?php echo $id; ?>" data-toggle="modal"><button type="button" class="btn btn-outline-warning">
  <img style="width: 35px;height: 35px" src="img/8.ico">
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
        
		  
		  
		  <form method="post" action="update_user.php"  >
		
		
		<div class="row">
			
			
			
		
		<div class="col-sm-6">
			<h3>كلمة السر </h3>
		</div>
		
			<div class="col-sm-6">
				<h3>اسم المستخدم</h3>
		</div>
		
		
		</div>
		
			  
		
		
		
			<div class="row">
			
			
			
			<div class="col-sm-6">
		<input value="<?php echo $pass;?>" name="pass" style="width: 90%; text-align: right " class="form-control"   type="text"></div>
		
		<div class="col-sm-6">
		<input value="<?php echo $name_per;?>" name="name" style="width: 90%; text-align: right " class="form-control"     type="text"></div>
		
		
		
		
		</div>
		  
			  
		
		<input  name="id" type="hidden" value="<?php echo $id;?>"/>
		
		<input style="margin-left: 650px; margin-top: 10px" type="submit" class="btn btn-outline-warning" value="تعديل" />
		</form>
		  
		  
		  
		  
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        <button  type="button" class="btn btn-outline-danger" data-dismiss="modal">تراجع عن التعديل</button>
      </div>

    </div>
  </div>
</div>
	
			  
		
	 </td>
		   <td><?php echo $pass; ?></td>
        <td><?php echo $person1['name']; ?></td>
       
        
		 
      </tr>
		
		
		<?php }?>
		
		
     
  </tbody>
</table> 
	
	</div>
	
</body>
</html>