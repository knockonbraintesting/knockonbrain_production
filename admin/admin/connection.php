<?php
// MySQLi Connection
$servername = "localhost";
$username = "u551834981_testphpdb";
$password = "1A!i-E_MjibT{";
$dbname = "u551834981_testphpdb";

// Create MySQLi connection
$link = mysqli_connect($servername, $username, $password, $dbname);

// Check MySQLi connection
if (!$link) {
  die("MySQLi Connection failed: " . mysqli_connect_error());
}
// echo "MySQLi Connected successfully";

// PDO Connection
try {
  $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);

  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); 

} catch (PDOException $e) {
  die("PDO Connection failed: " . $e->getMessage());
}
?>

