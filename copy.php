<?php
ini_set('display_errors','On');
error_reporting(E_ALL);
set_time_limit(300);

$target_drive = 'A:';
if (!is_dir($target_drive)) {
    die("القرص $target_drive غير موجود!");
}

$dir_doctor = $target_drive . '\doctor';

// دالة نسخ مجلد كامل
function copyFolder($src, $dst) {
    $dir = opendir($src);
    @mkdir($dst, 0777, true);
    while(false !== ($file = readdir($dir))) {
        if (($file != '.') && ($file != '..')) {
            $srcPath = $src . '\\' . $file;
            $dstPath = $dst . '\\' . $file;
            if (is_dir($srcPath)) {
                copyFolder($srcPath, $dstPath);
            } else {
                copy($srcPath, $dstPath);
            }
        }
    }
    closedir($dir);
}

// نسخ المشروع الجديد
$source_main = 'C:\xampp\htdocs\doctor';
copyFolder($source_main, $dir_doctor);

// نسخ قاعدة البيانات
$src_sql = 'C:/Users/' . get_current_user() . '/Downloads/doctor.sql';
$dst_sql = $dir_doctor . '\doctor.sql';
if (file_exists($src_sql)) {
    copy($src_sql, $dst_sql);
    unlink($src_sql);
} else {
    echo "ملف doctor.sql غير موجود في Downloads!";
}

echo "<br>تم النسخ بنجاح إلى $dir_doctor";
?>