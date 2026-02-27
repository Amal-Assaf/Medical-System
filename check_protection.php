<?php
ob_start();
system('ipconfig/all');
$mycom = ob_get_contents();
ob_clean();

$findme = "Physical";
$pmac = strpos($mycom, $findme);
$mac = substr($mycom, ($pmac+36), 17);

$code = md5($mac);

require('connect.php');

$result = mysqli_query($con, "SELECT * FROM protections WHERE code='$code'");
$count = mysqli_num_rows($result);

mysqli_close($con);

if ($count == 0) {
    die("This system is not authorized on this device");
}
?>