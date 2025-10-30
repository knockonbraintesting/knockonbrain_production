


<?php
$dbhost = 'localhost';
$dbname =  'u551834981_testphpdb';
$dbusername =  'u551834981_testphpdb';
$dbpassword = '1A!i-E_MjibT{';

$pdo = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbusername, $dbpassword);
$conn = mysqli_connect($dbhost, $dbusername, $dbpassword, $dbname);
//$conn= mysqli_connect($dbhost, $dbname,$dbusername , $dbpassword);

if(!$conn){
   die("Could not Connect MySql:" .mysql_error());
}
?>
