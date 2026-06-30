<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Locations Management</title>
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

    $clientID = $_SESSION['userID'] ?? '';
    ?>
    
    <!-------------- Navigation and page title --------------->
    <p><a href="ClientDashboard.php">Back to Dashboard</a> / <a href="ClientManageBooking.php">Bookings Management</a></p>
    <h2>Create New Booking</h2>

    <!-------------- Booking form --------------->
    <form method="post" action="<?php echo $_SERVER['PHP_SELF'] . '?clientID=' . htmlspecialchars($clientID); ?>">
        <input type="hidden" name="clientID" value="<?php echo htmlspecialchars($clientID); ?>">
        <table class="form-table-middle">
            <tr>
                <td>Location ID:</td>
                <td><input type="text" name="locationID"></td>
            </tr>
            <tr>
                <td>Booking Date:</td>
                <td><input type="date" name="bookingDate"></td>
            </tr>
            <tr>
                <td>Start Time:</td>
                <td><input type="time" name="startTime"></td>
            </tr>
            <tr>
                <td>Duration (hour):</td>
                <td><input type="text" name="duration"></td>
            </tr>
        </table>
        <input type="submit" name="submit" value="Create Booking">
    </form>
    <br>
    <p><i>Operating hours are from 10:00AM to 10:00PM. Please ensure your booking is within this range.</i></p>
    <p><i>Unsure about locationID? Please refer to the <a href="ClientFindLocation.php">Locations</a> page for available locations.</i></p>
    <hr>

    <?php

    $errors_arr = array();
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
        } else {
             $errors_arr = array_merge($errors_arr, $errors_duration);
             $duration = "";
             $endTime = "";
        }


        // =====================
        // Check locationID exist in database
        // =====================
        if (empty($errors_arr)) {
            try {             
                // Check locationID exists
                $location = Location::getLocationByID($conn, $locationID);
                if (!$location) {
                    $errors_arr[] = "The location ID entered does not exist.";
                    $locationID = "";
                } else {
                    // Check if location is available for the requested date and time
                    try {
                        $isLocationAvailable = Location::isLocationAvailableForPeriod($conn, $locationID, $bookingDate, $startTime, $endTime);

                        // If location is not available, add error message
                        if (!$isLocationAvailable) {
                            $errors_arr[] = "The location is not available at the requested date and time.";
                            $locationID = "";
                        }
                    } catch (Exception $e) {
                        $errors_arr[] = $e->getMessage();
                    }
                    
                    if (empty($errors_arr) && !empty($locationID)) {
                        // Get cost per hour for the location
                        $costPerHour = $location->getCostPerHour();
                        $totalCost = $costPerHour * $duration;
                        echo "<div class='display-list'><p>Location ID=". $location->getLocationID() . " is valid with details:</p>";
                        echo "<ul><li>Name: " . $location->getLocationName() . "</li>";
                        echo "<li>Description: " . $location->getDescription() . "</li>";
                        echo "<li>Number of Studios: " . $location->getNumberOfStudios() . "</li>";
                        echo "<li>Cost Per Hour: " . $location->getCostPerHour() . "</li></ul></div>";
                    }
                }
            } catch (Exception $e) {
                $errors_arr[] = $e->getMessage();
            }
        }

        // =====================
        // OUTPUT ERRORS IF ANY, OTHERWISE SAVE NEW BOOKING TO DATABASE
        // =====================
        // Output errors if any
        if (!empty($errors_arr)) {
            displayErrors($errors_arr);
        } else {
            try {
                $status = "active";
                $clientID = (int)$_POST['clientID'];  // Get clientID from POST (hidden field)

                $newBooking = Booking::createBooking($conn, $clientID, $locationID, $bookingDate, $startTime, $duration, $endTime, $status, $totalCost);
                echo "<div class='display-list'><p>Your new booking with ID=" . $newBooking->getBookingID() . " created successfully with details:</p>";
                echo "<ul><li>Client ID: " . $clientID . "</li>";
                echo "<li>Location ID: " . $locationID . "</li>";
                echo "<li>Booking Date: " . $bookingDate . "</li>";
                echo "<li>Start Time: " . $startTime . "</li>";
                echo "<li>End Time: " . $endTime . "</li>";
                echo "<li>Duration: " . $duration . " hours</li>";
                echo "<li>Total Cost: $" . $totalCost . "</li>";
                echo "<li>Status: " . $status . "</li></ul></div>";
            }
            catch (Exception $e) {
                echo "<p>" . $e->getMessage() . "</p>";
            }
        }
    }
    ?>

<?php include("../include/inc_footer.php"); ?>
</body>
</html>
