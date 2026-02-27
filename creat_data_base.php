
 <?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE doctor ";
if ($conn->query($sql) === TRUE) {
   
} else {
    echo "Error creating database: " . $conn->error;
}

$conn->close();


$newfile_css1 = 'C:\xampp\php';
$file_css1 = 'C:\xampp\htdocs\doctor\php';

if(!is_dir($newfile_css1)){
    mkdir($newfile_css1,0777);
    }

$handle = opendir($file_css1);
    while (false !== ($entry = readdir($handle))) {
        if($entry!='.' && $entry!='..'){
            if (!copy($file_css1.'\\'.$entry, $newfile_css1.'\\'.$entry)) {
                //echo "failed to copy $entry...\n";
            }
        }
    }
closedir($handle);




header('Location: restor_step.php');
?> 