<?php 
ini_set('max_execution_time', 6000);
ini_set('memory_limit', '-1');
session_start();
if(empty($_SESSION['id'])){
	header('Location: index.php');

}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="Content-Type" content="text/html; charset=windows-1256" />

<title>Medical System</title>
<!--	<link href="bcss.css" type="text/css" rel="stylesheet">-->
	


	
	<link rel="stylesheet" type="text/css"  href="b4.css">
	 
<!--
	
-->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script type="text/javascript" src="jq-3.1.0.js"></script>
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
			margin-bottom: 20px;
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
		width: 50%;
		
		}
		.nn{
			width: 90%!important
		}
		body{
			font-size: 20px;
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
		
		
		td{
			text-align: right!important
		}
		
		th{
			text-align: right!important
		}
	</style>
	
	
<script type="text/javascript">
	$(document).ready(function() {
		
		$("#btn").click(function(){
    $("#msg").show();
});
		
		
	});
	
		


</script>
</head>

<body style="">
	
	<div class="row container hh" style="position: relative; left: 125px" >
		<div style="position: relative; left: 10px" class="col-sm-6"><a href="logout.php"><button class="btn btn-secondary">  <img src="img/3.png" style="width: 30px; height: 30px">تسجيل الخروج</button></a></div>
	<div align="right" style="position: relative; right: 10px" class="col-sm-6"><A href="users.php"> <button style="margin-bottom: 5px; margin-top: 5px" type="button" class="btn btn-outline-success"> <img style="width: 30px;height: 30px" src="img/2.png">حسابات المستخدمين</button></a></div>
		
	</div>
	
	<div class="row container vv" style="position: relative; left: 125px" >
		<div align="left" class="col-sm">
		<a href="nn.php">
		<button id="btn" style="margin-bottom: 5px; margin-top: 5px;left: 5px" type="button" class="btn btn-outline-primary"> <img style="width: 30px; height: 30px" src="img/6.png">إنشاء نسخة احتياطية</button></a>
		
		</div>
		
		
	<div align="right" class="col-sm">
		<a href="add_new.php">
		<button onClick="" style="margin-bottom: 5px; margin-top: 5px" type="button" class="btn btn-outline-success"> <img src="img/4 (2).png" style="width: 30px;height: 30px">إضافة سجل جديد</button></a></div>
		
		
		
	</div>
	<div al style="display: none" class="form-group container " id="msg">
		
		<div align="right" class="alert alert-dismissible alert-primary">
  <button type="button" class="close" data-dismiss="alert">&times;</button>
        <span><a href="copy.php">
		<button style="margin-right: 280px" type="button" class="btn btn-success"> <img style="width: 30px; height: 30px" src="img/6.png"> D  اضغط هنا لحفظ النسخة على القرص المحلي </button></a></span>
			<span>تم حفظ النسخة ضمن التنزيلات </span>
</div>
		
		
		</div>
	<div style="position: relative" align="right ;" class="container mt-3 vv">
			
  <center><h2 >سجلات المرضى</h2> </center>
  <hr>
		
  <input  style="text-align: right;font-size: 20px; background-image: url(img/21.png); background-size: contain; background-repeat: no-repeat" class="form-control" id="myInput" type="text" placeholder="بحث"> 
  <br>
  <table   style="padding-bottom: 10px" class="table table-bordered">
    <thead>
     <tr>



		  <th >حذف</th>
		  <th>تاريخ الزياره الأولى</th>
		  <th>عرض</th>
        <th>الاسم</th>
        
        
		   
      </>
    </thead>
    <tbody id="myTable">
 
		
		<?php 
			
			include("connect.php");
		  
		   
     
      $person=mysqli_query($con,"SELECT * FROM `persons` ORDER by id DESC ");
     while($person1=mysqli_fetch_array($person,MYSQLI_ASSOC)){
      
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
		 $date1=$person1['date'];
			
		  ?> 
		
		 <tr>







		 

		   <td>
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
  
				<spain> سيتم حذف كافة زيارات المريض</spain><br/>
				<strong> 
	  هل تريد تاكيد الحذف ؟
	</strong> 
				
				
				
				<a href="#" class="alert-link"></a> 
</div>
        	  </h5>
	<a href="delete_person.php?id=<?php echo $person1['id'] ;?>"> <button style="margin-top: 0px;margin-bottom: 0px" type="button" class="btn btn-outline-danger" >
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
		  <td >
		<?php echo $date1; ?>
		
	 </td>
		   <td  ><a href="view_person.php?id=<?php echo $person1['id'] ;?>"><button type="button" class="btn btn-outline-success">عرض</button></a></td>
     
		
		   <td class="patient-name"    data-state="<?php echo trim($person1['state']); ?>"><?php echo $person1['name']; ?></td>
       
        
		 
      </tr>
		
		
		<?php 
		
		
		





		
		
		}?>
		
		
     
    </tbody>
	 
  </table>
   <br/>
 
</div>
<script>
$(document).ready(function(){
    // لكل صف بالمجدول
    $("#myTable tr").each(function(){
        var row = $(this);
        var personId = row.find('td:eq(2) a').attr('href'); // href = view_person.php?id=XXX
        if(personId){
            // ناخد رقم ال id من الرابط
            var id = personId.split('id=')[1];

            // AJAX لطلب آخر حالة من visitor
            $.ajax({
                url: 'get_last_state.php', // ملف جديد (نشوفه بعد شوي)
                type: 'GET',
                data: {person_id: id},
                success: function(state){
                    state = state.trim();
                    if(state == "سيئ"){
                        row.css("background-color","#FF6B6B"); // أحمر
                    } else if(state == "متوسط"){
                        row.css("background-color","#FFD93D"); // أصفر
                    } else if(state == "جيد"){
                        row.css("background-color","#4D96FF"); // أزرق
                    }
                }
            });
        }
    });
});
</script>




<!--     adddation-->


<button onclick="window.open('chat.php', '_blank')" 
        style="padding:10px 20px; background:#4CAF50; color:white; 
        border:none; border-radius:5px; cursor:pointer; font-size:16px;
        position:fixed;
        top:30px;
        left:30%;
        ">
     الشات الطبي
</button>


<!-- فكرة التصنيف-->





<script>
$(document).ready(function(){
    $("#myTable td").each(function(){
        var state = $(this).data("state");
        state = $.trim(state); // إزالة أي مسافات خفية
        console.log("STATE:", state); // فقط للتأكد في الـ Console
        if(state == "سيئ"){
            $(this).css("background-color","#FF6B6B"); // أحمر
        } else if(state == "متوسط"){
            $(this).css("background-color","#FFD93D"); // أصفر
        } else if(state == "جيد"){
            $(this).css("background-color","#4D96FF"); // أزرق
        }
    });
});
</script>


<script>
$(document).ready(function(){
    // لكل اسم مريض
    $("#myTable td.patient-name").each(function(){
        var lastState = $(this).data("state"); // ناخد آخر حالة من attribute
        lastState = $.trim(lastState); // إزالة الفراغات
        // تحديد اللون حسب الحالة
        switch(lastState){
            case "سيئ":
                $(this).css("background-color","#FF6B6B"); // أحمر
                break;
            case "متوسط":
                $(this).css("background-color","#FFD93D"); // أصفر
                break;
            case "جيد":
                $(this).css("background-color","#4D96FF"); // أزرق
                break;
            default:
                $(this).css("background-color","#FFFFFF"); // أبيض إذا لا توجد حالة
        }
    });
});
</script>

<!-- كتلة تعليمات لتلوين اسم المريض حسب الحالة -->
<script>
$(document).ready(function(){

    // لكل td يحمل اسم المريض مع data-state
    $("td[data-state]").each(function(){

        var $td = $(this);
        var state = $td.data("state"); // نأخذ الحالة
        state = $.trim(state); // إزالة أي مسافات

        // تعيين اللون حسب الحالة
        if(state === "سيئ"){
            $td.css("background-color","#FF6B6B"); // أحمر
        } else if(state === "متوسط"){
            $td.css("background-color","#FFD93D"); // أصفر
        } else if(state === "جيد"){
            $td.css("background-color","#4D96FF"); // أزرق
        } else {
            $td.css("background-color","#FFFFFF"); // أبيض افتراضي للحالات الأخرى
        }

        // يمكن إضافة المزيد من التجارب هنا، مثلا تغيير الخط:
        //$td.css("color","white");
        //$td.css("font-weight","bold");

    });

});
</script>






<a href="dashboard.php" target="_blank"
   style="
       display:inline-block;
       padding:12px 25px;
       background:#4CAF50;
       color:#000;
       font-weight:bold;
       font-size:16px;
       border-radius:8px;
       text-decoration:none;
      color:white;
       transition: 0.3s;
       text-align:center;
       position:fixed;
    top:30px;
    left:50%;  
   "
   

              


   >
    الانتقال إلى لوحة المتابعة
</a>




</body>
</html>