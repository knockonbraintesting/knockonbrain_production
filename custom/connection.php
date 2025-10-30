
<?php
$servername ="localhost";
   $username = "u551834981_testphpdb";
   $password = "1A!i-E_MjibT{";
   $dbname= "u551834981_testphpdb";


// Create connection
$link = mysqli_connect($servername, $username, $password ,$dbname);

// Check connection
if (!$link) {
  die("Connection failed: " . mysqli_connect_error());
}
//  echo "Connected successfully";
?>