<?php
$servername = "localhost";
$username = "u551834981_testphpdb";
$password = "1A!i-E_MjibT{";
$dbname = "u551834981_testphpdb";
 
// Create connection
$conn = mysqli_connect($servername,
    $username, $password, $dbname);
 
// Check connection
if ($conn->connect_error) {
    die("Connection failed: "
        . $conn->connect_error);
}
else
echo "connection successfull";
 
if(isset($_POST['submit']))
{    
     $companyname = $_POST['companyname'];
     $address = $_POST['address'];
     
     $mobile = $_POST['mobile'];
          $plan1 = $_POST['plan1'];
           $gst = $_POST['gst'];
            $email = $_POST['email'];
     $sql = "INSERT INTO trial (companyname,address,mobile,plan1,gst,email)
     VALUES ('$companyname' , '$address' , '$mobile' , '$plan1' , '$gst' , '$email')";
     if (mysqli_query($conn, $sql)) {
        echo "New record has been added successfully !";
     } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
     }
    // mysqli_close($conn);
}
?>






