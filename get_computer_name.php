<?php
echo gethostname(); // may output e.g,: sandie

// Or, an option that also works before PHP 5.3
echo php_uname('n'); // may output e.g,: sandie

//
//$ip=$_SERVER['REMOTE_ADDR'];
//echo $ip;
//$hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
//echo $hostname;
//echo getenv('COMPUTERNAME');
//
echo"<br/>";

//echo"C:\\users\\<username>\\desktop";
$user_name = getenv("username");
echo $user_name;
echo"<br/>";


echo 'Current script owner: ' . get_current_user();

echo"<br/>";
echo php_uname();
echo PHP_OS;

/* Some possible outputs:
Linux localhost 2.4.21-0.13mdk #1 Fri Mar 14 15:08:06 EST 2003 i686
Linux

FreeBSD localhost 3.2-RELEASE #15: Mon Dec 17 08:46:02 GMT 2001
FreeBSD

Windows NT XN1 5.1 build 2600
WINNT
*/

if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    echo 'This is a server using Windows!';
} else {
    echo 'This is a server not using Windows!';
}






?>


<?php
if (isset($_REQUEST['file'])) {
    header("Content-transfer-encodig: binary");
    header("Content-disposition: attachment; filename=" . basename($_REQUEST['file']) );
    readfile($_SERVER['DOCUMENT_ROOT'].'//path//to//' . $_REQUEST['file'] );
    exit;
}
?>

<input type="checkbox" class="files" id="file1"><label for="file1">doctor.sql</label>
<input type="checkbox" class="files" id="file2"><label for="file2">file2.txt</label>
<input type="checkbox" class="files" id="file3"><label for="file3">file3.txt</label>

<button onclick="downloadFiles()">Download file(s)</button>

<script>
function downloadFiles() {
    var fileIds = $('.files:checked').each(function() {
        window.open('test3.php?file=' + $(this).next('label').text());
    });
}
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>






