<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php
    // Include necessary files and check access
    include("../include/inc_dbconnect.php");
    include("../include/inc_header.php");
    include("../include/inc_functions.php");
    include("../classes/User.php");
    include("../classes/Location.php");
    include("../classes/Booking.php");
    updateExpiredBookings($conn);
    checkUserAccess('client');

    $nameQuery = "";
    $emailQuery = "";
    $phoneQuery = "";

    ?>
    <!-------------- Navigation and page title --------------->
    <p><a href="ClientDashboard.php" >Back to Dashboard</a></p>
    <h2>Booking Management</h2>

    <!-------------- Manage Options --------------->
    <details>
        <summary>View Bookings</summary>
        <p><a href="ClientManageBooking.php?action=viewAll">View All Your Bookings</a></p>
        <p><a href="ClientManageBooking.php?action=viewCompleted">View Your Completed Bookings</a></p>
        <p><a href="ClientManageBooking.php?action=viewCurrentFuture">View Your Current or Future Bookings</a></p>
    </details>

    <details>
        <summary>Manage Bookings</summary>
        <p><a href="ClientMakeBooking.php">Create New Booking</a></p>
        <p>Or view bookings from above and update/cancel them using the available options.</p>
    </details>

    <hr>

    <?php

    //===============================
    // HANDLE VIEW ALL
    //===============================
    $clientID = $_SESSION['userID'];

    if (isset($_GET['action']) && $_GET['action'] == "viewAll") {
        try {
            $bookings = Booking::getBookingsByClientID($conn, $clientID);
            displayBookingsForClient($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE VIEW COMPLETED
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewCompleted") {
        try {
            $bookings = Booking::getCompletedBookingsByClientID($conn, $clientID);
            displayBookingsForClient($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }


    //===============================
    // HANDLE VIEW CURRENT OR FUTURE
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewCurrentFuture") {
        try {
            $bookings = Booking::getCurrentOrFutureBookingsByClientID($conn, $clientID);
            displayBookingsForClient($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE CANCEL BOOKING
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "CancelBooking" && isset($_GET['bookingID'])) {
        $cancelBookingID = (int)$_GET['bookingID'];
        try {
            $cancelledBooking = Booking::getBookingByID($conn, $cancelBookingID);
            if ($cancelledBooking) {
                $cancelledBooking->cancelBooking($conn);
                echo "<p>Booking with ID=$cancelBookingID cancelled successfully.</p>";
            } else {
                echo "<p>Booking with ID=$cancelBookingID not found.</p>";
            }
        } catch (Exception $e) {
            echo "<p>Error connecting to the database: " . $e->getMessage() . "</p>";
        }
    }

    ?>


<?php include("../include/inc_footer.php"); ?>
</body>
</html>
