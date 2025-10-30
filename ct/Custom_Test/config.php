<?php
$server="localhost";
$username="u551834981_testphpdb";
$password="1A!i-E_MjibT{";
$con=mysqli_connect($server,$username,$password);
if(!$con){
    die("Connection failed due to ".mysqli_connect_error());
    }
mysqli_select_db($con, "u551834981_testphpdb");
?>