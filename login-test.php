<?php
       
        dbcon(); 
		session_start();
		$username=$_POST['username'];
        $password=$_POST['password'];
		
		/*................................................ admin .....................................................*/
			$query = "SELECT * FROM users WHERE user_name='$username' and password='$password'";
			$result = mysql_query($query)or die(mysql_error());
			$row = mysql_fetch_array($result);
			$num_row = mysql_num_rows($result);
			
		/*...................................................Technical Staff ..............................................*/
		$query_client = mysql_query("SELECT * FROM client_users WHERE user_name='$username' AND password='$password'")or die(mysql_error());
		$num_row_client = mysql_num_rows($query_client);
		$row_client = mysql_fetch_array($query_client);
		
		if( $num_row > 0 ) { 
		$_SESSION['id']=$row['id'];
        $_SESSION['name']=$row['user_name'];
        $_SESSION['adminthumbnails']=$row['adminthumbnails'];
        $_SESSION['type']=$row['user_type'];
		echo 'true_admin';
		
		
		
		}else if ($num_row_client > 0){
		   $_SESSION['adminthumbnails']=$row_client['adminthumbnails'];
		$_SESSION['id']=$row_client['id'];
       $_SESSION['name']=$row_client['user_name'];
        $cc=$row_client['collage_id'];
        $_SESSION['collage_id']=$cc;
        
           $_SESSION['dep_id']=$row_client['dep_id'];
        $_SESSION['type']=$row_client['type'];
		echo 'true';
		
	
		
		 }else{ 
				echo 'false';
		}	
				
		?>