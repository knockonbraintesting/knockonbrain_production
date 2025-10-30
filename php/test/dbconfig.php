

<?php
$servername = "localhost" ;
$username = "u551834981_testphpdb" ;
$password = "1A!i-E_MjibT{";
$database = "u551834981_testphpdb";

// Create connection
$conn = mysqli_connect($servername,$username,$password,$database);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} ?>
