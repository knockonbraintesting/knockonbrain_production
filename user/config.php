<?php
   define('DB_SERVER','localhost');
   define('DB_USERNAME','u551834981_testphpdb');
   define('DB_PASSWORD','1A!i-E_MjibT{');
   define('DB_DATABASE','u551834981_testphpdb');
   
   $db = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);
    
    $dbhost = "localhost";
    $dbname = "u551834981_testphpdb";
    $dbusername = "u551834981_testphpdb";
    $dbpassword = "1A!i-E_MjibT{";
    
    $con = mysqli_connect($dbhost, $dbusername, $dbpassword, $dbname);
                
    if(!$con || !$db){
        die("connection to this database failed due to" . mysqli_connect_error());
    }
?>