<?php
ini_set('max_execution_time', 600);

// الاتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "doctor");
mysqli_set_charset($conn,"utf8mb4");

$filePath = "doctor.sql";

function restoreMysqlDB($filePath, $conn)
{
    $sql = '';
    $error = '';
    
    if (file_exists($filePath)) {
        $lines = file($filePath);
        
        foreach ($lines as $line) {
            
            // تجاهل التعليقات والفواصل
            if (substr($line, 0, 2) == '--' || trim($line) == '') {
                continue;
            }
            
            $sql .= $line;
            
            // تنفيذ كل أمر عند نهاية السطر بـ ;
            if (substr(trim($line), - 1) == ';') {
                $result = mysqli_query($conn, $sql);
                if (! $result) {
                    $error .= mysqli_error($conn) . "\n";
                }
                $sql = '';
            }
        }
        
        if ($error) {
            $response = array(
                "type" => "error",
                "message" => $error
            );
        } else {
            $response = array(
                "type" => "success",
                "message" => "Database Restore Completed Successfully."
            );
        }
    } else {
        $response = array(
            "type" => "error",
            "message" => "SQL file not found."
        );
    }

    return $response;
}

// استيراد جميع الجداول
restoreMysqlDB($filePath,$conn);

// التأكد من وجود جدول protections
$check = mysqli_query($conn, "SHOW TABLES LIKE 'protections'");
if (mysqli_num_rows($check) == 0) {
    $create_protections = "
        CREATE TABLE protections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(32) NOT NULL
        )
    ";
    if (mysqli_query($conn, $create_protections)) {
        echo "Table 'protections' created successfully.<br>";
    } else {
        echo "Error creating table 'protections': " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "Table 'protections' already exists.<br>";
}

// التأكد من وجود جدول patient_features
$check_pf = mysqli_query($conn, "SHOW TABLES LIKE 'patient_features'");
if (mysqli_num_rows($check_pf) == 0) {
    $create_patient_features = "
        CREATE TABLE patient_features (
            person_id INT(11) NOT NULL PRIMARY KEY,
            age INT(11) DEFAULT 0,
            tall DOUBLE DEFAULT 0,
            weigth DOUBLE DEFAULT 0,
            bmi DOUBLE DEFAULT 0,
            medications_count INT(11) DEFAULT 0,
            last_visit DATETIME DEFAULT CURRENT_TIMESTAMP,
            cluster INT(11) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
    ";
    if (mysqli_query($conn, $create_patient_features)) {
        echo "Table 'patient_features' created successfully.<br>";
    } else {
        echo "Error creating table 'patient_features': " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "Table 'patient_features' already exists.<br>";
}

mysqli_close($conn);

// إعادة التوجيه بعد الانتهاء
header('Location: restor_step.php');
exit();
?>
