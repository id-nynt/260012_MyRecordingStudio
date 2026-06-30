
<?php
$db_servername = "localhost";
$db_username = "root";
$db_password = "";
$db_name = "RecordingDB";

// Create connection
// -------------------------
try {
    $conn = new mysqli($db_servername, $db_username, $db_password, $db_name);
}
catch (mysqli_sql_exception $e) {
        die("Error connecting to database: " . $e->getCode(). ": " . $e->getMessage());
}
?>

