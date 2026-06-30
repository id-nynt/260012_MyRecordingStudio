<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Location Management</title>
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
    
    $searchTerm = "";
    ?>
    <!-------------- Navigation and page title --------------->
    <p><a href="AdminDashboard.php">Back to Dashboard</a></p>
    <h2>Location Management</h2>

    <!-------------- Manage Options --------------->
    <details>
        <summary>View Locations</summary>
        <p><a href="AdminManageLocation.php?action=viewAll">View All Locations</a></p>
    </details>
    
    <details>
        <summary>Check Locations by Date & Time</summary>
        <form method="get" action="AdminManageLocation.php">
            <table class="form-table">
                <tr>
                    <td>Booking Date:</td>
                    <td><input type="date" name="checkDate" value="<?php echo isset($_GET['checkDate']); ?>" ></td>
                </tr>
                <tr>
                    <td>Start Time:</td>
                    <td><input type="time" name="checkStartTime" value="<?php echo isset($_GET['checkStartTime']); ?>" ></td>
                </tr>
                <tr>
                    <td>Duration (hours):</td>
                    <td><input type="text" name="checkDuration" value="<?php echo isset($_GET['checkDuration']); ?>"></td>
                </tr>
                <tr>
                    <td>View Type:</td>
                    <td>
                        <input type="radio" name="viewType" value="available"> Show Available Locations<br>
                        <input type="radio" name="viewType" value="fullyBooked"> Show Fully Booked Locations
                    </td>
                </tr>
                <tr>
                    <td><input type="submit" value="Check Locations"></td>
                </tr>
            </table>
            
        </form>
    </details>
    
    <details>
        <summary>Search Locations</summary>
        <form method="get" action="AdminManageLocation.php">
            <table class="form-table">
                <tr>
                    <td>Search field:</td>
                    <td><input type="text" name="search" value="<?php echo htmlspecialchars($searchTerm); ?>" ></td>
                </tr>
                <tr>
                    <td colspan="2"><i>(Search by location ID, name, or description.)</i></td>
                </tr>
                <tr>
                    <td><input type="submit" value="Search"></td>
                </tr>
            </table>
            
        </form>
    </details>
    
    <details>
        <summary>Manage Locations</summary>
        <p><a href="AdminCreateLocation.php">Create New Location</a></p>
        <p><i>To update location, please list or search location first, then navigate to the "Manage" column for that location.</i></p>
    </details>
    <hr>

    <?php


    //===============================
    // HANDLE VIEW ALL
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewAll") {
        try {
            // Use GET all locations function
            $locations = Location::getAllLocations($conn);
            echo "<h3>All Locations</h3>";
            displayLocations($locations);
        } catch (Exception $e) {
            echo "<p>Error retrieving locations: " . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE CHECK AVAILABILITY: FIND AVAILABLE OR FULLY BOOKED LOCATIONS
    //===============================
    if (isset($_GET['checkDate']) && isset($_GET['checkStartTime']) && isset($_GET['checkDuration'])) {
        try {
            $checkDate = $_GET['checkDate'];
            $checkStartTime = $_GET['checkStartTime'] . ":00"; // Convert to HH:MM:SS
            $checkDuration = (int)$_GET['checkDuration'];
            $checkEndTime = date("H:i:s", strtotime("2026-01-01 $checkStartTime + $checkDuration hours"));
            $viewType = $_GET['viewType'];
            
            // Validate inputs
            $errors_arr = array();
            
            // Validate bookingDate
            $bookingDate = $_GET['checkDate'];
            $errors_date = validateBookingDate($bookingDate);
            if (empty($errors_date)) {
                $bookingDate = date("Y-m-d", strtotime($bookingDate));
            } else {
                $errors_arr = array_merge($errors_arr, $errors_date);
                $bookingDate = "";
            }

            // Validate startTime
            $startTime = $_GET['checkStartTime'];
            $errors_time = validateStartTime($startTime, $bookingDate);
            if (empty($errors_time)) {
                $startTime = date("H:i:s", strtotime($startTime));
            } else {
                $errors_arr = array_merge($errors_arr, $errors_time);
                $startTime = "";
            }
            
            // Validate duration
            $duration = $_GET['checkDuration'];
            $errors_duration = validateDuration($duration, $startTime);
            if (empty($errors_duration)) {
                $duration = (int)$duration;
                $endTime = calculateEndTime($startTime, $duration);
            } else {
                    $errors_arr = array_merge($errors_arr, $errors_duration);
                    $duration = "";
                    $endTime = "";
            }

            // if viewType is not valid, add error
            if ($viewType !== 'available' && $viewType !== 'fullyBooked') {
                $errors_arr[] = "Please select a valid view type.";
            }

            // If there are errors, display them, otherwise proceed to get and display locations
            if (!empty($errors_arr)) {
                displayErrors($errors_arr);
            } else {
                // Determine which query to run based on viewType
                if ($viewType === "fullyBooked") {
                    $locations = Location::getFullyBookedLocations($conn, $checkDate, $checkStartTime, $checkEndTime);
                    $displayTitle = "Fully Booked Locations";
                } else {
                    $locations = Location::getAvailableLocations($conn, $checkDate, $checkStartTime, $checkEndTime);
                    $displayTitle = "Available Locations";
                }
                
                // Display results
                echo "<h3>" . htmlspecialchars($displayTitle) . " for " . htmlspecialchars($checkDate) . " at " . htmlspecialchars($checkStartTime) . " - " . htmlspecialchars($checkEndTime) . "</h3>";
                displayLocations($locations);
            }
        } catch (Exception $e) {
            echo "<p>" . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE SEARCH
    //===============================
    if (isset($_GET['search'])) {
        if (empty($_GET['search'])) {
            echo "<p>Please enter a location name.</p>";
            $searchTerm = "";
        } else {
            $searchTerm = $_GET['search'];
            try {
                $locations = Location::searchLocations($conn, $searchTerm);
                echo "<h3>Search Results for '" . htmlspecialchars($searchTerm) . "'</h3>";
                displayLocations($locations);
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