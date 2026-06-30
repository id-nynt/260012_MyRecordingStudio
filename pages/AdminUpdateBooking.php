<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Booking</title>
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
    checkUserAccess('admin');

    $clientID = "";
    $locationID = "";
    $bookingDate = "";
    $startTime = "";
    $duration = "";

    // If bookingID is passed via GET, fetch booking details to pre-fill the form
    if (isset($_GET['bookingID'])) {
        $bookingID = (int)$_GET['bookingID'];
        
        try {
            $booking = Booking::getBookingByID($conn, $bookingID);
            if ($booking) {
                // Prevent updating bookings that are cancelled, completed, or already started
                if (!$booking->canBeModifiedOrCancelled()) {
                    echo "<p>This booking with ID=" . $bookingID . " cannot be updated because it has been cancelled, completed, or its start time has been reached.</p>";
                    exit;
                }
                
                $oldClientID = $booking->getClientID();
                $oldLocationID = $booking->getLocationID();
                $oldBookingDate = $booking->getBookingDate();
                $oldStartTime = $booking->getStartTime();
                $oldDuration = $booking->getDuration();
            } else {
                echo "<p>Booking not found. Please try again.</p>";
                exit;
            }
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
            exit;
        }
    }
    ?>

    <!-------------- Navigation and page title --------------->
    <p><a href="AdminDashboard.php">Back to Dashboard</a> / <a href="AdminManageBooking.php">Bookings Management</a></p>
    <h2>Update Existing Booking</h2>

    <!-------------- Update Booking form --------------->
    <form method="post" action="<?php echo $_SERVER['PHP_SELF']. '?bookingID=' . $bookingID; ?>">
        <table class="form-table-middle">
            <tr>
                <td>Booking ID:</td>
                <td><?php echo $bookingID; ?></td>
            </tr>
            <tr>
                <td>Client ID:</td>
                <td><input type="text" name="clientID" value="<?php echo $oldClientID; ?>"></td>
            </tr>
            <tr>
                <td>Location ID:</td>
                <td><input type="text" name="locationID" value="<?php echo $oldLocationID; ?>"></td>
            </tr>
            <tr>
                <td>Booking Date:</td>
                <td><input type="date" name="bookingDate" value="<?php echo $oldBookingDate; ?>"></td>
            </tr>
            <tr>
                <td>Start Time:</td>
                <td><input type="time" name="startTime" value="<?php echo $oldStartTime; ?>"></td>
            </tr>
            <tr>
                <td>Duration (hour):</td>
                <td><input type="text" name="duration" value="<?php echo $oldDuration; ?>"></td>
            </tr>
        </table>
        <input type="submit" name="submit" value="Update Booking">
    </form>
    <br>
    <p><i>Please ensure your booking is from 10:00AM to 10:00PM.</i></p>
    <p><i>Unsure about the ID details? Please back to <a href="AdminDashboard.php">Dashboard</a> to check.</i></p>
    <hr>

    <?php

    $errors_arr = array();
    $clientID = "";
    $locationID = "";
    $bookingDate = "";
    $startTime = "";
    $duration = "";
    $endTime = "";
    $totalCost = 0;

    // Only validate if form is submitted
    if (isset($_POST['submit'])) {
        // =====================
        // VALIDATE INPUT FIELDS
        // =====================
        // Validate clientID
        $clientID = $_POST['clientID'];
        $errors_id = validateID($clientID, "Client");
        $errors_arr = array_merge($errors_arr, $errors_id);
        if (empty($errors_id)) {
            $clientID = (int)$clientID;
        } else {
            $errors_arr = array_merge($errors_arr, $errors_id);
            $clientID = "";
        }

        // Validate locationID
        $locationID = $_POST['locationID'];
        $errors_id = validateID($locationID, "Location");
        if (empty($errors_id)) {
            $locationID = (int)$locationID;
        } else {
            $errors_arr = array_merge($errors_arr, $errors_id);
            $locationID = "";
        }

        // Validate bookingDate
        $bookingDate = $_POST['bookingDate'];
        $errors_date = validateBookingDate($bookingDate);
        if (empty($errors_date)) {
            $bookingDate = date("Y-m-d", strtotime($bookingDate));
        } else {
            $errors_arr = array_merge($errors_arr, $errors_date);
            $bookingDate = "";
        }

        // Validate startTime
        $startTime = $_POST['startTime'];
        $errors_time = validateStartTime($startTime, $bookingDate);
        if (empty($errors_time)) {
            $startTime = date("H:i:s", strtotime($startTime));
        } else {
            $errors_arr = array_merge($errors_arr, $errors_time);
            $startTime = "";
        }
        
        // Validate duration
        $duration = $_POST['duration'];
        $errors_duration = validateDuration($duration, $startTime);
        if (empty($errors_duration)) {
            $duration = (int)$duration;
            $endTime = calculateEndTime($startTime, $duration);
        }
        if (!empty($errors_duration)) {
            $errors_arr = array_merge($errors_arr, $errors_duration);
            $duration = "";
        }

        // =====================
        // Check clientID and locationID exist in database
        // =====================
        if (empty($errors_arr)) {
            try {
                // Check clientID exists
                $client = User::getClientByID($conn, $clientID);
                if (!$client) {
                    $errors_arr[] = "The client ID entered does not exist.";
                    $clientID = "";
                } else {
                    // Display client details
                    echo "<div class='display-list'><p>Client ID=". $client->getUserID() . " is valid with details:</p>";
                    echo "<ul><li>Name: " . $client->getName() . "</li>";
                    echo "<li>Email: " . $client->getEmail() . "</li>";
                    echo "<li>Phone: " . $client->getPhone() . "</li></ul></div>";
                }
                
                // Check locationID exists
                $location = Location::getLocationByID($conn, $locationID);
                if (!$location) {
                    $errors_arr[] = "The location ID entered does not exist.";
                    $locationID = "";
                } else {
                    // Display location details (for confirmation)
                    echo "<div class='display-list'><p>Location ID=". $location->getLocationID() . " is valid with details:</p>";
                    echo "<ul><li>Name: " . $location->getLocationName() . "</li>";
                    echo "<li>Description: " . $location->getDescription() . "</li>";
                    echo "<li>Number of Studios: " . $location->getNumberOfStudios() . "</li>";
                    echo "<li>Cost Per Hour: $" . $location->getCostPerHour() . "</li></ul></div>";
                    // Check if this time/location change would cause a conflict with existing bookings (excluding current booking)
                    if ($locationID != $oldLocationID || $bookingDate != $oldBookingDate || $startTime != $oldStartTime || $duration != $oldDuration) {
                        try {
                            $isLocationAvailable = Location::isLocationAvailableForPeriodExcludingBooking($conn, $locationID, $bookingDate, $startTime, $endTime, $bookingID);
                            
                            if (!$isLocationAvailable) {
                                $errors_arr[] = "The location is not available at the requested date and time.";
                                $locationID = "";
                            }
                        } catch (Exception $e) {
                            $errors_arr[] = $e->getMessage();
                        }
                    }
                }
            } catch (Exception $e) {
                $errors_arr[] = $e->getMessage();
            }
        }

        // =====================
        // OUTPUT ERRORS IF ANY, OTHERWISE SAVE UPDATED BOOKING TO DATABASE
        // =====================
        // Output errors if any
        if (!empty($errors_arr)) {
            displayErrors($errors_arr);
        } else {
            // Calculate totalCost now that all validations passed
            $costPerHour = $location->getCostPerHour();
            $totalCost = $costPerHour * $duration;
            
            try {
                $status = "active";
                $updatedBooking = new Booking($bookingID, $clientID, $locationID, $bookingDate, $startTime, $duration, $endTime, $totalCost, $status);
                if ($updatedBooking->updateBooking($conn)) {
                    // Output success message with updated booking details
                    echo "<div class='display-list'><p>Booking with ID=" . $bookingID . " updated successfully with details:</p>";
                    echo "<ul><li>Client ID: " . $clientID . "</li>";
                    echo "<li>Location ID: " . $locationID . "</li>";
                    echo "<li>Booking Date: " . $bookingDate . "</li>";
                    echo "<li>Start Time: " . $startTime . "</li>";
                    echo "<li>End Time: " . $endTime . "</li>";
                    echo "<li>Duration: " . $duration . " hours</li>";
                    echo "<li>Total Cost: $" . $totalCost . "</li>";
                    echo "<li>Status: " . $status . "</li></ul></div>";
                } else {
                    echo "<p>This booking cannot be updated because its start time has been reached or it is no longer active.</p>";
                }
            }
            catch (Exception $e) {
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
