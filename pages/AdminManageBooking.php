<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Management</title>    <link rel="stylesheet" href="../css/style.css"></head>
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
    checkUserAccess('admin');

    $nameQuery = "";
    $emailQuery = "";
    $phoneQuery = "";

    ?>

    <!-------------- Navigation and page title -------------->
    <p><a href="AdminDashboard.php" >Back to Dashboard</a></p>
    <h2>Booking Management</h2>

    <!-------------- Manage Options --------------->
    <details>
        <summary class="menu" >View Bookings</summary>
        <p><a href="AdminManageBooking.php?action=viewAll">View All Bookings</a></p>
        <p><a href="AdminManageBooking.php?action=viewCompleted">View Completed Bookings</a></p>
        <p><a href="AdminManageBooking.php?action=viewCurrentFuture">View Current or Future Bookings</a></p>
        <p><a href="AdminManageBooking.php?action=viewCancelled">View Cancelled Bookings</a></p>
    </details>
    
    <details>
        <summary class="menu" >Manage Bookings</summary>
        <p><a href="AdminCreateBooking.php">Create New Booking</a></p>
        <p>Or view bookings from above and update/delete them using the available options.</p>
    </details>
    <hr>

    <?php
    

    //===============================
    // HANDLE VIEW ALL
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewAll") {
        try {
            $bookings = Booking::getAllBookings($conn);
            displayBookings($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE VIEW COMPLETED
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewCompleted") {
        try {
            $bookings = Booking::getCompletedBookings($conn);
            displayBookings($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE VIEW CURRENT OR FUTURE
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewCurrentFuture") {
        try {
            $bookings = Booking::getCurrentOrFutureBookings($conn);
            displayBookings($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }
    
    //===============================
    // HANDLE VIEW CANCELLED
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewCancelled") {
        try {
            $bookings = Booking::getCancelledBookings($conn);
            displayBookings($bookings, $conn);
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE DELETE BOOKING
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "DeleteBooking" && isset($_GET['bookingID'])) {
        $delBookingID = (int)$_GET['bookingID'];
        try {
            Booking::deleteBookingByID($conn, $delBookingID);
            echo "<p>Booking with ID=$delBookingID deleted successfully.</p>";
            // Display updated list of bookings after deletion
            $result = Booking::getAllBookings($conn);
            displayBookings($result, $conn);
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
            if (!$cancelledBooking) {
                echo "<p>Booking with ID=$cancelBookingID not found.</p>";
            } else {
                $cancelledBooking->cancelBooking($conn);
                echo "<p>Booking with ID=$cancelBookingID cancelled successfully.</p>";
            }
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    $conn->close();
    // Footer
    include("../include/inc_footer.php");
    ?>
    
    
</body>
</html>