<?php
require('connect.php');

if($_SERVER['REQUEST_METHOD']=='POST'){
    $id = addslashes(trim($_POST['id']));
    $name = addslashes(trim($_POST['name']));
    $sex = addslashes(trim($_POST['sex']));
    $age = intval($_POST['age']);
    $weigth = floatval($_POST['weigth']);
    $tall = floatval($_POST['tall']);
    $headd = addslashes(trim($_POST['headd']));
    $detail = addslashes(trim($_POST['detail']));
    $detail2 = addslashes(trim($_POST['detail2']));
    $statee = addslashes(trim($_POST['statee']));
    $note = addslashes(trim($_POST['note']));
    $medication = addslashes(trim($_POST['medication']));
    $photo = addslashes(trim($_POST['photo']));
    $photo2 = addslashes(trim($_POST['photo2']));

    // رفع الصور
    $path = $photo;
    if(!empty($_FILES['photo']['name'])){
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $neww = rand(1,100000000) . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], "images/".$neww);
        $path = 'images/'.$neww;
    }

    $path2 = $photo2;
    if(!empty($_FILES['photo2']['name'])){
        $ext2 = pathinfo($_FILES['photo2']['name'], PATHINFO_EXTENSION);
        $neww2 = rand(1,100000000) . '.' . $ext2;
        move_uploaded_file($_FILES['photo2']['tmp_name'], "images/".$neww2);
        $path2 = 'images/'.$neww2;
    }

    $postdate = date('Y-m-d H:i:s');

    // تحديث بيانات المريض
    $update_sql = "
        UPDATE persons SET
            name='$name',
            sex='$sex',
            age='$age',
            tall='$tall',
            head='$headd',
            updatetime='$postdate',
            weigth='$weigth',
            detail='$detail',
            photo='$path',
            detail2='$detail2',
            photo2='$path2',
            state='$statee',
            medication='$medication',
            nots='$note'
        WHERE id='$id'
    ";

    if (!mysqli_query($con, $update_sql)) {
        die("Error updating person: " . mysqli_error($con));
    }

    // -------------------------
    // تحديث patient_features تلقائيًا بدون visits_count
    // -------------------------
    $bmi = ($tall > 0) ? $weigth / (($tall/100)*($tall/100)) : 0;

    // عدد الأدوية
    $medications_count = 0;
    if(!empty($medication)){
        $meds = array_filter(array_map('trim', explode(',', $medication)));
        $medications_count = count($meds);
    }

    // آخر زيارة
    $res = $con->query("SELECT MAX(data) as last_visit FROM visitor WHERE id_person = $id");
    $last_visit = $postdate;
    if($res && $res->num_rows > 0){
        $row = $res->fetch_assoc();
        if($row['last_visit']) $last_visit = $row['last_visit'];
    }

    // إدخال أو تحديث patient_features بدون visits_count
    $stmt = $con->prepare("
        INSERT INTO patient_features (person_id, age, tall, weigth, bmi, medications_count, last_visit)
        VALUES (?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            age=VALUES(age),
            tall=VALUES(tall),
            weigth=VALUES(weigth),
            bmi=VALUES(bmi),
            medications_count=VALUES(medications_count),
            last_visit=VALUES(last_visit)
    ");
    $stmt->bind_param("idddiis", $id, $age, $tall, $weigth, $bmi, $medications_count, $last_visit);
    $stmt->execute();
    $stmt->close();

    mysqli_close($con);

    // إعادة التوجيه
    header("Location: view_person.php?id=$id");
    exit();
}
?>
