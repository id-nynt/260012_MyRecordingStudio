<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>MRS - Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php
    // Include necessary files and check access
    include("../include/inc_dbconnect.php");
    include("../include/inc_header.php");
    include("../include/inc_functions.php");
    updateExpiredBookings($conn);
    checkUserAccess('admin');
    ?>

    <!-------------- Navigation and page title --------------->
    <h2>Admin Dashboard</h2>
    <p>This is your dashboard where you can manage your bookings and locations</p>

    
    <p><a href="AdminManageLocation.php">Manage locations</a></p>
    <p><a href="AdminManageBooking.php">Manage bookings</a></p>
    <p><a href="AdminClientManage.php">Manage clients</a></p>

    <?php
    // Footer
    include("../include/inc_footer.php");
    ?>

</body>
</html>