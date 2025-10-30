<?php
session_start();

if (!isset($_SESSION['ID'])) {
    die("Session ID is not set.");
}

$cid = $_SESSION['ID'];

define('DB_SERVER', 'localhost');
define('DB_USERNAME',  'u551834981_testphpdb');
define('DB_PASSWORD', '1A!i-E_MjibT{');
define('DB_DATABASE',  'u551834981_testphpdb');
$con = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Array of filters for quiz_name
$filters = [ 'OCAJP-I', 'OCAJP-II','AWS Certified Developer-I','AWS Certified Developer-II','PCEP','PCAP' ];



if (empty($filters)) {
    die("No filters provided.");
}

// Create a placeholder string for the number of filters (e.g., '?, ?')
$placeholders = implode(',', array_fill(0, count($filters), '?'));

// Prepare the statement with IN clause for multiple quiz names
$sql = "SELECT Email, quiz_name, SUBSTRING(Start_time,1,16) AS ExtractString, video_link, scoreper, AI_accuracy, result_id
        FROM results
        WHERE cid=? AND quiz_name IN ($placeholders)
        ORDER BY result_id DESC";

$stmnt = $con->prepare($sql);

if ($stmnt === false) {
    die("SQL statement preparation failed: " . $con->error);
}

// Bind the `cid` and all filter values to the statement
$types = str_repeat('s', count($filters));
if (!$stmnt->bind_param('i' . $types, $cid, ...$filters)) {
    die("Parameter binding failed: " . $stmnt->error);
}

if (!$stmnt->execute()) {
    die("Statement execution failed: " . $stmnt->error);
}

$stmnt->store_result();

if ($stmnt->num_rows === 0) {
    echo json_encode(["message" => "No results found"]);
    $stmnt->close();
    $con->close();
    exit;
}

$stmnt->bind_result($email, $quiz_name, $Start_time, $video_link, $scoreper, $AI_accuracy, $result_id);

$final = array();
while ($stmnt->fetch()) {
    $each = array(
        'email' => $email,
        'quiz_name' => $quiz_name,
        'Start_time' => $Start_time,
        'video_link' => $video_link,
        'scoreper' => $scoreper,
        'AI_accuracy' => $AI_accuracy,
        'result_id' => $result_id,
    );
    array_push($final, $each);
}

$json_data = json_encode($final);
if (json_last_error() !== JSON_ERROR_NONE) {
    die("JSON encoding failed: " . json_last_error_msg());
}
echo $json_data;

$stmnt->close();
$con->close();
?>
