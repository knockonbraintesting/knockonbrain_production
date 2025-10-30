<?php

include 'data.php';

$email = $_GET['email'];

$sql = "SELECT name, contact_no FROM temp WHERE email='$email'";
$result = mysqli_query($con1, $sql);
$row = mysqli_fetch_row($result);

echo "Email: $email";
echo "<br>";
echo "Name: $row[0]";
echo "<br>";
echo "Contact No: $row[1]";

?>