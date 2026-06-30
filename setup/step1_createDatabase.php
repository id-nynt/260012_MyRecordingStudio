<!DOCTYPE html>
<html>
<head>
<title>Create DATABASE</title>
</head>
<body>
<?php
    // Include database connection settings
    include "../include/inc_serverconnect.php";

    // Create database
    $sql = "CREATE DATABASE RecordingDB";
    try {
        $conn->query($sql);
        echo "Database created successfully"; }
    catch(mysqli_sql_exception $e) {
        die("Error creating database: " . $e->getCode(). ": " . $e->getMessage()); }

    // End connection
    $conn->close();
?>
</body>
</html>