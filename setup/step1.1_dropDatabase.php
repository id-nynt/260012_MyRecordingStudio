<!DOCTYPE html>
<html>
<head>
<title>Drop DATABASE</title>
</head>
<body>
<?php
// Include database connection settings
include "../include/inc_serverconnect.php";

//Drop database
$sql = "DROP DATABASE RecordingDB";
try {
    $conn->query($sql);
    echo"Database deleted successfully";   
 }
catch(mysqli_sql_exception $e){
    die( "Error deleting database: " . $e->getCode(). ": " . $e->getMessage());}

// End connection
$conn->close();
?>
</body>
</html>