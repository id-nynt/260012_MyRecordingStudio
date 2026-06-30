<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Locations</title>    <link rel="stylesheet" href="../css/style.css"></head>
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
    
    $locationName = "";
    $description = "";
    $numberOfStudios = "";
    $costPerHour = "";
    $locationID = "";

    // If locationID is passed via GET, fetch location details to pre-fill the form
    if (isset($_GET['locationID'])) {
        $locationID = (int)$_GET['locationID'];
        try {
            $location = Location::getLocationByID($conn, $locationID);
            if ($location) {
                $oldLocationName = $location->getLocationName();
                $oldDescription = $location->getDescription();
                $oldNumberOfStudios = $location->getNumberOfStudios();
                $oldCostPerHour = $location->getCostPerHour();
            } else {
                echo "<p>Location not found. Please try again.</p>";
                exit;
            }
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
            exit;
        }
    }
    ?>

    <!-------------- Navigation and page title --------------->
    <p><a href="AdminDashboard.php">Back to Dashboard</a> / <a href="AdminManageLocation.php">Location Management</a></p>
    <h2>Update Existing Location</h2>

    <!-------------- Location form --------------->
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']. '?locationID=' . $locationID; ?>">
        <input type="hidden" name="locationID" value="<?php echo $locationID; ?>">
        <table class="form-table-middle">
            <tr>
                <td>Location ID:</td>
                <td><?php echo $locationID; ?></td>
            </tr>
            <tr>
                <td>Location Name:</td>
                <td><input type="text" name="locationName" value="<?php echo $oldLocationName; ?>"></td>
            </tr>
            <tr>
                <td>Description:</td>
                <td><textarea name="description" rows="4" cols="22"><?php echo $oldDescription; ?></textarea></td>
            </tr>
            <tr>
                <td>Number of Studios:</td>
                <td><input type="text" name="numberOfStudios" value="<?php echo $oldNumberOfStudios; ?>"></td>
            </tr>
            <tr>
                <td>Cost per Hour:</td>
                <td><input type="text" name="costPerHour" value="<?php echo $oldCostPerHour; ?>"></td>
            </tr>
        </table>
        <input type="submit" name="submit" value="Update Location">
    </form>
    <br>
    <hr>

    <?php


    if (isset($_POST['submit'])) {
        // =====================
        // VALIDATE INPUT FIELDS
        // =====================
        $errors_arr = array();
        // Validate location name
        $locationName = stripslashes($_POST['locationName']);
        $locationName = trim($locationName);
        $locationName_errors = validateLocationName($locationName);
        if (!empty($locationName_errors)) {
            $errors_arr = array_merge($errors_arr, $locationName_errors);
            $locationName = "";
        }

        // Validate description
        $description = stripslashes($_POST['description']);
        $description = trim($description);
        $description_errors = validateLocationDescription($description);
        if (!empty($description_errors)) {
            $errors_arr = array_merge($errors_arr, $description_errors);
            $description = "";
        }

        // Validate number of studios
        $numberOfStudios = stripslashes($_POST['numberOfStudios']);
        $numberOfStudios = trim($numberOfStudios);
        $numberOfStudios_errors = validateNumberOfStudios($numberOfStudios);
        if (!empty($numberOfStudios_errors)) {
            $errors_arr = array_merge($errors_arr, $numberOfStudios_errors);
            $numberOfStudios = "";
        }

        // Validate cost per hour
        $costPerHour = stripslashes($_POST['costPerHour']);
        $costPerHour = trim($costPerHour);
        $costPerHour_errors = validateCostPerHour($costPerHour);
        if (!empty($costPerHour_errors)) {
            $errors_arr = array_merge($errors_arr, $costPerHour_errors);
            $costPerHour = "";
        }

        // =====================
        // OUTPUT ERRORS IF ANY, OTHERWISE UPDATE LOCATION TO DATABASE
        // =====================

        // Output errors if any
        if (count($errors_arr) > 0) {
            displayErrors($errors_arr);
        } else {
            $locationID = (int)$_POST['locationID'];
            try {
                // Update location in database
                $location = new Location($locationID, $locationName, $description, $numberOfStudios, $costPerHour);
                $location->updateLocation($conn);
                echo "<p>Location updated successfully. Check all location details <a href='AdminManageLocation.php?action=viewAll'>here</a>.</p>";

                // Get active bookings for the updated location
                $activeBookings = Booking::getActiveBookingsByLocationID($conn, $locationID);
                if (count($activeBookings) > 0) {
                    echo "<p><strong>Warning:</strong> There are currently " . count($activeBookings) . " active bookings for this location. Changing the location details may affect these bookings. Please review the active bookings below and update if necessary.</p>";
                    echo "<table class='display-table'><tr><th>Booking ID</th><th>Client ID</th><th>Booking Date</th><th>Start Time</th><th>End Time</th><th>Status</th><th>Total Cost</th></tr>";
                    foreach ($activeBookings as $booking) {
                        echo "<tr>
                            <td>" . $booking->getBookingID() . "</td>
                            <td>" . $booking->getClientID() . "</td>
                            <td>" . $booking->getBookingDate() . "</td>
                            <td>" . $booking->getStartTime() . "</td>
                            <td>" . $booking->getEndTime() . "</td>
                            <td>" . $booking->getStatus() . "</td>
                            <td>" . $booking->getTotalCost() . "</td>
                        </tr>";
                    }
                    echo "</table>";
                }
            } catch (Exception $e) {
                echo "<p>" . $e->getMessage() . "</p>";
            }
        }
    }
    $conn->close();
    
    // Footer
    include("../include/inc_footer.php");
?>
</body>
</html>