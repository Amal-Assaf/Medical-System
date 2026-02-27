<?php 
session_start();

if(isset($_GET) && isset($_GET['id']) && is_numeric($_GET['id']) && !empty($_GET['id'])){
    $id = intval($_GET['id']); // تأكد من تحويله لعدد صحيح

    include("connect.php");

    // حذف من patient_features أولاً
    $del_features_sql = "DELETE FROM patient_features WHERE person_id = $id";
    if (!mysqli_query($con, $del_features_sql)) {
        echo "Error deleting from patient_features: " . mysqli_error($con);
        mysqli_close($con);
        exit();
    }

    // حذف من persons
    $del_person_sql = "DELETE FROM persons WHERE id = $id";
    if (!mysqli_query($con, $del_person_sql)) {
        echo "Error deleting from persons: " . mysqli_error($con);
        mysqli_close($con);
        exit();
    }

    mysqli_close($con);

    // إعادة التوجيه بعد الحذف
    header('Location: view.php');
    exit();
}
?>
