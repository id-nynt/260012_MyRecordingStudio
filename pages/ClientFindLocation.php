<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Locations List</title>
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
    $searchTerm = "";
    ?>

    <!-------------- Navigation and page title --------------->
    <p><a href="ClientDashboard.php">Back to Dashboard</a></p>
    <h2>Locations List</h2>
    
    <!-------------- View Locations --------------->
    <details>
        <summary>View Locations</summary>
        <p><a href="ClientFindLocation.php?action=viewAll">View All Locations</a></p>
    </details>

    <details>
        <summary>View Available Locations by Date & Time</summary>
        
        <form method="get" action="ClientFindLocation.php">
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
            </table>
            <input type="submit" value="Check Available Locations">
        </form>
    </details>

    <details>
        <summary>Search Locations</summary>
        <form method="get" action="ClientFindLocation.php">
            <p>Search field:
            <input type="text" name="search" value="<?php echo $searchTerm; ?>" >
            <p><i>(Search by location ID, location name, or description.)</i></p>
            <input type="submit" value="Search"></p>
        </form>
    </details>

    <hr>

    <?php
    
    //===============================
    // HANDLE VIEW ALL
    //===============================
    if (isset($_GET['action']) && $_GET['action'] == "viewAll") {
        try {
            $locations = Location::getAllLocations($conn);
            echo "<h3>All Locations</h3>";
            displayLocationsForClients($locations);
        } catch (Exception $e) {
            echo "<p>Error retrieving locations: " . $e->getMessage() . "</p>";
        }
    }

    //===============================
    // HANDLE CHECK AVAILABLE LOCATIONS
    //===============================
    if (isset($_GET['checkDate']) && isset($_GET['checkStartTime']) && isset($_GET['checkDuration'])) {
        try {            
            // Validate inputs
            $errors_arr = array();
            // Validate bookingDate
            $checkDate = $_GET['checkDate'];
            $errors_date = validateBookingDate($checkDate);
            if (empty($errors_date)) {
                $checkDate = date("Y-m-d", strtotime($checkDate));
            } else {
                $errors_arr = array_merge($errors_arr, $errors_date);
                $checkDate = "";
            }

            // Validate startTime
            $checkStartTime = $_GET['checkStartTime'] . ":00";
            $errors_time = validateStartTime($checkStartTime, $checkDate);
            if (empty($errors_time)) {
                $checkStartTime = date("H:i:s", strtotime($checkStartTime));
            } else {
                $errors_arr = array_merge($errors_arr, $errors_time);
                $checkStartTime = "";
            }
            
            // Validate duration
            $checkDuration = $_GET['checkDuration'];
            $errors_duration = validateDuration($checkDuration, $checkStartTime);
            if (empty($errors_duration)) {
                $checkDuration = (int)$checkDuration;
                $checkEndTime = calculateEndTime($checkStartTime, $checkDuration);
            } else {
                $errors_arr = array_merge($errors_arr, $errors_duration);
                $checkDuration = "";
                $checkEndTime = "";
            }

            // If there are errors, display them, otherwise proceed to get and display locations
            if (!empty($errors_arr)) {
                displayErrors($errors_arr);
            } else {
                // Display available
                $locations = Location::getAvailableLocations($conn, $checkDate, $checkStartTime, $checkEndTime);
                
                echo "<h3>Available Locations for " . htmlspecialchars($checkDate) . " " . htmlspecialchars($checkStartTime) . " - " . htmlspecialchars($checkEndTime) . "</h3>";
                displayLocationsForClients($locations);
            }
        } catch (Exception $e) {
            echo "<p>Error checking availability: " . $e->getMessage() . "</p>";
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
            try {
                $searchTerm = $_GET['search'];
                $locations = Location::searchLocations($conn, $searchTerm);
                echo "<h3>Search Results for '" . htmlspecialchars($searchTerm) . "'</h3>";
                displayLocationsForClients($locations);
            } catch (Exception $e) {
                echo "<p>Error retrieving locations: " . $e->getMessage() . "</p>";
            }
        }
    }
    $conn->close();
?>

<?php include("../include/inc_footer.php"); ?>
</body>
</html>
