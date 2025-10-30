<?php
   define('DB_SERVER', 'localhost');
   define('DB_USERNAME',  'u551834981_testphpdb');
   define('DB_PASSWORD', '1A!i-E_MjibT{');
   define('DB_DATABASE',  'u551834981_testphpdb');
   $conn = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);
    if($conn->connect_error)
    {
        echo"Please check your connection".mysql_error();
    }  
?>