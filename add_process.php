<?php
require('connect.php');

if($_SERVER['REQUEST_METHOD']=='POST'){
    $allow = array("png","gif","jpg","PNG","Gif","jpeg","JPG");
    $error = array();
    $max = 10048560;

    // ---------------------------
    // استلام البيانات من الفورم
    // ---------------------------
    $name = addslashes(trim($_POST['name']));
    $sex = addslashes(trim($_POST['sex']));
    $age = addslashes(trim($_POST['age']));
    $weigth= addslashes(trim($_POST['weigth']));
    $tall= addslashes(trim($_POST['tall']));
    $headd= addslashes(trim($_POST['headd']));
    $detail= addslashes(trim($_POST['detail']));
    $detail2= addslashes(trim($_POST['detail2']));
    $statee= addslashes(trim($_POST['statee']));
    $note= addslashes(trim($_POST['note']));
    $medication = addslashes(trim($_POST['medication']));

    // ---------------------------
    // رفع الصور
    // ---------------------------
    $neww = $neww2 = '';
    if(!empty($_FILES['photo']['name'])){
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $neww = rand(1,100000000) . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "images/".$neww);
        $path = 'images/'.$neww;
    } else { $path = ""; }

    if(!empty($_FILES['photo2']['name'])){
        $ext2 = pathinfo($_FILES['photo2']['name'], PATHINFO_EXTENSION);
        $neww2 = rand(1,100000000) . '.' . $ext2;
        move_uploaded_file($_FILES['photo2']['tmp_name'], "images/".$neww2);
        $path2 = 'images/'.$neww2;
    } else { $path2 = ""; }

    // ---------------------------
    // توقيت الإدخال
    // ---------------------------
    $postdate = date('Y-m-d H:i:s');

    // ---------------------------
    // إضافة المريض إلى جدول persons
    // ---------------------------
    $insert_person_sql = "
    INSERT INTO `persons`
    (`name`, `sex`, `age`, `tall`, `head`, `date`, `updatetime`, `weigth`, `detail`, `photo`, `detail2`, `photo2`, `state`, `medication`, `nots`)
    VALUES
    ('$name', '$sex', '$age', '$tall', '$headd', '$postdate', '$postdate', '$weigth', '$detail', '$path', '$detail2', '$path2', '$statee', '$medication', '$note')
    ";

    if (!mysqli_query($con, $insert_person_sql)) {
        die("Error inserting person: " . mysqli_error($con));
    }

    // ---------------------------
    // نحصل على ID المريض الجديد
    // ---------------------------
    $new_person_id = mysqli_insert_id($con);

    // ---------------------------
    // تحديث جدول patient_features تلقائياً بدون visits_count
    // ---------------------------
    $insert_features_sql = "
    INSERT INTO patient_features (person_id, age, tall, weigth, bmi, medications_count, last_visit)
    SELECT 
        id AS person_id,
        CAST(age AS INT) AS age,
        CAST(tall AS DOUBLE) AS tall,
        CAST(weigth AS DOUBLE) AS weigth,
        CASE 
            WHEN CAST(weigth AS DOUBLE) > 0 AND CAST(tall AS DOUBLE) > 0 
            THEN CAST(weigth AS DOUBLE) / POW(CAST(tall AS DOUBLE)/100, 2) 
            ELSE 0 
        END AS bmi,
        (SELECT LENGTH(medication) - LENGTH(REPLACE(medication, ',', '')) + 1 
            FROM persons WHERE id = p.id
        ) AS medications_count,
        (SELECT MAX(data) FROM visitor v WHERE v.id_person = p.id) AS last_visit
    FROM persons p
    WHERE p.id = $new_person_id
    ON DUPLICATE KEY UPDATE
        age = VALUES(age),
        tall = VALUES(tall),
        weigth = VALUES(weigth),
        bmi = VALUES(bmi),
        medications_count = VALUES(medications_count),
        last_visit = VALUES(last_visit);
    ";

    if (!mysqli_query($con, $insert_features_sql)) {
        die("Error updating patient features: " . mysqli_error($con));
    }

	// استدعاء run_clustering.php مباشرة بعد إضافة المريض
include('run_clustering.php');


    mysqli_close($con);

    // ---------------------------
    // إعادة التوجيه بعد الإضافة
    // ---------------------------
    header('Location: view.php');
    exit();
}
?>
