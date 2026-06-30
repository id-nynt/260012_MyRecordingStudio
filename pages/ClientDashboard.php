<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>MRS - User Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php
    // Include necessary files and check access
    include("../include/inc_dbconnect.php");
    include("../include/inc_functions.php");    
    include("../include/inc_header.php");

    checkUserAccess('client');
    updateExpiredBookings($conn);
    ?>
    
    <h2>Client Dashboard</h2>
    <p>This is your dashboard where you can manage your bookings</p>

    <p><a href="ClientFindLocation.php">View and search locations</a></p>
    <p><a href="ClientMakeBooking.php?clientID=<?php echo $_SESSION['userID']; ?>">Make a booking</a></p>
    <p><a href="ClientManageBooking.php">View and manage your bookings</a></p>


<?php include("../include/inc_footer.php"); ?>
</body>
</html>
